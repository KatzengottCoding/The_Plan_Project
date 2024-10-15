<?php
    include("database.php");
    session_start();
?>


<!DOCTYPE html>
<html lang ="en">

<head>
    <meta charset = "UTF-8">
    <meta name = "viewport" conent = "width-device-width, initial-scale= 1.0" />
    <title>Login - Plan Ahead</title>
    <link rel = "stylesheet" href="style.css">
    <link rel="icon" href="favicon.ico" type="image/x-icon">
</head>

<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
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
                            <label for = "email">Email</label>
                            <input type = "email" name = "email" autocomplete="email" placeholder="Enter your email" required>
                        </div>
                        <div class = "form-group">
                            <label for = "password">Password</label>
                            <input type = "password" name = "password" autocomplete="current-password" placeholder="Enter your password" required>
                        </div>    
                    </div>

                    <div class = "remember-forget">
                        <div class = "remember-me">
                            <input type = "checkbox" id = "remember-me">
                            <label for = "remember-me">Remember me</label>
                        </div>

                        <a href = "#">Forgot password?</a>
                    </div>

                    <button class = "login-btn" aria-label="Login">Login</button>

                    <div class = "or-divider">or</div>

                    <button class = "google-signin" aria-label="Sign in with Google">
                        <img src = "./google.svg" alt = "Google logo">
                        <span>Sign in with Google</span>
                    </button>
                </div>
            </div>
        </section>
    </form>
</body>
</html>


<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
        $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);

        if(empty($email)){
            echo"Please enter an email.";
        }
        elseif(empty($password)){
            echo"Please enter a password.";
        }
        else{
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (user, password) VALUES('$email', '$hash')";
        
            try{
                mysqli_query($conn, $sql);
                echo"User is now registered";
            }
            catch(mysqli_sql_exception){
                echo"That email is already being used.";
            }

            header("Location: home.php");
        }
        

    }


    mysqli_close($conn);    
?>