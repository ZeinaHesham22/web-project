document.addEventListener("DOMContentLoaded", () => {

    // 1. Get HTML Elements
    const form = document.getElementById("create-user-form");

    const fullName = document.getElementById("full-name");
    const email = document.getElementById("email");
    const employeeId = document.getElementById("employee-id");
    const department = document.getElementById("department");

    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm-password");

    const feedback = document.getElementById("form-feedback");


    // 2. Password Matching
    function checkPasswords() {

        confirmPassword.setCustomValidity(
            confirmPassword.value && confirmPassword.value !== password.value
                ? "Passwords do not match."
                : ""
        );
    }

    password.addEventListener("input", checkPasswords);
    confirmPassword.addEventListener("input", checkPasswords);


    // 3. Show / Hide Password
    function addPasswordToggle(input) {

        const wrapper = document.createElement("div");

        wrapper.style.position = "relative";

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        input.style.paddingRight = "45px";

        const toggle = document.createElement("button");

        toggle.type = "button";
        toggle.innerHTML = '<i class="bi bi-eye"></i>';
        toggle.setAttribute("aria-label", "Show password");

        toggle.style.position = "absolute";
        toggle.style.right = "12px";
        toggle.style.top = "50%";
        toggle.style.transform = "translateY(-50%)";
        toggle.style.border = "none";
        toggle.style.background = "transparent";
        toggle.style.color = "#6b7a90";
        toggle.style.cursor = "pointer";
        toggle.style.fontSize = "18px";

        wrapper.appendChild(toggle);

        toggle.addEventListener("click", () => {

            const isHidden = input.type === "password";

            input.type = isHidden ? "text" : "password";

            toggle.innerHTML = isHidden
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

            toggle.setAttribute(
                "aria-label",
                isHidden ? "Hide password" : "Show password"
            );
        });
    }

    addPasswordToggle(password);
    addPasswordToggle(confirmPassword);


    // 4. Form Validation
    form.addEventListener("submit", (event) => {

        event.preventDefault();

        feedback.classList.remove("is-visible");

        // Trim text fields
        fullName.value = fullName.value.trim();
        email.value = email.value.trim();
        employeeId.value = employeeId.value.trim();

        // Validate Full Name
        fullName.setCustomValidity(
            fullName.value === ""
                ? "Please enter the employee's full name."
                : ""
        );

        // Validate Email
        email.setCustomValidity("");

        if (email.value === "") {
            email.setCustomValidity("Please enter a work email.");
        } else if (!email.checkValidity()) {
            email.setCustomValidity("Please enter a valid email.");
        }

        // Validate Employee ID
        employeeId.setCustomValidity(
            employeeId.value === ""
                ? "Please enter the employee ID."
                : ""
        );

        // Validate Department
        department.setCustomValidity(
            department.value === ""
                ? "Please select a department."
                : ""
        );

        // Validate Password
        password.setCustomValidity(
            password.value.length < 8
                ? "Password must contain at least 8 characters."
                : ""
        );

        // Validate Confirm Password
        checkPasswords();

        // Check Form
        if (!form.reportValidity()) {
            return;
        }

        // Success Message (Frontend Only)
        feedback.textContent =
            "Form validated successfully! Backend authentication will be added later.";

        feedback.classList.add("is-visible");
    });


    // 5. Clear Feedback When Editing
    form.addEventListener("input", () => {
        feedback.classList.remove("is-visible");
        feedback.textContent = "";
    });

    form.addEventListener("change", () => {
        feedback.classList.remove("is-visible");
        feedback.textContent = "";
    });

});
