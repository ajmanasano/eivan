<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $index = $_POST['index'] ?? null;
    $title = $_POST['title'] ?? '';
    $message = $_POST['message'] ?? '';

    if ($index === null) {
        header("Location: home.php");
        exit;
    }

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

    // Update the post at the given index
    if (isset($posts[$index])) {
        $posts[$index]['title'] = $title;
        $posts[$index]['message'] = $message;
        $posts[$index]['saved_at'] = date('Y-m-d H:i:s');
    }

    file_put_contents($file, json_encode($posts, JSON_PRETTY_PRINT));

    header("Location: home.php");
    exit;
}
?>
