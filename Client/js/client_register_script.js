document.getElementById("registerForm").addEventListener("submit", function(e){
    e.preventDefault();

    const password = document.getElementById("password").value;
    const confirm_password = document.getElementById("confirm_password").value;
    const agreeElement = document.getElementById("agree");

    if(!agreeElement){
        alert("Terms checkbox not found");
        return;
    }

    const agree = agreeElement.checked;

    // Check if passwords match
    if(password !== confirm_password){
        alert("Passwords do not match!");
        return;
    }

    // Strong password validation
    // At least 8 characters, 1 uppercase, 1 lowercase, 1 number, 1 special char
    const strongPasswordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
    if(!strongPasswordPattern.test(password)){
        alert("Password must be at least 8 characters and include uppercase, lowercase, number, and special character.");
        return;
    }

    // Terms checkbox
    if(!agree){
        alert("You must accept the terms and conditions.");
        return;
    }

    // DOB validation: must not be future date
    const dob = document.getElementById("dob").value;
    const today = new Date();
    const dobDate = new Date(dob);

    if(dobDate > today){
        alert("Date of birth cannot be in the future!");
        return;
    }

    // Prepare registration data
    const registrationData = {
        first_name: document.getElementById("first_name").value,
        last_name: document.getElementById("last_name").value,
        nic: document.getElementById("nic").value,
        dob: dob,
        address: document.getElementById("address").value,
        permanent_address: document.getElementById("permanent_address").value,
        gender: document.getElementById("gender").value,
        occupation: document.getElementById("occupation").value,
        mobile_no: document.getElementById("mobile_no").value,
        email: document.getElementById("email").value,
        user_name: document.getElementById("user_name").value,
        password: password,
        confirm_password: confirm_password,
        term_accepted: agree ? 1 : 0
    };

    // Send to server
    fetch("/Project/Client/php/register.php", {
        method: "POST",
        headers: {
            "Content-Type":"application/json"
        },
        body: JSON.stringify(registrationData)
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === "success"){
            alert("Registration successful!");
            window.location.href = "login.html";
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Something went wrong");
    });

});