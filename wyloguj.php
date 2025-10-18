<?php
// Rozpoczęcie sesji
session_start();

// Sprawdzenie, czy sesja istnieje
if (isset($_SESSION['admin_id'])) {
    // Zniszczenie wszystkich danych sesji
    session_unset();
    session_destroy();
}

// Przekierowanie do strony logowania
header("Location: logowanie_admin.php");
exit();
?>
