document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const caseId = urlParams.get('id');

    if (!caseId) {
        alert("No operational case parameter specified.");
        window.location.href = "cases.html";
        return;
    }

  
    document.getElementById("case_id").value = caseId;


    fetch(`../php/get_case_details.php?id=${caseId}&t=${Date.now()}`)
        .then(res => {
            if (!res.ok) throw new Error("Data retrieval handshake failure");
            return res.json();
        })
        .then(data => {
            if (data.error) {
                alert(data.error);
                window.location.href = "cases.html";
                return;
            }

            document.getElementById("client_name").value = data.client_name || "";
            document.getElementById("lawyer_name").value = data.lawyer_name || "";
            document.getElementById("case_type").value = data.case_type || "General Practice";
            document.getElementById("status").value = data.status || "Pending";
        })
        .catch(err => {
            console.error("Initialization layout processing failure:", err);
        });

    
    document.getElementById("updateCaseForm").addEventListener("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('../php/update_case.php', {
            method: 'POST',
            body: formData
        })
        .then(res => {
            if (!res.ok) throw new Error("Network operational transmission rejection");
            return res.json();
        })
        .then(result => {
            if (result.success) {
                alert("Case file status updated successfully.");
                window.location.href = "cases.html";
            } else {
                alert("Error mutating data: " + (result.error || "Execution error"));
            }
        })
        .catch(err => {
            console.error("Mutation event processing failure:", err);
            alert("Network connection failure trying to commit status changes.");
        });
    });
});