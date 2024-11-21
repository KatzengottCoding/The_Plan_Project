<?php                
include("database.php");

$event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;
$event_name = isset($_POST['event_name']) ? $conn->real_escape_string($_POST['event_name']) : '';
$event_start_date = isset($_POST['event_start_date']) ? $conn->real_escape_string($_POST['event_start_date']) : '';
$event_end_date = isset($_POST['event_end_date']) ? $conn->real_escape_string($_POST['event_end_date']) : '';
$event_type = $_POST['event_type'];
$event_note = $_POST['event_note'];

$response = array();

if ($event_id > 0 && !empty($event_name) && !empty($event_start_date) && !empty($event_end_date && !empty($event_type))) {

    // Update event query
    $sql = "UPDATE calendar_event_master SET 
                event_name = '$event_name', 
                event_start_date = '$event_start_date', 
                event_end_date = '$event_end_date',
                event_type = '$event_type',
                event_note = '$event_note'
            WHERE event_id = '$event_id'";
    
    if ($conn->query($sql) === TRUE) {
        $response['status'] = true;
        $response['msg'] = "Event updated successfully.";
    } else {
        $response['status'] = false;
        $response['msg'] = "Error updating event: " . $conn->error;
    }
} else {
    $response['status'] = false;
    $response['msg'] = "Invalid input. Please provide all required fields.";
}

echo json_encode($response);
 


?>