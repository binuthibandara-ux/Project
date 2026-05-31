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
            localStorage.setItem("theme", body.classList.contains("dark-mode") ? "dark" : "light");
        });
    }

  
    fetchPracticeAreas();
});

function fetchPracticeAreas() {
    const selectMenu = document.getElementById("practiceAreaSelect");
    if (!selectMenu) return;


    fetch("../php/get_services.php")
        .then(res => {
            if (!res.ok) throw new Error("Could not fetch database records.");
            return res.json();
        })
        .then(data => {
           
            selectMenu.innerHTML = '<option value="">Select Case Practice Area</option>';

            if (!Array.isArray(data) || data.length === 0) {
                selectMenu.innerHTML = '<option value="">No services available in table</option>';
                return;
            }

           
            const categorizedGroups = {};
            
            data.forEach(item => {
                
                const categoryGroup = item.category || "General Practice";
                const caseType = item.service_name;

                if (!categorizedGroups[categoryGroup]) {
                    categorizedGroups[categoryGroup] = [];
                }
                categorizedGroups[categoryGroup].push(caseType);
            });

            
            for (const [category, caseTypes] of Object.entries(categorizedGroups)) {
                const optGroup = document.createElement("optgroup");
                optGroup.label = category;

                caseTypes.forEach(serviceName => {
                    const option = document.createElement("option");
                   
                    option.value = serviceName; 
                    option.textContent = serviceName; 
                    
                    optGroup.appendChild(option);
                });

                selectMenu.appendChild(optGroup);
            }
        })
        .catch(err => {
            console.error("Error building dynamic option tree:", err);
            selectMenu.innerHTML = '<option value="">Error loading case types from database</option>';
        });
}