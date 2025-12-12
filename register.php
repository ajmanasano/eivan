<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <?php 
    require "user.php";
    $user=new User();

    if($_SERVER["REQUEST_METHOD"]=="POST") {
        $name=$_POST["name"];
        $username=$_POST["username"];
        $password=$_POST["password"];
        $message= $user->register($name, $username, $password);
        echo $message."<a href='login.php'>Login Here!</a>";
    }
    ?>
    <div class="register">
            <h1>Sign Up Here!</h1><br>
            <form method="post" action="">
            <div class="input-box">
                Name: <input type="name" placeholder="Name" name="name" required><br><br>
            </div>
            <div class="input-box">
                Create Username: <input type="username" placeholder="Username" name="username" required><br><br>
            </div>
            <div class="input-box">
                Create Password: <input type="password" placeholder="Password" name="password" required><br><br>
            </div>
                <button type="Register" class="btn">Register</button><br>
            </form>
    </div>   
</body>
</html>