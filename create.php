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
         <a href="dashboard.php" class="logo">Recon</a>
    </header>
    <nav class="leftbar">
        <a href="home.php">Home<i class='bx bx-home-alt-2'></i></a>
        <a href="create.php">Create<i class='bx bx-edit'></i></a>
        <a href="account.php">Account<i class='bx bx-user'></i></a>
        <a href="login.php"><i class='bx bx-log-out-circle'></i></a>
    </nav>

    <div class="create">
        <form method="POST" action="save.php">
            <h1>Post Here!</h1>

            <div class="input-box">
                <input type="text" placeholder="Title:" name="title" required><br>
            </div>

            <div class="content">
                <textarea id="content" name="content" rows="25" cols="90" placeholder="Type Here...." required></textarea>
            </div>

            <button type="submit" class="btn">Post</button>
        </form>
    </div>
</body>
</html>
