<?php                

include("database.php");

$event_id = isset($_POST['event_id']) ? intval($_POST['event_id']) : 0;

$response = array();

if ($event_id > 0) {
    // Delete event query
    $sql = "DELETE FROM calendar_event_master WHERE event_id = $event_id";
    
    if ($conn->query($sql) === TRUE) {
        $response['status'] = true;
        $response['msg'] = "Event deleted successfully.";
    } else {
        $response['status'] = false;
        $response['msg'] = "Error deleting event: " . $conn->error;
    }
} else {
    $response['status'] = false;
    $response['msg'] = "Invalid event ID.";
}

echo json_encode($response);

?>