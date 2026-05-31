document.addEventListener("DOMContentLoaded", function () {
      const body = document.body;
    const themeToggleBtn = document.getElementById("themeToggle");

    if (localStorage.getItem("theme") === "dark") {
        body.classList.add("dark-mode");
    } else {
        body.classList.remove("dark-mode");
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener("click", () => {
            body.classList.toggle("dark-mode");
            if (body.classList.contains("dark-mode")) {
                localStorage.setItem("theme", "dark");
            } else {
                localStorage.setItem("theme", "light");
            }
        });
    }
   
    loadCases();

    
    const searchBtn = document.getElementById("searchBtn");
    const searchInput = document.getElementById("searchInput");
    const statusFilter = document.getElementById("statusFilter");

    if (searchBtn) searchBtn.addEventListener("click", loadCases);
    if (statusFilter) statusFilter.addEventListener("change", loadCases);
    if (searchInput) {
        searchInput.addEventListener("keyup", function (e) {
            if (e.key === "Enter") loadCases();
        });
    }
});

function loadCases() {
    const table = document.getElementById("caseTable");
    if (!table) return;

    const queryInput = document.getElementById("searchInput");
    const filterSelect = document.getElementById("statusFilter");

    const search = queryInput ? queryInput.value.trim() : "";
    const status = filterSelect ? filterSelect.value : "";

   
    const url = `../php/get_cases.php?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}&t=${Date.now()}`;

    fetch(url)
        .then(res => {
            if (!res.ok) throw new Error("Network execution response failure");
            return res.json();
        })
        .then(data => {
            console.log("RESPONSE:", data);
            table.innerHTML = "";

            //  ERROR HANDLING
            if (data.error) {
                console.error("Backend error:", data.error);
                table.innerHTML = `<tr><td colspan="6">Server error loading cases</td></tr>`;
                return;
            }

            //  EMPTY STATE
            if (!Array.isArray(data) || data.length === 0) {
                table.innerHTML = "<tr><td colspan='6'>No active cases found</td></tr>";
                return;
            }

            //  RENDER DATA
            data.forEach(c => {
                let statusClass = "status-open";
                const cleanStatus = (c.status || "").toLowerCase().trim();
                
                if (cleanStatus === "in progress" || cleanStatus === "approved") {
                    statusClass = "status-progress";
                } else if (cleanStatus === "closed" || cleanStatus === "completed") {
                    statusClass = "status-closed";
                }

                table.innerHTML += `
                    <tr>
                        <td>#CASE-${c.case_id}</td>
                        <td>${c.client_name}</td>
                        <td>${c.lawyer_name}</td>
                        <td>${c.case_type ?? "General Practice"}</td>
                        <td><span class="badge-status ${statusClass}">${c.status}</span></td>
                        <td>
                            <button class="action-btn view" onclick="location.href='view_case.html?id=${c.case_id}'">View</button>
                            <button class="action-btn edit" onclick="location.href='update_case.html?id=${c.case_id}'">Update</button>
                        </td>
                    </tr>
                `;
            });
        })
        .catch(err => {
            console.error("Fetch failed:", err);
            table.innerHTML = "<tr><td colspan='6'>Network transmission error</td></tr>";
        });
}