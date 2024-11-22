<?php
session_start();
include("database.php"); // Ensure this points to your database connection file
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['filters'] = [
        'work' => isset($_POST['work']) && $_POST['work'] == '1' ? '1' : '0',
        'school' => isset($_POST['school']) && $_POST['school'] == '1' ? '1' : '0',
        'personal' => isset($_POST['personal']) && $_POST['personal'] == '1' ? '1' : '0',
    ];
}

// Fetch tasks from the database
$sqlTasks = "SELECT tasks_id, task_name, category, notes, due_date FROM tasks";
$filters = [];

if (isset($_SESSION['filters'])) {
    if ($_SESSION['filters']['work'] == '1') {
        $filters[] = "category = 'Work'";
    }
    if ($_SESSION['filters']['school'] == '1') {
        $filters[] = "category = 'School'";
    }
    if ($_SESSION['filters']['personal'] == '1') {
        $filters[] = "category = 'Personal'";
    }
    if (!empty($filters)) {
        $sqlTasks .= " WHERE 1=1 AND (" . implode(' OR ', $filters) . ")";
    } else {
        $sqlTasks .= " WHERE 1=0";
    }
}


$resultTasks = $conn->query($sqlTasks);
?>

<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - The Plan</title>
    <link rel="stylesheet" href="Home.css">
    <!-- CSS for full calender -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css" rel="stylesheet" />
    <!-- JS for jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <!-- JS for full calender -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>
    
    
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
            
            <button class="nav-button" data-bs-toggle="offcanvas" data-bs-target="#pullout">To-do list</button>
            <button class="nav-button" onclick="location.href='Mess.php'">Inbox</button>
           <button class = "nav-button" data-bs-toggle="dropdown"  data-bs-target="#filterlist" aria-haspopup="true" aria-expanded="false">Filters</button>
    <div class="dropdown-menu dropdown-menu-right" id=filterlist>
    <form method="POST" action="To-Do2.php">
    <div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" id="Work" value="1" name="work" <?php echo isset($_SESSION['filters']['work']) && $_SESSION['filters']['work'] == '1' ? 'checked' : ''; ?>>
  <label class="form-check-label" for="flexSwitchCheckDefault">Work</label>

</div><!--radio button end-->
<div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" id="School" value="1" name="school" <?php echo isset($_SESSION['filters']['school']) && $_SESSION['filters']['school'] == '1' ? 'checked' : ''; ?>>
  <label class="form-check-label" for="flexSwitchCheckDefault">School</label>

</div><!--radio button end-->
<div class="form-check form-switch">
  <input class="form-check-input" type="checkbox" id="Personal" value="1" name="personal" <?php echo isset($_SESSION['filters']['personal']) && $_SESSION['filters']['personal'] == '1' ? 'checked' : ''; ?>>
  <label class="form-check-label" for="flexSwitchCheckDefault">Personal</label>

