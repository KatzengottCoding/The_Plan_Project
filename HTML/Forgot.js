document.addEventListener("DOMContentLoaded", function() {
    const forgotPasswordLink = document.querySelector('a[href = "Forgot.html"]');
    const forgotPassModal = document.getElementById("forgotPassModal");

    forgotPasswordLink.addEventListener("click", function(event){
        event.preventDefault();
        forgotPassModal.style.display = "block";
    });

    window.closeModal = function() {
        forgotPassModal.style.display = "none";
    };
});

function sendResetLink() {
    const email = document.getElementById("resetEmail").value;
    if (email) {
        alert("Password reset link sent to" + email);
        closeModal();
    } else {
        alert("Please enter a valid email address");
    }
}