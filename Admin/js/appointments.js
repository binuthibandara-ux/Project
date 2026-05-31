document.addEventListener("DOMContentLoaded", function () {

    loadAppointments();

    const filter = document.getElementById("statusFilter");
    if (filter) {
        filter.addEventListener("change", loadAppointments);
    }

});

function loadAppointments() {

    const statusElement = document.getElementById("statusFilter");
    const status = statusElement ? statusElement.value : "";

    fetch(`/Justice-Hub/Admin/php/get_appointments.php?status=${encodeURIComponent(status)}`)
    .then(res => res.json())
    .then(data => {

        const table = document.getElementById("appointmentTable");
        if (!table) return;

        table.innerHTML = "";

        if (!data || data.length === 0) {
            table.innerHTML = "<tr><td colspan='6'>No appointments found</td></tr>";
            return;
        }

        data.forEach(app => {
            table.innerHTML += `
                <tr>
                    <td>${app.appointment_id}</td>
                    <td>${app.client_name}</td>
                    <td>${app.lawyer_name}</td>
                    <td>${formatDate(app.appointment_date)}</td>
                    <td>${app.status}</td>
                    <td><button>View</button></td>
                </tr>
            `;
        });

    })
    .catch(err => console.error("Error:", err));
}

function formatDate(dateStr) {
    return new Date(dateStr).toLocaleString();
}