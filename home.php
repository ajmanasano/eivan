<?php
// funnctions to save in json
$posts = [];
$file = 'data.json';

if (file_exists($file)) {
    $json = file_get_contents($file);
    $posts = json_decode($json, true);
}

$editIndex = isset($_GET['edit']) ? (int)$_GET['edit'] : -1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>All Posts with Edit/Delete</title>
    <link rel="stylesheet" href="style.css" />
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
<div class="posts-container">
    <h1 class="title">Feed</h1>

    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $index => $post): ?>
            <div class="post-item">
                <?php if ($index === $editIndex): ?>
                    <!-- save_edit menu -->
                    <form method="POST" action="edit_save.php">
                        <input type="hidden" name="index" value="<?php echo $index; ?>">
                        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required><br><br>
                        <textarea name="message" rows="10" cols="90" required><?php echo htmlspecialchars($post['message']); ?></textarea>
                        <div class="button-group">
                            <button class="btn">Save</button>
                            <a href="home.php" class="btn">Exit</a>
                        </div>
                    </form>
                <?php else: ?>
                    <!-- edit_delete menu -->
                    <h2><?php echo htmlspecialchars($post['title']); ?></h2><br>
                    <p><?php echo nl2br(htmlspecialchars($post['message'])); ?></p><br>
                    <small>Saved at: <?php echo $post['saved_at']; ?></small>
                    <br>
                    <div class="button-group">
                        <a href="home.php?edit=<?php echo $index; ?>">Edit</a>
                        <a href="delete.php?index=<?php echo $index; ?>" onclick="return confirm('Delete this post?');">Delete</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No posts yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