</div><!--radio button end-->
<button type="submit" id="Applybutton" class="btn btn-primary" >Apply</button>
 </form><!--form end-->
  </div><!--dropdown menu end-->
        </div><!--calendar start-->
        <div class = "container">
        <div class = "row">
            <div class="col-lg-12">
                
                <div id="calendar"></div>
            </div>
        </div>
    </div>
    <!-- Start popup dialog box -->
    <div class="modal fade" id="event_entry_modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Add New Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        
                    </button>
                </div>
                <div class="modal-body">
                    <div class="img-container">
                        <div class="row">
                            <div class="col-sm-12">  
                                <div class="form-group">
                                <input type="hidden" id="event_id">
                                <label for="event_name">Event name</label>
                                <input type="text" name="event_name" id="event_name" class="form-control" placeholder="Enter your event name">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">  
                                <div class="form-group">
                                <label for="event_start_date">Event start</label>
                                <input type="date" name="event_start_date" id="event_start_date" class="form-control onlydatepicker" placeholder="Event start date">
                                </div>
                            </div>
                            <div class="col-sm-6">  
                                <div class="form-group">
                                <label for="event_end_date">Event end</label>
                                <input type="date" name="event_end_date" id="event_end_date" class="form-control" placeholder="Event end date">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="deleteBtn" onclick="delete_event()" style="display:none;">Delete Event</button>
                    <button type="button" class="btn btn-primary" id="saveBtn" onclick="save_event()">Save Event</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End popup dialog box -->
        
    </div><!--calendar code-->
    

    <div class="offcanvas offcanvas-start" tabindex="-1" id="pullout" aria-labelledby="sidebar-label">
        <div class="offcanvas-header">
            <h1 class="offcanvas-title" id="sidebar-label">To-do list</h1>
        </div>
        <div class="offcanvas-body">
            <?php if ($resultTasks && $resultTasks->num_rows > 0): ?>
                <?php while($task = $resultTasks->fetch_assoc()): ?>
                    <div class="task-item">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="task_<?php echo $task['task_name']; ?>">
                        <label class="form-check-label" for="task_<?php echo $task['task_name']; ?>">
                            <?php echo htmlspecialchars($task['task_name']); ?>
                        </label>
                </div>
                 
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
                    <!-- <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"> -->
                        <form action="add-to-do.php" method="post">
                        <div class="input-group mb-3">
                          
                            <span class="input-group-text">Task name</span>
                            <input type="text" name="task_name" id="task_name" class="form-control" placeholder="Type here">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text">Category</span>
                            <input type="text" name="category" id="category" class="form-control" placeholder="Type here">
                        </div>
                        <div class="input-group mb-3">
                           <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1">Category</span>
                          </div>
                          <select class="form-select" id = "category" name="category" required>
                            <option value=""selected>Select a category</option>
                            <option value="Work">Work</option>
                            <option value="Personal">Personal</option>
                            <option value="School">School</option>
                            </select>
                            </div><!--end of category div-->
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
    <div class="modal" id="deleteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title">Remove from THE Plan</h1>
                </div>
                <div class="modal-body">
            <!-- <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"> -->
                <form action="Delete_to-do.php" method="post">
                    <div class="input-group mb-3">
                        
                        <span class="input-group-text">Task name</span>
                        <input type="text" name="task_name" id="task_name" class="form-control" placeholder="Type here">
                    </div>
            <button type="submit" class="btn btn-danger">Delete</button>
         </form>
        </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal" id="editModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title">Edit THE Plan</h1>
                </div>
                <div class="modal-body">
                    <!-- <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" -->
                     <form action="Edit_to-do.php" method="post">
                        <div class="input-group mb-3">
                            <input type="hidden" id="tasks_id" name="tasks_id">
                            <span class="input-group-text">Task name</span>
                            <input type="text" name="task_name" id="task_name" class="form-control" placeholder="Type here">
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1">Category</span>
                          </div>
                          <select class="form-select" id = "category" name="category" required>
                            <option value=""selected>Select a category</option>
                            <option value="Work">Work</option>
                            <option value="Personal">Personal</option>
                            <option value="School">School</option>
                            </select>
                            </div><!--end of category div-->
                        <div class="input-group mb-3">
                            <span class="input-group-text">Additional notes</span>
                            <input type="text" name="notes" id="notes" class="form-control" placeholder="Type here">
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text">Due date</span>
                            <input type="datetime-local" name="due_date" id="due_date" class="form-control onlydatepicker" placeholder="Due date">
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
   <script>
       const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const taskId = button.getAttribute('data-task-id');
        document.getElementById('tasks_id').value = taskId;
        
    });

        const editModal = document.getElementById('editModal');
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const taskId = button.getAttribute('data-task-id');
            const taskName = button.getAttribute('data-task-name');
            const category = button.getAttribute('data-category');
            const notes = button.getAttribute('data-notes');
            const dueDate = button.getAttribute('data-due-date');

            document.getElementById('tasks_id').value = taskId;
            document.getElementById('task_name').value = taskName;
            document.getElementById('category').value = category;
            document.getElementById('notes').value = notes;
            document.getElementById('due_date').value = dueDate;
        });
    </script>
