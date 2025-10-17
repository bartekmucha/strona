<?php
session_start();

// wczytujemy tablicę z credentials.php
$credentials = include __DIR__ . '/credentials.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : '';
    $password = isset($_POST["password"]) ? $_POST["password"] : '';

    if (isset($credentials[$username]) && $credentials[$username] === $password) {
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Niepoprawny login lub hasło!";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Logowanie</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="">
            <label for="username">Użytkownik:</label>
            <input type="text" name="username" required><br>

            <label for="password">Hasło:</label>
            <input type="password" name="password" required><br>

            <input type="submit" value="Zaloguj">
        </form>
    </div>
</body>
</html>

