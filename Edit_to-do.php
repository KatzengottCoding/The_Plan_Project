<?php
session_start();
include("database.php"); // Ensure this points to your database connection file
error_reporting(E_ALL);
ini_set('display_errors', 'On');


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tasks_id'])) {

    $task_name = $_POST['task_name'];
    $notes = $_POST['notes'];
    $category = $_POST['category'];
    $due_date = $_POST['due_date'];
    $tasks_id = $_POST['tasks_id'];

    if (!empty($task_name)) {
        // Update task in the database
        $sqlUpdate = "UPDATE tasks SET task_name=?, category=?, notes=?, due_date=? WHERE task_name=?";
        $stmt = $conn->prepare($sqlUpdate);
        $stmt->bind_param("sssss", $task_name, $category, $notes, $due_date, $task_name);

        if ($stmt->execute()) {
            echo "<script>alert('Task updated successfully');</script>";
            header("Location: To-Do.php"); 
            exit();
        } else {
            echo "Error: " . $sqlUpdate . "<br>" . $conn->error;
        }
    }
    $conn->close();     
}
?>