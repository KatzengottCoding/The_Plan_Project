<?php
session_start();
include("database.php"); // Ensure this points to your database connection file

// Fetch tasks from the database
$sqlTasks = "SELECT tasks_id, task_name, category, notes, due_date FROM tasks";
$resultTasks = $conn->query($sqlTasks);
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