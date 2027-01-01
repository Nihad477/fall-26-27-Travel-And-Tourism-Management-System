/* =====================================================================
   converter.js  -  Currency Converter (traveller, Member 2)
   ---------------------------------------------------------------------
   PHP does the conversion with the rates from MySQL. This file only
   swaps the two currencies and checks the form before it is sent.
   ===================================================================== */

function swapCurrencies() {
    let from = document.getElementById("convFrom");
    let to = document.getElementById("convTo");
    let old = from.value;
    from.value = to.value;
    to.value = old;
}

function checkConversion() {
    clearErrors("convertForm");
    let valid = true;
    let amountText = document.getElementById("convAmount").value;
    let amount = Number(amountText);

    if (isEmpty(amountText) || !(amount > 0) || amount > 10000000) {
        showError("convAmount", "Type an amount between 0 and 1,00,00,000.");
        valid = false;
    }
    if (document.getElementById("convFrom").value === document.getElementById("convTo").value) {
        showError("convTo", "Choose two different currencies.");
        valid = false;
    }
    return valid;
}
