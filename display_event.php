<?php                
include("database.php");

session_start();
$user_id = $_SESSION['id'];

$display_query = "SELECT event_id, event_name AS title, event_start_date AS start, event_end_date AS end, event_type, event_note FROM calendar_event_master WHERE id = $user_id";            
$results = mysqli_query($conn,$display_query);   
$count = mysqli_num_rows($results);  

if($count>0) 
{
	$data_arr=array();
    $i=1;
	while($data_row = mysqli_fetch_array($results, MYSQLI_ASSOC))
	{	
	$data_arr[$i]['event_id'] = $data_row['event_id'];
	$data_arr[$i]['title'] = $data_row['title'];
	$data_arr[$i]['start'] = $data_row['start'];
	$data_arr[$i]['end'] = $data_row['end'];
	$data_arr[$i]['event_type'] = $data_row['event_type'];
	$data_arr[$i]['event_note'] = $data_row['event_note'];

	switch($data_row['event_type']) {
		case 'work':
			$data_arr[$i]['color'] = '#00BFFF';
			break;
		case 'personal':
			$data_arr[$i]['color'] = 'green';
			break;
		case 'school':
			$data_arr[$i]['color'] = 'pink';
			break;
		case 'other':
			$data_arr[$i]['color'] = '#FFD700';
			break;
		default:
			$data_arr[$i]['color'] = 'grey';
		}		

	$i++;
	}
	
	$data = array(
                'status' => true,
                'msg' => 'successfully!',
				'data' => $data_arr
            );
}
else
{
	$data = array(
                'status' => false,
                'msg' => 'Error!'				
            );
}
echo json_encode($data);
?>