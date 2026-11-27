let selectedCaseId = null;
document.addEventListener("DOMContentLoaded", function () {
    

    /* ================= MENU NAVIGATION ================= */
    const menuItems = document.querySelectorAll(".menu li");
    const sections = document.querySelectorAll(".section");

    menuItems.forEach(item => {
        item.addEventListener("click", function () {

            if (item.id === "logoutBtn") {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You will be logged out from Justice Hub.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, Logout"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "/Project/Client/php/logout.php";
                    }
                });
                return;
            }

            menuItems.forEach(li => li.classList.remove("active"));
            sections.forEach(sec => sec.classList.remove("active"));

            item.classList.add("active");

            const sectionId = item.getAttribute("data-section");
            const targetSection = document.getElementById(sectionId);

            if (targetSection) targetSection.classList.add("active");

            if(sectionId === "documents"){ 
                loadDocuments();
                loadCaseDropdown();
            }
        });
        });
    

    /* ================= DASHBOARD ================= */
    fetch('/Project/Client/php/get_client_data.php',{
        credentials: "include"
    })
        .then(res => res.json())
        .then(data => {
            setText("welcomeMessage", "Welcome, " + (data.name || "Client"));
            setText("profileName", data.name || "Client");
            setText("totalAppointments", data.totalAppointments || 0);
            setText("activeCases", data.activeCases || 0);
            setText("pendingAppointments", data.pendingAppointments || 0);

       setText("fullName", data.name || "Client");
       setText("email", data.email);
        setText("phone", data.phone);
        setText("nic", data.nic);
        setText("address", data.address);

        document.getElementById("editName").value = data.name || "";
        document.getElementById("editEmail").value = data.email || "";
        document.getElementById("editPhone").value = data.phone || "";
        document.getElementById("editAddress").value = data.address || ""; 

        });
     const saveBtn = document.getElementById("saveProfileBtn");

if (saveBtn) {
    saveBtn.addEventListener("click", () => {

        const updatedData = {
            name: document.getElementById("editName").value,
            email: document.getElementById("editEmail").value,
            phone: document.getElementById("editPhone").value,
            address: document.getElementById("editAddress").value
        };

        fetch("/Project/Client/php/update_profile.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(updatedData)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                Swal.fire("Success", "Profile updated!", "success");
                location.reload();
            } else {
                Swal.fire("Error", res.error || "Update failed", "error");
            }
        });
    });
}   

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
    }

   
    /* ================= PROFILE MODALS ================= */

const profileIcon = document.getElementById("profileIcon");
const profileMenu = document.getElementById("profileMenu");

const viewBtn = document.getElementById("viewProfileBtnMenu");
const editBtn = document.getElementById("editProfileBtnMenu");
const passBtn = document.getElementById("changePasswordBtnMenu");

const viewModal = document.getElementById("viewProfileModal");
const editModal = document.getElementById("editProfileModal");
const passModal = document.getElementById("passwordModal");

function openModal(modal) {
    if (!modal) return;
    modal.classList.remove("hidden");
}

function closeAllModals() {
    [viewModal, editModal, passModal].forEach(m => {
        if (m) m.classList.add("hidden");
    });
}

/* PROFILE MENU */
if (profileIcon && profileMenu) {
    profileIcon.addEventListener("click", (e) => {
        e.stopPropagation();
        profileMenu.classList.toggle("hidden");
    });
}

/* BUTTON EVENTS (ONLY ONCE) */
if (viewBtn) {
    viewBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        closeAllModals();
        openModal(viewModal);
    });
}

if (editBtn) {
    editBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        closeAllModals();
        openModal(editModal);
    });
}

if (passBtn) {
    passBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        closeAllModals();
        openModal(passModal);
    });
}

/* CLOSE BUTTONS */
document.querySelectorAll(".close-btn").forEach(btn => {
    btn.addEventListener("click", function () {
        this.closest(".modal")?.classList.add("hidden");
    });
});

