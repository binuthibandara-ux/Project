const searchInput = document.getElementById("searchInput");
const roleFilter = document.getElementById("roleFilter");
const table = document.getElementById("userTable");
const searchBtn = document.getElementById("searchBtn");
const themeBtn = document.getElementById("themeToggle");

document.addEventListener("DOMContentLoaded", function () {
    
    loadUsers();


    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }

    if (themeBtn) {
        themeBtn.addEventListener("click", () => {
            const isDark = document.body.classList.toggle("dark-mode");
            localStorage.setItem("theme", isDark ? "dark" : "light");
        });
    }


    if (searchInput) {
        searchInput.addEventListener("keyup", loadUsers);
        searchInput.addEventListener("keypress", (e) => {
            if (e.key === "Enter") loadUsers();
        });
    }

    if (roleFilter) {
        roleFilter.addEventListener("change", loadUsers);
    }

    if (searchBtn) {
        searchBtn.addEventListener("click", loadUsers);
    }
});

function loadUsers() {
    if (!table) return;
    
    const search = searchInput ? searchInput.value : "";
    const role = roleFilter ? roleFilter.value : "";

    fetch(`../php/get_users.php?search=${encodeURIComponent(search)}&role=${encodeURIComponent(role)}`)
        .then(res => res.text())
        .then(data => {
            table.innerHTML = data;
        })
        .catch(err => console.error("Error loading user matrices:", err));
}

function editUser(id) {
    window.location.href = `edit_user.html?id=${id}`;
}

function deleteUser(id) {
    if (!confirm("Are you sure you want to delete this user?")) return;

    fetch(`../php/delete_user.php?id=${id}`)
        .then(res => res.text())
        .then(response => {
            if (response.trim() === "success") {
                alert("User deleted successfully");
                loadUsers();
            } else {
                alert("Error deleting user");
            }
        })
        .catch(err => console.error("Delete call processing failure:", err));
}