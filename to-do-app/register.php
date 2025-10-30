<?php

include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $password]);

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <h2 class="text-center mb-4">Registreren</h2>

                <form method="post">
                    <div class="mb-3">
                        <input name="username" class="form-control" placeholder="Gebruikersnaam" required>
                    </div>
                    <div class="mb-3">
                        <input name="email" type="email" class="form-control" placeholder="E-mailadres" required>
                    </div>
                    <div class="mb-3">
                        <input name="password" type="password" class="form-control" placeholder="Wachtwoord" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Maak account</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Heb je al een account? <a href="login.php">Log in</a>
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html>