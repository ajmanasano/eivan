<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'] ?? '';
    $message = $_POST['content'] ?? '';  // FIXED

    $newPost = [
        "title"    => $title,
        "message"  => $message,
        "saved_at" => date('Y-m-d H:i:s')
    ];

    $file = 'data.json';

    if (file_exists($file)) {
        $json = file_get_contents($file);
        $posts = json_decode($json, true);
        if (!is_array($posts)) {
            $posts = [];
        }
    } else {
        $posts = [];
    }

    $posts[] = $newPost;

    file_put_contents($file, json_encode($posts, JSON_PRETTY_PRINT));

    if (isset($posts[$index]) && $posts[$index]['user'] === $logged_user) {
    // proceed to edit or delete
}


    header("Location: home.php");
    exit;
}
?>
