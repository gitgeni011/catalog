<?php
try {
    // Switched to MySQL. Adjust credentials/db name as needed.
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=db_pms;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $res = $pdo->query("SELECT TABLE_NAME FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type='BASE TABLE'");
    foreach ($res as $row) {
        echo $row['TABLE_NAME'] . PHP_EOL;
    }
} catch (PDOException $e) {
    echo 'ERR: ' . $e->getMessage() . PHP_EOL;
}
