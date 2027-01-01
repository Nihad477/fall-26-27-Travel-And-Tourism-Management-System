/* =====================================================================
   calendar.js  -  Room Calendar (service provider, Member 4)
   ---------------------------------------------------------------------
   Clicking a Free or Blocked night SENDS JSON with fetch() POST:
       {"room_id": 2, "night": "2027-01-05", "csrf": "..."}
   to api/nights.php. Only that one cell and the counters change;
   the page is not reloaded (AJAX).
   ===================================================================== */

function toggleNight(button, roomId, night) {
    let body = {
        room_id: roomId,
        night: night,
        csrf: document.getElementById("csrfToken").value
    };
    button.disabled = true;                 // no double clicks while we wait

    fetch("api/nights.php", {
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
            let change = 1;                 // a blocked night is one free night less
            if (answer.blocked) {
                button.className = "cal-cell blocked";
                button.textContent = "Blocked";
                change = -1;
            } else {
                button.className = "cal-cell free";
                button.textContent = "Free";
            }
            updateFreeCounts(button, change);
            toast(answer.message);
        })
        .catch(function (error) {
            toast(error.message, true);
        })
        .then(function () {
            button.disabled = false;
        });
}

// The "x / 7" of the row and the total under the table
function updateFreeCounts(button, change) {
    let row = button.parentNode.parentNode;
    let cell = row.getElementsByClassName("free-count")[0];
    let free = Number(cell.textContent.split(" ")[0]) + change;
    cell.textContent = free + " / 7";

    let total = document.getElementById("freeTotal");
    total.textContent = Number(total.textContent) + change;
}
