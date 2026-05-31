// js/availability.js
document.addEventListener("DOMContentLoaded", function () {
    let currentDate = new Date();
    let availabilityData = {};
    let currentLawyerId = 0; // Will be handled by session on backend

    // Initialize calendar on page load
    fetchAvailabilityData();

    // Month navigation
    document.getElementById("prev-month").addEventListener("click", () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    });

    document.getElementById("next-month").addEventListener("click", () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    });

    // Fetch availability data from server
    function fetchAvailabilityData() {
        fetch("../php/get_availability.php")
            .then(res => {
                if (!res.ok) throw new Error("HTTP error, status = " + res.status);
                return res.json();
            })
            .then(data => {
                availabilityData = {}; // Clear old data
                if (data.success && data.availability) {
                    data.availability.forEach(item => {
                        availabilityData[item.available_date] = item;
                    });
                }
                renderCalendar();
                renderWeeklySchedule();
            })
            .catch(err => {
                console.error("Error fetching availability:", err);
                renderCalendar();
                renderWeeklySchedule();
            });
    }

    // Helper to format date as YYYY-MM-DD (timezone safe)
    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Render calendar for current month
    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        // Update month display
        const monthNames = ["January", "February", "March", "April", "May", "June",
            "July", "August", "September", "October", "November", "December"];
        document.getElementById("month-year").textContent = `${monthNames[month]} ${year}`;

        // Get first day of month and number of days
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        const grid = document.getElementById("calendar-grid");
        grid.innerHTML = "";

        // Add previous month's days (grayed out)
        for (let i = firstDay - 1; i >= 0; i--) {
            const day = daysInPrevMonth - i;
            const dayDiv = createDayElement(day, false, null);
            grid.appendChild(dayDiv);
        }

        // Add current month's days
        const today = new Date();
        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const dateStr = formatDate(date);
            const isToday = day === today.getDate() && month === today.getMonth() && year === today.getFullYear();
            const dayDiv = createDayElement(day, true, dateStr, isToday);
            grid.appendChild(dayDiv);
        }

        // Add next month's days (grayed out)
        const totalCells = grid.children.length;
        const remainingCells = 42 - totalCells; // 6 rows × 7 days
        for (let day = 1; day <= remainingCells; day++) {
            const dayDiv = createDayElement(day, false, null);
            grid.appendChild(dayDiv);
        }
    }

    // Create individual day element
    function createDayElement(day, isCurrentMonth, dateStr, isToday = false) {
        const dayDiv = document.createElement("div");
        dayDiv.className = "calendar-day";

        if (!isCurrentMonth) {
            dayDiv.classList.add("other-month");
        } else if (isToday) {
            dayDiv.classList.add("today");
        }

        const dayNumDiv = document.createElement("div");
        dayNumDiv.className = "day-number";
        dayNumDiv.textContent = day;

        const dayContentDiv = document.createElement("div");
        dayContentDiv.className = "day-content";

        if (isCurrentMonth && dateStr) {
            const availability = availabilityData[dateStr];

            // Add status indicators based on availability data
            if (availability) {
                // Use == for loose comparison in case of string/number mismatch
                if (availability.is_available == 1) {
                    dayDiv.classList.add("available");

                    const timeDiv = document.createElement("div");
                    timeDiv.className = "day-time";
                    timeDiv.innerHTML = `
                        <small>${availability.start_time.substr(0, 5)}</small>
                        <i class="fa-solid fa-check"></i>
                    `;
                    dayContentDiv.appendChild(timeDiv);
                } else {
                    // If is_available is 0, mark as unavailable (red)
                    dayDiv.classList.add("unavailable");

                    const timeDiv = document.createElement("div");
                    timeDiv.className = "day-time";
                    timeDiv.innerHTML = `
                        <small>${availability.start_time.substr(0, 5)}</small>
                        <i class="fa-solid fa-xmark"></i>
                    `;
                    dayContentDiv.appendChild(timeDiv);
                }
            } else {
                // No availability data = not set (gray)
                dayDiv.classList.add("not-set");
            }

            dayDiv.addEventListener("click", () => openAvailabilityModal(dateStr));
            dayDiv.style.cursor = "pointer";
        }

        dayDiv.appendChild(dayNumDiv);
        dayDiv.appendChild(dayContentDiv);
        return dayDiv;
    }

    // Render weekly schedule
    function renderWeeklySchedule() {
        const scheduleContainer = document.getElementById("weekly-schedule");
        if (!scheduleContainer) return;
        scheduleContainer.innerHTML = "";

        // Calculate start of week (Sunday) based on currentDate or today
        let startOfWeek = new Date(currentDate);
        const today = new Date();

        // If viewing current month, anchor to today. Otherwise, anchor to 1st of viewed month.
        if (currentDate.getMonth() === today.getMonth() && currentDate.getFullYear() === today.getFullYear()) {
            startOfWeek = new Date(today);
        } else {
            startOfWeek.setDate(1);
        }

        const dayOfWeek = startOfWeek.getDay();
        startOfWeek.setDate(startOfWeek.getDate() - dayOfWeek);
        const sunday = new Date(startOfWeek);

        // Update weekly title
        const endDate = new Date(sunday);
        endDate.setDate(endDate.getDate() + 6);
        const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        document.getElementById("weekly-title").textContent =
            `Weekly Schedule (${monthNames[sunday.getMonth()]} ${sunday.getDate()} - ${monthNames[endDate.getMonth()]} ${endDate.getDate()}, ${endDate.getFullYear()})`;

        // Create schedule cards for each day
        const weekDays = [];
        for (let i = 0; i < 7; i++) {
            const date = new Date(sunday);
            date.setDate(date.getDate() + i);
            weekDays.push(date);
        }

        const scheduleGrid = document.createElement("div");
        scheduleGrid.className = "schedule-grid";

        let availableCount = 0, unavailableCount = 0, notSetCount = 0;

        weekDays.forEach((date, index) => {
            const dateStr = formatDate(date);
            const dayNames = ["SUN", "MON", "TUE", "WED", "THU", "FRI", "SAT"];
            const availability = availabilityData[dateStr];

            const dayCard = document.createElement("div");
            dayCard.className = "schedule-day-card";

            let statusClass = "not-set";
            let timeDisplay = "Not Set";
            let statusLabel = "NOT SET";

            if (availability) {
                if (availability.is_available == 1) {
                    statusClass = "available";
                    timeDisplay = `${availability.start_time.substr(0, 5)} - ${availability.end_time.substr(0, 5)}`;
                    statusLabel = "AVAILABLE";
                    availableCount++;
                } else {
                    statusClass = "unavailable";
                    timeDisplay = `${availability.start_time.substr(0, 5)} - ${availability.end_time.substr(0, 5)}`;
                    statusLabel = "UNAVAILABLE";
                    unavailableCount++;
                }
            } else {
                notSetCount++;
            }

            dayCard.innerHTML = `
                <div class="schedule-day-header ${statusClass}">
                    <div class="schedule-day-label">${dayNames[index]}</div>
                    <div class="schedule-day-num">${date.getDate()}</div>
                </div>
                <div class="schedule-day-body">
                    <div class="time-display">${timeDisplay}</div>
                    <div class="status-label ${statusClass}">${statusLabel}</div>
                </div>
                <div class="schedule-day-footer">
                    <button class="edit-btn" onclick="editAvailability('${dateStr}')">
                        <i class="fa-solid fa-edit"></i> Edit
                    </button>
                </div>
            `;

            scheduleGrid.appendChild(dayCard);
        });

        scheduleContainer.appendChild(scheduleGrid);

        // Update statistics
        const total = 7;
        document.getElementById("available-hours").textContent = `${availableCount}/${total}`;
        document.getElementById("unavailable-hours").textContent = `${unavailableCount}/${total}`;
        document.getElementById("not-set-hours").textContent = `${notSetCount}/${total}`;
    }

    // Open modal for editing availability
    window.editAvailability = function (dateStr) {
        const availability = availabilityData[dateStr];
        const startTime = availability ? availability.start_time.substring(0, 5) : "09:00";
        const endTime = availability ? availability.end_time.substring(0, 5) : "17:00";
        const isAvailable = availability ? availability.is_available : 1;

        const modal = createEditModal(dateStr, startTime, endTime, isAvailable);
        document.body.appendChild(modal);
    };

    // Open availability modal
    function openAvailabilityModal(dateStr) {
        window.editAvailability(dateStr);
    }

    // Create edit modal
    function createEditModal(dateStr, startTime, endTime, isAvailable) {
        const modal = document.createElement("div");
        modal.className = "availability-modal-overlay";
        modal.innerHTML = `
            <div class="availability-modal">
                <div class="modal-header">
                    <h3>Edit Availability - ${dateStr}</h3>
                    <button class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Availability Status</label>
                        <select id="availability-status" class="form-input">
                            <option value="1" ${isAvailable === 1 ? 'selected' : ''}>Available</option>
                            <option value="0" ${isAvailable === 0 ? 'selected' : ''}>Unavailable</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Start Time</label>
                        <input type="time" id="start-time" class="form-input" value="${startTime}">
                    </div>
                    <div class="form-group">
                        <label>End Time</label>
                        <input type="time" id="end-time" class="form-input" value="${endTime}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn-cancel">Cancel</button>
                    <button class="btn-save">Save Changes</button>
                </div>
            </div>
        `;

        const closeBtn = modal.querySelector(".modal-close");
        const cancelBtn = modal.querySelector(".btn-cancel");
        const saveBtn = modal.querySelector(".btn-save");

        closeBtn.addEventListener("click", () => modal.remove());
        cancelBtn.addEventListener("click", () => modal.remove());

        saveBtn.addEventListener("click", () => {
            const startTimeVal = document.getElementById("start-time").value;
            const endTimeVal = document.getElementById("end-time").value;
            const statusVal = document.getElementById("availability-status").value;

            if (!startTimeVal || !endTimeVal) {
                alert("Please fill in all fields");
                return;
            }

            if (startTimeVal >= endTimeVal) {
                alert("End time must be after start time");
                return;
            }

            saveAvailabilityData(dateStr, startTimeVal, endTimeVal, statusVal);
            modal.remove();
        });

        return modal;
    }

    // Save availability to server
    // Corrected function in availability.js
    function saveAvailabilityData(dateStr, startTime, endTime, isAvailable) {
        const payload = {
            lawyer_id: currentLawyerId,
            date: dateStr,
            start_time: startTime,
            end_time: endTime,
            is_available: parseInt(isAvailable)
        };

        // POINT THIS TO THE CORRECT HANDLER
        fetch("../php/availability_handler.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // ... (rest of your code remains the same)
                    alert("Availability updated successfully!");
                    renderCalendar();
                    renderWeeklySchedule();
                } else {
                    alert("Server Error: " + (data.message || "Unknown error"));
                }
            })
            .catch(err => {
                console.error("Critical Error:", err);
                alert("Could not connect to the server.");
            });
    }
});
