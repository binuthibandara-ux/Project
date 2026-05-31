const logoutBtn = document.getElementById("logoutBtn");
const modal = document.getElementById("logoutModal");
const confirmBtn = document.getElementById("confirmLogout");
const cancelBtn = document.getElementById("cancelLogout");
const toast = document.getElementById("toast");


logoutBtn.addEventListener("click", function(e) {
    e.preventDefault();
    modal.style.display = "flex";
});


cancelBtn.addEventListener("click", function() {
    modal.style.display = "none";
});


confirmBtn.addEventListener("click", function() {
    window.location.href = "../php/logout.php?logout=1";
});


document.addEventListener("DOMContentLoaded", function () {

    const params = new URLSearchParams(window.location.search);

    if (params.get("logout") === "success") {
        toast.classList.add("show");

        setTimeout(() => {
            toast.classList.remove("show");
        }, 3000);

        
        window.history.replaceState({}, document.title, window.location.pathname);
    }

});