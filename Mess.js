const socket = new WebSocket('ws://localhost:5500');

const messageContainer = document.getElementById('message-container');
const messageInput = document.getElementById('message-input');
const sendButton = document.getElementById('send-button');

// Display received messages
socket.onmessage = (event) => {
  const message = document.createElement('div');
  message.textContent = event.data;
  messageContainer.appendChild(message);
};

// Send message to server
sendButton.addEventListener('click', () => {
  const message = messageInput.value;
  if (message) {
  socket.send(message);
  messageInput.value = ''; // Clear input
  }
});

