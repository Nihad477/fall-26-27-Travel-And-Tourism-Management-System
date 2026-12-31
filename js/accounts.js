/* =====================================================================
   accounts.js  -  Accounts page (admin)
   ---------------------------------------------------------------------
   1. Live search: fetch() asks api/accounts.php for JSON and the table
      is built again, without reloading the page (AJAX).
   2. The Add / Edit form is checked here first. PHP checks it again.
   Text from the database goes in with textContent, never innerHTML,
   so a name like <script> is shown as text and never runs (XSS).
   ===================================================================== */

function roleLabel(role) {
    if (role === "Guide") {
        return "Tour Guide";
    }
    if (role === "Provider") {
        return "Service Provider";
    }
    return role;
}

/* ---------- 1. READ + SEARCH ---------- */

function loadAccounts() {
    let url = "api/accounts.php" +
        "?q=" + encodeURIComponent(document.getElementById("accSearch").value) +
        "&role=" + encodeURIComponent(document.getElementById("roleFilter").value) +
        "&status=" + encodeURIComponent(document.getElementById("statusFilter").value);

    fetch(url)
        .then(function (response) {
            if (!response.ok) {
                throw new Error("status " + response.status);
            }
            return response.json();
        })
        .then(showAccounts)
        .catch(function () {
            document.getElementById("accCount").textContent = "The accounts could not be loaded. Reload the page.";
        });
}

// Adds one <td> with plain text to a row and returns it
function addCell(row, text) {
    let cell = document.createElement("td");
    cell.textContent = text;
    row.appendChild(cell);
    return cell;
}

function showAccounts(accounts) {
    let tbody = document.getElementById("accRows");
    tbody.innerHTML = "";

    for (let i = 0; i < accounts.length; i++) {
        let a = accounts[i];
        let row = document.createElement("tr");

        // Name in bold, email under it
        let nameCell = addCell(row, "");
        let name = document.createElement("strong");
        name.textContent = a.full_name;
        let email = document.createElement("span");
        email.className = "muted";
        email.textContent = a.email;
        nameCell.appendChild(name);
        nameCell.appendChild(document.createElement("br"));
        nameCell.appendChild(email);

        addCell(row, a.username);
        addCell(row, roleLabel(a.role));
        addCell(row, "").innerHTML = statusTag(a.status);    // status is one of our ENUM words
        addCell(row, a.joined);

        let actions = addCell(row, "");
        actions.appendChild(editLink(a.user_id));
        actions.appendChild(document.createTextNode(" "));
        actions.appendChild(deleteForm(a.user_id, a.full_name));

        tbody.appendChild(row);
    }

    if (accounts.length === 0) {
        let row = document.createElement("tr");
        let cell = addCell(row, "No account matches your search.");
        cell.colSpan = 6;
        tbody.appendChild(row);
    }
    document.getElementById("accCount").textContent = "Showing " + accounts.length + " account(s)";
}

function editLink(userId) {
    let link = document.createElement("a");
    link.href = "index.php?page=accounts&edit=" + userId;
    link.className = "btn btn-light btn-mini";
    link.textContent = "Edit";
    return link;
}

// Deleting changes data, so it is a POST form with the CSRF token, not a link
function deleteForm(userId, fullName) {
    let form = document.createElement("form");
    form.method = "post";
    form.action = "index.php?page=accounts";
    form.style.display = "inline";
    form.onsubmit = function () {
        return confirm("Delete the account of " + fullName + "?");
    };

    let token = document.createElement("input");
    token.type = "hidden";
    token.name = "csrf";
    token.value = document.getElementById("csrfToken").value;

    let id = document.createElement("input");
    id.type = "hidden";
    id.name = "delete_id";
    id.value = userId;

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

function checkAccountForm() {
    clearErrors("accountForm");
    let ok = true;

    let fullName = document.getElementById("accName").value.trim();
    let username = document.getElementById("accUser").value.trim();
    let email = document.getElementById("accEmail").value.trim();
    let password = document.getElementById("accPass").value;
    let role = document.getElementById("accRole").value;
    let isEdit = document.getElementById("isEdit").value === "1";

    if (fullName.length < 3 || fullName.length > 60 || !onlyHas(fullName, LETTERS + " .-'")) {
        showError("accName", "3 to 60 letters, spaces or dots.");
        ok = false;
    }
    if (!isUsername(username, 4, 15)) {
        showError("accUser", "4 to 15 letters, numbers or _.");
        ok = false;
    }
    if (!isEmail(email)) {
        showError("accEmail", "Write a valid email.");
        ok = false;
    }
    // When editing, an empty password keeps the old one
    if ((!isEdit || password !== "") && password.length < 6) {
        showError("accPass", "At least 6 characters.");
        ok = false;
    }
    if (role === "") {
        showError("accRole", "Choose a role.");
        ok = false;
    }

    if (!ok) {
        toast("Please fix the highlighted fields.", true);
    }
    return ok;            // false stops the form, true sends it to PHP
}

/* ---------- Start ---------- */
document.getElementById("accSearch").oninput = loadAccounts;
document.getElementById("roleFilter").onchange = loadAccounts;
document.getElementById("statusFilter").onchange = loadAccounts;
loadAccounts();
