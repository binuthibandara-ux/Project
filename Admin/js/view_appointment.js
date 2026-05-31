document.addEventListener("DOMContentLoaded", function () {
    // 1. Extract the unique parameter ID from the URL link query string
    const params = new URLSearchParams(window.location.search);
    const appointmentId = params.get("id");

    if (!appointmentId) {
        document.getElementById("appointmentDetails").innerHTML = "<p>Error: Invalid or missing appointment ID.</p>";
        return;
    }

    // 2. Fetch data from your corrected PHP script endpoint
    fetch(`../php/get_single_appointment.php?id=${appointmentId}`)
        .then(res => {
            if (!res.ok) throw new Error("HTTP connection error");
            return res.json();
        })
        .then(data => {
            if (!data || data.error) {
                document.getElementById("appointmentDetails").innerHTML = `<p class="error">${data ? data.error : "No records found."}</p>`;
                return;
            }

            
            document.getElementById("appointmentDetails").innerHTML = `
                <div class="appointment-card">
                    <p><b>Appointment ID:</b> ${data.appointment_id}</p>
                    <p><b>Client Name:</b> ${data.client_name}</p>
                    <p><b>Assigned Lawyer:</b> ${data.lawyer_name}</p>
                    <p><b>Scheduled Date:</b> ${data.appointment_date}</p>
                    <p><b>Current Status:</b> <span class="badge ${data.status.toLowerCase()}">${data.status}</span></p>
                </div>
            `;
        })
        .catch(err => {
            console.error("View page exception encountered:", err);
            document.getElementById("appointmentDetails").innerHTML = "<p>Error loading appointment details.</p>";
        });
});