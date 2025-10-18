<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: logowanie_admin.php"); 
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

$kategoriaFilter = isset($_GET['kategoria']) ? $_GET['kategoria'] : '';

$query = "SELECT * FROM reports WHERE status = 'rozwiązane'";

if ($kategoriaFilter) {
    $query .= " AND kategoria = :kategoria";
}

$stmt = $pdo->prepare($query);

if ($kategoriaFilter) {
    $stmt->bindParam(':kategoria', $kategoriaFilter);
}

$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

$kategorie = [
    "Przestępstwa i nadużycia finansowe",
    "Przestępstwa przeciwko prawu pracy",
    "Naruszenia ochrony danych osobowych",
    "Nadużycia środowiskowe",
    "Nieprawidłowości w procesach przetargowych i zamówieniach publicznych",
    "Naruszenia standardów etycznych i kodeksu postępowania",
    "Oszustwa",
    "Zagrożenia dla zdrowia i bezpieczeństwa publicznego",
    "Naruszenia prawa konkurencji",
    "Naruszenia związane z cyberbezpieczeństwem",
    "Inne"
];
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archiwum Zgłoszeń</title>
    <link rel="stylesheet" href="style2.css">

</head>
<body>
    <h1>Archiwum zgłoszeń</h1>
    <div class="top-buttons">
    <a href="panel_admina.php" class="przycisk-zgloszen">Powrót do panelu administratora</a>
    <a href="index1.php" class="przycisk-wylogowania">Wyloguj się</a>
</div>
    <h2>Lista zgłoszeń rozwiązanych</h2>

    <!-- Formularz filtrujący po kategorii -->
    <form method="GET" action="">
        <label for="kategoria">Filtruj po kategorii: </label>
        <select name="kategoria" id="kategoria">
            <option value="">Wszystkie</option>
            <?php foreach ($kategorie as $kategoria): ?>
                <option value="<?php echo htmlspecialchars($kategoria); ?>"
                    <?php if ($kategoria === $kategoriaFilter) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($kategoria); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtruj</button>
    </form>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Opis</th>
                <th>Status</th>
                <th>Kategoria</th> 
                <th>Załącznik</th>
                <th>Data rozwiązania</th>
                <th>Komentarz administratora</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $report): ?>
                <tr>
                    <td><?php echo $report['report_id']; ?></td>
                    <td><?php echo htmlspecialchars($report['description']); ?></td>
                    <td><?php echo $report['status']; ?></td>
                    <td><?php echo htmlspecialchars($report['kategoria']); ?></td> 
                    <td>
                        <?php 
                        
                        if ($report['attachment_path']) {
                            
                            $attachments = json_decode($report['attachment_path'], true);
                            if ($attachments) {
                                
                                foreach ($attachments as $attachment) {
                                    echo '<a href="' . htmlspecialchars($attachment) . '" target="_blank">Pobierz</a><br>';
                                }
                            }
                        } else {
                            echo 'Brak';
                        }
                        ?>
                    </td>
                    <td><?php echo $report['solved_date'] ?: 'Nie określono'; ?></td>
                    <td><?php echo htmlspecialchars($report['admin_comment']) ?: ''; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
