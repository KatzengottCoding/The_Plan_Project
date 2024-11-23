const ws = require ('ws')
const server = new ws.Server({port: '3000' })

server.on('connection', (socket) => {
    socket.on('message', (message) => {
        console.log(`Received: ${message}`);
        // Broadcast the message to all connected clients
        server.clients.forEach((client) => {
            if (client !== socket && client.readyState === ws.OPEN) {
                client.send(message);
            }
        });
    });
});
