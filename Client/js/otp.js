const inputs = document.querySelectorAll(".otp-inputs input");

// Move focus automatically
inputs.forEach((input, index) => {
    input.addEventListener("keyup", (e) => {

        if (e.target.value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }

        if (e.key === "Backspace" && index > 0) {
            inputs[index - 1].focus();
        }
    });
});

document.getElementById("verifyBtn").addEventListener("click", function () {

    let otp = "";
    inputs.forEach(input => otp += input.value);

    // VALIDATE OTP LENGTH
    if (otp.length !== 6) {
        alert("Please enter the 6-digit OTP.");
        return;
    }

    fetch("/Project/Client/php/otp_verification.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ otp: otp })
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === "success") {
            alert("OTP Verified Successfully!");
            window.location.href = "/Project/Client/html/client_dashboard.html";
        } else {
            alert(data.message);
        }

    })
    .catch(err => {
        console.error(err);
        alert("Technical error. Try again.");
    });

});