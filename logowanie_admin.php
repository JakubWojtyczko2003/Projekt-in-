<?php
session_start();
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

if (isset($_SESSION['admin_id'])) {
    header("Location: panel_admina.php"); 
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Proszę wprowadzić e-mail i hasło.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin) {
                if (password_verify($password, $admin['password_hash'])) {
                    $_SESSION['admin_id'] = $admin['admin_id']; 
                    $_SESSION['admin_email'] = $admin['email']; 
                    header("Location: panel_admina.php"); 
                    exit();
                } else {
                    $error = "Niepoprawne hasło.";
                }
            } else {
                $error = "Administrator o podanym adresie e-mail nie istnieje.";
            }
        } catch (PDOException $e) {
            $error = "Błąd bazy danych: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
    <link rel="stylesheet" href="rejestracja.css">
</head>
<body class="body-rejestracja">
<header>
        <div class="container">
            <img src="logo.png">
            <nav>
                <ul>
                    <li><a href="index1.php">Strona Główna</a></li>
                </ul>
            </nav>
        </div>
    </header>


    <?php
    if (isset($error)) {
        echo "<p style='color: red;'>$error</p>";
    }
    ?>
<!-- Sekcja główna -->
<div class="login-section">
    <div class="login-form">
        <h1>Zaloguj się</h1>
        <!-- Miejsce na komunikaty o błędach lub powodzeniu -->
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['message'])): ?>
            <div class="success-message"><?php echo htmlspecialchars($_GET['message']); ?></div>
        <?php endif; ?>
        
        <!-- Formularz logowania -->
        <form class="formularz" action="logowanie_admin.php" method="post">
            <input type="email" id="email" name="email" placeholder="E-mail" required>
            <input type="password" id="password" name="password" placeholder="Hasło" required>
            <button class="logowanie" type="submit">Zaloguj</button>
        </form>
    </div>

    <!-- Ilustracja obok formularza (jeśli potrzebna) -->
    <div class="login-illustration">
        <img src="image.png" alt="Login Illustration">
    </div>
</div>


</body>
</html>