function togglePassword() {
    const password = document.getElementById("password");
    const toggle = document.getElementById("togglePassword");
    if (password.type === "password") {
        password.type = "text";
        toggle.textContent = "Hide Password";
    } else {
        password.type = "password";
        toggle.textContent = "Show Password";
    }
}