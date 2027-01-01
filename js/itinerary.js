

function checkStopForm() {
    clearErrors("planForm");
    let valid = true;

    let dayBox = document.getElementById("planDay");
    let day = dayBox.value;
    let lastDay = Number(dayBox.max);
    let time = document.getElementById("planTime").value;
    let activity = document.getElementById("planActivity").value.trim();

    if (day === "" || !isDigitsOnly(day) || Number(day) < 1 || Number(day) > lastDay) {
        showError("planDay", "This tour has days 1 to " + lastDay + ".");
        valid = false;
    }
    if (time === "") {
        showError("planTime", "Pick a time.");
        valid = false;
    }
    if (activity.length < 3) {
        showError("planActivity", "Describe the activity.");
        valid = false;
    }

    if (!valid) {
        toast("Please fix the highlighted fields.", true);
    }
    return valid;
}
