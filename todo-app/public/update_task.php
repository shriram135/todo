<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $status = isset($_POST['status']) ? 1 : 0;

    $sql = "UPDATE tasks SET status=$status WHERE id=$id";
    $conn->query($sql);
}
header("Location: index.php?category=daily");
exit;
?>
