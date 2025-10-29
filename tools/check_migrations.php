<?php
function listMigrations($dbname)
{
    try {
        $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname={$dbname};charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        $res = $pdo->query("SELECT * FROM migrations ORDER BY version");
        echo "Migrations in {$dbname}:\n";
        foreach ($res as $row) {
            echo $row['version'] . ' - ' . $row['timestamp'] . PHP_EOL;
        }
    } catch (PDOException $e) {
        echo "ERR ({$dbname}): " . $e->getMessage() . PHP_EOL;
    }
}

listMigrations('db_pms');
listMigrations('db_hotel');
listMigrations('db1_pms');
