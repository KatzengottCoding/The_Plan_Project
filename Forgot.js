document.getElementById('forgotPasswordLink').addEventListener('click', function (event) {
    event.preventDefault();
    document.getElementById('forgotPassModal').style.display = 'block';
});

function closeModal() {
    document.getElementById('forgotPassModal').style.display = 'none';
}

function sendResetLink() {
    alert("Reset link sent to your email.");
}