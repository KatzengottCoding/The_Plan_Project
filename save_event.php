<?php
    session_start();
    include("database.php");

    if (!isset($_SESSION['id'])) {
        $data = array('status' => false, 'msg' => 'User not logged in.');
        echo json_encode($data);
        exit();
    }

    $event_name = $_POST['event_name'];
    $event_start_date = date("Y-m-d", strtotime($_POST['event_start_date']));
    $event_end_date = date("Y-m-d", strtotime($_POST['event_end_date']));
    $user_id = $_SESSION['id'];

    $insert_query = "INSERT INTO `calendar_event_master` (`event_name`, `event_start_date`, `event_end_date`, `id`) VALUES ('".$event_name."', '".$event_start_date."', '".$event_end_date."', '".$user_id."')";
    if(mysqli_query($conn, $insert_query)){
        $data = array('status' => true,'msg' => 'Event added successfully.');
    }
    else{
        error_log("Database Error: " . mysqli_error($conn)); // Log the error
        $data = array('status' => false,'msg' => 'Event not added.');
    }
    echo json_encode($data);
?>
