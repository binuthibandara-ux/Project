
document.addEventListener("DOMContentLoaded", function () {

    loadCompletedCases();

    document.getElementById("refresh-reports")
        .addEventListener("click", loadCompletedCases);

});

function loadCompletedCases() {

    const tbody = document.getElementById("completed-cases-body");

    tbody.innerHTML = `
        <tr>
            <td colspan="7">Loading completed cases...</td>
        </tr>
    `;

    fetch("../php/completed_cases.php")
        .then(response => {
            if (!response.ok) {
                throw new Error("Server error: " + response.status);
            }

            return response.json();
        })
        .then(data => {

            if (!data.success) {
                throw new Error(data.message || "Unable to load cases.");
            }

            document.getElementById("completed-count").textContent =
                data.cases.length;

            tbody.innerHTML = "";

            if (data.cases.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="no-reports">
                            <i class="fa-solid fa-folder-open"></i>
                            <br><br>
                            No completed cases are available yet.
                        </td>
                    </tr>
                `;
                return;
            }

            data.cases.forEach(item => {

                const row = document.createElement("tr");

                const values = [
                    item.case_id,
                    item.case_title,
                    item.client_name,
                    item.practice_area,
                    item.closed_at,
                    "Case Closed"
                ];

                values.forEach(value => {
                    const cell = document.createElement("td");
                    cell.textContent = value || "Not available";
                    row.appendChild(cell);
                });

                const statusCell = row.children[5];
                statusCell.textContent = "";

                const status = document.createElement("span");
                status.className = "report-status";
                status.textContent = "Case Closed";
                statusCell.appendChild(status);

                const actionCell = document.createElement("td");

                const button = document.createElement("button");
                button.className = "generate-report-btn";
                button.innerHTML =
                    '<i class="fa-solid fa-file-pdf"></i> Generate Report';

                button.addEventListener("click", function () {

                    const reportUrl =
                        "../php/generate_final_report.php?case_id=" +
                        encodeURIComponent(item.case_id);

                    window.open(reportUrl, "_blank");

                });

                actionCell.appendChild(button);
                row.appendChild(actionCell);

                tbody.appendChild(row);

            });

        })
        .catch(error => {

            console.error("Report loading error:", error);

            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="no-reports">
                        Unable to load completed cases.
                        Please check your database connection.
                    </td>
                </tr>
            `;

        });
}
