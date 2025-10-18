<?php
session_start();

if (!isset($_SESSION['user_id'])) {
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['description'])) {
        $error = "Opis zgłoszenia jest wymagany.";
    } else {
        unset($error); 
        $description = $_POST['description'];
        $user_id = $_SESSION['user_id'];
        $category = $_POST['category'];

        // Sprawdź, czy użytkownik podał niestandardową kategorię
        if ($category === "Inne" && !empty($_POST['custom_category'])) {
            $category = $_POST['custom_category'];
        }

        $delay_hours = is_numeric($_POST['czas']) ? (int)$_POST['czas'] : 0;

        // Obsługa załączników
        $attachment_paths = [];
        if (isset($_FILES['attachment']) && is_array($_FILES['attachment']['name']) && !empty($_FILES['attachment']['name'][0])) {
            $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
            $upload_dir = 'uploads/';

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            for ($i = 0; $i < count($_FILES['attachment']['name']); $i++) {
                $file_name = $_FILES['attachment']['name'][$i];
                $file_tmp = $_FILES['attachment']['tmp_name'][$i];
                $file_type = $_FILES['attachment']['type'][$i];

                if (in_array($file_type, $allowed_types)) {
                    $file_path = $upload_dir . uniqid() . '_' . basename($file_name);
                    if (move_uploaded_file($file_tmp, $file_path)) {
                        $attachment_paths[] = $file_path;
                    } else {
                        $error = "Błąd podczas przesyłania pliku.";
                        break;
                    }
                } else {
                    $error = "Nieprawidłowy typ pliku.";
                    break;
                }

                if (count($attachment_paths) == 3) {
                    break;
                }
            }

            if (isset($error)) {
                echo "<p style='color: red;'>$error</p>";
            }
        }

        if (!isset($error)) {
            try {
                $admin_id = 3; // Przypisany admin (domyślnie)
                $assigned_to = null; // Nieprzypisane do żadnego użytkownika na start
                $attachment_paths_json = json_encode($attachment_paths);

                $stmt = $pdo->prepare(
                    "INSERT INTO reports (user_id, description, status, attachment_path, delay, admin_id, kategoria, assigned_to) 
                     VALUES (:user_id, :description, 'oczekujące', :attachment_path, :delay, :admin_id, :kategoria, :assigned_to)"
                );
                $stmt->bindParam(':user_id', $user_id);
                $stmt->bindParam(':description', $description);
                $stmt->bindParam(':attachment_path', $attachment_paths_json);
                $stmt->bindParam(':delay', $delay_hours);
                $stmt->bindParam(':admin_id', $admin_id);
                $stmt->bindParam(':kategoria', $category);
                $stmt->bindParam(':assigned_to', $assigned_to);
                $stmt->execute();

                $success = "Zgłoszenie dodano poprawnie.";

            } catch (PDOException $e) {
                $error = "Błąd bazy danych: " . $e->getMessage();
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
    <link rel="stylesheet" href="zgloszenie.css">
    <title>Dodaj Zgłoszenie</title>
    <script>
        function toggleCustomCategory() {
            const categorySelect = document.getElementById("category");
            const customCategoryDiv = document.getElementById("customCategoryDiv");
            if (categorySelect.value === "Inne") {
                customCategoryDiv.style.display = "block";
            } else {
                customCategoryDiv.style.display = "none";
                document.getElementById("customCategory").value = ""; // Reset pola tekstowego
            }
        }
    </script>
</head>
<body>
<header>
    <div class="container">
        <img src="logo.png">
        <nav>
            <ul>
                <li><a href="index2.php">Strona główna</a></li>
                <li><a href="panel.php">Moje zgłoszenia</a></li>
                <li><a href="index1.php">Wyloguj się</a></li>
            </ul>
        </nav>
    </div>
</header>
<main>
    <?php
    if (isset($error)) {
        echo "<p style='color: red;'>$error</p>";
    }
    if (isset($success)) {
        echo "<p style='color: green;'>$success</p>";
    }
    ?>

    <form action="zgloszenie.php" method="post" enctype="multipart/form-data">
        <h2 class="opis">Opis zgłoszenia</h2>
        <label for="opis">Opis zgłoszenia:</label>
        <textarea class="opis" id="description" name="description" rows="4" cols="50"></textarea><br>

        <label for="category">Kategoria:</label>
        <select class="kategoria" id="category" name="category" onchange="toggleCustomCategory()">
            <option value="Przestępstwa i nadużycia finansowe">Przestępstwa i nadużycia finansowe</option>
            <option value="Przestepstwa przeciwko prawu pracy">Przestepstwa przeciwko prawu pracy</option>
            <option value="Naruszenie ochrony danych osobowych">Naruszenie ochrony danych osobowych</option>
            <option value="Nadużycia środowiskowe">Nadużycia środowiskowe</option>
            <option value="Nieprawidłowości w procesach przetargowych i zamówieniach publicznych">Nieprawidłowości w procesach przetargowych i zamówieniach publicznych</option>
            <option value="Naruszenia standardów etycznych i kodeksu postępowania">Naruszenia standardów etycznych i kodeksu postępowania</option>
            <option value="Oszustwa">Oszustwa</option>
            <option value="Zagrożenia dla zdrowia i bezpieczeństwa publicznego">Zagrożenia dla zdrowia i bezpieczeństwa publicznego</option>
            <option value="Naruszenia prawa konkurencji">Naruszenia prawa konkurencji</option>
            <option value="Naruszenia związane z cyberbezpieczeństwem">Naruszenia związane z cyberbezpieczeństwem</option>
            <option value="Inne">Inne</option>
        </select><br>

        <div id="customCategoryDiv" style="display: none; margin-top: 10px; width: 100%; text-align: center;">
            <label for="customCategory">Wpisz własną kategorię:</label><br>
            <input type="text" id="customCategory" name="custom_category" placeholder="Wpisz kategorię">
        </div><br>

        <label for="attachment">Załączniki (maksymalnie 3 pliki):</label>
        <input id="attachment" type="file" name="attachment[]" multiple><br>

        <label for="czas">Czas dostarczenia zgłoszenia (w godzinach):</label>
        <input id="czas" type="number" name="czas" value="0" min="0" required><br>

        <button type="submit">Dodaj Zgłoszenie</button>
    </form>
</main>
<footer>
    <p>Copyright &copy; 2024 E-sygnalista</p>
</footer>
</body>
</html>
