document.addEventListener("DOMContentLoaded", function () {

    loadAppointments();

    document.getElementById("searchBtn").addEventListener("click", loadAppointments);
    document.getElementById("searchInput").addEventListener("keyup", loadAppointments);
    document.getElementById("statusFilter").addEventListener("change", loadAppointments);

   
    const themeBtn = document.getElementById("themeToggle");

    // Initialize application storage theme layer state
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }

    if (themeBtn) {
        themeBtn.addEventListener("click", () => {
            const isDark = document.body.classList.toggle("dark-mode");
            localStorage.setItem("theme", isDark ? "dark" : "light");
        });
    }
});

function loadAppointments() {
    const table = document.getElementById("appointmentTable");
    const search = document.getElementById("searchInput")?.value.trim() || "";
    const status = document.getElementById("statusFilter")?.value || "";

    table.innerHTML = `<tr><td colspan="6">Loading...</td></tr>`;

    fetch(`../php/get_appointments.php?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}&t=${Date.now()}`)
        .then(res => res.json())
        .then(data => {
            table.innerHTML = "";

            if (!Array.isArray(data) || data.length === 0) {
                table.innerHTML = `<tr><td colspan="6">No appointments found</td></tr>`;
                return;
            }

            data.forEach(a => {
                table.innerHTML += `
                    <tr>
                        <td>${a.appointment_id}</td>
                        <td>${a.client_name}</td>
                        <td>${a.lawyer_name}</td>
                        <td>${a.appointment_date}</td>
                        <td><span class="badge ${a.status.toLowerCase()}">${a.status}</span></td>
                        <td>
                            <a href="view_appointment.html?id=${a.appointment_id}" class="action-btn view" style="text-decoration: none; display: inline-block; text-align: center;">
                                View
                            </a>
                            <a href="update_appointment.html?id=${a.appointment_id}" class="action-btn success" style="text-decoration: none; display: inline-block; text-align: center;">
                                Update
                            </a>
                        </td>
                    </tr>
                `;
            });
        })
        .catch(err => {
            console.error(err);
            table.innerHTML = `<tr><td colspan="6">Error loading data</td></tr>`;
        });
}