<?php
// Create required tables directly in both db_pms and db1_pms (Postgres)
// Converted for MySQL: SERIAL -> INT AUTO_INCREMENT, TIMESTAMP -> DATETIME
$sqls = [
    "CREATE TABLE IF NOT EXISTS room_types (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(191), slug VARCHAR(191), description TEXT, created_at DATETIME, updated_at DATETIME);",
    "CREATE TABLE IF NOT EXISTS rooms (id INT AUTO_INCREMENT PRIMARY KEY, room_number VARCHAR(50), room_type_id INT, floor VARCHAR(50), status VARCHAR(20) DEFAULT 'available', note TEXT, created_at DATETIME, updated_at DATETIME);",
    "CREATE TABLE IF NOT EXISTS guests (id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(100), last_name VARCHAR(100), email VARCHAR(150), phone VARCHAR(50), created_at DATETIME, updated_at DATETIME);",
    "CREATE TABLE IF NOT EXISTS reservations (id INT AUTO_INCREMENT PRIMARY KEY, guest_id INT, status VARCHAR(30) DEFAULT 'booked', from_date DATE, to_date DATE, nights INT DEFAULT 1, total_amount DECIMAL(12,2) DEFAULT 0, notes TEXT, created_at DATETIME, updated_at DATETIME);",
    "CREATE TABLE IF NOT EXISTS reservation_rooms (id INT AUTO_INCREMENT PRIMARY KEY, reservation_id INT, room_id INT, rate DECIMAL(12,2) DEFAULT 0, created_at DATETIME, updated_at DATETIME);",
];

function runOnDb($dbname)
{
    global $sqls;
    try {
        // Use local MySQL (change credentials if needed)
        $pdo = new PDO("mysql:host=127.0.0.1;port=3306;dbname={$dbname};charset=utf8mb4", 'root', '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        foreach ($sqls as $s) {
            $pdo->exec($s);
        }
        echo "Created tables on {$dbname}\n";
    } catch (PDOException $e) {
        echo "ERR {$dbname}: " . $e->getMessage() . PHP_EOL;
    }
}

runOnDb('db_pms');
runOnDb('db1_pms');

echo "Done.\n";
