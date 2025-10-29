<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=db_hotel;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $tables = ['room_types', 'rooms', 'reservations', 'guests'];
    foreach ($tables as $t) {
        $stmt = $pdo->query("SELECT count(*) as c FROM `{$t}`");
        $c = $stmt->fetch(PDO::FETCH_ASSOC);
        echo $t . ': ' . ($c['c'] ?? '0') . PHP_EOL;
    }
} catch (PDOException $e) {
    echo 'ERR: ' . $e->getMessage() . PHP_EOL;
}
