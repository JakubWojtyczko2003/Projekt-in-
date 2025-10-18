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

$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $login = isset($_POST['login']) ? $_POST['login'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($login)) {
        $error = "Login jest wymagany.";
    } elseif (strlen($login) < 3) {
        $error = "Login musi mieć co najmniej 3 znaki.";
    } elseif (strlen($login) > 255) {
        $error = "Login nie może mieć więcej niż 255 znaków.";
    } elseif (empty($password)) {
        $error = "Hasło jest wymagane.";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $error = "Hasło musi się składać z 6 znaków, jednej wielkiej litery i jednego znaku specjalnego.";
    } elseif (!preg_match('/[\W]/', $password)) {
        $error = "Hasło musi się składać z 6 znaków, jednej wielkiej litery i jednego znaku specjalnego.";
    } elseif (strlen($password) < 6) {
        $error = "Hasło musi się składać z 6 znaków, jednej wielkiej litery i jednego znaku specjalnego.";
    } else {
        $checkQuery = "SELECT COUNT(*) FROM users WHERE login = :login";
        $checkStmt = $pdo->prepare($checkQuery);
        $checkStmt->bindParam(':login', $login);
        $checkStmt->execute();

        if ($checkStmt->fetchColumn() > 0) {
            $error = "Niestety nie udało się zarejestrować. To konto już istnieje.";
        } else {
            $uuid = uniqid('', true); 

            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            $query = "INSERT INTO users (user_id, user_uuid, login, password_hash, created_at, updated_at) 
                      VALUES (NULL, :user_uuid, :login, :password_hash, NOW(), NOW())";
            $stmt = $pdo->prepare($query);

            $stmt->bindParam(':user_uuid', $uuid);
            $stmt->bindParam(':login', $login);
            $stmt->bindParam(':password_hash', $password_hash);

            try {
                $stmt->execute();
                $success_message = "Konto zostało utworzone pomyślnie. Teraz możesz się zalogować.";
                header("Location: logowanie.php?message=" . urlencode($success_message));
                exit;
            } catch (PDOException $e) {           
                $error = "Wystąpił błąd podczas rejestracji. Spróbuj ponownie.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarejestruj się</title>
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
                <li><a href="logowanie.php">logowanie</a></li>
            </ul>
        </nav>
    </div>
</header>
<div class="login-section">
    <div class="login-form">
        <h1>Stwórz anonimowe konto</h1>
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if (!empty($success_message)): ?>
            <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="login" placeholder="Login" value="<?php echo htmlspecialchars($login); ?>" required>
            <input type="password" name="password" placeholder="Hasło" required>
            <button type="submit">Zarejestruj</button>
        </form>
    </div>
    <div class="login-illustration">
        <img src="image.png" alt="Registration Illustration">
    </div>
</div>
</body>
</html>
