// js/header.js
document.addEventListener("DOMContentLoaded", function () {
    const headerPlaceholder = document.getElementById("global-header-actions-mount");
    if (!headerPlaceholder) return;

    // Keep dynamic storage arrays accessible to populate input fields inside modal forms
    let fetchedUserDataCache = null;

    // 1. Fetch and Mount HTML Layout Structure Fragment dynamically
    fetch("../html/header.html")
        .then(response => {
            if (!response.ok) throw new Error("Failed to read header fragment component file.");
            return response.text();
        })
        .then(htmlContent => {
            headerPlaceholder.innerHTML = htmlContent;
            initializeHeaderFeatures();
        })
        .catch(err => console.error("Error loading the global workspace layout header structural code:", err));

    function initializeHeaderFeatures() {
        const bellBtn = document.querySelector(".global-notification-trigger");
        const dropdownBox = document.getElementById("global-notif-dropdown");
        const themeToggle = document.getElementById("theme-toggle-input");

        // Modal Trigger & Element references
        const profileTrigger = document.querySelector(".global-profile-trigger");
        const modalOverlay = document.getElementById("global-profile-modal");
        const closeBtn = document.getElementById("close-profile-modal");
        const cancelBtn = document.getElementById("cancel-profile-modal");
        const profileForm = document.getElementById("global-profile-update-form");

        // 2. Click Toggle Event Listener logic box for Notification Dropdown panel
        if (bellBtn && dropdownBox) {
            bellBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                dropdownBox.classList.toggle("show");
            });

            document.addEventListener("click", function (e) {
                if (!bellBtn.contains(e.target)) {
                    dropdownBox.classList.remove("show");
                }
            });
            dropdownBox.addEventListener("click", (e) => e.stopPropagation());
        }

        // Add Mark all as read logic
        const markReadBtn = document.getElementById("mark-all-read-btn");
        if (markReadBtn) {
            markReadBtn.addEventListener("click", function() {
                fetch("../php/mark_notifications_read.php")
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            fetchDataFeedPackage(); // Refresh counts
                            // If we are on dashboard, refresh that too
                            if (typeof fetchDashboardData === 'function') {
                                fetchDashboardData();
                            }
                        }
                    })
                    .catch(err => console.error("Error marking as read:", err));
            });
        }

        // 3. Open Profile Update Modal (Isolated event logic from toggles)
        // 3. Open Profile Update Modal (Safe from missing elements)
        if (profileTrigger && modalOverlay) {
            profileTrigger.addEventListener("click", function (e) {
                e.stopPropagation();

                // Populate fields from cache
                if (fetchedUserDataCache) {
                    if (document.getElementById("edit-profile-name")) {
                        document.getElementById("edit-profile-name").value = fetchedUserDataCache.full_name || fetchedUserDataCache.lawyer_name || '';
                    }
                    if (document.getElementById("edit-profile-email")) {
                        document.getElementById("edit-profile-email").value = fetchedUserDataCache.email || '';
                    }
                    if (document.getElementById("edit-profile-phone")) {
                        document.getElementById("edit-profile-phone").value = fetchedUserDataCache.phone || '';
                    }
                    if (document.getElementById("edit-profile-qualification")) {
                        document.getElementById("edit-profile-qualification").value = fetchedUserDataCache.qualification || '';
                    }
                    if (document.getElementById("edit-profile-address")) {
                        document.getElementById("edit-profile-address").value = fetchedUserDataCache.address || '';
                    }
                    if (document.getElementById("edit-profile-experience")) {
                        document.getElementById("edit-profile-experience").value = fetchedUserDataCache.experience || '';
                    }
                    if (document.getElementById("edit-profile-fee")) {
                        document.getElementById("edit-profile-fee").value = fetchedUserDataCache.fee || '';
                    }
                    if (document.getElementById("modal-profile-preview")) {
                        document.getElementById("modal-profile-preview").src = fetchedUserDataCache.profile_photo || '../img/default-user.png';
                    }
                }

                // Clear password inputs safely
                if (document.getElementById("edit-profile-old-pass")) document.getElementById("edit-profile-old-pass").value = "";
                if (document.getElementById("edit-profile-new-pass")) document.getElementById("edit-profile-new-pass").value = "";
                if (document.getElementById("edit-profile-confirm-pass")) document.getElementById("edit-profile-confirm-pass").value = "";

                const alertBox = document.getElementById("modal-alert-msg");
                if (alertBox) alertBox.style.display = "none";

                modalOverlay.classList.add("show-modal");
            });
        }

        // Close Modal Controls
        const closeModalClosure = () => modalOverlay.classList.remove("show-modal");
        if (closeBtn) closeBtn.addEventListener("click", closeModalClosure);
        if (cancelBtn) cancelBtn.addEventListener("click", closeModalClosure);

        // Image Preview Handler
        const photoInput = document.getElementById('edit-profile-photo');
        const photoPreview = document.getElementById('modal-profile-preview');
        if (photoInput && photoPreview) {
            photoInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = (e) => photoPreview.src = e.target.result;
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }

        // Prevent dismissal clicks cascading out from card components
        if (modalOverlay) {
            modalOverlay.addEventListener("click", function (e) {
                if (e.target === modalOverlay) closeModalClosure();
            });
        }

        // 4. AJAX Submission Pipeline for Profile Update Form




        // 4. Update Profile Settings Form Actions Handler Pipeline
        if (profileForm) {
            profileForm.addEventListener("submit", function (e) {
                e.preventDefault();

                const formData = new FormData();
                formData.append("full_name", document.getElementById("edit-profile-name").value);
                formData.append("email", document.getElementById("edit-profile-email").value);
                formData.append("phone_no", document.getElementById("edit-profile-phone").value);
                formData.append("qualification", document.getElementById("edit-profile-qualification").value);
                formData.append("address", document.getElementById("edit-profile-address").value);
                formData.append("experience_years", document.getElementById("edit-profile-experience").value);
                formData.append("consultation_fee", document.getElementById("edit-profile-fee").value);
                formData.append("current_password", document.getElementById("edit-profile-old-pass").value);
                formData.append("new_password", document.getElementById("edit-profile-new-pass").value);

                const photoFile = document.getElementById("edit-profile-photo").files[0];
                if (photoFile) {
                    formData.append("profile_photo", photoFile);
                }

                const confirmPassword = document.getElementById("edit-profile-confirm-pass").value;

                // Validate that current password is filled if any change is made
                if (!document.getElementById("edit-profile-old-pass").value) {
                    alert("Please enter your Current Password to authorize changes.");
                    return;
                }

                // Confirm match security verification matching criteria
                const newPass = document.getElementById("edit-profile-new-pass").value;
                if (newPass && newPass !== confirmPassword) {
                    alert("Validation Error: New Password and Confirm New Password fields do not match.");
                    return;
                }

                fetch("../php/update_profile.php", {
                    method: "POST",
                    body: formData
                })
                    .then(response => response.json())
                    .then(resData => {
                        if (resData.success) {
                            alert("Profile updated successfully!");
                            location.reload();
                        } else {
                            alert("Update Failed: " + (resData.message || "Unknown error"));
                        }
                    })
                    .catch(err => {
                        console.error("Critical Profile Error:", err);
                        alert("Connection error. Please check your network.");
                    });
            });
        }




        // 5. Dark Mode / Theme Toggle Persistent Action Mechanism
        if (themeToggle) {
            const activeTheme = localStorage.getItem("theme") || "dark";
            if (activeTheme === "light") {
                document.body.classList.add("light-mode");
                document.body.classList.add("light-theme");
                themeToggle.checked = false;
            } else {
                document.body.classList.remove("light-mode");
                document.body.classList.remove("light-theme");
                themeToggle.checked = true;
            }

            themeToggle.addEventListener("change", function () {
                if (!this.checked) {
                    document.body.classList.add("light-mode");
                    document.body.classList.add("light-theme");
                    localStorage.setItem("theme", "light");
                } else {
                    document.body.classList.remove("light-mode");
                    document.body.classList.remove("light-theme");
                    localStorage.setItem("theme", "dark");
                }
            });
        }

        // 6. Populate component metrics
        fetchDataFeedPackage();
    }

    function fetchDataFeedPackage() {
        fetch("../php/dashboard_data.php")
            .then(res => {
                if (!res.ok) throw new Error("HTTP connection error fetching component payload.");
                return res.json();
            })
            .then(data => {
                if (data.error) return;

                // Sync payload to internal memory block data stream cache layer
                fetchedUserDataCache = data;

                // Update Name
                const profileLabel = document.getElementById("global-profile-name");
                if (profileLabel) profileLabel.textContent = data.lawyer_name || 'Counsel';

                // Update Avatar
                const avatarImg = document.getElementById("global-header-avatar");
                if (avatarImg && data.profile_photo) {
                    avatarImg.src = data.profile_photo;
                }

                // Update Notifications Badge Counters
                const badgeElement = document.getElementById("global-badge-count");
                if (badgeElement) badgeElement.textContent = data.unread_notifications_count ?? 0;

                // Update Notification Dropdown list items inside the component frame
                const feedContainer = document.getElementById("global-dropdown-feed");
                if (feedContainer) {
                    if (data.notifications && data.notifications.length > 0) {
                        feedContainer.innerHTML = "";
                        data.notifications.forEach(item => {
                            const itemCard = document.createElement("div");
                            itemCard.className = "dropdown-item-card";
                            itemCard.innerHTML = `
                                <div class="notif-icon-box"><i class="fa-solid fa-circle-info"></i></div>
                                <div class="notif-content">
                                    <div>${item.message || ''}</div>
                                    <span class="notif-time">${formatComponentTime(item.created_at)}</span>
                                </div>
                            `;
                            feedContainer.appendChild(itemCard);
                        });
                    } else {
                        feedContainer.innerHTML = `<p class="placeholder-text" style="padding: 16px; text-align: center; color: #666; font-size: 0.85rem;">No new notifications available.</p>`;
                    }
                }
            })
            .catch(err => console.error("Error updating universal context headers components:", err));
    }

    function formatComponentTime(rawDate) {
        if (!rawDate) return '';
        const date = new Date(rawDate);
        if (isNaN(date.getTime())) return rawDate;
        return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }) + ' - ' +
            date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }
});