/* CLICK OUTSIDE */
window.addEventListener("click", function (e) {

    if (profileMenu && !e.target.closest(".profile-dropdown")) {
        profileMenu.classList.add("hidden");
    }

    [viewModal, editModal, passModal].forEach(modal => {
        if (modal && e.target === modal) {
            modal.classList.add("hidden");
        }
    });
});


    /* ================= CASES ================= */
    loadCases();

    function loadCases() {
        fetch("/Project/Client/php/get_case.php")
            .then(res => res.json())
            .then(data => {

                const tableBody = document.getElementById("caseTableBody");
                if (!tableBody) return;

                tableBody.innerHTML = "";

                if (!Array.isArray(data) || data.length === 0) {
                    tableBody.innerHTML = "<tr><td colspan='5'>No cases found</td></tr>";
                    return;
                }

                data.forEach(c => {
                    const row = document.createElement("tr");

                    row.innerHTML = `
                        <td>${c.case_id || ''}</td>
                        <td>${c.case_status || ''}</td>
                        <td>${c.created_at || ''}</td>
                        <td>${c.court_name || ''}</td>
                        <td>${c.lawyer_name || ''}</td>
            
                        <td>
                            <button class="view-btn" data-id="${c.case_id}">
                                View
                            </button>
                        </td>
                    `;

                    tableBody.appendChild(row);
                });
            });
        }
    

document.addEventListener("click", function (e) {

    if (e.target.classList.contains("view-btn")) {

        const caseId = e.target.dataset.id;
        selectedCaseId = caseId;

        if (!caseId) {
            console.error("Case ID missing from button");
            return;
        }

        const hidden = document.getElementById("selectedCaseId");

        if (!hidden) {
            console.error("Hidden input not found!");
            return;
        }

        hidden.value = caseId;

        loadDocuments(caseId);

        console.log(" Selected Case ID:", caseId);

        //  KEEP FETCH INSIDE HERE
        fetch("/Project/Client/php/get_case_details.php?id=" + caseId)
        .then(res => res.json())
        .then(data => {

            if (data.error) {
                Swal.fire("Error", data.error, "error");
                return;
            }

            // Update selected case display in documents section
            updateSelectedCaseDisplay(data);

            let progress = 0;

            if (data.status === "Case Filed") progress = 20;
            if (data.status === "In Progress") progress = 40;
            if (data.status === "Hearing Scheduled") progress = 60;
            if (data.status === "Evidence Submission") progress = 80;
            if (data.status === "Case Closed") progress = 100;

            Swal.fire({
                title: "My Case Status",
                html: `
                    <div style="text-align:left">
                        <p><b>Case ID:</b> ${data.case_id}</p>
                        <p><b>Status:</b> ${data.status}</p>
                        <p><b>Lawyer:</b> ${data.lawyer_name}</p>
                        <p><b>Court:</b> ${data.court_name}</p>
                        <p><b>Date:</b> ${data.appointment_datetime}</p>

                        <hr>

                        <p><b>Progress:</b> ${progress}%</p>

                        <div style="background:#eee;height:10px;border-radius:5px;">
                            <div style="width:${progress}%;background:#28a745;height:10px;border-radius:5px;"></div>
                        </div>
                    </div>
                `,
                icon: "info",
                confirmButtonText: "Close"
            });

        });

    }
});


    /* ================= THEME TOGGLE ================= */
    const toggle = document.getElementById("themeToggle");
    const main = document.querySelector(".main-content");

    if (toggle && main) {

        const saved = localStorage.getItem("theme") || "dark";
        main.classList.add(saved + "-theme");

        toggle.addEventListener("click", () => {
            if (main.classList.contains("dark-theme")) {
                main.classList.replace("dark-theme", "light-theme");
                localStorage.setItem("theme", "light");
            } else {
                main.classList.replace("light-theme", "dark-theme");
                localStorage.setItem("theme", "dark");
            }
        });
    }

    const deleteBtn = document.getElementById("deleteAccountBtn");

if (deleteBtn) {
    deleteBtn.addEventListener("click", () => {
        Swal.fire({
            title: "Delete Account?",
            text: "This will permanently delete your account and all data!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d63031",
            confirmButtonText: "Yes, Delete"
        }).then((result) => {
            if (result.isConfirmed) {

                fetch("/Project/Client/php/delete_account.php", {
                    method: "POST",
                    credentials: "include"
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire("Deleted!", "Your account has been removed.", "success")
                        .then(() => {
                            window.location.href = "/Project/Client/php/login.php";
                        });
                    } else {
                        Swal.fire("Error", data.error || "Delete failed", "error");
                    }
                });

            }
        });
    });
}

