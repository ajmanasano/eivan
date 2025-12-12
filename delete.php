<?php
$index = $_GET['index'] ?? null;
$file = 'data.json';

if ($index !== null && file_exists($file)) {
    $json = file_get_contents($file);
    $posts = json_decode($json, true);
    if (isset($posts[$index])) {
        array_splice($posts, $index, 1); // Remove the post
        file_put_contents($file, json_encode($posts, JSON_PRETTY_PRINT));
    }
}

header("Location: home.php");
exit;
?>
