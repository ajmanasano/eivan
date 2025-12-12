<?php

session_start();
require 'user.php'; // Make sure this is the path to your User class

$user = new User();
$username = $_SESSION['username'] ?? null;
$password = $_SESSION['password'] ?? '********'; 

// Handle Delete Account
if(isset($_POST['delete_account']) && $username){
    // Get all users
    $allUsers = json_decode(file_get_contents('user.json'), true);

    // Remove the logged-in user
    foreach($allUsers as $key => $u){
        if($u['username'] === $username){
            unset($allUsers[$key]);
            break;
        }
    }

    // Save the updated users array back to file
    file_put_contents('user.json', json_encode(array_values($allUsers), JSON_PRETTY_PRINT));

    // Destroy session and redirect to login
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <header class="recon">
        <a href="" class="logo">Recon</a>
    </header>
    <nav class="leftbar">
        <a href="home.php">Home  <i class='bx bx-home-alt-2'></i></a>
        <a href="create.php">Create  <i class='bx bx-edit'></i></a>
        <a href="account.php">Account  <i class='bx bx-user' ></i></a>
        <a href="login.php"><i class='bx bx-log-out-circle'></i></a>
    </nav>

    <div class="account-container">
    <h1 class="head">Account Information</h1>

        <div class="account-item">
        
        <h2>Username:</h2>
        <p><?php echo htmlspecialchars($username); ?></p>

        <h2>Password:</h2>
        <p><?php echo htmlspecialchars($password); ?></p>
        </div>
        <form method="POST" action="">
            <button type="submit" name="delete_account" class="delete-btn">Delete Account</button>
        </form>
    </div>
</body>
</html>