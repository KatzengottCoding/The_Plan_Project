const WebSocket = require('ws');
const wss = new WebSocket.Server({ port: 3000 });

wss.on('connection', (ws) => {
  ws.on('message', (message) => {
    // Broadcast the message to all connected clients
    wss.clients.forEach((client) => {
      if (client.readyState === WebSocket.OPEN) {
        client.send(message);
      }
    });
  });
});

const express = require('express');
const http = require('http');
const socketIo = require('socket.io');
const fs = require('fs');
const path = require('path');

// Set up Express server
const app = express();
const server = http.createServer(app);
const io = socketIo(server);

app.use(express.static(path.join(__dirname, 'public')));

let events = [
    {
        summary: 'Sample Event 1',
        dtstart: new Date(2024, 10, 20, 10, 0, 0),
        dtend: new Date(2024, 10, 20, 11, 0, 0),
        location: 'Conference Room A'
    },
    {
        summary: 'Sample Event 2',
        dtstart: new Date(2024, 10, 21, 14, 0, 0),
        dtend: new Date(2024, 10, 21, 15, 0, 0),
        location: 'Main Hall'
    }
];

// Serve the index.html file
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'index.html'));
});

// Socket.io connection
io.on('connection', (socket) => {
    console.log('New client connected');

    // Send current events to new client
    socket.emit('initialEvents', events);

    // Handle new event addition
    socket.on('addEvent', (newEvent) => {
        events.push(newEvent);
        io.emit('updateEvents', events); // Broadcast updated events to all clients
    });

    // Handle client disconnect
    socket.on('disconnect', () => {
        console.log('Client disconnected');
    });
});

// Function to export events as an .ics file
function exportCalendar(events) {
    let calendarContent = "BEGIN:VCALENDAR\nVERSION:2.0";

    events.forEach(event => {
        let eventContent = `\nBEGIN:VEVENT\nSUMMARY:${event.summary}\nDTSTART:${formatDate(event.dtstart)}\nDTEND:${formatDate(event.dtend)}\nDTSTAMP:${formatDate(new Date())}\nLOCATION:${event.location}\nEND:VEVENT`;
        calendarContent += eventContent;
    });

    calendarContent += "\nEND:VCALENDAR";

    // Write the calendar content to a file
    fs.writeFileSync('my_calendar.ics', calendarContent);
    console.log('Calendar exported to my_calendar.ics');
}

// Helper function to format date in iCalendar format
function formatDate(date) {
    return date.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
}

const PORT = process.env.PORT || 4000;
server.listen(PORT, () => console.log(`Server running on port ${PORT}`));
