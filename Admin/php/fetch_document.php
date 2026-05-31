<?php
include "db.php";

$result = $conn->query("SELECT * FROM submitted_documents ORDER BY upload_date DESC");

while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['document_id']}</td>
        <td>{$row['case_id']}</td>
        <td>{$row['file_name']}</td>
        <td>{$row['uploaded_by']}</td>
        <td>{$row['upload_date']}</td>
        <td>
            <a href='{$row['file_path']}' target='_blank'>View</a>
        </td>
    </tr>";
}
?>