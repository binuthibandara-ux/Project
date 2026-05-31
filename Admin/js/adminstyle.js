document.addEventListener("DOMContentLoaded", function () {

   
    loadDashboardStats();

   
    const toggleBtn = document.getElementById("themeToggle");

    if (toggleBtn) {
        toggleBtn.addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");
        });
    }

    
    const notifyBtn = document.getElementById("notifyBtn");
    const dropdown = document.getElementById("notificationDropdown");

    if (notifyBtn && dropdown) {

        notifyBtn.addEventListener("click", (e) => {
    e.stopPropagation();

    const isOpen = dropdown.classList.contains("show");

    if (isOpen) {
        dropdown.classList.remove("show");
    } else {
        dropdown.classList.add("show");
    }
});

        window.addEventListener("click", function (e) {
            if (!notifyBtn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = "show";
            }
        });
    }

   
    const logoutBtn = document.querySelector(".logout-btn");

    if (logoutBtn) {
        logoutBtn.addEventListener("click", function (e) {
            const confirmLogout = confirm("Are you sure you want to logout?");
            if (!confirmLogout) {
                e.preventDefault();
            }
        });
    }

    
    const params = new URLSearchParams(window.location.search);

    if (params.get("success") === "1") {
        alert("Email sent successfully!");
        window.history.replaceState({}, document.title, window.location.pathname);
    }

});



function loadDashboardStats() {

    fetch("../php/get_users.php?count=1")
        .then(res => res.json())
        .then(data => {
            const el = document.getElementById("totalClients");
            if (el) el.innerText = data.total;
        });

    fetch("../php/get_lawyers.php?count=1")
        .then(res => res.json())
        .then(data => {
            const el = document.getElementById("totalLawyers");
            if (el) el.innerText = data.total;
        });

    fetch("../php/get_appointments.php?count=1")
        .then(res => res.json())
        .then(data => {
            const el = document.getElementById("totalAppointments");
            if (el) el.innerText = data.total;
        });

    fetch("../php/get_cases.php?count=1")
        .then(res => res.json())
        .then(data => {
            const el = document.getElementById("totalCases");
            if (el) el.innerText = data.total;
        });

}