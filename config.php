<?php
// config.php
function getDBConnection() {
    $config = parse_ini_file(__DIR__ . '/secure/db_config.ini', true);

    $host = $config['database']['host'];
    $dbname = $config['database']['dbname'];
    $username = $config['database']['username'];
    $password = $config['database']['password'];

    try {
        // Tworzymy bezpieczne połączenie z bazą danych (PDO)
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Błąd połączenia z bazą: " . $e->getMessage());
    }
}
?>
