// js/appointments.js
document.addEventListener("DOMContentLoaded", function() {
    // Persistent script states memory block indicators
    let activeFilterStatus = "all";
    let appointmentsCacheArray = [];

    // Attach control listeners hooks initialization tracking sequence
    initializeTabFilters();
    fetchAppointmentsMasterFeed();

    function initializeTabFilters() {
        const filterButtons = document.querySelectorAll(".filter-badge-btn");
        filterButtons.forEach(btn => {
            btn.addEventListener("click", function() {
                filterButtons.forEach(b => b.classList.remove("active"));
                this.classList.add("active");
                
                activeFilterStatus = this.getAttribute("data-status");
                
                // Update table header contextual text inside layout
                const titleLabel = document.getElementById("current-table-title");
                if(titleLabel) titleLabel.textContent = this.textContent.split(" (")[0] + " Appointments";

                renderFilteredCollection();
            });
        });

        // Search Field execution handler callback routine
        const searchInput = document.getElementById("appointment-search-field");
        if(searchInput) {
            searchInput.addEventListener("input", function() {
                renderFilteredCollection(this.value.trim().toLowerCase());
            });
        }
    }

    function fetchAppointmentsMasterFeed() {
        const rowsContainer = document.getElementById("appointments-rows-feed");
        
        fetch("../php/get_appointments.php")
            .then(res => {
                if(!res.ok) throw new Error("Network context frame connection dropped.");
                return res.json();
            })
            .then(data => {
                if(data.error) {
                    if(rowsContainer) rowsContainer.innerHTML = `<div class="empty-data-alert">Failed syncing tracking logs: ${data.message}</div>`;
                    return;
                }

                appointmentsCacheArray = data.appointments || [];
                
                // Refresh summary dynamic badge counters indexes metrics fields
                updateBadgeMetricsCounters(data.counts);
                
                // Trigger view parser array mapping pipeline execution rules
                renderFilteredCollection();
            })
            .catch(err => {
                console.error("AJAX Engine crash reading appointment tables rows logs:", err);
                if(rowsContainer) rowsContainer.innerHTML = `<div class="empty-data-alert">Server connection error tracking real-time record logs stream.</div>`;
            });
    }

    function updateBadgeMetricsCounters(countsObj) {
        if(!countsObj) return;
        if(document.getElementById("count-all")) document.getElementById("count-all").textContent = countsObj.all ?? 0;
        if(document.getElementById("count-pending")) document.getElementById("count-pending").textContent = countsObj.pending ?? 0;
        if(document.getElementById("count-approved")) document.getElementById("count-approved").textContent = countsObj.approved ?? 0;
        if(document.getElementById("count-cancelled")) document.getElementById("count-cancelled").textContent = countsObj.cancelled ?? 0;
        if(document.getElementById("count-completed")) document.getElementById("count-completed").textContent = countsObj.completed ?? 0;
    }

    function renderFilteredCollection(searchQueryString = "") {
        const rowsContainer = document.getElementById("appointments-rows-feed");
        if(!rowsContainer) return;

        rowsContainer.innerHTML = "";

        // Filter collection by status badge criteria constraints first matching image panel states
        let subsetCollection = appointmentsCacheArray;
        if(activeFilterStatus !== "all") {
            subsetCollection = appointmentsCacheArray.filter(item => item.status.toLowerCase() === activeFilterStatus);
        }

        // Apply textual sub-match parameter constraints sequentially across multiple indexes strings inputs
        if(searchQueryString) {
            subsetCollection = subsetCollection.filter(item => 
                item.client_name.toLowerCase().includes(searchQueryString) ||
                item.service_type.toLowerCase().includes(searchQueryString) ||
                item.id.toString().includes(searchQueryString) ||
                (item.court_name && item.court_name.toLowerCase().includes(searchQueryString))
            );
        }

        if(subsetCollection.length === 0) {
            rowsContainer.innerHTML = `<div class="empty-data-alert">No appointments found matching current filtering status rules.</div>`;
            return;
        }

        // Mapping layout rows blocks dynamically directly inside target element container
        subsetCollection.forEach(item => {
            const rowViewNode = document.createElement("div");
            rowViewNode.className = "appointment-row-item";
            rowViewNode.setAttribute("data-appointment-id", item.id);

            rowViewNode.innerHTML = `
                <div class="col-id">#${item.id}</div>
                <div class="col-client client-info-card-block">
                    <h4>${item.client_name}</h4>
                    <div class="client-meta-line"><i class="fa-regular fa-envelope"></i> ${item.client_email}</div>
                    <div class="client-meta-line"><i class="fa-regular fa-id-badge"></i> Client ID: ${item.client_id}</div>
                    <div class="client-meta-line"><i class="fa-regular fa-user"></i> Lawyer: ${item.lawyer_name}</div>
                    <div class="client-meta-line"><i class="fa-solid fa-briefcase"></i> Service: ${item.service_type}</div>
                    <div class="client-meta-line"><i class="fa-solid fa-gavel"></i> Court: ${item.court_name || 'Not Specified'}</div>
                    <div class="client-meta-line phone-line"><i class="fa-solid fa-phone"></i> ${item.client_phone || 'N/A'}</div>
                </div>
                <div class="col-date date-display-block">
                    <div class="main-date">${formatCalendarDateString(item.appointment_date)}</div>
                    <div class="sub-time"><i class="fa-regular fa-clock"></i> ${formatTimeStringField(item.appointment_date)}</div>
                </div>
                <div class="col-status">
                    <span class="status-pill-badge ${item.status.toLowerCase()}">${item.status}</span>
                </div>
                <div class="col-requested">${formatCalendarDateString(item.created_at)}</div>
               <div class="col-actions actions-trigger-strip">

    <button class="action-icon-btn btn-view"
        title="View details"
        onclick="executeRowAction(${item.id}, 'view')">
        <i class="fa-regular fa-eye"></i>
    </button>

    ${item.status.toLowerCase() === 'pending' ? `
        <button class="action-icon-btn btn-approve"
            title="Approve appointment"
            onclick="executeRowAction(${item.id}, 'approve')">
            <i class="fa-solid fa-check"></i>
        </button>

        <button class="action-icon-btn btn-delete"
            title="Cancel appointment"
            onclick="executeRowAction(${item.id}, 'cancel')">
            <i class="fa-regular fa-trash-can"></i>
        </button>
    ` : ''}

    ${item.status.toLowerCase() === 'approved' ? `
        <button class="action-icon-btn btn-complete"
            title="Complete appointment"
            onclick="executeRowAction(${item.id}, 'complete')">
            <i class="fa-solid fa-circle-check"></i>
        </button>
    ` : ''}

</div>
            `;
            rowsContainer.appendChild(rowViewNode);
        });
    }

    // Helper formatting engine modules parsing raw timestamp parameters cleanly inside view layer
    function formatCalendarDateString(rawDate) {
        if(!rawDate) return 'N/A';
        const d = new Date(rawDate);
        if(isNaN(d.getTime())) return rawDate;
        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function formatTimeStringField(rawDate) {
        if(!rawDate) return '00:00 AM';
        const d = new Date(rawDate);
        if(isNaN(d.getTime())) return rawDate;
        return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    // Dynamic row records actionable controller logic pipeline
    window.executeRowAction = function(appointmentId, executionType) {
        if(executionType === 'view') {
            alert("Viewing full details layout for appointment reference frame index log context #" + appointmentId);
            return;
        }

        if(!confirm(`Are you sure you want to trigger "${executionType}" command operation layout sequence for appointment index log record #${appointmentId}?`)) return;

        fetch("../php/action_appointment.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: appointmentId, action: executionType })
        })
        .then(res => res.json())
        .then(resData => {
            if(resData.success) {
                // Refresh master logs data instantly without dropping interface focus transitions state
                fetchAppointmentsMasterFeed();
            } else {
                alert("Execution Action Failure: " + resData.message);
            }
        })
        .catch(err => console.error("AJAX Command pipeline transmission error drop logs track:", err));
    };
});