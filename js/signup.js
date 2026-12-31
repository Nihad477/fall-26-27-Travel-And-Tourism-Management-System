/* =====================================================================
   signup.js  -  Create account page (Member 4)
   ---------------------------------------------------------------------
   1. The role cards show the right extra fields and side photo.
   2. Password strength bar.
   3. Live username check: XMLHttpRequest asks api/usernames.php
      while the user types (AJAX, the page is not reloaded).
   4. The whole form is checked before it is sent. PHP checks it again.
   ===================================================================== */

let usernameIsTaken = false;       // the last answer of the live check

/* ---------- 1. Role cards ---------- */

function showRolePart() {
    let role = radioValue("role");
    let roles = ["Traveller", "Guide", "Provider"];
    let parts = ["travelerPart", "guidePart", "providerPart"];

    for (let i = 0; i < roles.length; i++) {
        let part = document.getElementById(parts[i]);
        if (roles[i] === role) {
            part.className = "";
        } else {
            part.className = "hidden";
        }
    }

    let photo = document.getElementById("sidePhoto");
    switch (role) {
        case "Guide":
            photo.src = "images/side-guide.jpg";
            photo.alt = "Tour guide showing a map to a group";
            break;
        case "Provider":
            photo.src = "images/side-provider.jpg";
            photo.alt = "Hotel room with a big bed and a city view";
            break;
        default:
            photo.src = "images/side-traveller.jpg";
            photo.alt = "Traveller with a backpack at the beach";
    }

    let cards = document.getElementsByClassName("role-option");
    let radios = document.getElementsByName("role");
    for (let i = 0; i < cards.length; i++) {
        if (radios[i].checked) {
            cards[i].className = "role-option picked";
        } else {
            cards[i].className = "role-option";
        }
    }
}

/* ---------- 2. Password strength ---------- */

function checkStrength() {
    let pass = document.getElementById("password").value;
    let points = 0;

    if (pass.length >= 8) {
        points = points + 1;
    }
    if (hasAny(pass, CAPITALS) && hasAny(pass, "abcdefghijklmnopqrstuvwxyz")) {
        points = points + 1;
    }
    if (hasAny(pass, DIGITS)) {
        points = points + 1;
    }
    if (!onlyHas(pass, LETTERS + DIGITS) && pass.length > 0) {
        points = points + 1;
    }

    let words = ["Too short", "Weak", "Okay", "Good", "Strong"];
    let colours = ["#e5484d", "#e5484d", "#f2b134", "#4a90d9", "#3bb273"];
    document.getElementById("strengthFill").style.width = (points * 25) + "%";
    document.getElementById("strengthFill").style.background = colours[points];
    document.getElementById("strengthText").textContent = "Strength: " + words[points];
}

/* ---------- 3. Live username check (XMLHttpRequest) ---------- */

function checkUsername() {
    let username = document.getElementById("userName").value.trim();
    let line = document.getElementById("userNameCheck");
    document.getElementById("userNameError").textContent = "";
    usernameIsTaken = false;

    if (username.length < 4) {
        line.textContent = "";
        return;
    }

    let request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        // readyState 4 = the answer has fully arrived
        if (request.readyState === 4 && request.status === 200) {
            let answer = JSON.parse(request.responseText);
            usernameIsTaken = !answer.available;
            line.textContent = answer.message;
            line.style.color = answer.available ? "#1f7a48" : "#a42a2e";
        }
    };
    request.open("GET", "api/usernames.php?username=" + encodeURIComponent(username), true);
    request.send();
}

/* ---------- 4. Check the whole form ---------- */

function ageFrom(birthDate) {
    return Math.floor(daysBetween(birthDate, todayDate()) / 365.25);
}

