document.getElementById("resetPasswordForm").addEventListener("submit", function(e){
    e.preventDefault();

    const otp = document.getElementById("otp").value;
    const newPass = document.getElementById("newPassword").value;
    const confirmPass = document.getElementById("confirmPassword").value;
    const messageEl = document.getElementById("message");
    messageEl.textContent = "";

    // Strong password check
    const strongPass = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;
    if(!strongPass.test(newPass)){
        messageEl.textContent = "Password must be 8+ chars, include uppercase, number, and special char";
        messageEl.style.color = "red";
        return;
    }

    if(newPass !== confirmPass){
        messageEl.textContent = "Passwords do not match!";
        messageEl.style.color = "red";
        return;
    }

    fetch("/Project/Client/php/reset_password.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ otp, newPass })
    })
    .then(res => res.json())
    .then(data => {
        messageEl.style.color = data.status === "success" ? "green" : "red";
        messageEl.textContent = data.message;
        if(data.status === "success") setTimeout(()=>window.location.href="login.html",2000);
    })
    .catch(err => {
        console.error(err);
        messageEl.textContent = "Something went wrong!";
        messageEl.style.color = "red";
    });
});