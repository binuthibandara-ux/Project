//----Html elements----------
const bookingForm = document.getElementById("bookingForm");

const serviceSelect = document.getElementById("service_id");
const feeInput = document.getElementById("consultation_fee");
const provinceSelect = document.getElementById("province");
const districtSelect = document.getElementById("district");
const courtSelect = document.getElementById("court_id");

const lawyerSelect = document.getElementById("lawyer_id");
const dateInput = document.getElementById("appointment_date");
const agreeCheckbox = document.getElementById("agree");
const confirmBtn = document.getElementById("confirmBtn");
const cancelBtn = document.getElementById("cancelBtn");


// dynamic values will be fetched from server
let lawyerFees = {}; // map lawyer_id => consultation fee



//date restriction greying
function setMinimumDate() {
    const today = new Date().toISOString().split('T')[0]; 
    dateInput.setAttribute('min', today); 
}



//confirmBtn activation
function validateBookingState() {
    const isFirstName = document.getElementById("first_name").value.trim() !== "";
    const isLastName = document.getElementById("last_name").value.trim() !== "";
    const isMobile = document.getElementById("mobile_no").value.trim() !== "";
    const isNic = document.getElementById("nic").value.trim() !== "";

    const isServiceSelected = serviceSelect.value !== "";
    const isLawyerSelected = lawyerSelect.value !== "";
    const isCourtSelected = courtSelect.value !== "";
    const isDateSelected = dateInput.value !== "";
    const isCheckboxTicked = agreeCheckbox.checked;
    if (isFirstName && isLastName && isMobile && isNic && 
        isServiceSelected && isLawyerSelected && isCourtSelected && 
        isDateSelected && isCheckboxTicked) {
        confirmBtn.disabled = false;
    }     
    else {
        confirmBtn.disabled = true;
    }
}

function clearDateOptions() {
    if (!dateInput) return;
    dateInput.innerHTML = '<option value="" disabled selected hidden>Choose Date</option>';
}


//----------------Filtering and fee cal----------


// service -> lawyers (handled later after services are loaded)




//province > district
provinceSelect.addEventListener("change", function (){
    const provinceId = this.value;
    districtSelect.innerHTML = '<option value="" disabled selected hidden>Choose District</option>';
    courtSelect.innerHTML = '<option value="" disabled selected hidden>Choose Court</option>';

    if (!provinceId) return validateBookingState();

    fetch(`../php/get_districts.php?province_id=${provinceId}`)
    .then(res => res.json())
    .then(data => {
        data.forEach(d => {
            let option = document.createElement('option');
            option.value = d.district_id;
            option.text = d.district_name;
            districtSelect.add(option);
        });
    })
    .finally(() => validateBookingState());
});


//district > court

districtSelect.addEventListener('change', function () {

    const districtId = this.value;

    courtSelect.innerHTML = '<option value="" disabled selected hidden>Choose Court</option>';

    if (!districtId) return validateBookingState();
fetch(`../php/get_courts.php?district_id=${districtId}`)
.then(res => res.json())
.then(data => {
    console.log(data);

    data.forEach(c => {
        let option = document.createElement('option');
        option.value = c.court_id;
        option.text = c.court_name;
        courtSelect.add(option);
    });
})
.catch(err => console.error("Court load failed:", err))
.finally(() => validateBookingState());

});

// when lawyer selected, set fee and load slots
lawyerSelect.addEventListener("change", function (){
    const lid = this.value;
    if (lid && lawyerFees[lid]) {
        const fee = lawyerFees[lid];
        feeInput.value = fee ? (fee + " LKR") : "";
    } else {
        feeInput.value = "";
    }

    clearDateOptions();

    if (lid) {
        loadAvailableDates(lid);
    }

    validateBookingState();
});
dateInput.addEventListener("change", validateBookingState);
agreeCheckbox.addEventListener("change", validateBookingState);

document.getElementById("first_name").addEventListener("input", validateBookingState);
document.getElementById("last_name").addEventListener("input", validateBookingState);
document.getElementById("mobile_no").addEventListener("input", validateBookingState);
document.getElementById("nic").addEventListener("input", validateBookingState);
document.getElementById("email").addEventListener("input", validateBookingState);
document.getElementById("address").addEventListener("input", validateBookingState);



