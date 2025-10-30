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

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Taak bewerken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <h2 class="text-center mb-4">Taak bewerken</h2>

                <form method="post">
                    <div class="mb-3">
                        <input 
                            name="title" 
                            class="form-control" 
                            value="<?= htmlspecialchars($task['title']) ?>" 
                            required
                        >
                    </div>
                    <button type="submit" class="btn btn-success w-100">Opslaan</button>
                    <a href="index.php" class="btn btn-secondary w-100 mt-2">Annuleren</a>
                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>