// ========================================
// 1. Role Selection
// ========================================

const roleButtons = document.querySelectorAll(".role-option");
const selectedRole = document.getElementById("selected-role");

roleButtons.forEach((button) => {
    button.addEventListener("click", () => {

        // Remove active state from all buttons
        roleButtons.forEach((item) => {
            item.classList.remove("active");
            item.setAttribute("aria-pressed", "false");
        });

        // Activate selected button
        button.classList.add("active");
        button.setAttribute("aria-pressed", "true");

        // Update selected role
        selectedRole.value = button.dataset.role;
    });
});


// ========================================
// 2. Show / Hide Password
// ========================================

const passwordInput = document.getElementById("password");
const togglePassword = document.getElementById("toggle-password");

togglePassword.addEventListener("click", () => {

    const isPassword = passwordInput.type === "password";

    passwordInput.type = isPassword ? "text" : "password";

    togglePassword.innerHTML = isPassword
        ? '<i class="bi bi-eye-slash"></i>'
        : '<i class="bi bi-eye"></i>';

    togglePassword.setAttribute(
        "aria-label",
        isPassword ? "Hide password" : "Show password"
    );
});


// ========================================
// 3. Login Form Validation
// ========================================

const loginForm = document.querySelector(".login-form");
const emailInput = document.getElementById("email");

loginForm.addEventListener("submit", (event) => {

    const email = emailInput.value.trim();
    const password = passwordInput.value;

    // Check empty fields
    if (email === "" || password.trim() === "") {
        event.preventDefault();
        alert("Please enter your email and password.");
        return;
    }

    // Check email format
    if (!emailInput.checkValidity()) {
        event.preventDefault();
        alert("Please enter a valid email address.");
        emailInput.focus();
        return;
    }

    // Allow form submission to PHP
});


// ========================================
// 4. Forgot Password
// ========================================

const forgotPassword = document.getElementById("forgot-password");

forgotPassword.addEventListener("click", (event) => {

    event.preventDefault();

    alert(
        "If you forget your password, " +
        "please contact your system administrator."
    );
});