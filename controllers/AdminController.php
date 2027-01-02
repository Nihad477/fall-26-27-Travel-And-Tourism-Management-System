<?php
/* =====================================================================
   AdminController.php  -  The four Admin pages
   ---------------------------------------------------------------------
   Owner: the Leader.
   A controller reads the request, asks the models for data and picks
   a view. It has no SQL and no HTML.

   index.php?page=accounts            the table + an empty "Add" form
   index.php?page=accounts&edit=5     the same page with account 5 in the form
   index.php?page=approvals           waiting accounts + the decision form
   index.php?page=tickets             tickets (js/tickets.js + api/tickets.php)
   index.php?page=promos              promo codes + the code tester (api/promos.php)
   index.php?page=log&q=...&who=Guide&days=7   the activity log (a GET form)
   The accounts table and its live search come from js/accounts.js + api/accounts.php.
   ===================================================================== */

require_once __DIR__ . "/../models/Decision.php";
require_once __DIR__ . "/../models/Ticket.php";
require_once __DIR__ . "/../models/Promo.php";

// index.php?page=accounts
function manageAccounts(): void
{
    requireRole("Admin");

    $editId = (int) getValue("edit");           // 0 = the form adds a new account
    $account = emptyAccount();
    $errors = [];

    if ($editId > 0) {
        $found = findUser($editId);
        if ($found === null) {
            showErrorPage(404, "Account not found", "There is no account with the id " . $editId . ".");
        }
        $account = array_merge($account, $found);
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // The Delete button of the table sends only an id
        if (isset($_POST["delete_id"])) {
            removeAccount((int) postValue("delete_id"));
        }

        // Otherwise the Add / Edit form was sent
        $account = readAccountForm();
        $errors = validateAccount($account, $editId);
        if (count($errors) === 0) {
            saveAccount($editId, $account);
        }
    }

    $counts = countUsers();
    $title = "Accounts";
    $role = "Admin";
    $scripts = ["accounts.js"];
    require __DIR__ . "/../views/admin/accounts.php";
}

function emptyAccount(): array
{
    return ["full_name" => "", "username" => "", "email" => "", "password" => "", "role" => "", "status" => "Active"];
}

function readAccountForm(): array
{
    return [
        "full_name" => postValue("full_name"),
        "username"  => postValue("username"),
        "email"     => strtolower(postValue("email")),
        "password"  => postPassword("password"),
        "role"      => postValue("role"),
        "status"    => postValue("status"),
    ];
}

// Post/Redirect/Get: after saving, the browser loads the page again with GET,
// so pressing F5 does not send the form a second time.
function saveAccount(int $editId, array $account): void
{
    if ($editId === 0) {
        $newId = addUser($account);
        addLog("Added the account " . $account["username"] . " (id " . $newId . ")");
        setMessage("Account for " . $account["full_name"] . " added.");
    } else {
        updateUser($editId, $account);
        addLog("Edited the account " . $account["username"] . " (id " . $editId . ")");
        setMessage("Changes to " . $account["full_name"] . " saved.");
    }
    redirect("accounts");
}

function removeAccount(int $userId): void
{
    $account = findUser($userId);
    if ($account === null) {
        setMessage("This account does not exist any more.", "bad");
        redirect("accounts");
    }

    $problem = whyCannotDelete($userId);
    if ($problem !== "") {
        setMessage($account["full_name"] . " was not deleted. " . $problem, "bad");
    } else {
        deleteUser($userId);
        addLog("Deleted the account " . $account["username"] . " (id " . $userId . ")");
        setMessage($account["full_name"] . " was deleted.", "info");
    }
    redirect("accounts");
}

// index.php?page=approvals
function approvalDesk(): void
{
    requireRole("Admin");

    $form = ["user_id" => getValue("pick"), "decision" => "", "reason" => ""];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $form = [
            "user_id"  => postValue("user_id"),
            "decision" => postValue("decision"),
            "reason"   => postValue("reason"),
        ];
        $errors = validateDecision($form);

        if (count($errors) === 0) {
            $account = findUser((int) $form["user_id"]);
            $newStatus = $form["decision"] === "Approved" ? "Active" : "Rejected";

            setUserStatus($account["user_id"], $newStatus);
            addDecision($account["user_id"], $form["decision"], $form["reason"]);
            addLog($form["decision"] . " the account " . $account["username"]);
            setMessage($account["full_name"] . " was " . strtolower($form["decision"]) . ".");
            redirect("approvals");
        }
    }

    $waiting = pendingAccounts();
    $history = decisionHistory();
    $title = "Approval Desk";
    $role = "Admin";
    $scripts = ["approvals.js"];
    require __DIR__ . "/../views/admin/approvals.php";
}

// index.php?page=tickets
// The list and the status changes work through js/tickets.js + api/tickets.php.
// Only removing a resolved ticket is a normal form.
function supportTickets(): void
{
    requireRole("Admin");

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $ticketId = (int) postValue("delete_id");
        if (deleteResolvedTicket($ticketId)) {
            addLog("Removed resolved ticket #" . $ticketId);
            setMessage("Ticket #" . $ticketId . " removed.", "info");
        } else {
            setMessage("Only a resolved ticket can be removed.", "bad");
        }
        redirect("tickets");
    }

    $title = "Support Tickets";
    $role = "Admin";
    $scripts = ["tickets.js"];
    require __DIR__ . "/../views/admin/tickets.php";
}

// index.php?page=promos
function promoCodes(): void
{
    requireRole("Admin");
    $promo = ["code" => "", "percent" => "", "starts_on" => "", "ends_on" => "", "note" => ""];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["delete_id"])) {
            $code = deletePromo((int) postValue("delete_id"));
            if ($code !== null) {
                addLog("Deleted the promo code " . $code);
                setMessage($code . " deleted.", "info");
            }
            redirect("promos");
        }

        $promo = [
            "code"      => strtoupper(postValue("code")),
            "percent"   => postValue("percent"),
            "starts_on" => postValue("starts_on"),
            "ends_on"   => postValue("ends_on"),
            "note"      => postValue("note"),
        ];
        $errors = validatePromo($promo);
        if (count($errors) === 0) {
            addPromo($promo);
            addLog("Added the promo code " . $promo["code"]);
            setMessage("Promo code " . $promo["code"] . " added.");
            redirect("promos");
        }
    }

    $promos = allPromos();
    $title = "Promo Codes";
    $role = "Admin";
    $scripts = ["promos.js"];
    require __DIR__ . "/../views/admin/promos.php";
}

// index.php?page=log&q=approved&who=Admin&days=7
// Reading the log changes nothing, so the filters are a GET form.
function activityLog(): void
{
    requireRole("Admin");

    $keyword = getValue("q");
    $who = getValue("who");
    if (!in_array($who, ["Admin", "Traveller", "Guide", "Provider", "Visitor"], true)) {
        $who = "";
    }
    $days = (int) getValue("days");
    if (!in_array($days, [1, 7, 30], true)) {
        $days = 0;
    }

    $rows = searchLog($keyword, $who, $days);
    $counts = logCounts();
    $title = "Activity Log";
    $role = "Admin";
    $scripts = [];
    require __DIR__ . "/../views/admin/log.php";
}
