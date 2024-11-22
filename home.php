<?php
    session_start();
    //include("Home.html");

    if(isset($_SESSION['id']) && isset($_SESSION['user'])){
?>

<!DOCTYPE html>
<html>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="Home.css">
</head>

<body>
  <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
  <div class="main">
    <div class="navbar">
      <img src ="./The Plan Logo.png" alt ="The Plan Logo" class="logo">
        <h1>The Plan</h1>
        <a href = "Signup.html">Sign in here</a>

    <div class = "user-menu-wrapper">
      
      <img src = "guy.jpg" class = "user-pic" alt = "User Picture">

      <div class="main-menu">
        <div class="sub-menu">
          <div class="user-info">
              <img src="guy.jpg" alt = "User">
              <h3> Username </h3>
          </div>
          <hr>
          <a href="#" class="sub-menu-link">
            <img src="guy.jpg" alt = "Edit Profile" >
            <p>Edit Profile</p>
            <span>>&gt;</span>
          </a>
          <a href="#" class="sub-menu-link">
            <img src="download.png" alt = "Settings">
            <p>Settings</p>
            <span>&gt;</span>
          </a>
          <a href="#" class="sub-menu-link">
            <img src="import.png" alt = "Import">
            <p>Import/Export Calendar</p>
            <span>>&gt;</span>
          </a>
          <a href="logout.php" class="sub-menu-link">
            <img src="logout.jpg" alt = "Logout">
            <p>Logout</p>
            <span>>&gt;</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="sidebar">
    <!-- <button class = "nav-button" onclick="location.href='dynamic-full-calendar.html'" >Calendar</button> -->
    <a href="dynamic-full-calendar.html" class="nav-button" role="button">Calendar</a>
    <button class = "nav-button">To-Do</button>
    <button class = "nav-button">Filters</button>
  </div>

</div>
  </form>
</body>
</html>

<?php
    }
    else{
       header("Location: signup.php");
        exit();
    }

    if(isset($_POST['logout'])){
        session_destroy();
        header("Location: login.php");
    }
    
?>