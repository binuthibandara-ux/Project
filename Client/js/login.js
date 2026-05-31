document.addEventListener("DOMContentLoaded", function () {

    const loginForm = document.getElementById("loginForm");
    const usernameField = document.getElementById("username");
    const passwordField = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");
    const toggleIcon = document.getElementById("toggleIcon");

    if (!loginForm || !usernameField || !passwordField) return;

    // show / hide password
    if (togglePassword && toggleIcon) {
        togglePassword.addEventListener("click", function () {

            const type = passwordField.type === "password" ? "text" : "password";
            passwordField.type = type;

            toggleIcon.classList.toggle("fa-eye");
            toggleIcon.classList.toggle("fa-eye-slash");
        });
    }

    loginForm.addEventListener("submit", function (e) {

        e.preventDefault();

        const username = usernameField.value.trim();
        const password = passwordField.value;

        if (!username || !password) {
            alert("Please enter both username and password!");
            return;
        }

        const loginBtn = document.querySelector(".login-btn");

        if (loginBtn) {
            loginBtn.textContent = "Verifying...";
            loginBtn.disabled = true;
        }

        fetch('/Project/Client/php/login.php', {  
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                username: username,
                password: password
            })
        })

        .then(response => response.json())

        .then(result => {

            if (result.status === "success") {
                const nextPage = result.next;

                if (nextPage) {
                    window.location.href = nextPage;
                    return;
                }

                if (result.role === "Client") {
                    window.location.href = "/Project/Client/html/otp.html";
                } else if (result.role === "Lawyer") {
                    window.location.href = "/Project/Lawyer/php/dashboard.php";
                } else if (result.role === "Admin") {
                    window.location.href = "/Project/Admin/html/adminstyle.html";
                }

            } 
            else {

                alert("Login Failed: " + result.message);

                if (loginBtn) {
                    loginBtn.textContent = "Login";
                    loginBtn.disabled = false;
                }
            }
        })

        .catch(error => {

            console.error("Fetch Error:", error);

            alert("Technical error. Please try again.");

            if (loginBtn) {
                loginBtn.textContent = "Login";
                loginBtn.disabled = false;
            }
        });

    });

});