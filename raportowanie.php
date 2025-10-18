<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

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

// Pobieranie statystyk
$totalReports = $pdo->query("SELECT COUNT(*) FROM reports")->fetchColumn();
$pendingReports = $pdo->query("SELECT COUNT(*) FROM reports WHERE status = 'oczekujące'")->fetchColumn();
$resolvedReports = $pdo->query("SELECT COUNT(*) FROM reports WHERE status = 'rozwiązane'")->fetchColumn();

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style2.css">
    <title>Raportowanie - Panel Admina</title>
</head>
<body>
    <header>
        <h1>Panel Administratora - Raportowanie</h1>
        <div class="top-buttons">
            <a href="panel_admina.php" class="przycisk-zgloszen">Panel Główny</a>
            <a href="logout.php" class="przycisk-wylogowania">Wyloguj się</a>
        </div>
    </header>
    <main>
        <h2>Statystyki Zgłoszeń</h2>
        <table>
            <thead>
                <tr>
                    <th>Rodzaj</th>
                    <th>Liczba</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Wszystkie zgłoszenia</td>
                    <td><?php echo $totalReports; ?></td>
                </tr>
                <tr>
                    <td>Oczekujące</td>
                    <td><?php echo $pendingReports; ?></td>
                </tr>
                <tr>
                    <td>Rozwiązane</td>
                    <td><?php echo $resolvedReports; ?></td>
                </tr>
            </tbody>
        </table>
    </main>
</body>
</html>
