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

$selectedCategory = $_GET['kategoria'] ?? '';
$admin_id = $_SESSION['admin_id'];

// Konstrukcja zapytania SQL dla widocznych zgłoszeń
$sql = "SELECT * FROM reports WHERE ";
$params = [];

if ($admin_id == 3) {
    // Admin z ID 3 widzi wszystkie zgłoszenia
    $sql .= "(assigned_to IS NULL OR assigned_to = :admin_id OR assigned_to IS NOT NULL)";
} else {
    // Inni administratorzy widzą tylko przypisane do nich zgłoszenia
    $sql .= "assigned_to = :admin_id";
}
// Dodaj filtr statusu
$sql .= " AND status != 'rozwiązane'";
$params['admin_id'] = $admin_id;

$selectedCategory = $_GET['kategoria'] ?? '';
$customCategory = $_GET['custom_kategoria'] ?? '';

if (!empty($customCategory)) {
    $selectedCategory = $customCategory;
}

if ($selectedCategory) {
    $sql .= " AND kategoria = :kategoria";
    $params['kategoria'] = $selectedCategory;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Aktualizacja statusu widoczności
foreach ($reports as $key => $report) {
    $delivery_time = new DateTime($report['delivery_time']);
    $current_date = new DateTime();

    $delay_hours = (int)$report['delay'];
    $interval = $delivery_time->diff($current_date);
    $elapsed_hours = $interval->h + ($interval->days * 24);

    if ($elapsed_hours >= $delay_hours && $report['status'] === 'oczekujące') {
        $reports[$key]['status'] = 'Widoczne';
        $reports[$key]['visible'] = true;
    } else {
        $reports[$key]['status'] = 'Oczekujące';
        $reports[$key]['visible'] = ($report['assigned_to'] == $admin_id);
        $reports[$key]['remaining_time'] = max(0, $delay_hours - $elapsed_hours);
    }
}

// Obsługa formularza
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_id = $_POST['report_id'] ?? null;

    if ($report_id) {
        if (isset($_POST['new_status'])) {
            $new_status = $_POST['new_status'];
            $updateStmt = $pdo->prepare("UPDATE reports SET status = :new_status WHERE report_id = :report_id");
            $updateStmt->execute(['new_status' => $new_status, 'report_id' => $report_id]);
        
            if ($new_status === 'rozwiązane') {
                $solved_date = (new DateTime())->format('Y-m-d H:i:s');
                $updateSolvedDateStmt = $pdo->prepare("UPDATE reports SET solved_date = :solved_date WHERE report_id = :report_id");
                $updateSolvedDateStmt->execute(['solved_date' => $solved_date, 'report_id' => $report_id]);
        
                // Dodaj logikę usuwania zgłoszenia z aktywnej listy
                foreach ($reports as $index => $currentReport) {
                    if ($currentReport['report_id'] == $report_id) {
                        unset($reports[$index]);
                    }
                }
            }
        }
        

        if (isset($_POST['comment'])) {
            $comment = $_POST['comment'];
            $commentStmt = $pdo->prepare("UPDATE reports SET admin_comment = :comment WHERE report_id = :report_id");
            $commentStmt->execute(['comment' => $comment, 'report_id' => $report_id]);
        }

        if (isset($_POST['assign_to'])) {
            $assign_to = $_POST['assign_to'];
            $updateStmt = $pdo->prepare("UPDATE reports SET assigned_to = :assign_to WHERE report_id = :report_id");
            $updateStmt->execute(['assign_to' => $assign_to, 'report_id' => $report_id]);

            // Zmieniono: przypisanie zmienia status zgłoszenia na 'przypisane'
            $updateStatusStmt = $pdo->prepare("UPDATE reports SET status = 'przypisane' WHERE report_id = :report_id");
            $updateStatusStmt->execute(['report_id' => $report_id]);
        }
    }

    header("Location: " . $_SERVER['PHP_SELF'] . "?kategoria=" . $selectedCategory);
    exit();
}
?>




<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administratora</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div style="position: absolute; top: 10px; left: 10px;">
        <a href="raportowanie.php" style="color: #007bff; text-decoration: none; font-weight: bold;">Zobacz statystyki</a>
    </div>
    <h1>Witaj, <?php echo $_SESSION['admin_email']; ?>!</h1>
    <div class="top-buttons">
    <a href="archiwum_zgloszen.php"  class="przycisk-zgloszen">Przejdź do zarchiwizowanych zgłoszeń</a>
	<?php if ($_SESSION['admin_id'] == 3): ?>
    <a href="dodaj_admina.php" class="przycisk-zgloszen">Dodaj nowego administratora</a>
	<?php endif; ?>

    <a href="wyloguj.php" class="przycisk-wylogowania">Wyloguj się</a>

