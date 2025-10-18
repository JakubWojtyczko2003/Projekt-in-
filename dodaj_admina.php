<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: logowanie_admin.php");
    exit();
}

// Sprawdzenie, czy admin_id to 3
if ($_SESSION['admin_id'] != 3) {
    die("Nie masz uprawnień do tej strony.");
}

// Dane do połączenia z bazą danych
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

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_admin_email = $_POST['email'];
    $new_admin_password = $_POST['password'];

    if (!empty($new_admin_email) && !empty($new_admin_password)) {
        // Hashowanie hasła
        $hashed_password = password_hash($new_admin_password, PASSWORD_DEFAULT);

        // Dodanie nowego administratora
        $stmt = $pdo->prepare("
            INSERT INTO admin (email, password_hash, created_at) 
            VALUES (:email, :password_hash, NOW())
        ");
        try {
            $stmt->execute([
                'email' => $new_admin_email,
                'password_hash' => $hashed_password
            ]);
            $message = "Nowy administrator został dodany pomyślnie.";
        } catch (PDOException $e) {
            // Obsługa błędów wstawiania danych
            if ($e->getCode() == 23000) {
                $message = "Podany adres email już istnieje w systemie.";
            } else {
                $message = "Błąd podczas dodawania administratora: " . $e->getMessage();
            }
        }
    } else {
        $message = "Wypełnij wszystkie pola.";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj Administratora</title>
    <link rel="stylesheet" href="style3.css">
</head>
<body>
    <h1>Dodaj Nowego Administratora</h1>
    
    <?php if ($_SESSION['admin_id'] == 3): ?>
        <form method="POST" action="">
            <label for="email">E-mail nowego administratora:</label>
            <input type="email" id="email" name="email" required>
            <br>
            <label for="password">Hasło:</label>
            <input type="password" id="password" name="password" required>
            <br>
            <button type="submit">Dodaj Administratora</button>
        </form>
    <?php else: ?>
        <p>Nie masz uprawnień do dodawania nowych administratorów.</p>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <a href="panel_admina.php">Powrót do Panelu Administratora</a>
</body>
</html>