fetch("/Project/Client/php/get_notification.php", {
    credentials: "include"
})
.then(res => res.json())
.then(data => {
    const list = document.getElementById("notificationList");
    if (!list) return;

    list.innerHTML = "";

    if (!Array.isArray(data) || data.length === 0) {
        list.innerHTML = "<li>No notifications</li>";
        return;
    }

    data.forEach(n => {
        const li = document.createElement("li");
        li.textContent = n.message;
        list.appendChild(li);
    });
})
.catch(err => {
    console.error("Notification error:", err);
});
const notificationIcon = document.getElementById("notificationIcon");
const notificationBox = document.getElementById("notificationBox");

if (notificationIcon && notificationBox) {
    notificationIcon.addEventListener("click", (e) => {
        e.stopPropagation();
        notificationBox.classList.toggle("hidden");
    });
}

const uploadBtn = document.getElementById("uploadBtn");

if (uploadBtn) {
    uploadBtn.addEventListener("click", () => {

        const file = document.getElementById("documentFile").files[0];
        const documentTypeSelect = document.getElementById("documentType");
        const documentType = documentTypeSelect ? documentTypeSelect.value.trim() : "";
        const hiddenInput = document.getElementById("selectedCaseId");
        const caseId = hiddenInput?.value || selectedCaseId;

        console.log("Case ID beging sent:", caseId);

        if (!file) {
            Swal.fire("Error", "Select a file", "error");
            return;
        }

        if (!caseId) {
            Swal.fire("Error", "Select a case first", "error");
            return;
        }

        if (!documentType) {
            Swal.fire("Error", "Select a document type", "error");
            return;
        }

        const formData = new FormData();
        formData.append("document", file);
        formData.append("case_id", caseId);
        formData.append("document_type", documentType);

        fetch("/Project/Client/php/document_upload.php", {
            method: "POST",
            body: formData,
            credentials: "include"
        })
        .then(res => res.text())
        .then(data => {
            console.log(data);

            if (data.includes("success")) {
                Swal.fire("Success", "Uploaded!", "success");
                loadDocuments(caseId);
            } else {
                Swal.fire("Error", data, "error");
            }
        });
    });

}

document.addEventListener("click", function (e) {

    if (e.target.classList.contains("download-btn")) {

        const id = e.target.dataset.id;

        console.log("Downloading document ID:", id); 

        if (!id) {
            alert("Document ID missing");
            return;
        }

        window.location.href =
            "/Project/Client/php/document_download.php?id=" + id;
    }

});

document.addEventListener("click", function(e) {
    const deleteBtn = e.target.closest(".delete-btn");

if (deleteBtn) {

    const id = deleteBtn.dataset.id;

    console.log("Delete ID:", id);

        Swal.fire({
            title: "Delete this document?",
            icon: "warning",
            showCancelButton: true
        }).then(result => {
            if (result.isConfirmed) {

                // fetch("/Project/Client/php/delete_document.php", {
                //     method: "POST",
                //     headers: {
                //         "Content-Type": "application/json"
                //     },
                //     body: JSON.stringify({ document_id: id })
                // })
                fetch("/Project/Client/php/delete_document.php", {
    method: "POST",
    headers: {
        "Content-Type": "application/json"
    },
    body: JSON.stringify({ document_id: id })
})
.then(res => res.text())
.then(data => {
    console.log(data);
});
    //             .then(res => res.json())
    //             .then(data => {
    //                 if (data.success) {
    //                     Swal.fire("Deleted!", "", "success");
    //                     loadDocuments(); 
    //                 } else {
    //                     Swal.fire("Error", data.error, "error");
    //                 }
    //             });
             }
        });
    }
});
const slotGrid = document.getElementById("slot-grid");
let selectedTime = null;


function openAppointment() {
    document.querySelectorAll(".section").forEach(sec => sec.classList.remove("active"));
    document.getElementById("appointment").classList.add("active");
}
   function loadDocuments(caseId = null) {

    let url = "/Project/Client/php/get_document.php";

    if (caseId) {
        url += "?case_id=" + caseId;
    }

    fetch(url,{
        credentials: "include"
    })
    .then(res => res.json())
    .then(data => {

        console.log("DOCUMENTS:", data);

        const list = document.getElementById("documentList");
        if (!list) return;

        list.innerHTML = "";

        if (!Array.isArray(data) || data.length === 0) {
            list.innerHTML = "<p>No documents found</p>";
            return;
        }

        data.forEach(doc => {

            const div = document.createElement("div");
            div.classList.add("doc-item");

            div.innerHTML = `
                <p class="doc-name">${doc.file_name}</p>
                <p class="doc-type">Document Type: ${doc.document_type ? doc.document_type : 'Unknown'}</p>
                <p class="uploaded-by">Uploaded By: ${doc.uploaded_by_you ? 'You' : (doc.uploaded_by_name || 'Unknown')}</p>
                <div class="doc-actions">
                    <button class="download-btn" data-id="${doc.document_id}">
                        Download
                    </button>

                    ${doc.uploaded_by_you ? `
                        <button class="delete-btn" data-id="${doc.document_id}">
                            Delete
                        </button>
                    ` : ''}
                </div>
            `;

            list.appendChild(div);
        });
    });
}

