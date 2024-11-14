<?php
session_start();
include("database.php"); // Ensure this points to your database connection file

// Fetch tasks from the database
$sqlTasks = "SELECT task_name, category, notes, due_date FROM tasks";
$resultTasks = $conn->query($sqlTasks);


    // Process task addition on form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $task_name = $_POST['task_name']; 
        $notes = $_POST['notes']; 
        $category = $_POST['category']; 
        $due_date = $_POST['due_date'];
        $user_id = $_SESSION['id'];
        $tasks_id = $_POST['tasks_id']; 

        if (!empty($task_name)) {
            // Insert task into the database
            $sqlInsert = "INSERT INTO tasks (tasks_id, task_name, category, notes, due_date, id) VALUES (?,?,?,?,?,?)";
            $stmt = $conn->prepare($sqlInsert);
            $stmt->bind_param("issssi", $tasks_id, $task_name, $category, $notes, $due_date, $user_id);

            if ($stmt->execute()) {
                // Display success message in a JavaScript alert
                echo "<script>alert('Task added successfully');</script>";
                header("Location: To-Do.php"); // Replace "To-Do.php" with the appropriate filename if different
                exit();
                
            } else {
                echo "Error: " . $sqlInsert . "<br>" . $conn->error;
            }
        } 
        $conn->close();
    }
?>

<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - The Plan</title>
    <link rel="stylesheet" href="Home.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="main">
        <div class="navbar">
            <img src="./The Plan Logo.png" alt="The Plan Logo" class="logo">
            <h1>The Plan</h1>
            <a href="Signup.php">Sign in here</a>
            <a href="logout.php" class="btn btn-outline-secondary ms-3">Logout</a>
        </div>
        <div class="sidebar">
            <a href="dynamic-full-calendar.html" class="nav-button" role="button">Calendar</a>
            <button class="nav-button" data-bs-toggle="offcanvas" data-bs-target="#pullout">To-do list</button>
            <button class="nav-button" onclick="location.href='Mess.php'">Inbox</button>
            <button class="nav-button">Filters</button>
        </div>
    </div>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="pullout" aria-labelledby="sidebar-label">
        <div class="offcanvas-header">
            <h1 class="offcanvas-title" id="sidebar-label">To-do list</h1>
        </div>
        <div class="offcanvas-body">
            <?php if ($resultTasks && $resultTasks->num_rows > 0): ?>
                <?php while($task = $resultTasks->fetch_assoc()): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="task_<?php echo $task['task_name']; ?>">
                        <label class="form-check-label" for="task_<?php echo $task['task_name']; ?>">
                            <?php echo htmlspecialchars($task['task_name']); ?>
                        </label>
                    </div>
                    <br>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No tasks available.</p>
            <?php endif; ?>
        </div>
        <div class="offcanvas-footer">
            <a href="#" data-bs-toggle="modal" data-bs-target="#addModal" data-bs-dismiss="offcanvas">Add to THE PLAN...</a><br>
            <a href="#" data-bs-toggle="modal" data-bs-target="#deleteModal" data-bs-dismiss="offcanvas">Remove from THE Plan...</a><br>
            <a href="#" data-bs-toggle="modal" data-bs-target="#editModal" data-bs-dismiss="offcanvas">Edit THE Plan...</a>
        </div>
    </div>

    <div class="modal" id="addModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title">Add to THE PLAN</h1>
                </div>
                <div class="modal-body">
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="input-group mb-3">
                            <input type="hidden" id="tasks_id">
                            <span class="input-group-text">Task name</span>
                            <input type="text" name="task_name" id="task_name" class="form-control" placeholder="Type here">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text">Category</span>
                            <input type="text" name="category" id="category" class="form-control" placeholder="Type here">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text">Additional notes</span>
                            <input type="text" name="notes" id="notes" class="form-control" placeholder="Type here">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text">Due date</span>
                            <input type="datetime-local" name="due_date" id="due_date" class="form-control onlydatepicker" placeholder="Due date">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
 
</body>
</html>

<?php
$conn->close(); // Close the database connection
?>
