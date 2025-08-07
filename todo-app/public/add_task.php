<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $category = $conn->real_escape_string($_POST['category']);

    $sql = "INSERT INTO tasks (title, category) VALUES ('$title', '$category')";
    $conn->query($sql);
}
header("Location: index.php?category=$category");
exit;
?>
