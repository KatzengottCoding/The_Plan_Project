<?php
    session_start();
    include ("database.php");
?>
<!DOCTYPE html>
<html lang ="en">

<head>
    <meta charset = "UTF-8">
    <meta name = "viewport" conent = "width-device-width, initial-scale= 1.0" />
    <title>Login</title>
    <link rel = "stylesheet" href="login.css">
</head>

<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <header>
        <div class = "logo-container">
            <img src ="./The Plan Logo.png" alt ="The Plan Logo" class="logo">
        </div> 
    </header>

<section class = "container">
    <div class = "content-container">
        <h1 class = "section-heading">Plan ahead, Stay ahead. Make use of The Plan.</h1>
        <p class = "section-paragraph">Every step forward is a step towards knowledge. Embrace the Journey.</p>
    </div>

    <div class = "form-selection">
        <div class = "form-wrapper">
            <h2>Welcome!</h2>
            <p>Enter your credientials to sign into your account.</p>

            <div class = "input-container">
                <div class = "form-group">
                    <lable for = "email">Email</lable>
                    <input type = "email" id = "email" name = "email" autocomplete="email" placeholder="Enter your email" required>
                </div>
                <div class = "form-group">
                    <label for = "password">Password</label>
                    <input type = "password" id = "password" name = "password" autocomplete="current-password" placeholder="Enter your password" required>
                </div>    
            </div>

            <div class = "remember-forget">
                <a href = "#" id= "forgotPasswordLink">Forgot password?</a>
            </div>

            <button class = "login-btn" aria-label="Login">Login</button>


            <div class ="switch-page">
                <p>Don't have an account? <a href="signup.php">Sign up here.</a></p>
            </div>
        </div>
    </div>
</section>
</form>

<div class="modal" id="forgotPassModal" style="display: none;">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Forgot Password?</h2>
        <p>Enter your email to reset your password:</p>
        <input type="email" id="resetemail" required name="email" placeholder="Enter your email">
        <button onclick="sendResetLink()">Send Reset Link</button>
    </div>
</div>

<script src = "Forgot.js"></script>

</body>
</html>


<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    //Assign php variables from html doc.
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);

    if(empty($email)){
        echo "Please enter an email.";
    }
    elseif(empty($password)){
        echo "Please enter a password.";
        return; 
    }
    else{
        //Create session for correct email and password. Then take to homepage.
        $sql = "SELECT * FROM users WHERE user='$email'";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) === 1){
            $row = mysqli_fetch_assoc($result);
            if(password_verify($password, $row['password'])){
                echo "Logged in";
                $_SESSION['user'] = $row['user'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['id'] = $row['id'];
                header("Location: To-Do.php");
                exit();
            }
            else{
                echo "Incorrect username/password.";
            }
        }
        else{
            echo "Incorrect username/password.";
        }
    }
}
?>