//cancelBtn
if (cancelBtn) {
    cancelBtn.addEventListener("click", function() {
        if (confirm("Clear all entries?")) {
            bookingForm.reset(); 
            feeInput.value = ""; //manually clear the read-only fee
            
            // reload provinces and reset dependent fields
            loadProvinces();
            
            //relock the confirm button
            validateBookingState();
        }
    });
}


//--------------Form submission---------------
bookingForm.addEventListener("submit", function (e){
    e.preventDefault();



//----
    const bookingData ={ 
        

        first_name: document.getElementById("first_name").value.trim(),
        last_name: document.getElementById("last_name").value.trim(),
        mobile_no: document.getElementById("mobile_no").value.trim(),
        nic: document.getElementById("nic").value.trim(),
        email: document.getElementById("email").value.trim(),
        address: document.getElementById("address").value.trim(),

        service_id: serviceSelect.value,
        province: provinceSelect.value,
        district: districtSelect.value,
        court_id: courtSelect.value,
        appointment_datetime: dateInput.value|| null,
        lawyer_id: lawyerSelect.value,
        consultation_fee: feeInput.value.replace(" LKR", "") 
    };
    


console.log("sending data:", bookingData);
    confirmBtn.textContent = "Sending Request...";
    confirmBtn.disabled = true;




//-------------------Fetch--------------------
fetch("../php/book_appointment.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(bookingData)
    })


    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            alert("Booking request sent. We will contact you for confirmation.");
            bookingForm.reset();
            loadProvinces();
        } 
        else {
            alert("Error: " + data.message);
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Server error. Please try again later.");

    })
    .finally(() => {
        confirmBtn.textContent = "Confirm Booking";
        validateBookingState();
    });

});




//----------Initialization-------
setMinimumDate();
validateBookingState();

//Auto preselect Western Province and trigger district list
window.addEventListener('load', function() {
    // load provinces from server then select Western if present
    loadProvinces();
});

function loadAvailableDates(lawyerId) {
    if (!dateInput) return;

    dateInput.innerHTML = '<option value="" disabled selected hidden>Choose Date</option>';
    const today = new Date().toISOString().split('T')[0];

    fetch(`../php/get_lawyer_availability.php?lawyer_id=${lawyerId}`)
    .then(res => res.json())
    .then(data => {
        data.forEach(row => {
            if (!row.available_date || row.available_date < today) {
                return;
            }
            const option = document.createElement('option');
            option.value = row.available_date;
            option.text = row.available_date;
            dateInput.add(option);
        });

        const firstAvailableDate = dateInput.querySelector('option[value]:not([value=""])');
        if (firstAvailableDate) {
            dateInput.value = firstAvailableDate.value;
        }

        validateBookingState();
    });
}


function loadProvinces() {
    fetch('../php/get_provinces.php')
    .then(res => res.json())
    .then(data => {
        provinceSelect.innerHTML = '<option value="" disabled selected hidden>Choose Province</option>';
        let westernId = null;
        data.forEach(p => {
            let opt = document.createElement('option');
            opt.value = p.province_id;
            opt.text = p.province_name;
            provinceSelect.add(opt);
            if (p.province_name.toLowerCase() === 'western') westernId = p.province_id;
        });
        if (westernId) {
            provinceSelect.value = westernId;
        } else if (data.length) {
            provinceSelect.value = data[0].province_id;
        }
        clearDateOptions();
        provinceSelect.dispatchEvent(new Event('change'));
    });
}

fetch("../php/get_services.php")
.then(res => res.json())
.then(data => {
    serviceSelect.innerHTML = '<option value="" disabled selected hidden>Choose service</option>';

    data.forEach(service => {
        let option = document.createElement("option");
        option.value = service.service_id;
        option.text = service.service_name;
        serviceSelect.add(option);
    });
    
});

serviceSelect.addEventListener("change", function () {

    const serviceId = this.value;

    fetch(`../php/get_lawyers.php?service_id=${serviceId}`)
    .then(res => res.json())
    .then(data => {

        lawyerSelect.innerHTML = '<option value="" disabled selected hidden>Choose Lawyer</option>';
        lawyerFees = {};

        data.forEach(lawyer => {
            let option = document.createElement("option");
            option.value = lawyer.lawyer_id;
            option.text = lawyer.name;
            lawyerSelect.add(option);

            lawyerFees[lawyer.lawyer_id] = lawyer.consultation_fee;
        });

        feeInput.value = "";
    });

});
   

