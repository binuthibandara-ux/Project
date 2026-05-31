
const serviceSelect = document.getElementById("service");
const feeInput = document.getElementById("fee");

const serviceFees = {
    consultation: "5000 LKR",
    document: "3000 LKR",
    case: "10000 LKR"
};

serviceSelect.addEventListener("change", function () {
    feeInput.value = serviceFees[this.value] || "";
});


const provinceSelect = document.getElementById("province");
const districtSelect = document.getElementById("district");
const citySelect = document.getElementById("city");

const locations = {
    Western: {
        Colombo: ["Colombo", "Dehiwala", "Moratuwa"],
        Gampaha: ["Negombo", "Ja-Ela"]
    },
    Central: {
        Kandy: ["Kandy", "Nuwara Eliya"],
        Matale: ["Matale", "Dambulla"]
    },
    Southern: {
        Galle: ["Galle", "Hikkaduwa"],
        Matara: ["Matara", "Weligama"]
    }
};

provinceSelect.addEventListener("change", function () {
    districtSelect.innerHTML = "<option value=''>--Select District--</option>";
    citySelect.innerHTML = "<option value=''>--Select City--</option>";

    if (this.value && locations[this.value]) {
        Object.keys(locations[this.value]).forEach(d => {
            let option = document.createElement("option");
            option.value = d;
            option.text = d;
            districtSelect.add(option);
        });
    }
});

districtSelect.addEventListener("change", function () {
    citySelect.innerHTML = "<option value=''>--Select City--</option>";
    const province = provinceSelect.value;
    if (province && this.value && locations[province][this.value]) {
        locations[province][this.value].forEach(city => {
            let option = document.createElement("option");
            option.value = city;
            option.text = city;
            citySelect.add(option);
        });
    }
});


document.getElementById("bookingForm").addEventListener("submit", function (e) {
    e.preventDefault();
    if (!document.getElementById("agree").checked) {
        alert("Please agree to confirm your details.");
        return;
    }
    alert("Booking confirmed! Backend integration pending.");
});


document.querySelector(".cancel-btn").addEventListener("click", function () {
    document.getElementById("bookingForm").reset();
    feeInput.value = "";
});