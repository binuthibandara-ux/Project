document.addEventListener("DOMContentLoaded", function () {

    // Initial Core Data Fetch
    loadLawyers();

    // Parse Response URL Flags for Feedback Alerts
    const params = new URLSearchParams(window.location.search);

    if (params.get("success") === "1") {
        alert("Lawyer added successfully!");
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    if (params.get("updated") === "1") {
        alert("Lawyer updated successfully!");
        window.history.replaceState({}, document.title, window.location.pathname);
        loadLawyers(); 
    }
    
    const searchBtn = document.getElementById("searchBtn");
    const searchInput = document.getElementById("searchInput");
    const statusFilter = document.getElementById("statusFilter");

    if (searchBtn) {
        searchBtn.addEventListener("click", (e) => {
            e.preventDefault();
            loadLawyers();
        });
    }

    if (searchInput) {
       
        searchInput.addEventListener("input", loadLawyers); 
    }

    if (statusFilter) {
        statusFilter.addEventListener("change", loadLawyers);
    }


    const themeBtn = document.getElementById("themeToggle");

   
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

function loadLawyers() {
    const searchInput = document.getElementById("searchInput");
    const statusInput = document.getElementById("statusFilter");
    const table = document.getElementById("lawyerTable");

    if (!table) {
        console.error("Error: Element with ID 'lawyerTable' not found in DOM.");
        return;
    }

    const search = searchInput ? searchInput.value : "";
    const status = statusInput ? statusInput.value : "";
    const url = `../php/get_lawyers.php?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}&t=${Date.now()}`;

    fetch(url)
        .then(res => {
            if (!res.ok) throw new Error(`Network response error: ${res.status}`);
            return res.json();
        })
        .then(data => {
           
            table.innerHTML = "";

            if (!data || data.length === 0) {
                table.innerHTML = `
                    <tr>
                        <td colspan="8" style="text-align: center;">No lawyers found</td>
                    </tr>
                `;
                return;
            }

        
            let rowsHtml = "";

            data.forEach(lawyer => {
                const statusClass = (lawyer.status || 'Pending') === 'Approved' ? 'success' : 'warning';
                
                rowsHtml += `
                    <tr>
                        <td>${lawyer.lawyer_id}</td>
                        <td>${lawyer.full_name}</td>
                        <td>${lawyer.phone_no}</td>
                        <td>${lawyer.qualification}</td>
                        <td>${lawyer.experience_years} yrs</td>
                        <td>Rs. ${lawyer.consultation_fee}</td>
                        <td>
                            <span class="badge ${statusClass}">
                                ${lawyer.status || 'Pending'}
                            </span>
                        </td>
                        <td>
                            <button class="action-btn" onclick="editLawyer(${lawyer.lawyer_id})">Edit</button>
                            <button class="action-btn danger" onclick="deleteLawyer(${lawyer.lawyer_id})">Delete</button>
                        </td>
                    </tr>
                `;
            });

           
            table.innerHTML = rowsHtml;
        })
        .catch(err => {
            console.error("Error loading lawyers:", err);
            table.innerHTML = `<tr><td colspan="8" style="text-align: center; color: red;">Failed to load data. Check console.</td></tr>`;
        });
}


function editLawyer(id) {
    window.location.href = `edit_lawyer.html?id=${id}`;
}


function deleteLawyer(id) {
    if (!confirm("Are you sure you want to delete this lawyer?")) return;

    fetch(`../php/delete_lawyer.php?id=${id}`)
        .then(res => res.text())
        .then(() => {
            alert("Deleted successfully");
            loadLawyers();
        })
        .catch(err => console.error("Delete error:", err));
}
