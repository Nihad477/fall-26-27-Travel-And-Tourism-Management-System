<?php
/* =====================================================================
   Decision.php  -  The decisions table (Approval Desk)
   ---------------------------------------------------------------------
   One row for every approve / reject: who was checked, which admin
   decided, the decision and the reason.
   ===================================================================== */

const DECISIONS = ["Approved", "Rejected"];

// The PHP checks of the decision form. Returns field => message.
function validateDecision(array $form): array
{
    $errors = [];

    $account = findUser((int) $form["user_id"]);
    if ($account === null || $account["status"] !== "Pending") {
        $errors["user_id"] = "Choose an account that is waiting.";
    }
    if (!in_array($form["decision"], DECISIONS, true)) {
        $errors["decision"] = "Approve or reject?";
    }
    if ($form["decision"] === "Rejected" && strlen($form["reason"]) < 10) {
        $errors["reason"] = "Explain the rejection in at least 10 characters.";
    } elseif (strlen($form["reason"]) > 150) {
        $errors["reason"] = "At most 150 characters.";
    }
    return $errors;
}

function addDecision(int $userId, string $decision, string $reason): void
{
    $conn = getConnection();
    $adminId = currentUserId();

    $stmt = mysqli_prepare($conn,
        "INSERT INTO decisions (user_id, admin_id, decision, reason) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiss", $userId, $adminId, $decision, $reason);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Newest first, with the name of the account and of the admin
function decisionHistory(): array
{
    $conn = getConnection();
    $result = mysqli_query($conn,
        "SELECT decisions.decision, decisions.reason, decisions.decided_at,
                account.full_name, account.role, admin.full_name AS admin_name
         FROM decisions
         JOIN users AS account ON account.user_id = decisions.user_id
         JOIN users AS admin   ON admin.user_id = decisions.admin_id
         ORDER BY decisions.decided_at DESC
         LIMIT 20");

    $history = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $history[] = $row;
    }
    return $history;
}
