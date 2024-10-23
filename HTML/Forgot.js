function openForgotPassModal() {
    document.getElementById("forgotPassModal").style.display = "block";
}

function closeForgtoPassModal() {
    document.getElementById("forgotPassModal").style.display = "none";
}

function sendResetLink() {
    const email = document.getElementById("resetEmail").value;
    if (email) {
        alert("Password reset link sent to" + email);
        closeForgtoPassModal();
    } else {
        alert("Please enter a valid email address");
    }
}