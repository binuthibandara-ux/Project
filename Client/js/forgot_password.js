document.getElementById("forgotPasswordForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const email = document.getElementById("email").value;
    const messageEl = document.getElementById("message");
    messageEl.textContent = "Processing...";
    messageEl.style.color = "black";

    const formData = new FormData();
    formData.append("email", email);

    fetch("/Project/Client/php/forgot_password.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === "success") {
            messageEl.style.color = "green";
            messageEl.textContent = "OTP sent! Redirecting to reset password page...";
            
            // Redirect to reset password page and pass email in query string
            setTimeout(() => {
                window.location.href = `reset_password.html?email=${encodeURIComponent(email)}`;
            }, 1500);

        } else {
            messageEl.style.color = "red";
            messageEl.textContent = data.message;
        }
    })
    .catch(err => {
        console.error(err);
        messageEl.style.color = "red";
        messageEl.textContent = "Something went wrong!";
    });
});