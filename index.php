<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["loggedin"])) {
    header("Location: login.php");
    exit;
}

// Informacje o użytkowniku
$userAgent = $_SERVER['HTTP_USER_AGENT'];
$ipSource = $_SERVER['REMOTE_ADDR'];
$ipTarget = $_SERVER['SERVER_ADDR'];

$xml = simplexml_load_file('xml/dane.xml');
$dane = [];

foreach ($xml->user as $u) {
    $imie = (string)$u->imie;
    $nazwisko = (string)$u->nazwisko;
    $wiek = (string)$u->wiek;
    $telefon = (string)$u->telefon;
    $adres = (string)$u->adres;

    // Sprawdzanie poprawności każdej kolumny
    $imie = preg_match("/^[a-zA-ZąćęłńóśżźĄĆĘŁŃÓŚŻŹ\- ]+$/u", $imie) ? $imie : "Błędne dane";
    $nazwisko = preg_match("/^[a-zA-ZąćęłńóśżźĄĆĘŁŃÓŚŻŹ\- ]+$/u", $nazwisko) ? $nazwisko : "Błędne dane";
    $wiek = ctype_digit($wiek) ? (int)$wiek : "Błędne dane";
    $telefon = ctype_digit($telefon) ? $telefon : "Błędne dane";

    $dane[] = [$imie, $nazwisko, $wiek, $telefon, $adres];
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel główny</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="header">
        <p><strong>User-Agent:</strong> <?= htmlspecialchars($userAgent) ?></p>
        <p><strong>IP źródła:</strong> <?= htmlspecialchars($ipSource) ?></p>
        <p><strong>IP serwera:</strong> <?= htmlspecialchars($ipTarget) ?></p>
        <p><a href="logout.php">Wyloguj</a></p>
    </div>

    <h2>Dane użytkowników</h2>
    <table>
        <tr>
            <th>Imię</th>
            <th>Nazwisko</th>
            <th>Wiek</th>
            <th>Numer telefonu</th>
            <th>Adres</th>
        </tr>

        <?php foreach ($dane as $row): ?>
            <tr>
                <?php foreach ($row as $cell): ?>
                    <td><?= htmlspecialchars($cell) ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

