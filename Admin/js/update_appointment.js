document.addEventListener("DOMContentLoaded", function () {
    const urlParams = new URLSearchParams(window.location.search);
    const appointmentId = urlParams.get('id');

    if (!appointmentId) {
        alert("No appointment ID specified.");
        window.location.href = "Appointment.html";
        return;
    }

    // Set hidden ID value instantly
    const idInput = document.getElementById("appointment_id");
    if (idInput) idInput.value = appointmentId;

    // Fetch existing details safely
    fetch(`../php/get_appointment_details.php?id=${appointmentId}&t=${Date.now()}`)
        .then(res => {
            if (!res.ok) throw new Error("Server connection failed");
            return res.json();
        })
        .then(data => {
            if (data && !data.error) {
                // Map values safely
                if (document.getElementById("client_name")) document.getElementById("client_name").value = data.client_name || "";
                if (document.getElementById("lawyer_name")) document.getElementById("lawyer_name").value = data.lawyer_name || "";
                
                // Format date string for datetime-local
                if (data.appointment_date && document.getElementById("appointment_date")) {
                    let safeDate = data.appointment_date.replace(" ", "T");
                    if (safeDate.length > 16) safeDate = safeDate.substring(0, 16);
                    document.getElementById("appointment_date").value = safeDate;
                }
                
                if (document.getElementById("status")) document.getElementById("status").value = data.status || "Pending";
            }
            unlockFormFields();
        })
        .catch(err => {
            console.warn("Database pre-fill failed, bypassing to unlock fields manually:", err);
            unlockFormFields();
        });

    // Helper function to absolutely ensure nothing is restricting the UI
    function unlockFormFields() {
        const fields = ['client_name', 'lawyer_name', 'appointment_date', 'status'];
        fields.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.removeAttribute('readonly');
                el.removeAttribute('disabled');
                el.style.opacity = "1";
                el.style.cursor = "text";
            }
        });
        
        const selectEl = document.getElementById('status');
        if (selectEl) selectEl.style.cursor = "pointer";
    }

    // Handle Form Submit
    const form = document.getElementById("updateForm");
    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('../php/update_appointment.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    alert("Appointment successfully updated.");
                    window.location.href = "Appointment.html";
                } else {
                    alert("Error: " + (result.error || "Failed to update record"));
                }
            })
            .catch(err => {
                console.error("Mutation error:", err);
                alert("Network connection error saving changes.");
            });
        });
    }
});