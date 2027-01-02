/* =====================================================================
   seats.js  -  Bus Seat Map (service provider, Member 4)
   ---------------------------------------------------------------------
   Clicking free seats marks them (up to 4) and writes them into the
   hidden field "seats" as "3,4,7". The form then goes to PHP, which
   checks everything again and saves all seats in one transaction.
   ===================================================================== */

const MAX_SEATS = 4;
let pickedSeats = [];

function pickSeat(button, seat) {
    let index = pickedSeats.indexOf(seat);
    if (index !== -1) {
        pickedSeats = removeAt(pickedSeats, index);
        button.className = "seat";
    } else if (pickedSeats.length >= MAX_SEATS) {
        toast("One passenger can buy up to " + MAX_SEATS + " seats.", true);
    } else {
        pickedSeats.push(seat);
        button.className = "seat picked";
    }
    showPicked();
}

// (Not called clearSeats: inside the form that name means the button with id="clearSeats")
function clearPicked() {
    pickedSeats = [];
    let picked = document.getElementById("seatGrid").getElementsByClassName("picked");
    // The list shrinks while we change it, so always take the first one
    while (picked.length > 0) {
        picked[0].className = "seat";
    }
    showPicked();
}

function showPicked() {
    let fare = Number(document.getElementById("fare").value);
    document.getElementById("seatList").value = pickedSeats.join(",");
    document.getElementById("pickedText").textContent = pickedSeats.length > 0 ? pickedSeats.join(", ") : "none";
    document.getElementById("fareLine").textContent =
        "Fare: " + pickedSeats.length + " x " + money(fare) + " = " + money(pickedSeats.length * fare);
}

function checkTickets() {
    clearErrors("ticketForm");
    document.getElementById("seatGridError").textContent = "";
    let name = document.getElementById("passenger").value.trim();
    let phone = document.getElementById("passPhone").value.trim();
    let valid = true;

    if (pickedSeats.length === 0) {
        document.getElementById("seatGridError").textContent = "Click at least one free seat on the map.";
        valid = false;
    }
    if (name.length < 3 || name.length > 40 || !onlyHas(name, LETTERS + " .")) {
        showError("passenger", "Write the passenger's name (letters only).");
        valid = false;
    }
    if (!isPhoneBD(phone)) {
        showError("passPhone", "Use an 11-digit number like 01712345678.");
        valid = false;
    }
    return valid;
}

/* ---------- Start: seats that PHP sent back after an error stay picked ---------- */
let saved = document.getElementById("seatList").value;
if (saved !== "") {
    let parts = saved.split(",");
    for (let i = 0; i < parts.length; i++) {
        pickedSeats.push(Number(parts[i]));
    }
}
showPicked();
