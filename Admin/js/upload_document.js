
document.addEventListener("DOMContentLoaded", function () {

    // ====================================
    // THEME TOGGLE
    // ====================================

    const themeToggle = document.getElementById("themeToggle");

    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");
    }

    if (themeToggle) {
        themeToggle.addEventListener("click", function () {

            document.body.classList.toggle("dark-mode");

            const theme = document.body.classList.contains("dark-mode")
                ? "dark"
                : "light";

            localStorage.setItem("theme", theme);

        });
    }


    // ====================================
    // GET FORM ELEMENTS
    // ====================================

    const clientDropdown = document.getElementById("client");
    const caseDropdown = document.getElementById("case");

    const clientName = document.getElementById("client_name");
    const email = document.getElementById("email");
    const lawyerName = document.getElementById("lawyer_name");
    const practiceArea = document.getElementById("practice_area");


    // ====================================
    // LOAD CLIENTS
    // ====================================

    loadClients();

    function loadClients() {

        fetch("../php/get_clients.php")
            .then(response => response.json())
            .then(data => {

                if (!data.success) {
                    alert(data.message);
                    return;
                }

                clientDropdown.innerHTML =
                    '<option value="">Select a client</option>';

                data.clients.forEach(client => {

                    const option = document.createElement("option");

                    option.value = client.client_id;
                    option.textContent = client.client_name;

                    clientDropdown.appendChild(option);

                });

            })
            .catch(error => {

                console.error("Error loading clients:", error);

                clientDropdown.innerHTML =
                    '<option value="">Unable to load clients</option>';

            });

    }


    // ====================================
    // LOAD CASES FOR SELECTED CLIENT
    // ====================================

    clientDropdown.addEventListener("change", function () {

        const selectedClient = this.value;

        clearDetails();

        caseDropdown.innerHTML =
            '<option value="">Select a case</option>';

        caseDropdown.disabled = true;

        if (!selectedClient) {
            return;
        }

        caseDropdown.innerHTML =
            '<option value="">Loading cases...</option>';

        fetch("../php/get_client_cases.php?client_id=" +
            encodeURIComponent(selectedClient))

            .then(response => response.json())
            .then(data => {

                caseDropdown.innerHTML =
                    '<option value="">Select a case</option>';

                if (!data.success) {
                    alert(data.message);
                    return;
                }

                if (data.cases.length === 0) {

                    caseDropdown.innerHTML =
                        '<option value="">No cases available</option>';

                    return;
                }

                data.cases.forEach(caseItem => {

                    const option = document.createElement("option");

                    option.value = caseItem.case_id;

                    option.textContent =
                        "Case #" + caseItem.case_id +
                        " - " + caseItem.practice_area;

                    option.dataset.clientName = caseItem.client_name;
                    option.dataset.email = caseItem.email;
                    option.dataset.lawyer = caseItem.lawyer_name;
                    option.dataset.practice = caseItem.practice_area;

                    caseDropdown.appendChild(option);

                });

                caseDropdown.disabled = false;

            })
            .catch(error => {

                console.error("Error loading cases:", error);

                caseDropdown.innerHTML =
                    '<option value="">Error loading cases</option>';

            });

    });


    // ====================================
    // DISPLAY SELECTED CASE DETAILS
    // ====================================

    caseDropdown.addEventListener("change", function () {

        const selectedOption = this.options[this.selectedIndex];

        if (!this.value) {
            clearDetails();
            return;
        }

        clientName.value =
            selectedOption.dataset.clientName || "";

        email.value =
            selectedOption.dataset.email || "";

        lawyerName.value =
            selectedOption.dataset.lawyer || "";

        practiceArea.value =
            selectedOption.dataset.practice || "";

    });


    // ====================================
    // CLEAR DETAILS
    // ====================================

    function clearDetails() {

        clientName.value = "";
        email.value = "";
        lawyerName.value = "";
        practiceArea.value = "";

    }

});
