<?php
    include("database.php");
    session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Signup - Create an Account</title>
    <link rel="stylesheet" href="signup.css">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
</head>

<body>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
<section class="container">
    <div class="content-container">
        <h1 class="section-heading"> Please enter your credentials below</h1>
    </div>

    <div class="form-selection">
        <div class="form-wrapper">
            <h2>Welcome!</h2>
            <p>Enter your credentials to create your account.</p>

            <div class="input-container">
                <div class="form-group">
                    <p>Please enter your email:</p>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" autocomplete="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <p>Please type your password:</p>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
                </div>    
                <div class="form-group">
                    <p>Please retype your password:</p>
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" autocomplete="current-password" placeholder="Retype your password" required>
                </div>
            </div>    
        
            <button class="signup-btn" aria-label="Signup">Signup</button>

            <div class="or-divider">or</div>

            <button class="google-signup" aria-label="Sign up with Google">
                <img src="./Google logo.png" alt="Google logo" class="google-logo">
                <span>Signup with Google</span>
            </button>

            <div class="switch-page">
                <p>Already have an account? <a href="Login.php">Login here</a></p>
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
        $confirm_password = filter_input(INPUT_POST, "confirm_password", FILTER_SANITIZE_SPECIAL_CHARS);

        if(empty($email)){
            echo "Please enter an email.";
        }
        elseif(empty($password)){
            echo "Please enter a password.";
        }
        elseif($password !== $confirm_password){
            echo "Passwords do not match.";
        }
        else{
            // Check if the user already exists.
            $checkUserSql = "SELECT * FROM users WHERE user = '$email'";
            $result = mysqli_query($conn, $checkUserSql);

            if(mysqli_num_rows($result) > 0){
                echo "That email is already being used.";
            } else {
                // Enter user to database and take them to homepage.
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (user, password) VALUES('$email', '$hash')";
                
                if(mysqli_query($conn, $sql)){
                    echo "User is now registered";
                    header("Location: login.php");
                    exit();
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            }
        }
    }

    mysqli_close($conn);    
?>