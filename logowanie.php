<?php

$host = 'localhost'; 
$dbname = 'whistleblower_system'; 
$username = 'root'; 
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Błąd połączenia z bazą danych: " . $e->getMessage());
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = :login");
    $stmt->bindParam(':login', $login);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_start();
        $_SESSION['user_id'] = $user['user_id'];
        header("Location: index2.php");
        exit;
    } else {
        $error = "Błędny login lub hasło, spróbuj ponownie";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zaloguj się</title>
    <link rel="stylesheet" href="rejestracja.css">
</head>
<body>
<header>
        <div class="container">
            <img src="logo.png">
            <nav>
                <ul>
                    <li><a href="index1.php">Strona Główna</a></li>
                    <li><a href="rejestracja.php">Rejestracja</a></li>
                    <li><a href="logowanie.php">Logowanie</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Sekcja główna -->
    <div class="login-section">
        <div class="login-form">
            <h1>Zaloguj się</h1>
            <?php if (!empty($error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['message'])): ?>
                <div class="success-message"><?php echo htmlspecialchars($_GET['message']); ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="login" placeholder="Login" required>
                <input type="password" name="password" placeholder="Hasło" required>
                <button type="submit">Zaloguj</button>
            </form>
        </div>
        <div class="login-illustration">
            <img src="image.png" alt="Login Illustration">
        </div>
    </div>

</body>
</html>