</div>

    <h2>Lista zgłoszeń</h2>
    <form method="GET" action="">
    <label for="kategoria">Filtruj według kategorii:</label>
    <select name="kategoria" id="kategoria">
        <option value="">Wszystkie</option>
        <option value="Przestępstwa i nadużycia finansowe" <?php if ($selectedCategory == 'Przestępstwa i nadużycia finansowe') echo 'selected'; ?>>Przestępstwa i nadużycia finansowe</option>
        <option value="Przestępstwa przeciwko prawu pracy" <?php if ($selectedCategory == 'Przestępstwa przeciwko prawu pracy') echo 'selected'; ?>>Przestępstwa przeciwko prawu pracy</option>
        <option value="Naruszenia ochrony danych osobowych" <?php if ($selectedCategory == 'Naruszenia ochrony danych osobowych') echo 'selected'; ?>>Naruszenia ochrony danych osobowych</option>
        <option value="Nadużycia środowiskowe" <?php if ($selectedCategory == 'Nadużycia środowiskowe') echo 'selected'; ?>>Nadużycia środowiskowe</option>
        <option value="Nieprawidłowości w procesach przetargowych i zamówieniach publicznych" <?php if ($selectedCategory == 'Nieprawidłowości w procesach przetargowych i zamówieniach publicznych') echo 'selected'; ?>>Nieprawidłowości w procesach przetargowych i zamówieniach publicznych</option>
        <option value="Naruszenia standardów etycznych i kodeksu postępowania" <?php if ($selectedCategory == 'Naruszenia standardów etycznych i kodeksu postępowania') echo 'selected'; ?>>Naruszenia standardów etycznych i kodeksu postępowania</option>
        <option value="Oszustwa" <?php if ($selectedCategory == 'Oszustwa') echo 'selected'; ?>>Oszustwa</option>
        <option value="Zagrożenia dla zdrowia i bezpieczeństwa publicznego" <?php if ($selectedCategory == 'Zagrożenia dla zdrowia i bezpieczeństwa publicznego') echo 'selected'; ?>>Zagrożenia dla zdrowia i bezpieczeństwa publicznego</option>
        <option value="Naruszenia prawa konkurencji" <?php if ($selectedCategory == 'Naruszenia prawa konkurencji') echo 'selected'; ?>>Naruszenia prawa konkurencji</option>
        <option value="Naruszenia związane z cyberbezpieczeństwem" <?php if ($selectedCategory == 'Naruszenia związane z cyberbezpieczeństwem') echo 'selected'; ?>>Naruszenia związane z cyberbezpieczeństwem</option>
        <option value="Inne" <?php if ($selectedCategory == 'Inne') echo 'selected'; ?>>Inne</option>
    </select>
    <br>
    <label for="custom_kategoria">Wpisz własną kategorię:</label>
    <input type="text" id="custom_kategoria" name="custom_kategoria" value="<?php echo htmlspecialchars($_GET['custom_kategoria'] ?? ''); ?>">
    <br>
    <button type="submit">Filtruj</button>
</form>


    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Opis</th>
                <th>Kategoria</th>
                <th>Status</th>
                <th>Załącznik</th>
                <th>Komentarz</th>
                <th>Akcja</th>
                <th>Administrator</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reports as $report): ?>
                <?php if ($report['visible'] && $report['status'] !== 'rozwiązane'): ?>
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
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="report_id" value="<?php echo $report['report_id']; ?>">
                                <textarea name="comment"><?php echo htmlspecialchars($report['admin_comment']); ?></textarea>
                                <button type="submit">Zapisz komentarz</button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="report_id" value="<?php echo $report['report_id']; ?>">
                                <select name="new_status">
                                    <option value="oczekujące" <?php echo $report['status'] == 'oczekujące' ? 'selected' : ''; ?>>Oczekujące</option>
                                    <option value="rozwiązane" <?php echo $report['status'] == 'rozwiązane' ? 'selected' : ''; ?>>Rozwiązane</option>
                                </select>
                                <button type="submit">Zmień status</button>
                            </form>
                        </td>
						<td>
							<?php if ($_SESSION['admin_id'] == 3): ?>
								<form method="POST" action="">
									<input type="hidden" name="report_id" value="<?php echo $report['report_id']; ?>">
									
									<!-- Lista rozwijana z administratorami -->
									<select name="assign_to">
										<option value="">Wybierz administratora</option>
										<?php
										// Pobierz listę wszystkich administratorów, którzy nie są adminem o ID 3
										$adminsStmt = $pdo->query("SELECT admin_id, email FROM admin WHERE admin_id != 3");
										$admins = $adminsStmt->fetchAll(PDO::FETCH_ASSOC);

										foreach ($admins as $admin) {
											// Zaznacz administratora, do którego przypisano zgłoszenie
											echo '<option value="' . $admin['admin_id'] . '"';
											if ($report['assigned_to'] == $admin['admin_id']) {
												echo ' selected';
											}
											echo '>' . htmlspecialchars($admin['email']) . '</option>';
										}
										?>
									</select>
									
									<button type="submit">Przypisz</button>
								</form>
							<?php else: ?>
								<!-- Wyświetlenie przypisania dla innych administratorów -->
								<?php 
								if ($report['assigned_to']) {
									// Pobierz dane administratora, któremu przypisano zgłoszenie
									$assignedStmt = $pdo->prepare("SELECT email FROM admin WHERE admin_id = :admin_id");
									$assignedStmt->execute(['admin_id' => $report['assigned_to']]);
									$assignedAdmin = $assignedStmt->fetch(PDO::FETCH_ASSOC);
									echo 'Przypisane do: ' . htmlspecialchars($assignedAdmin['email']);
								} else {
									echo 'Brak przypisania';
								}
								?>
							<?php endif; ?>
						</td>


                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
