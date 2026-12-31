/* =====================================================================
   rooms.js  -  My Rooms page (service provider, Member 4)
   ---------------------------------------------------------------------
   1. Live search: fetch() asks api/rooms.php for JSON and the table is
      built again, without reloading the page (AJAX).
   2. The Add / Edit form is checked here first. PHP checks it again.
   Text from the database goes in with textContent (no XSS).
   ===================================================================== */

/* ---------- 1. READ + SEARCH ---------- */

function loadRooms() {
    let url = "api/rooms.php" +
        "?q=" + encodeURIComponent(document.getElementById("staySearch").value) +
        "&type=" + encodeURIComponent(document.getElementById("typeFilter").value) +
        "&status=" + encodeURIComponent(document.getElementById("openFilter").value);

    fetch(url)
        .then(function (response) {
            if (!response.ok) {
                throw new Error("status " + response.status);
            }
            return response.json();
        })
        .then(showRooms)
        .catch(function () {
            document.getElementById("stayCount").textContent = "The rooms could not be loaded. Reload the page.";
        });
}

// Adds one <td> with plain text to a row and returns it
function addCell(row, text) {
    let cell = document.createElement("td");
    cell.textContent = text;
    row.appendChild(cell);
    return cell;
}

function showRooms(rooms) {
    let tbody = document.getElementById("stayRows");
    tbody.innerHTML = "";

    for (let i = 0; i < rooms.length; i++) {
        let r = rooms[i];
        let row = document.createElement("tr");

        let nameCell = addCell(row, "");
        let name = document.createElement("strong");
        name.textContent = r.title;
        let type = document.createElement("span");
        type.className = "muted";
        type.textContent = r.room_type;
        nameCell.appendChild(name);
        nameCell.appendChild(document.createElement("br"));
        nameCell.appendChild(type);

        addCell(row, money(Number(r.price)));
        addCell(row, r.max_guests);
        addCell(row, r.facilities);
        addCell(row, "").innerHTML = statusTag(r.status);     // "Open" or "Closed" from our ENUM

        let actions = addCell(row, "");
        actions.appendChild(editLink(r.room_id));
        actions.appendChild(document.createTextNode(" "));
        actions.appendChild(deleteForm(r.room_id, r.title));

        tbody.appendChild(row);
    }

    if (rooms.length === 0) {
        let row = document.createElement("tr");
        let cell = addCell(row, "No rooms match.");
        cell.colSpan = 6;
        tbody.appendChild(row);
    }
    document.getElementById("stayCount").textContent =
        rooms.length + " of " + document.getElementById("roomTotal").value + " rooms";
}

function editLink(roomId) {
    let link = document.createElement("a");
    link.href = "index.php?page=rooms&edit=" + roomId;
    link.className = "btn btn-light btn-mini";
    link.textContent = "Edit";
    return link;
}

// Deleting changes data, so it is a POST form with the CSRF token, not a link
function deleteForm(roomId, title) {
    let form = document.createElement("form");
    form.method = "post";
    form.action = "index.php?page=rooms";
    form.style.display = "inline";
    form.onsubmit = function () {
        return confirm("Delete the room " + title + "?");
    };

    let token = document.createElement("input");
    token.type = "hidden";
    token.name = "csrf";
    token.value = document.getElementById("csrfToken").value;

    let id = document.createElement("input");
    id.type = "hidden";
    id.name = "delete_id";
    id.value = roomId;

    let button = document.createElement("button");
    button.type = "submit";
    button.className = "btn btn-danger btn-mini";
    button.textContent = "Delete";

    form.appendChild(token);
    form.appendChild(id);
    form.appendChild(button);
    return form;
}

/* ---------- 2. CREATE + UPDATE: check the form before it is sent ---------- */

function checkRoomForm() {
    clearErrors("stayForm");
    let valid = true;

    let title = document.getElementById("stayTitle").value.trim();
    let roomType = document.getElementById("stayType").value;
    let price = document.getElementById("stayPrice").value;
    let guests = document.getElementById("stayGuests").value;

    if (title.length < 4 || title.length > 50) {
        showError("stayTitle", "Room name needs 4 to 50 characters.");
        valid = false;
    }
    if (roomType === "") {
        showError("stayType", "Choose a room type.");
        valid = false;
    }
    if (!isDigitsOnly(price) || price === "" || Number(price) < 500 || Number(price) > 50000) {
        showError("stayPrice", "500 to 50,000 taka per night.");
        valid = false;
    }
    if (!isDigitsOnly(guests) || guests === "" || Number(guests) < 1 || Number(guests) > 8) {
        showError("stayGuests", "1 to 8 guests.");
        valid = false;
    }
    if (checkedValues("facilities[]").length === 0) {
        showError("facilityBox", "Tick at least one facility.");
        valid = false;
    }

    if (!valid) {
        toast("Please fix the highlighted fields.", true);
    }
    return valid;
}

/* ---------- Start ---------- */
document.getElementById("staySearch").oninput = loadRooms;
document.getElementById("typeFilter").onchange = loadRooms;
document.getElementById("openFilter").onchange = loadRooms;
loadRooms();
