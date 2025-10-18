<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index2.css">
    <title>Sygnalista</title>
</head>
<body>
    <header>
        <div class="container">
            <img src="logo.png">
            <nav>
                <ul>
                    <li><a href="panel.php">Moje zgłoszenia</a></li>
                    <li><a href="zgloszenie.php">Dodaj Nowe zgłoszenie</a></li>
                    <li><a href="index1.php">Wyloguj się</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: logowanie.php");
    exit;
}
?>
        <h1>Dlaczego warto działać jako <span>sygnalista?</span></h1>

    <main>
        <div class="content">
            <div class="illustration">
                <img src="image.png" alt="Illustration">
            </div>
            <p>
                Sygnalista to osoba, która mając wiedzę o nadużyciach lub naruszeniach, decyduje się przekazać
                te informacje odpowiednim organom lub działom. W roli sygnalisty kluczowa jest dbałość o etykę i
                przejrzystość w firmach oraz instytucjach, co pomaga zapobiegać nielegalnym działaniom, oszustwom
                i innym naruszeniom prawa.
            </p>
            <button onclick="location.href='zgloszenie.php'">Przejdź do formularza zgłoszeń</button>
        </div>
    </main>
</body>
<footer>
        <p>Copyright &copy; 2024 E-sygnalista</p>
    </footer>
</html>
