<?php
// Database connection details
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "theplandb"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Task Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_task'])) {
    $title = $conn->real_escape_string($_POST['task_name']);
    $notes = $conn->real_escape_string($_POST['notes']);
    $due_date = $conn->real_escape_string($_POST['due_date']);
    $status = "pending";  // Default status

    $sql = "INSERT INTO tasks (title, status, notes, due_date, user_id) VALUES ('$title', '$status', '$notes', '$due_date', 1)"; // Assuming user_id is 1 for now

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Task added successfully!');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle Event Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_event'])) {
    $title = $conn->real_escape_string($_POST['event_title']);
    $notes = $conn->real_escape_string($_POST['event_notes']);
    $start_timedate = $conn->real_escape_string($_POST['start_datetime']);
    $end_timedate = $conn->real_escape_string($_POST['end_datetime']);

    $sql = "INSERT INTO events (title, notes, start_timedate, end_timedate, completed, event_type, user_id) VALUES ('$title', '$notes', '$start_timedate', '$end_timedate', 0, 'general', 1)"; // Assuming user_id is 1 for now

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Event added successfully!');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fetch tasks and events for display
$sqlTasks = "SELECT title, status, notes, due_date FROM tasks";
$resultTasks = $conn->query($sqlTasks);

$sqlEvents = "SELECT title, notes, start_timedate, end_timedate FROM events";
$resultEvents = $conn->query($sqlEvents);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Homepage</title>
  <link rel="stylesheet" href="Home.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="main">
  <div class="navbar">
    <img src="./The Plan Logo.png" alt="The Plan Logo" class="logo">
    <h1>The Plan</h1>
    <a href="Signup.html">Sign in here</a>
  </div>

  <div class="sidebar">
    <button class="nav-button">Calendar</button>
    <!-- To-Do List Toggle Button -->
    <button class="nav-button" data-bs-toggle="offcanvas" data-bs-target="#pullout">To-do list</button>
    <button class="nav-button" onclick="location.href='Mess.html'">Inbox</button>
    <button class="nav-button">Filters</button>
  </div>

  <!-- Offcanvas To-Do List -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="pullout">
    <div class="offcanvas-header">
      <h1 class="offcanvas-title" id="pulloutLabel">To-do List</h1>
    </div>
    <div class="offcanvas-body">
      <?php if ($resultTasks->num_rows > 0): ?>
        <?php while ($task = $resultTasks->fetch_assoc()): ?>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="">
            <label class="form-check-label">
              <?php echo htmlspecialchars($task['title']); ?> - <?php echo htmlspecialchars($task['status']); ?>
            </label>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No tasks found.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Add Task Modal -->
  <div class="modal" id="mymodal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add to THE PLAN</h5>
        </div>
        <div class="modal-body">
          <form method="post" action="">
            <input type="hidden" name="add_task" value="1">
            <div class="mb-3">
              <label for="task_name" class="form-label">Task Name</label>
              <input type="text" id="task_name" name="task_name" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="notes" class="form-label">Additional Notes</label>
              <textarea id="notes" name="notes" class="form-control"></textarea>
            </div>
            <div class="mb-3">
              <label for="due_date" class="form-label">Due Date</label>
              <input type="datetime-local" id="due_date" name="due_date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Task</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Event Modal -->
  <div class="modal" id="eventmodal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Event to THE PLAN</h5>
        </div>
        <div class="modal-body">
          <form method="post" action="">
            <input type="hidden" name="add_event" value="1">
            <div class="mb-3">
              <label for="event_title" class="form-label">Event Title</label>
              <input type="text" id="event_title" name="event_title" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="event_notes" class="form-label">Notes</label>
              <textarea id="event_notes" name="event_notes" class="form-control"></textarea>
            </div>
            <div class="mb-3">
              <label for="start_datetime" class="form-label">Start Date & Time</label>
              <input type="datetime-local" id="start_datetime" name="start_datetime" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="end_datetime" class="form-label">End Date & Time</label>
              <input type="datetime-local" id="end_datetime" name="end_datetime" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Event</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
