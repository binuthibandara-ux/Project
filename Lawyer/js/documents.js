// js/documents.js
document.addEventListener("DOMContentLoaded", function() {
    let allDocuments = [];
    let activeFilterCase = "all";

    fetchDocumentsData();
    setupDropZone();
    setupFormSubmission();

    // 1. Fetch data from server
    function fetchDocumentsData() {
        fetch("../php/get_documents.php")
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    console.error("Data fetch error:", data.message);
                    return;
                }

                allDocuments = data.documents;
                populateDropdowns(data.cases);
                updateStats(data.stats);
                renderDocuments();
            })
            .catch(err => console.error("API error:", err));
    }

    // 2. Populate Case Dropdowns
    function populateDropdowns(cases) {
        const selects = [document.getElementById("case-select"), document.getElementById("filter-case")];

        cases.forEach(c => {
            const opt1 = document.createElement("option");
            opt1.value = c.id;
            opt1.textContent = c.case_title;
            selects[0].appendChild(opt1);

            const opt2 = document.createElement("option");
            opt2.value = c.id;
            opt2.textContent = c.case_title;
            selects[1].appendChild(opt2);
        });
    }

    // 3. Update Metrics
    function updateStats(stats) {
        document.getElementById("total-documents").textContent = stats.total_docs;
        document.getElementById("storage-used").textContent = stats.total_size_mb + " MB";
    }

    // 4. Render Documents Table
    function renderDocuments() {
        const tbody = document.getElementById("documents-tbody");
        tbody.innerHTML = "";

        let filtered = allDocuments;
        if (activeFilterCase !== "all") {
            filtered = allDocuments.filter(d => d.case_id == activeFilterCase);
        }

        if (filtered.length === 0) {
            tbody.innerHTML = `<tr><td colspan="10" class="placeholder-text">No documents found.</td></tr>`;
            return;
        }

        filtered.forEach(doc => {
            const row = document.createElement("tr");
            const sizeKb = (doc.file_size / 1024).toFixed(2);

            row.innerHTML = `
                <td>#${doc.document_id}</td>
                <td>${doc.case_title}</td>
                <td>${doc.client_name}</td>
                <td>${doc.uploaded_by}</td>
                <td><span class="type-pill">${doc.document_type}</span></td>
                <td>
                    <div class="doc-name">
                        <i class="fa-regular fa-file-pdf"></i>
                        <span>${doc.original_name}</span>
                    </div>
                </td>
                <td>${sizeKb} KB</td>
                <td><div class="hash-cell" title="${doc.file_hash}">${doc.file_hash}</div></td>
                <td>${formatDate(doc.uploaded_at)}</td>
                <td>
                    <div class="actions-cell">
                        <button class="btn-download" title="Download" onclick="downloadDoc('${doc.document_id}')">
                            <i class="fa-solid fa-download"></i>
                        </button>
                        <button class="btn-delete" title="Delete" onclick="deleteDoc('${doc.document_id}')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    // 5. Drop Zone Logic
    function setupDropZone() {
        const dropZone = document.getElementById("drop-zone");
        const fileInput = document.getElementById("file-input");
        const fileNameDisplay = document.getElementById("file-name-display");

        dropZone.addEventListener("dragover", (e) => {
            e.preventDefault();
            dropZone.classList.add("drag-over");
        });

        dropZone.addEventListener("dragleave", () => {
            dropZone.classList.remove("drag-over");
        });

        dropZone.addEventListener("drop", (e) => {
            e.preventDefault();
            dropZone.classList.remove("drag-over");
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                fileNameDisplay.textContent = files[0].name;
            }
        });

        fileInput.addEventListener("change", () => {
            if (fileInput.files.length > 0) {
                fileNameDisplay.textContent = fileInput.files[0].name;
            }
        });
    }

    // 6. Form Submission
    function setupFormSubmission() {
        const form = document.getElementById("upload-document-form");
        form.addEventListener("submit", function(e) {
            e.preventDefault();

            const fileInput = document.getElementById("file-input");
            if (fileInput.files.length === 0) {
                alert("Please select a file first.");
                return;
            }

            const formData = new FormData();
            formData.append("case_id", document.getElementById("case-select").value);
            formData.append("document_type", document.getElementById("document-type").value);
            formData.append("document", fileInput.files[0]);

            fetch("../php/upload_document.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Document uploaded successfully!");
                    form.reset();
                    document.getElementById("file-name-display").textContent = "No file selected";
                    fetchDocumentsData();
                } else {
                    alert("Upload failed: " + data.message);
                }
            })
            .catch(err => console.error("Upload error:", err));
        });

        // Filter Controls
        document.getElementById("btn-filter").addEventListener("click", () => {
            activeFilterCase = document.getElementById("filter-case").value;
            renderDocuments();
        });

        document.getElementById("btn-reset").addEventListener("click", () => {
            document.getElementById("filter-case").value = "all";
            activeFilterCase = "all";
            renderDocuments();
        });
    }

    function formatDate(raw) {
        const d = new Date(raw);
        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    }

    // Placeholder Actions

// Download Document
window.downloadDoc = function(id) {
    window.location.href = "../php/download_document.php?id=" + encodeURIComponent(id);
};

// Delete Document
window.deleteDoc = function(id) {

    if (!confirm("Are you sure you want to delete this document?")) {
        return;
    }

    const formData = new FormData();
    formData.append("document_id", id);

    fetch("../php/delete_document.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {

        if (data.success) {
            alert(data.message || "Document deleted successfully!");

            // Refresh document list and statistics
            fetchDocumentsData();
        } else {
            alert("Delete failed: " + data.message);
        }

    })
    .catch(error => {
        console.error("Delete error:", error);
        alert("Something went wrong while deleting the document.");
    });
};

});
