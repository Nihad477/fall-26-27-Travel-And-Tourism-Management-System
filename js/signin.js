

function togglePassword() {
    let pass = document.getElementById("loginPass");
    let button = document.getElementById("peekBtn");
    if (pass.type === "password") {
        pass.type = "text";
        button.textContent = "Hide password";
    } else {
        pass.type = "password";
        button.textContent = "Show password";
    }
}

function validateSignin() {
    clearErrors("signinForm");
    let valid = true;

    if (isEmpty(document.getElementById("loginId").value.trim())) {
        showError("loginId", "Please type your username or email.");
        valid = false;
    }
    if (isEmpty(document.getElementById("loginPass").value)) {
        showError("loginPass", "Please type your password.");
        valid = false;
    }
    return valid;          
}
