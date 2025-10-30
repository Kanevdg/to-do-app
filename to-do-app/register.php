<?php 

include 'db.php'; ?>

<?php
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

<form method="post">
    <h2>Registreren</h2>
    <input name="username" placeholder="Gebruikersnaam" required><br>
    <input name="email" type="email" placeholder="E-mailadres" required><br>
    <input name="password" type="password" placeholder="Wachtwoord" required><br>
    <button type="submit">Maak account</button>
</form>

<p>Heb je al een account? <a href="login.php">Log in</a></p>