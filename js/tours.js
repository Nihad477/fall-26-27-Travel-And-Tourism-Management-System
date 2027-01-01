

function loadTours() {
    let url = "api/tours.php?mine=1" +
        "&q=" + encodeURIComponent(document.getElementById("tourSearch").value) +
        "&tag=" + encodeURIComponent(document.getElementById("tagFilter").value) +
        "&level=" + encodeURIComponent(document.getElementById("levelFilter").value);

    fetch(url)
        .then(function (response) {
            if (!response.ok) {
                throw new Error("status " + response.status);
            }
            return response.json();
        })
        .then(showTours)
        .catch(function () {
            document.getElementById("tourCount").textContent = "The tours could not be loaded. Reload the page.";
        });
}

function makeElement(tag, className, text) {
    let element = document.createElement(tag);
    element.className = className;
    element.textContent = text;
    return element;
}

function showTours(tours) {
    let holder = document.getElementById("tourCards");
    holder.innerHTML = "";

    for (let i = 0; i < tours.length; i++) {
        let t = tours[i];
        let card = makeElement("article", "tour-card", "");
        card.appendChild(makeElement("div", "tour-band band-" + t.tag, t.tag + " · " + t.days + " day(s)"));

        let body = makeElement("div", "tour-body", "");
        body.appendChild(makeElement("h3", "", t.name));
        body.appendChild(makeElement("p", "muted", t.city + " · " + t.level + " · " + t.seats + " seats"));
        body.appendChild(makeElement("span", "tour-price", money(Number(t.price))));
        body.appendChild(makeElement("p", "muted", t.bookings + " booking(s)"));

        let edit = makeElement("a", "btn btn-light btn-mini", "Edit");
        edit.href = "index.php?page=tours&edit=" + t.tour_id;
        body.appendChild(edit);
        body.appendChild(document.createTextNode(" "));
        body.appendChild(deleteForm(t.tour_id, t.name));

        card.appendChild(body);
        holder.appendChild(card);
    }

    if (tours.length === 0) {
        holder.appendChild(makeElement("p", "", "No tours match."));
    }
    document.getElementById("tourCount").textContent = tours.length + " tour(s)";
}

function deleteForm(tourId, name) {
    let form = document.createElement("form");
    form.method = "post";
    form.action = "index.php?page=tours";
    form.style.display = "inline";
    form.onsubmit = function () {
        return confirm("Delete the tour " + name + "?");
    };

    let token = document.createElement("input");
    token.type = "hidden";
    token.name = "csrf";
    token.value = document.getElementById("csrfToken").value;

    let id = document.createElement("input");
    id.type = "hidden";
    id.name = "delete_id";
    id.value = tourId;

    form.appendChild(token);
    form.appendChild(id);
    form.appendChild(makeElement("button", "btn btn-danger btn-mini", "Delete"));
    return form;
}

function countSummary() {
    let length = document.getElementById("tourSummary").value.length;
    document.getElementById("summaryCount").textContent = length + " / 200";
}

function isNumberBetween(text, min, max) {
    return text !== "" && isDigitsOnly(text) && Number(text) >= min && Number(text) <= max;
}

function checkTourForm() {
    clearErrors("tourForm");
    let valid = true;
    let name = document.getElementById("tourName").value.trim();
    let summary = document.getElementById("tourSummary").value.trim();

    if (name.length < 5 || name.length > 60) {
        showError("tourName", "Name needs 5 to 60 characters.");
        valid = false;
    }
    if (document.getElementById("tourCity").value === "") {
        showError("tourCity", "Choose a city.");
        valid = false;
    }
    if (document.getElementById("tourTag").value === "") {
        showError("tourTag", "Choose a type.");
        valid = false;
    }
    if (!isNumberBetween(document.getElementById("tourDays").value, 1, 15)) {
        showError("tourDays", "1 to 15 days.");
        valid = false;
    }
    if (!isNumberBetween(document.getElementById("tourSeats").value, 1, 40)) {
        showError("tourSeats", "1 to 40 seats.");
        valid = false;
    }
    if (!isNumberBetween(document.getElementById("tourPrice").value, 500, 100000)) {
        showError("tourPrice", "Price must be 500 to 1,00,000 taka.");
        valid = false;
    }
    if (summary.length < 20) {
        showError("tourSummary", "Write at least 20 characters.");
        valid = false;
    }

    if (!valid) {
        toast("Please fix the highlighted fields.", true);
    }
    return valid;
}

document.getElementById("tourSearch").oninput = loadTours;
document.getElementById("tagFilter").onchange = loadTours;
document.getElementById("levelFilter").onchange = loadTours;
loadTours();
