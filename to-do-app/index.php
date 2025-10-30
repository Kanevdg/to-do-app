<?php

include 'db.php'; ?>

<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT tasks.id, tasks.title, tasks.completed, users.username 
                       FROM tasks 
                       JOIN users ON tasks.user_id = users.id
                       WHERE users.id = ?");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Welkom, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
<a href="logout.php">Uitloggen</a>

<h3>Mijn taken</h3>
<ul>
<?php foreach ($tasks as $task): ?>
    <li>
        <?= htmlspecialchars($task['title']) ?>
        <?= $task['completed'] ? '(✔️ voltooid)' : '' ?>
        <a href="update_task.php?id=<?= $task['id'] ?>">Bewerk</a> |
        <a href="delete_task.php?id=<?= $task['id'] ?>">Verwijder</a>
    </li>
<?php endforeach; ?>
</ul>

<form method="post" action="add_task.php">
    <input name="title" placeholder="Nieuwe taak..." required>
    <button type="submit">Toevoegen</button>
</form>
