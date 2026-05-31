// js/cases.js
document.addEventListener("DOMContentLoaded", function() {
    let activeFilter = "all";
    let casesCache = [];

    initializeFilters();
    fetchCases();

    function initializeFilters() {
        const buttons = document.querySelectorAll(".filter-badge-btn");
        buttons.forEach(btn => {
            btn.addEventListener("click", function() {
                buttons.forEach(b => b.classList.remove("active"));
                this.classList.add("active");
                activeFilter = this.getAttribute("data-status");
                renderCases();
            });
        });
    }

    function fetchCases() {
        fetch("../php/get_cases.php")
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    document.getElementById("cases-rows-feed").innerHTML = `<div class="placeholder-loading-state">${data.message}</div>`;
                    return;
                }
                casesCache = data.cases;
                updateCounters(data.counts);
                renderCases();
            })
            .catch(err => {
                console.error("Error fetching cases:", err);
                document.getElementById("cases-rows-feed").innerHTML = `<div class="placeholder-loading-state">Server error loading cases.</div>`;
            });
    }

    function updateCounters(counts) {
        document.getElementById("count-all").textContent = counts.all;
        document.getElementById("count-filed").textContent = counts.filed;
        document.getElementById("count-progress").textContent = counts.progress;
        document.getElementById("count-hearing").textContent = counts.hearing;
        document.getElementById("count-evidence").textContent = counts.evidence;
        document.getElementById("count-closed").textContent = counts.closed;
    }

    function calculateProgress(status) {
        const s = status.toLowerCase();
        if (s === 'case filed') return 20;
        if (s === 'in progress') return 40;
        if (s === 'hearing scheduled') return 60;
        if (s === 'evidence submission') return 80;
        if (s === 'case closed') return 100;
        return 0;
    }

    function renderCases() {
        const feed = document.getElementById("cases-rows-feed");
        feed.innerHTML = "";

        let filtered = casesCache;
        if (activeFilter !== "all") {
            filtered = casesCache.filter(c => c.status.toLowerCase() === activeFilter);
        }

        if (filtered.length === 0) {
            feed.innerHTML = `<div class="placeholder-loading-state">No cases found for this category.</div>`;
            return;
        }

        filtered.forEach(c => {
            const progress = calculateProgress(c.status);
            const row = document.createElement("div");
            row.className = "case-row-item";

            row.innerHTML = `
                <div class="col-case">
                    <h4>${c.case_title}</h4>
                    <span class="case-id">#CASE-${c.id}</span>
                </div>
                <div class="col-client">
                    <h4>${c.client_name}</h4>
                    <span class="client-email">${c.client_email}</span>
                </div>
                <div class="col-progress">
                    <div class="progress-container">
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill" style="width: ${progress}%"></div>
                        </div>
                        <span class="progress-text">${progress}% complete</span>
                    </div>
                </div>
                <div class="col-hearing">
                    ${c.next_hearing ? formatShortDate(c.next_hearing) : 'Not scheduled'}
                </div>
                <div class="col-status">
                    <span class="status-badge">${c.status.toUpperCase()}</span>
                </div>
                <div class="col-update">
                    <select class="status-select" id="status-${c.id}">
                        <option value="Case Filed" ${c.status === 'Case Filed' ? 'selected' : ''}>Case Filed</option>
                        <option value="In Progress" ${c.status === 'In Progress' ? 'selected' : ''}>In Progress</option>
                        <option value="Hearing Scheduled" ${c.status === 'Hearing Scheduled' ? 'selected' : ''}>Hearing Scheduled</option>
                        <option value="Evidence Submission" ${c.status === 'Evidence Submission' ? 'selected' : ''}>Evidence Submission</option>
                        <option value="Case Closed" ${c.status === 'Case Closed' ? 'selected' : ''}>Case Closed</option>
                    </select>
                    <input type="date" class="date-input" id="date-${c.id}" value="${c.next_hearing || ''}">
                    <button class="save-case-btn" onclick="updateCase(${c.id})">
                        <i class="fa-solid fa-save"></i>
                    </button>
                </div>
            `;
            feed.appendChild(row);
        });
    }

    function formatShortDate(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    window.updateCase = function(id) {
        const status = document.getElementById(`status-${id}`).value;
        const date = document.getElementById(`date-${id}`).value;

        fetch("../php/update_case.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id, status: status, hearing_date: date })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert("Case updated successfully!");
                fetchCases();
            } else {
                alert("Update failed: " + data.message);
            }
        })
        .catch(err => console.error("Update error:", err));
    };
});