// Update selected case display in documents section
function updateSelectedCaseDisplay(caseData) {
    const display = document.getElementById("selectedCaseDisplay");
    const noMessage = document.getElementById("noCaseMessage");
    const uploadForm = document.getElementById("uploadFormArea");

    if (display && noMessage && uploadForm) {
        // Show case display, hide "no case" message
        display.classList.remove("hidden");
        noMessage.classList.add("hidden");
        uploadForm.classList.remove("hidden");

        // Update case details
        document.getElementById("displayCaseId").textContent = caseData.case_id || "-";
        document.getElementById("displayCaseDesc").textContent = caseData.case_description || "-";
        document.getElementById("displayCaseLawyer").textContent = caseData.lawyer_name || "-";
        document.getElementById("displayCaseCourt").textContent = caseData.court_name || "-";
        document.getElementById("displayCaseStatus").textContent = caseData.status || "-";
    }
}

// Change case button
document.addEventListener("click", function(e) {
    if (e.target.id === "changeCaseBtn") {
        // Reset case selector to show dropdown
        selectedCaseId = null;
        document.getElementById("selectedCaseId").value = "";
        document.getElementById("caseSelector").value = "";
        document.getElementById("selectedCaseDisplay").classList.add("hidden");
        document.getElementById("noCaseMessage").classList.remove("hidden");
    }
});

// Show no-case message initially when documents section loads
document.addEventListener("DOMContentLoaded", function() {
    const menuItems = document.querySelectorAll(".menu li");
    const docMenuItem = Array.from(menuItems).find(li => li.getAttribute("data-section") === "documents");
    
    if (docMenuItem) {
        docMenuItem.addEventListener("click", function() {
            if (!selectedCaseId) {
                const noCaseMessage = document.getElementById("noCaseMessage");
                const caseDisplay = document.getElementById("selectedCaseDisplay");
                if (noCaseMessage && caseDisplay) {
                    noCaseMessage.classList.remove("hidden");
                    caseDisplay.classList.add("hidden");
                }
            }
        });
    }
});

// Load cases into dropdown
function loadCaseDropdown() {
    fetch("/Project/Client/php/get_case.php")
        .then(res => res.json())
        .then(data => {
            const selector = document.getElementById("caseSelector");
            if (!selector) return;

            // Clear existing options except the first one
            while (selector.options.length > 1) {
                selector.remove(1);
            }

            if (!Array.isArray(data) || data.length === 0) {
                return;
            }

            // Add cases to dropdown
            data.forEach(c => {
                const option = document.createElement("option");
                option.value = c.case_id;
                option.textContent = `Case ${c.case_id} - ${c.case_description}`;
                selector.appendChild(option);
            });
        });
}

// Handle case selection from dropdown
document.addEventListener("change", function(e) {
    if (e.target.id === "caseSelector") {
        const caseId = e.target.value;
        
        if (!caseId) {
            // Reset if empty option selected
            selectedCaseId = null;
            document.getElementById("selectedCaseId").value = "";
            document.getElementById("selectedCaseDisplay").classList.add("hidden");
            document.getElementById("noCaseMessage").classList.remove("hidden");
            return;
        }

        // Get case details
        fetch("/Project/Client/php/get_case_details.php?id=" + caseId)
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    Swal.fire("Error", data.error, "error");
                    return;
                }

                // Set selected case
                selectedCaseId = caseId;
                document.getElementById("selectedCaseId").value = caseId;

                // Update display
                updateSelectedCaseDisplay(data);

                // Load documents for this case
                loadDocuments(caseId);

                // Hide no-case message, show case display
                document.getElementById("noCaseMessage").classList.add("hidden");
                document.getElementById("selectedCaseDisplay").classList.remove("hidden");
                document.getElementById("uploadFormArea").classList.remove("hidden");
            });
    }

});

});