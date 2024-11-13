// JavaScript code to create an export and import functionality for calendar events in .ics format

// Function to export events as an .ics file
function exportCalendar(events) {
    let calendarContent = "BEGIN:VCALENDAR\nVERSION:2.0";

    events.forEach(event => {
        let eventContent = `\nBEGIN:VEVENT\nSUMMARY:${event.summary}\nDTSTART:${formatDate(event.dtstart)}\nDTEND:${formatDate(event.dtend)}\nDTSTAMP:${formatDate(new Date())}\nLOCATION:${event.location}\nEND:VEVENT`;
        calendarContent += eventContent;
    });

    calendarContent += "\nEND:VCALENDAR";

    // Create a Blob from the calendar content and prompt the user to download it
    let blob = new Blob([calendarContent], { type: 'text/calendar' });
    let link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'my_calendar.ics';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Function to import events from an .ics file
function importCalendar(file) {
    const reader = new FileReader();
    reader.onload = function(event) {
        const lines = event.target.result.split('\n');
        let events = [];
        let currentEvent = {};

        lines.forEach(line => {
            line = line.trim();
            if (line === "BEGIN:VEVENT") {
                currentEvent = {};
            } else if (line === "END:VEVENT") {
                events.push(currentEvent);
            } else if (line.startsWith("SUMMARY:")) {
                currentEvent.summary = line.split("SUMMARY:")[1];
            } else if (line.startsWith("DTSTART:")) {
                currentEvent.dtstart = parseDate(line.split("DTSTART:")[1]);
            } else if (line.startsWith("DTEND:")) {
                currentEvent.dtend = parseDate(line.split("DTEND:")[1]);
            } else if (line.startsWith("LOCATION:")) {
                currentEvent.location = line.split("LOCATION:")[1];
            }
        });

        // Log imported events to the console
        events.forEach(event => {
            console.log("Event:", event.summary);
            console.log("Start:", event.dtstart);
            console.log("End:", event.dtend);
            console.log("Location:", event.location);
            console.log("---");
        });
    };
    reader.readAsText(file);
}

// Helper function to format date in iCalendar format
function formatDate(date) {
    return date.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
}

// Helper function to parse date from iCalendar format
function parseDate(dateString) {
    const year = parseInt(dateString.slice(0, 4));
    const month = parseInt(dateString.slice(4, 6)) - 1;
    const day = parseInt(dateString.slice(6, 8));
    const hour = parseInt(dateString.slice(9, 11));
    const minute = parseInt(dateString.slice(11, 13));
    const second = parseInt(dateString.slice(13, 15));
    return new Date(Date.UTC(year, month, day, hour, minute, second));
}

// Example usage
const events = [
    {
        summary: 'Sample Event 1',
        dtstart: new Date(2024, 10, 20, 10, 0, 0), // Month is zero-based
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

// Uncomment to export the events
// exportCalendar(events);

// To import events, pass an input element's file (e.g. importCalendar(file))
