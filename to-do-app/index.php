<?php

include 'db.php';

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

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mijn Taken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Welkom, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <a href="logout.php" class="btn btn-outline-danger">Uitloggen</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="card-title mb-3">Mijn taken</h3>
            <ul class="list-group">
                <?php foreach ($tasks as $task): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>
                            <?= htmlspecialchars($task['title']) ?>
                            <?php if ($task['completed']): ?>
                                <span class="badge bg-success ms-2">Voltooid</span>
                            <?php endif; ?>
                        </span>
                        <div>
                            <a href="update_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-warning">Bewerk</a>
                            <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-danger">Verwijder</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="add_task.php" class="d-flex gap-2">
                <input name="title" class="form-control" placeholder="Nieuwe taak..." required>
                <button type="submit" class="btn btn-primary">Toevoegen</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>