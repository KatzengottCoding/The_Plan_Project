<?php
    session_start();
    include("database.php");

    $response = array('status' => false, 'msg' => '');

    $event_id = $_POST['event_id']; 
    $event_name = $_POST['event_name'];
    $event_start_date = $_POST['event_start_date'];
    $event_end_date = $_POST['event_end_date'];
    $event_type = $_POST['event_type'];
    $event_note = $_POST['event_note'];
    $user_id = $_SESSION['id'];


if (isset($_POST['event_id']) && isset($_POST['event_name']) && isset($_POST['event_start_date']) && isset($_POST['event_end_date']) && isset($_SESSION['id']) && isset($_POST['event_type'])){
    
    // Insert event into the database
    $sql = "INSERT INTO calendar_event_master (event_id, event_name, event_start_date, event_end_date, event_type, event_note, id) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssi", $event_id, $event_name, $event_start_date, $event_end_date, $event_type, $event_note, $user_id);

        if ($stmt->execute()) {
            $response['status'] = true;
            $response['msg'] = 'Event added successfully!';
        } else {
            $response['msg'] = 'Error adding event: ' . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['msg'] = 'Required fields missing!';
    }

    echo json_encode($response);

    $conn->close();
?>
