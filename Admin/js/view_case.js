document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const caseId = urlParams.get('id');

    if (!caseId) {
        alert("No target case parameter specified.");
        window.location.href = "cases.html";
        return;
    }

    
    const headerTitle = document.getElementById("caseTitleHeader");
    if (headerTitle) headerTitle.innerText = `Case File #CASE-${caseId}`;

    const container = document.getElementById("caseDetailsContainer");

  
    fetch(`../php/get_case_details.php?id=${caseId}&t=${Date.now()}`)
        .then(res => {
            if (!res.ok) throw new Error("Network operational handshake error");
            return res.json();
        })
        .then(data => {
            if (data.error) {
                container.innerHTML = `<p style="color: #ef4444; text-align: center;">${data.error}</p>`;
                return;
            }

           
            let statusClass = "status-open";
            const cleanStatus = (data.status || "").toLowerCase().trim();
            if (cleanStatus === "in progress" || cleanStatus === "approved") {
                statusClass = "status-progress";
            } else if (cleanStatus === "closed" || cleanStatus === "completed") {
                statusClass = "status-closed";
            }

            
            container.innerHTML = `
                <div class="detail-row">
                    <b>Case ID Tracker</b>
                    <span>#CASE-${data.case_id}</span>
                </div>
                <div class="detail-row">
                    <b>Client Representative</b>
                    <span>${data.client_name || "N/A"}</span>
                </div>
                <div class="detail-row">
                    <b>Assigned Legal Counsel</b>
                    <span>${data.lawyer_name || "N/A"}</span>
                </div>
                <div class="detail-row">
                    <b>Practice Category Area</b>
                    <span>${data.case_type || "General Corporate Practice"}</span>
                </div>
                <div class="detail-row">
                    <b>Operational Status</b>
                    <span class="badge-status ${statusClass}">${data.status || "Pending"}</span>
                </div>
            `;
        })
        .catch(err => {
            console.error("System processing compilation error:", err);
            container.innerHTML = `<p style="color: #ef4444; text-align: center;">Error loading folder records from data tables.</p>`;
        });
});