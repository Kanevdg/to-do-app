<?php

include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$title = trim($_POST['title']);
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("INSERT INTO tasks (user_id, title) VALUES (?, ?)");
$stmt->execute([$user_id, $title]);

header("Location: index.php");
exit;
?>
