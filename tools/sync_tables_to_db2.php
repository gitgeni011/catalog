<?php
// Sync specific tables from db_pms to db1_pms by creating missing tables with basic schemas.
// Convert PostgreSQL definitions to MySQL-compatible statements
$tablesToSync = [
    'rate_plans' => [
        "CREATE TABLE IF NOT EXISTS rate_plans (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            name varchar(150) NOT NULL,
            description text,
            created_at DATETIME,
            updated_at DATETIME
        );"
    ],
    'room_rates' => [
        "CREATE TABLE IF NOT EXISTS room_rates (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            rate_plan_id int,
            room_id int,
            price DECIMAL(12,2) DEFAULT 0,
            created_at DATETIME,
            updated_at DATETIME
        );",
        // MySQL doesn't support IF NOT EXISTS for indexes — we'll try to create and ignore on failure
        "CREATE UNIQUE INDEX ux_room_rates_plan_room ON room_rates (rate_plan_id, room_id);",
        "CREATE INDEX idx_room_rates_plan ON room_rates (rate_plan_id);"
    ],
    'reservation_rooms' => [
        "CREATE TABLE IF NOT EXISTS reservation_rooms (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            reservation_id int,
            room_id int,
            rate DECIMAL(12,2) DEFAULT 0,
            created_at DATETIME,
            updated_at DATETIME
        );"
    ],
];

function execOnDb($dbname, $sqls)
{
    try {
        $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname={$dbname};charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        foreach ($sqls as $s) {
            try { $pdo->exec($s); } catch (PDOException $e) { echo " - SQL error (ignored): " . $e->getMessage() . PHP_EOL; }
        }
        echo "Synced on {$dbname}\n";
    } catch (PDOException $e) {
        echo "ERR {$dbname}: " . $e->getMessage() . PHP_EOL;
    }
}

// run against db1_pms
foreach ($tablesToSync as $t => $sqls) {
    echo "Ensuring {$t} on db1_pms...\n";
    execOnDb('db1_pms', $sqls);
}

echo "Done\n";
