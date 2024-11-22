<?php
session_start();
include("database.php"); // Ensure this points to your database connection file
error_reporting(E_ALL);
ini_set('display_errors', 'On');


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // $tasks_id = intval($_POST['tasks_id']);
    $task_name = $_POST['task_name']; 

    $sqlDelete = "DELETE FROM tasks WHERE task_name=?";
    $stmt = $conn->prepare($sqlDelete);
    $stmt->bind_param("s", $task_name);

    if ($stmt->execute()) {
        echo "<script>alert('Task deleted successfully');</script>";
        header("Location: To-Do.php"); 
        exit();
    } else {
        echo "Error: " . $sqlDelete . "<br>" . $conn->error;
        }

    $conn->close(); 
    }      
// }
?>