<?php
session_start();

if (!isset($_SESSION['user_id'])) { // sprawdzamy, czy użytkownik jest zalogowany
    header("Location: logowanie.php"); 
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

// Pobieramy zgłoszenia dla konkretnego użytkownika
$sql = "SELECT * FROM reports WHERE user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strona Firmy</title>
    <link rel="stylesheet" href="panel.css">
</head>
<body class="body-panel">
<header>
        <div class="container">
            <img src="logo.png">
            <nav>
                <ul>
                    <li><a href="index2.php">Strona Główna</a></li>
                    <li><a href="zgloszenie.php">Dodaj Nowe zgłoszenie</a></li>
                    <li><a href="index1.php">Wyloguj się</a></li>
                    
                </ul>
            </nav>
        </div>
    </header>
    <h2 class="tytul-zgloszenia">Twoje zgłoszenia</h2>
    <section id="tabelka-zgloszenia" class="tabelka-zgloszenia">

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Opis</th>
                <th>Kategoria</th>
                <th>Status</th>
                <th>Załącznik</th>
                <th>Komentarz administratora</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $report): ?>
                <tr>
                    <td><?php echo $report['report_id']; ?></td>
                    <td><?php echo htmlspecialchars($report['description']); ?></td>
                    <td><?php echo htmlspecialchars($report['kategoria']); ?></td>
                    <td><?php echo $report['status']; ?></td>
                    <td>
                        <?php
                            if ($report['attachment_path']) {
                                $attachments = json_decode($report['attachment_path']);
                                if (is_array($attachments)) {
                                    foreach ($attachments as $attachment) {
                                        echo '<a href="' . htmlspecialchars($attachment) . '" target="_blank">Pobierz</a><br>';
                                    }
                                }
                            } else {
                                echo 'Brak';
                            }
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($report['admin_comment'] ?: 'Brak komentarza'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
 </section>
 <footer>
        <p>Copyright &copy; 2024 Moja Firma</p>
    </footer>
</body>
</html>