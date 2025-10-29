<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=db_hotel;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $res = $pdo->query("SELECT * FROM migrations ORDER BY version");
    $rows = $res->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        echo "No rows in migrations table" . PHP_EOL;
    } else {
        foreach ($rows as $r) {
            echo $r['version'] . ' | ' . $r['name'] . PHP_EOL;
        }
    }
} catch (PDOException $e) {
    echo 'ERR: ' . $e->getMessage() . PHP_EOL;
}
