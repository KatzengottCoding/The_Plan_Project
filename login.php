<?php
    session_start();
    include ("database.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Plan Ahead</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
</head>

<body>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

    <div class="logo-container">
        <img src="./The Plan Logo.png" alt="The Plan Logo" class="logo">
    </div>

<section class="container">
    <div class="content-container">
        <h1 class="section-heading">Plan ahead, Stay ahead. Make use of The Plan.</h1>
        <p class="section-paragraph">Every step forward is a step towards knowledge. Embrace the Journey.</p>
    </div>

    <div class="form-selection">
        <div class="form-wrapper">
            <h2>Welcome!</h2>
            <p>Enter your credentials to sign into your account.</p>

            <div class="input-container">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" autocomplete="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
                </div>    
            </div>

            <div class="remember-forget">
                <div class="remember-me">
                    <input type="checkbox" id="remember-me">
                    <label for="remember-me">Remember me</label>
                </div>
                <a href="#">Forgot password?</a>
            </div>

            <button class="login-btn" aria-label="Login">Login</button>

            <div class="or-divider">or</div>

            <button class="google-signin" aria-label="Sign in with Google">
                <img src="./Google logo.png" alt="Google logo" class="google-logo">
                <span>Sign in with Google</span>
            </button>

            <div class="switch-page">
                <p>Don't have an account? <a href="Signup.php">Sign up here.</a></p>
            </div>
        </div>
    </div>
</section>
</form>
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
                header("Location: home.php");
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