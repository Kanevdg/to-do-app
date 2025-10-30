<?php

include 'db.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        echo "Ongeldige inloggegevens!";
    }
}
?>

<form method="post">
    <h2>Inloggen</h2>
    <input name="email" type="email" placeholder="E-mailadres" required><br>
    <input name="password" type="password" placeholder="Wachtwoord" required><br>
    <button type="submit">Inloggen</button>
</form>

<p>Nieuw hier? <a href="register.php">Maak een account</a></p>
