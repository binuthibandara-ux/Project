// js/dashboard.js
document.addEventListener("DOMContentLoaded", function () {
    fetchDashboardData();
    initThemeEngine();
    initQuickActions();
});

function initQuickActions() {
    // 1. View All Appointments
    const viewAppsBtn = document.getElementById('view-all-appointments');
    if (viewAppsBtn) {
        viewAppsBtn.addEventListener('click', () => {
            window.location.href = 'appointments.html';
        });
    }

    // 2. View All Notifications (Trigger Bell)
    const viewNotifsBtn = document.getElementById('view-all-notifications');
    if (viewNotifsBtn) {
        viewNotifsBtn.addEventListener('click', () => {
            const bell = document.querySelector('.global-notification-trigger');
            if (bell) {
                bell.click();
            } else {
                // Fallback if header hasn't loaded yet
                console.warn("Notification trigger not found in DOM.");
            }
        });
    }
}

function fetchDashboardData() {
    fetch('../php/dashboard_data.php')
        .then(response => {
            if (!response.ok) throw new Error("HTTP connection failure status.");
            return response.text();
        })
        .then(rawText => {
            try {
                const data = JSON.parse(rawText);
                if (data.error && !data.lawyer_name) {
                    console.error("Database Response contains system blocks:", data.message);
                    return;
                }
                renderUI(data);
            } catch (jsonErr) {
                document.body.insertAdjacentHTML('beforeend',
                    `<div style="position:fixed; bottom:20px; right:20px; background:#ef4444; color:#fff; padding:15px; border-radius:8px; z-index:10000;">
                        <strong>Backend Crash Notice:</strong> Clear out echo/print strings inside your PHP dependencies.
                     </div>`
                );
                console.error("Raw response server body contained text error metrics:", rawText);
            }
        })
        .catch(err => console.error("API Link Failure:", err));
}

function renderUI(data) {
    // 1. Profile Identity mappings
    if (document.getElementById('lawyer-greeting')) {
        document.getElementById('lawyer-greeting').textContent = data.lawyer_name || 'Counsel';
    }
    if (document.getElementById('profile-name')) {
        document.getElementById('profile-name').textContent = data.lawyer_name || 'Counsel';
    }

    // 2. Counter updates
    if (document.getElementById('total-appointments')) {
        document.getElementById('total-appointments').textContent = data.total_appointments ?? 0;
    }
    if (document.getElementById('pending-requests')) {
        document.getElementById('pending-requests').textContent = data.pending_requests ?? 0;
    }
    if (document.getElementById('active-cases')) {
        document.getElementById('active-cases').textContent = data.active_cases ?? 0;
    }
    if (document.getElementById('badge-count')) {
        document.getElementById('badge-count').textContent = data.unread_notifications_count ?? 0;
    }
    if (document.getElementById('notification-count')) {
        document.getElementById('notification-count').textContent = data.unread_notifications_count ?? 0;
    }

    // 3. Render Recent Appointments Table Rows
    const tbody = document.getElementById('appointments-tbody');
    if (tbody) {
        tbody.innerHTML = '';

        if (!data.appointments || data.appointments.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="placeholder-text">No recent appointment requests found.</td></tr>`;
        } else {
            data.appointments.forEach(app => {
                const row = document.createElement('tr');

                // Flexible field evaluation: supports custom mapping labels or raw table columns
                const clientName = app.client_name || app.user_name || 'Unknown Client';
                const clientEmail = app.client_email || app.email || '';
                const lawyerName = app.lawyer_name || data.lawyer_name || 'Counsel';
                const service = app.service || 'Legal Consultation';
                const courtName = app.court_name || 'High Court';
                const appDate = app.appointment_date || app.date || '';
                const currentStatus = app.status || 'Pending';

                row.innerHTML = `
                    <td>
                        <div class="primary-table-text">${clientName}</div>
                        <div class="secondary-table-text">${clientEmail}</div>
                    </td>
                    <td>${lawyerName}</td>
                    <td>${service}</td>
                    <td>${courtName}</td>
                    <td>${formatTableDate(appDate)}</td>
                    <td><span class="status-pill ${currentStatus.toLowerCase()}">${currentStatus}</span></td>
                `;
                tbody.appendChild(row);
            });
        }
    }

    // 4. Render Notifications Stream matching target styling
    const feedContainer = document.getElementById('notifications-feed');
    if (feedContainer) {
        feedContainer.innerHTML = '';

        if (!data.notifications || data.notifications.length === 0) {
            feedContainer.innerHTML = `<p class="placeholder-text">No recent notifications listed.</p>`;
        } else {
            data.notifications.forEach(notif => {
                const card = document.createElement('div');
                card.className = `feed-card ${notif.is_read == 0 ? 'unread-state' : ''}`;

                card.innerHTML = `
                    <div class="feed-icon-box">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div class="feed-msg">
                        <h4>${notif.message || ''}</h4>
                        <span class="feed-time">${formatNotificationTime(notif.created_at)}</span>
                    </div>
                    ${notif.is_read == 0 ? '<span class="unseen-dot"></span>' : ''}
                `;
                feedContainer.appendChild(card);
            });
        }
    }
}

function formatTableDate(rawDate) {
    if (!rawDate) return 'N/A';
    const date = new Date(rawDate);
    if (isNaN(date.getTime())) return rawDate;
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function formatNotificationTime(rawDate) {
    if (!rawDate) return '';
    const date = new Date(rawDate);
    if (isNaN(date.getTime())) return rawDate;

    return date.toLocaleDateString('en-US', {
        month: 'short',
        day: '2-digit',
        year: 'numeric'
    }) + ' - ' + date.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
    });
}

// ================= THEME SWAP ENGINE =================
function initThemeEngine() {
    const themeCheckbox = document.getElementById('theme-toggle-input');
    if (!themeCheckbox) return;

    const currentTheme = localStorage.getItem('theme') || 'night';
    if (currentTheme === 'day') {
        document.body.classList.add('light-mode');
        themeCheckbox.checked = false;
    } else {
        document.body.classList.remove('light-mode');
        themeCheckbox.checked = true;
    }

    themeCheckbox.addEventListener('change', function () {
        if (!this.checked) {
            document.body.classList.add('light-mode');
            localStorage.setItem('theme', 'day');
        } else {
            document.body.classList.remove('light-mode');
            localStorage.setItem('theme', 'night');
        }
    });
}
