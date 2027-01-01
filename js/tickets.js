/* =====================================================================
   tickets.js  -  Support Tickets (admin)
   ---------------------------------------------------------------------
   1. READ:   fetch() GETs api/tickets.php and builds the ticket cards.
   2. UPDATE: changing a status SENDS JSON with fetch() POST:
              {"ticket_id": 3, "status": "Resolved", "csrf": "..."}
              The page is not reloaded; the tiles update from the answer.
   Text from the database goes in with textContent (no XSS).
   ===================================================================== */

const TICKET_STATUSES = ["Open", "In Progress", "Resolved"];

/* ---------- 1. READ + SEARCH ---------- */

function loadTickets() {
    let url = "api/tickets.php" +
        "?q=" + encodeURIComponent(document.getElementById("ticketSearch").value) +
        "&status=" + encodeURIComponent(document.getElementById("ticketStatus").value) +
        "&priority=" + encodeURIComponent(document.getElementById("ticketPriority").value);

    fetch(url)
        .then(function (response) {
            if (!response.ok) {
                throw new Error("status " + response.status);
            }
            return response.json();
        })
        .then(function (answer) {
            showCounts(answer.counts);
            showTickets(answer.tickets);
        })
        .catch(function () {
            document.getElementById("ticketList").textContent = "Tickets could not be loaded. Reload the page.";
        });
}

function showCounts(counts) {
    document.getElementById("tOpen").textContent = counts.open;
    document.getElementById("tProgress").textContent = counts.progress;
    document.getElementById("tResolved").textContent = counts.resolved;
    document.getElementById("tHigh").textContent = counts.high_open;
}

// A new element with a class and plain text
function makeElement(tag, className, text) {
    let element = document.createElement(tag);
    element.className = className;
    element.textContent = text;
    return element;
}

function showTickets(tickets) {
    let list = document.getElementById("ticketList");
    list.innerHTML = "";

    for (let i = 0; i < tickets.length; i++) {
        let t = tickets[i];
        let card = makeElement("div", "item-card " + t.priority, "");

        let top = makeElement("div", "item-row", "");
        top.appendChild(makeElement("h4", "", "#" + t.ticket_id + " " + t.subject));
        top.appendChild(makeElement("span", "tag grey", t.priority));
        card.appendChild(top);

        card.appendChild(makeElement("p", "", t.message));

        let bottom = makeElement("div", "item-row", "");
        bottom.appendChild(makeElement("span", "muted", "From " + t.sender + " · " + t.created));

        let actions = makeElement("span", "", "");
        actions.appendChild(statusSelect(t.ticket_id, t.status));
        if (t.status === "Resolved") {
            actions.appendChild(document.createTextNode(" "));
            actions.appendChild(removeForm(t.ticket_id));
        }
        bottom.appendChild(actions);
        card.appendChild(bottom);

        list.appendChild(card);
    }

    if (tickets.length === 0) {
        list.appendChild(makeElement("p", "muted", "No tickets match."));
    }
}

// The status dropdown of one ticket
function statusSelect(ticketId, current) {
    let select = document.createElement("select");
    select.setAttribute("aria-label", "Status of ticket " + ticketId);
    for (let i = 0; i < TICKET_STATUSES.length; i++) {
        let option = document.createElement("option");
        option.textContent = TICKET_STATUSES[i];
        if (TICKET_STATUSES[i] === current) {
            option.selected = true;
        }
        select.appendChild(option);
    }
    select.onchange = function () {
        changeStatus(ticketId, select.value);
    };
    return select;
}

// Removing a resolved ticket is a normal POST form with the CSRF token
function removeForm(ticketId) {
    let form = document.createElement("form");
    form.method = "post";
    form.action = "index.php?page=tickets";
    form.style.display = "inline";
    form.onsubmit = function () {
        return confirm("Remove ticket #" + ticketId + "?");
    };

    let token = document.createElement("input");
    token.type = "hidden";
    token.name = "csrf";
    token.value = document.getElementById("csrfToken").value;

    let id = document.createElement("input");
    id.type = "hidden";
    id.name = "delete_id";
    id.value = ticketId;

    form.appendChild(token);
    form.appendChild(id);
    form.appendChild(makeElement("button", "btn btn-danger btn-mini", "Remove"));
    return form;
}

/* ---------- 2. UPDATE: send JSON with fetch() POST ---------- */

function changeStatus(ticketId, status) {
    let body = {
        ticket_id: ticketId,
        status: status,
        csrf: document.getElementById("csrfToken").value
    };

    fetch("api/tickets.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(body)
    })
        .then(function (response) {
            return response.json().then(function (answer) {
                if (!response.ok) {
                    throw new Error(answer.error);
                }
                return answer;
            });
        })
        .then(function (answer) {
            toast(answer.message);
            loadTickets();                 // the Remove button appears for resolved tickets
        })
        .catch(function (error) {
            toast(error.message, true);
            loadTickets();
        });
}

/* ---------- Start ---------- */
document.getElementById("ticketSearch").oninput = loadTickets;
document.getElementById("ticketStatus").onchange = loadTickets;
document.getElementById("ticketPriority").onchange = loadTickets;
loadTickets();
