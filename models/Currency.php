<?php
/* =====================================================================
   Currency.php  -  The currency_rates table (Currency Converter)
   ---------------------------------------------------------------------
   Owner: Member 2.
   Every rate says how many taka one unit costs, so any currency can be
   changed to any other through taka:  amount * rate(from) / rate(to)
   ===================================================================== */

// All rates, taka first, then by code
function allRates(): array
{
    $conn = getConnection();
    $result = mysqli_query($conn, "SELECT code, name, taka FROM currency_rates ORDER BY code = 'BDT' DESC, code");

    $rates = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rates[$row["code"]] = $row;           // the code is the key: $rates["USD"]["taka"]
    }
    return $rates;
}

// The checks of the converter form. Returns field => message.
function validateConversion(array $form, array $rates): array
{
    $errors = [];
    $amount = filter_var($form["amount"], FILTER_VALIDATE_FLOAT);

    if ($amount === false || $amount <= 0 || $amount > 10000000) {
        $errors["amount"] = "Type an amount between 0 and 1,00,00,000.";
    }
    if (!isset($rates[$form["from"]])) {
        $errors["from"] = "Choose a currency.";
    }
    if (!isset($rates[$form["to"]])) {
        $errors["to"] = "Choose a currency.";
    } elseif ($form["from"] === $form["to"]) {
        $errors["to"] = "Choose two different currencies.";
    }
    return $errors;
}

function convertMoney(float $amount, array $fromRate, array $toRate): float
{
    $inTaka = $amount * $fromRate["taka"];
    return round($inTaka / $toRate["taka"], 2);
}
