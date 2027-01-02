/* =====================================================================
   promos.js  -  Promo Codes (admin)
   ---------------------------------------------------------------------
   1. The add form is checked here first. PHP checks it again.
   2. "Try a code": fetch() asks api/promos.php and shows the price.
   ===================================================================== */

function upperCaseCode() {
    let box = document.getElementById("promoCode");
    box.value = box.value.toUpperCase();
}

/* ---------- 1. Check the add form ---------- */

function checkPromoForm() {
    clearErrors("promoForm");
    let valid = true;
    let code = document.getElementById("promoCode").value.trim();
    let percent = document.getElementById("promoPercent").value;
    let from = document.getElementById("promoFrom").value;
    let to = document.getElementById("promoTo").value;

    if (code.length < 4 || code.length > 12 || !onlyHas(code, CAPITALS + DIGITS)) {
        showError("promoCode", "4 to 12 capital letters or numbers.");
        valid = false;
    }
    if (percent === "" || !isDigitsOnly(percent) || Number(percent) < 5 || Number(percent) > 50) {
        showError("promoPercent", "Discount must be 5 to 50.");
        valid = false;
    }
    if (isEmpty(from)) {
        showError("promoFrom", "Pick a start date.");
        valid = false;
    }
    if (isEmpty(to)) {
        showError("promoTo", "Pick an end date.");
        valid = false;
    } else if (!isEmpty(from) && to < from) {
        showError("promoTo", "End date must be after the start date.");
        valid = false;
    }

    if (!valid) {
        toast("Please fix the highlighted fields.", true);
    }
    return valid;
}

/* ---------- 2. Try a code (AJAX) ---------- */

function testPromo() {
    clearErrors("testForm");
    let result = document.getElementById("testResult");
    result.className = "result-line hidden";

    let code = document.getElementById("testCode").value.trim().toUpperCase();
    let amount = document.getElementById("testAmount").value;
    let valid = true;

    if (isEmpty(code)) {
        showError("testCode", "Type a code.");
        valid = false;
    }
    if (amount === "" || !isDigitsOnly(amount) || Number(amount) < 1) {
        showError("testAmount", "Type an amount above 0.");
        valid = false;
    }
    if (!valid) {
        return false;
    }

    fetch("api/promos.php?code=" + encodeURIComponent(code) + "&amount=" + encodeURIComponent(amount))
        .then(function (response) {
            return response.json();
        })
        .then(function (answer) {
            if (answer.error) {
                showError("testAmount", answer.error);
            } else if (!answer.valid) {
                showError("testCode", answer.message);
            } else {
                result.textContent = money(Number(amount)) + " → " + money(answer.total) +
                    " (save " + money(answer.saving) + " with " + answer.percent + "% off)";
                result.className = "result-line";
            }
        })
        .catch(function () {
            showError("testCode", "The code could not be checked. Try again.");
        });

    return false;          // stay on the page
}
