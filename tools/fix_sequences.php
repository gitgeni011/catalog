<?php
$tables = ['room_types', 'rooms', 'guests', 'reservations', 'reservation_rooms'];
$databases = ['db_pms', 'db1_pms'];

foreach ($databases as $dbName) {
    try {
        // Switch to MySQL (assume local root with no password). Adjust credentials if needed.
        $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname={$dbName};charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        echo "Fixing auto_increment on {$dbName}\n";
        foreach ($tables as $t) {
            // get max id
            $stmt = $pdo->query("SELECT COALESCE(MAX(id),0) as m FROM `{$t}`");
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            $m = $res['m'] ?? 0;
            $next = intval($m) + 1;
            // Set the AUTO_INCREMENT value for MySQL
            try {
                $pdo->exec("ALTER TABLE `{$t}` AUTO_INCREMENT = {$next}");
                echo " - {$t}: max={$m}, set next={$next}\n";
            } catch (PDOException $e) {
                echo " - {$t}: could not set AUTO_INCREMENT ({$e->getMessage()})\n";
            }
        }
    } catch (PDOException $e) {
        echo "ERR {$dbName}: " . $e->getMessage() . "\n";
    }
}
echo "Done.\n";
