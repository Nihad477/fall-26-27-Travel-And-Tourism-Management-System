<?php
/* =====================================================================
   Splitter.php  -  The friends and expenses tables (Expense Splitter)
   ---------------------------------------------------------------------
   Owner: Member 2.
   Each traveller has their own group of friends and the expenses they
   paid. Every query has traveller_id = ? from the session.
   ===================================================================== */

function myFriends(int $travellerId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT friend_id, name FROM friends WHERE traveller_id = ? ORDER BY friend_id");
    mysqli_stmt_bind_param($stmt, "i", $travellerId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $friends = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $friends[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $friends;
}

function myExpenses(int $travellerId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT expenses.expense_id, expenses.title, expenses.amount, expenses.paid_by, friends.name AS payer
         FROM expenses JOIN friends ON friends.friend_id = expenses.paid_by
         WHERE expenses.traveller_id = ? ORDER BY expenses.expense_id");
    mysqli_stmt_bind_param($stmt, "i", $travellerId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $expenses = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $expenses[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $expenses;
}

// Everyone pays an equal share. balance > 0: gets money back, < 0: owes.
function splitBalances(array $friends, array $expenses): array
{
    $total = 0;
    foreach ($expenses as $expense) {
        $total = $total + $expense["amount"];
    }
    $share = count($friends) > 0 ? $total / count($friends) : 0;

    $balances = [];
    foreach ($friends as $friend) {
        $paid = 0;
        foreach ($expenses as $expense) {
            if ($expense["paid_by"] === $friend["friend_id"]) {
                $paid = $paid + $expense["amount"];
            }
        }
        $balances[] = ["name" => $friend["name"], "paid" => $paid, "balance" => $paid - $share];
    }
    return ["total" => $total, "share" => $share, "people" => $balances];
}

function validateFriend(string $name, array $friends): string
{
    if (!isLengthBetween($name, 2, 15) || preg_match("/^[a-zA-Z]+$/", $name) !== 1) {
        return "2 to 15 letters, no spaces.";
    }
    foreach ($friends as $friend) {
        if (strtolower($friend["name"]) === strtolower($name)) {
            return $name . " is already in the group.";
        }
    }
    if (count($friends) >= 8) {
        return "A group can have up to 8 people.";
    }
    return "";
}

function addFriend(int $travellerId, string $name): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "INSERT INTO friends (traveller_id, name) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "is", $travellerId, $name);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// "" when the friend can leave the group, otherwise why not
function whyFriendCannotGo(int $friendId, array $friends, array $expenses): string
{
    foreach ($expenses as $expense) {
        if ($expense["paid_by"] === $friendId) {
            return $expense["payer"] . " has paid for something. Delete those expenses first.";
        }
    }
    if (count($friends) <= 2) {
        return "A group needs at least 2 people.";
    }
    return "";
}

function deleteFriend(int $friendId, int $travellerId): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM friends WHERE friend_id = ? AND traveller_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $friendId, $travellerId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// The checks of the expense form. $friends = this traveller's group.
function validateExpense(array $expense, array $friends): array
{
    $errors = [];
    if (!isLengthBetween($expense["title"], 3, 50)) {
        $errors["title"] = "Write what it was for (3 to 50 characters).";
    }
    if (!isWholeNumber($expense["amount"], 1, 500000)) {
        $errors["amount"] = "Amount must be between 1 and 5,00,000.";
    }

    // paid_by must be one of MY friends (owner check)
    $isMyFriend = false;
    foreach ($friends as $friend) {
        if ((string) $friend["friend_id"] === $expense["paid_by"]) {
            $isMyFriend = true;
        }
    }
    if (!$isMyFriend) {
        $errors["paid_by"] = "Choose who paid.";
    }
    return $errors;
}

function addExpense(int $travellerId, array $expense): void
{
    $conn = getConnection();
    $amount = (int) $expense["amount"];
    $paidBy = (int) $expense["paid_by"];

    $stmt = mysqli_prepare($conn, "INSERT INTO expenses (traveller_id, title, amount, paid_by) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isii", $travellerId, $expense["title"], $amount, $paidBy);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function deleteExpense(int $expenseId, int $travellerId): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM expenses WHERE expense_id = ? AND traveller_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $expenseId, $travellerId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
