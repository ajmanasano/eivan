<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <?php
    session_start();
    require 'user.php';
    $user = new User();

    if($_SERVER["REQUEST_METHOD"]=="POST") {
        $username=$_POST["username"];
        $password=$_POST["password"];

        $message=$user->login($username, $password);
        if($message=="Login Succesful") {
            $_SESSION["username"] = $username;

            header("Location: home.php");
            exit();
        }
        else{
            echo $message;
        }
    }
?>

    <div class="login">
        <form method="POST" action="">
            <h1>Recon Login!</h1><br>
            <div class="input-username">
                Enter Username: <input type="username" placeholder="Username" name="username" required><i class='bx bx-user' ></i></i><br><br>
            </div>
            <div class="input-box">
                Enter Password: <input type="password" placeholder="Password" name="password" required><i class='bx bx-lock-alt' ></i><br><br>
            </div>
            <button type="Login" class="btn">Login</button><br><br>
        <div class="register-link">
        <label for="register">Don’t have an account? <a href="register.php">Register Here!<a></label>
        </div>
        </form>
    </div>
</body>
</html>