function validateSignup() {
    clearErrors("signupForm");
    document.getElementById("rolePickerError").textContent = "";

    let role = radioValue("role");
    let fullName = document.getElementById("fullName").value.trim();
    let userName = document.getElementById("userName").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let birthDate = document.getElementById("birthDate").value;
    let password = document.getElementById("password").value;
    let confirmPass = document.getElementById("confirmPass").value;
    let valid = true;

    if (role === "") {
        document.getElementById("rolePickerError").textContent = "Please choose how you want to join.";
        valid = false;
    }
    if (fullName.length < 3 || fullName.length > 60 || !onlyHas(fullName, LETTERS + " .-'")) {
        showError("fullName", "Write your full name: 3 to 60 letters, spaces and dots.");
        valid = false;
    }
    if (!isUsername(userName, 4, 15)) {
        showError("userName", "4 to 15 letters, numbers or _ (no spaces).");
        valid = false;
    } else if (usernameIsTaken) {
        showError("userName", "This username is taken. Try another one.");
        valid = false;
    }
    if (!isEmail(email)) {
        showError("email", "Write a valid email like name@mail.com.");
        valid = false;
    }
    if (!isPhoneBD(phone)) {
        showError("phone", "Use an 11-digit number like 01712345678.");
        valid = false;
    }
    if (isEmpty(birthDate)) {
        showError("birthDate", "Please pick your date of birth.");
        valid = false;
    } else {
        let minAge = 18;
        if (role === "Traveller") {
            minAge = 12;
        }
        if (ageFrom(birthDate) < minAge) {
            showError("birthDate", "You must be at least " + minAge + " years old for this role.");
            valid = false;
        }
    }
    if (password.length < 8) {
        showError("password", "Password needs at least 8 characters.");
        valid = false;
    } else if (!hasAny(password, DIGITS)) {
        showError("password", "Add at least one number to your password.");
        valid = false;
    }
    if (confirmPass !== password || isEmpty(confirmPass)) {
        showError("confirmPass", "Both passwords must be the same.");
        valid = false;
    }

    if (role === "Traveller") {
        if (isEmpty(document.getElementById("homeCity").value)) {
            showError("homeCity", "Choose your home city.");
            valid = false;
        }
        if (checkedValues("trip_types[]").length === 0) {
            showError("tripTypes", "Pick at least one kind of trip.");
            valid = false;
        }
    }

    if (role === "Guide") {
        if (!isCode(document.getElementById("licenseNo").value.trim().toUpperCase(), "TG-", 5)) {
            showError("licenseNo", "Licence looks like TG-12345.");
            valid = false;
        }
        let years = document.getElementById("yearsExp").value;
        if (isEmpty(years) || !isDigitsOnly(years) || Number(years) > 40) {
            showError("yearsExp", "Write a number from 0 to 40.");
            valid = false;
        }
        if (isEmpty(document.getElementById("region").value)) {
            showError("region", "Choose your main region.");
            valid = false;
        }
        if (checkedValues("languages[]").length === 0) {
            showError("languages", "Pick at least one language.");
            valid = false;
        }
    }

    if (role === "Provider") {
        if (document.getElementById("businessName").value.trim().length < 3) {
            showError("businessName", "Write your business name.");
            valid = false;
        }
        if (!isCode(document.getElementById("tradeNo").value.trim().toUpperCase(), "TRD-", 6)) {
            showError("tradeNo", "Trade licence looks like TRD-123456.");
            valid = false;
        }
        if (radioValue("offer_type") === "") {
            showError("partnerType", "Tell us what you offer.");
            valid = false;
        }
        if (document.getElementById("address").value.trim().length < 10) {
            showError("address", "Write the full address (at least 10 characters).");
            valid = false;
        }
    }

    if (!document.getElementById("agree").checked) {
        showError("agreeBox", "You need to accept the terms.");
        valid = false;
    }

    let notice = document.getElementById("signupNotice");
    if (!valid) {
        notice.textContent = "Some fields need your attention.";
        notice.className = "notice bad";
        window.scrollTo(0, 0);
    }
    return valid;          // false stops the form, true sends it to PHP
}

/* ---------- Start ---------- */
let roleRadios = document.getElementsByName("role");
for (let i = 0; i < roleRadios.length; i++) {
    roleRadios[i].onchange = showRolePart;
}
document.getElementById("password").oninput = checkStrength;
document.getElementById("userName").oninput = checkUsername;
