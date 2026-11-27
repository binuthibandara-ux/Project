
document.addEventListener("DOMContentLoaded", function () {
    // Automatically display all registered lawyers
    loadLawyers();
});

function loadLawyers() {
    const practiceArea =
        document.getElementById("practiceArea").value;

    const container =
        document.getElementById("lawyerContainer");

    container.innerHTML = "<p>Loading lawyers...</p>";

    const url = "../php/lawyers.php?practice_area=" +
        encodeURIComponent(practiceArea);

    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error("Server error: " + response.status);
            }
            return response.json();
        })
        .then(data => {
            container.innerHTML = "";

            if (!Array.isArray(data) || data.length === 0) {
                container.innerHTML =
                    "<p>No registered lawyers found.</p>";
                return;
            }

            data.forEach(lawyer => {
                const card = document.createElement("div");
                card.className = "lawyer-card";

                card.innerHTML = `
                    <img src="../uploads/default.png"
                         class="profile"
                         alt="Lawyer profile">

                    <h2>${escapeHTML(lawyer.full_name)}</h2>

                    <p>
                        <b>Practice Areas:</b>
                        ${escapeHTML(lawyer.practice_areas || "Not specified")}
                    </p>

                    <p>
                        <b>Qualification:</b>
                        ${escapeHTML(lawyer.qualification || "Not specified")}
                    </p>

                    <p>
                        <b>Experience:</b>
                        ${escapeHTML(lawyer.experience_years ?? "Not specified")}
                        ${lawyer.experience_years !== null ? " Years" : ""}
                    </p>

                    <p>
                        <b>Consultation Fee:</b>
                        Rs. ${escapeHTML(lawyer.consultation_fee ?? "Not specified")}
                    </p>

                    <p>
                        <b>Address:</b>
                        ${escapeHTML(lawyer.address || "Not specified")}
                    </p>
                `;

                container.appendChild(card);
            });
        })
        .catch(error => {
            console.error("Error loading lawyers:", error);
            container.innerHTML =
                "<p>Unable to load lawyers. Please try again.</p>";
        });
}

// Escape database values before inserting them into HTML
function escapeHTML(value) {
    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
