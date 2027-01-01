

function checkReply(form) {
    let box = form.getElementsByTagName("textarea")[0];
    if (box.value.trim().length < 5) {
        box.style.borderColor = "#e5484d";
        toast("A reply needs at least 5 characters.", true);
        return false;
    }
    return true;
}
