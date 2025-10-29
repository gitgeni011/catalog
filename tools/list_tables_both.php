<?php
function listTables($db)
{
    try {
        $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname={$db};charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        $res = $pdo->query("SELECT TABLE_NAME FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type='BASE TABLE'");
        echo "Tables in {$db}:\n";
        foreach ($res as $r) echo " - " . $r['TABLE_NAME'] . "\n";
    } catch (PDOException $e) {
        echo "ERR {$db}: " . $e->getMessage() . PHP_EOL;
    }
}
listTables('db_pms');
echo "\n";
listTables('db1_pms');
