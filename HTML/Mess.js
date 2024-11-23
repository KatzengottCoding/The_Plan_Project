const socket = new WebSocket('ws://localhost:3000');

// Add event listener for the modal's "Send" button
document.getElementById("send-modal-button").addEventListener("click", sendMessage);

// Function to send a message from the modal
function sendMessage() {
    const recipient = document.getElementById("recipient-input").value; // Get recipient
    const message = document.getElementById("modal-message-input").value; // Get message

    if (!recipient || !message) {
        alert("Please fill in both recipient and message fields.");
        return;
    }

    // Validate the WebSocket connection
    if (socket.readyState === WebSocket.OPEN) {
        console.log("Socket is open, sending message...");
        
        // Format the message
        const formattedMessage = `To: ${recipient}, Message: ${message}`;
        socket.send(formattedMessage);

        // Clear inputs and close modal
        document.getElementById("recipient-input").value = '';
        document.getElementById("modal-message-input").value = '';
        closeModal();
    } else {
        console.error("WebSocket is not connected.");
        alert("Unable to send the message: WebSocket connection is closed.");
    }
}

// Function to close the modal
function closeModal() {
    const modal = document.getElementById("compose-modal");
    modal.style.display = "none";
}

// Listen for incoming messages from the server
socket.addEventListener("message", ({ data }) => {
    const li = document.createElement('li');
    li.textContent = data;
    document.getElementById("message-list").appendChild(li);
});
