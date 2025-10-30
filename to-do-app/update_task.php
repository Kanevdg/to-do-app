<?php

include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $stmt = $pdo->prepare("UPDATE tasks SET title = ? WHERE id = ?");
    $stmt->execute([$title, $id]);
    header("Location: index.php");
    exit;   
} else {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $task = $stmt->fetch();
}
?>

<form method="post">
    <h2>Taak bewerken</h2>
    <input name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
    <button type="submit">Opslaan</button>
</form>
