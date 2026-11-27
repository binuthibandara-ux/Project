
<?php

session_start();

include "db.php";
require_once __DIR__ . "/../fpdf/fpdf.php";

// ======================================
// 1. CHECK LOGIN
// ======================================

if (!isset($_SESSION['user_id'])) {
    die("Please login again.");
}

$user_id = (int)$_SESSION['user_id'];

// ======================================
// 2. GET CASE ID
// ======================================

$case_id = filter_input(
    INPUT_GET,
    "case_id",
    FILTER_VALIDATE_INT
);

if (!$case_id) {
    die("Invalid case ID.");
}

// ======================================
// 3. GET CASE DETAILS
// ======================================

$sql = "
    SELECT
        lc.id AS case_id,
        lc.case_title,
        lc.status,
        lc.closed_at AS end_date,
        a.appointment_datetime AS start_date,
        CONCAT(c.first_name, ' ', c.last_name) AS client_name,
        u.email AS client_email,
        s.category AS case_category,
        s.service_name

    FROM lawyer_cases lc

    INNER JOIN appointment a
        ON lc.appointment_id = a.appointment_id

    INNER JOIN client c
        ON a.client_id = c.client_id

    INNER JOIN user u
        ON c.user_id = u.user_id

    LEFT JOIN service s
        ON a.service_id = s.service_id

    WHERE lc.id = ?
      AND lc.user_id = ?
      AND lc.status = 'Case Closed'
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database query failed.");
}

$stmt->bind_param("ii", $case_id, $user_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    die("Completed case not found.");
}

$case = $result->fetch_assoc();

$stmt->close();

// ======================================
// 4. FORMAT DATES
// ======================================

$start_date = !empty($case['start_date'])
    ? date("d F Y", strtotime($case['start_date']))
    : "Not available";

$end_date = !empty($case['end_date'])
    ? date("d F Y", strtotime($case['end_date']))
    : "Not available";

// Convert UTF-8 text for FPDF's standard fonts.
function pdfText($text) {
    return iconv(
        "UTF-8",
        "windows-1252//TRANSLIT",
        (string)$text
    );
}

// ======================================
// 5. CREATE PDF
// ======================================

class FinalCaseReport extends FPDF {

    function Header() {

        $this->SetFillColor(20, 20, 20);
        $this->Rect(0, 0, 210, 42, 'F');

        $this->SetTextColor(201, 162, 77);

        $this->SetFont('Arial', 'B', 22);

        $this->SetXY(15, 12);
        $this->Cell(180, 10, 'JUSTICEHUB', 0, 1, 'C');

        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(255, 255, 255);

        $this->Cell(
            180,
            8,
            'FINAL CASE REPORT',
            0,
            1,
            'C'
        );

        $this->Ln(18);
    }

    function Footer() {

        $this->SetY(-20);

        $this->SetDrawColor(201, 162, 77);
        $this->Line(15, $this->GetY(), 195, $this->GetY());

        $this->Ln(5);

        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(120, 120, 120);

        $this->Cell(
            0,
            8,
            'JusticeHub | Final Case Report | Page ' .
            $this->PageNo(),
            0,
            0,
            'C'
        );
    }

    function SectionTitle($title) {

        $this->SetFillColor(245, 240, 230);
        $this->SetTextColor(20, 20, 20);

        $this->SetFont('Arial', 'B', 12);

        $this->Cell(
            180,
            10,
            pdfText($title),
            0,
            1,
            'L',
            true
        );

        $this->Ln(4);
    }

    function DetailRow($label, $value) {

        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(70, 70, 70);

        $this->Cell(
            50,
            9,
            pdfText($label),
            0,
            0
        );

        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(30, 30, 30);

        $this->MultiCell(
            130,
            9,
            pdfText($value)
        );
    }
}

// ======================================
// 6. ADD REPORT CONTENT
// ======================================

$pdf = new FinalCaseReport();

$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(true, 25);

$pdf->AddPage();

// Report reference

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(100, 100, 100);

$pdf->Cell(
    180,
    8,
    'Report Reference: JH-' . $case['case_id'],
    0,
    1,
    'R'
);

$pdf->Ln(8);

// Client Information

$pdf->SectionTitle('CLIENT INFORMATION');

$pdf->DetailRow(
    'Client Name',
    $case['client_name']
);

$pdf->DetailRow(
    'Email Address',
    $case['client_email']
);

$pdf->Ln(8);

// Case Information

$pdf->SectionTitle('CASE INFORMATION');

$pdf->DetailRow(
    'Case Title',
    $case['case_title']
);

$pdf->DetailRow(
    'Case Category',
    !empty($case['case_category'])
        ? $case['case_category']
        : (!empty($case['service_name']) ? $case['service_name'] : 'Not specified')
);

$pdf->DetailRow(
    'Case Status',
    $case['status']
);

$pdf->DetailRow(
    'Start Date',
    $start_date
);

$pdf->DetailRow(
    'End Date',
    $end_date
);

$pdf->Ln(15);

// Completion notice

$pdf->SetFillColor(245, 240, 230);
$pdf->SetTextColor(70, 70, 70);

$pdf->SetFont('Arial', 'B', 11);

$pdf->MultiCell(
    180,
    9,
    pdfText(
        'This report confirms that the above case has been marked as completed in the JusticeHub system.'
    ),
    0,
    'C',
    true
);

// Generated date

$pdf->Ln(12);

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(100, 100, 100);

$pdf->Cell(
    180,
    8,
    'Generated on: ' . date("d F Y"),
    0,
    1,
    'R'
);

// ======================================
// 7. OUTPUT PDF
// ======================================

$filename = "JusticeHub_Case_Report_" . $case_id . ".pdf";

$pdf->Output('I', $filename);

exit();

?>
