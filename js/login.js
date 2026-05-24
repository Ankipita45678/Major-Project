document.addEventListener("DOMContentLoaded", function () {
    const tabs = document.querySelectorAll(".tabs a");
    const roleInput = document.getElementById("role-input");
    const loginForm = document.getElementById("login-form");
    const loginButton = document.getElementById("login-btn");

    let selectedRole = "doctor"; // Default selection

    // ==============================
    // ROLE SELECTION HANDLER
    // ==============================
    tabs.forEach(tab => {
        tab.addEventListener("click", function (event) {
            event.preventDefault();

            // Remove active class from all tabs
            tabs.forEach(t => t.classList.remove("active"));

            // Activate current tab
            this.classList.add("active");

            // Extract role
            selectedRole = this.classList[0];

            // Set hidden input for backend
            if (roleInput) {
                roleInput.value = selectedRole;
            }
        });
    });

    // ==============================
    // LOGIN BUTTON HANDLER
    // ==============================
    loginButton.addEventListener("click", function () {
        // Role input already set — no JS form blocking
        // All roles now go through login.php
    });

    // ==============================
    // TOGGLE LOGIN/REGISTER VIEW
    // ==============================
    document.getElementById('show-register').addEventListener('click', function (e) {
        e.preventDefault();
        document.getElementById('login-box').style.display = 'none';
        document.getElementById('register-box').style.display = 'block';
        document.querySelector('.banner').style.display = 'block';
    });

    document.getElementById('show-login').addEventListener('click', function (e) {
        e.preventDefault();
        document.getElementById('register-box').style.display = 'none';
        document.getElementById('login-box').style.display = 'block';
        document.querySelector('.banner').style.display = 'none';
    });
    

    // ==============================
    // PASSWORD TOGGLE FUNCTION
    // ==============================
    window.togglePassword = function () {
        const passwordInput = document.getElementById("password");
        const toggleIcon = document.querySelector(".toggle-password");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    };
});
