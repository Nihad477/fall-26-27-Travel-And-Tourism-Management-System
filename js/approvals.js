/* =====================================================================
   approvals.js  -  Approval Desk (admin)
   ---------------------------------------------------------------------
   The lists come from PHP. This file only helps the user:
   the Review button, the character counter and the form check.
   PHP checks the same rules again before anything is saved.
   ===================================================================== */

// The Review button of a card picks that account in the form
function quickPick(userId) {
    document.getElementById("pickAccount").value = userId;
    document.getElementById("reason").focus();
}

function countReason() {
    let length = document.getElementById("reason").value.length;
    document.getElementById("reasonCount").textContent = length + " / 150";
}

function checkDecisionForm() {
    clearErrors("decisionForm");
    let ok = true;

    let decision = radioValue("decision");
    let reason = document.getElementById("reason").value.trim();

    if (document.getElementById("pickAccount").value === "") {
        showError("pickAccount", "Choose an account first.");
        ok = false;
    }
    if (decision === "") {
        showError("decisionBox", "Approve or reject?");
        ok = false;
    }
    if (decision === "Rejected" && reason.length < 10) {
        showError("reason", "Explain the rejection in at least 10 characters.");
        ok = false;
    }

    if (!ok) {
        toast("Please fix the highlighted fields.", true);
    }
    return ok;
}