</body>
<script>
    $(document).ready(function() {
        display_events();
    }); //end document.ready block
    
    function display_events() {
        var events = new Array();
    $.ajax({
        url: 'display_event.php',  
        dataType: 'json',
        success: function (response) {
             
        var result=response.data;
        $.each(result, function (i, item) {
            events.push({
                event_id: result[i].event_id,
                title: result[i].title,
                start: result[i].start,
                end: result[i].end,
                id: result[i].id,
                color: result[i].color,
                //url: result[i].url
            }); 	
        })
        var calendar = $('#calendar').fullCalendar({
            defaultView: 'month',
             timeZone: 'local',
            editable: true,
            selectable: true,
            selectHelper: true,
            select: function(start, end) {
                $('#event_id').val('');
                $('#event_name').val('');
                $('#event_start_date').val(moment(start).format('YYYY-MM-DD'));
                $('#event_end_date').val(moment(end).format('YYYY-MM-DD'));
                
                $('#modalLabel').text('Add New Event');
                $('#saveBtn').text('Save Event');
                $('#deleteBtn').hide();
                
                $('#event_entry_modal').modal('show');
            },
            events: events,
            eventRender: function(event, element, view) { 
                element.bind('click', function() {
                        openEditModal(event);
                    });
            }
            }); //end fullCalendar block	
          },//end success block
          error: function (xhr, status) {
          alert(response.msg);
          }
        });//end ajax block	
    }
    
    function save_event() {
    var event_id = $("#event_id").val();
    var event_name = $("#event_name").val();
    var event_start_date = $("#event_start_date").val();
    var event_end_date = $("#event_end_date").val();
    
    if (event_name == "" || event_start_date == "" || event_end_date == "") {
        alert("Please enter all required details.");
        return false;
    }
    
    $.ajax({
        url: event_id ? "update_event.php" : "save_event.php",
        type: "POST",
        dataType: 'json',
        data: { 
            event_id: event_id,
            event_name: event_name, 
            event_start_date: event_start_date, 
            event_end_date: event_end_date 
        },
        success: function(response) {
            $('#event_entry_modal').modal('hide');
            if (response.status == true) {
                alert(response.msg);
                location.reload();
            } else {
                alert(response.msg);
            }
        },
        error: function(xhr, status) {
            console.log('AJAX error = ' + xhr.statusText);
            alert("An error occurred. Please try again.");
        }
    });
    return false;
}

function openEditModal(event) {
    $('#event_id').val(event.event_id);
    $('#event_name').val(event.title);
    $('#event_start_date').val(moment(event.start).format('YYYY-MM-DD'));
    $('#event_end_date').val(moment(event.end).format('YYYY-MM-DD'));
    
    $('#modalLabel').text('Edit Event');
    $('#saveBtn').text('Update Event');
    $('#deleteBtn').show();
    
    $('#event_entry_modal').modal('show');
}
function delete_event() {
    var event_id = $("#event_id").val();
    
    if (confirm("Are you sure you want to delete this event?")) {
        $.ajax({
            url: "delete_event.php",
            type: "POST",
            dataType: 'json',
            data: { event_id: event_id },
            success: function(response) {
                $('#event_entry_modal').modal('hide');
                if (response.status == true) {
                    alert(response.msg);
                    location.reload();
                } else {
                    alert(response.msg);
                }
            },
            error: function(xhr, status) {
                console.log('AJAX error = ' + xhr.statusText);
                alert("An error occurred while deleting the event. Please try again.");
            }
        });
    }
}

    </script>
</html>

<?php
$conn->close(); // Close the database connection
?>
