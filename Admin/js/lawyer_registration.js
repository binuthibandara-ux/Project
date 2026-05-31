document.addEventListener("DOMContentLoaded", function () {

    const dropdown = document.getElementById("practice_dropdown");
    const dropbtn = document.getElementById("dropbtn");
    const hiddenInput = document.getElementById("practice_area");


    fetch("../php/get_services.php")
    .then(res => res.json())
    .then(data => {

        const grouped = {};

        data.forEach(service => {
            if (!grouped[service.category]) {
                grouped[service.category] = [];
            }
            grouped[service.category].push(service);
        });

        for (let category in grouped) {

            const mainBtn = document.createElement("button");
            mainBtn.textContent = category;
            mainBtn.type = "button";

            const subDiv = document.createElement("div");
            subDiv.style.display = "none";

            grouped[category].forEach(service => {

                const subBtn = document.createElement("button");
                subBtn.textContent = service.service_name;
                subBtn.type = "button";

                subBtn.onclick = function(e){
                    e.stopPropagation();

                    hiddenInput.value = service.service_id; 
                    dropbtn.textContent = service.service_name;
                    dropdown.style.display = "none";
                };

                subDiv.appendChild(subBtn);
            });

            mainBtn.onclick = function(e){
                e.stopPropagation();
                subDiv.style.display =
                    subDiv.style.display === "block" ? "none" : "block";
            };

            dropdown.appendChild(mainBtn);
            dropdown.appendChild(subDiv);
        }
    })
    .catch(err => console.error("Error loading services:", err));

    dropbtn.onclick = function(e){
        e.stopPropagation();
        dropdown.style.display =
            dropdown.style.display === "block" ? "none" : "block";
    };

    window.onclick = function(){
        dropdown.style.display = "none";
    };

    const phone = document.getElementById("phone");
    phone.addEventListener("input", function(){
        this.value = this.value.replace(/\D/g,'').slice(0,10);
    });

const courtSelect = document.getElementById("court");

fetch("../php/get_courts.php")
.then(res => res.json())
.then(data => {

    data.forEach(court => {
        const option = document.createElement("option");

        option.value = court.court_id;      
        option.textContent = court.court_name; 

        courtSelect.appendChild(option);
    });

})
.catch(err => console.error("Error loading courts:", err));

});
