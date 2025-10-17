<?php
// logout.php — wylogowanie użytkownika
session_start();

// Usuwamy wszystkie dane z sesji
$_SESSION = [];

// Usuwamy cookie z identyfikatorem sesji (dla bezpieczeństwa)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Kończymy sesję całkowicie
session_destroy();

// Przekierowanie z powrotem na stronę logowania
header("Location: login.php");
exit;
?>
