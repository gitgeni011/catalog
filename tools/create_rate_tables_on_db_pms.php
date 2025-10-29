<?php
try {
    // Switch to MySQL; adjust credentials as needed
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=db_pms;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $sql1 = "CREATE TABLE IF NOT EXISTS rate_plans (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        name varchar(150) NOT NULL,
        description text,
        created_at DATETIME,
        updated_at DATETIME
    );";

    $sql2 = "CREATE TABLE IF NOT EXISTS room_rates (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        rate_plan_id int,
        room_id int,
        price DECIMAL(12,2) DEFAULT 0,
        created_at DATETIME,
        updated_at DATETIME
    );";

    $pdo->exec($sql1);
    $pdo->exec($sql2);
    // create indexes - some MySQL versions don't support IF NOT EXISTS for indexes, so ignore errors
    try { $pdo->exec("CREATE UNIQUE INDEX ux_room_rates_plan_room ON room_rates (rate_plan_id, room_id)"); } catch (PDOException $e) {}
    try { $pdo->exec("CREATE INDEX idx_room_rates_plan ON room_rates (rate_plan_id)"); } catch (PDOException $e) {}

    echo "rate_plans and room_rates ensured on db_pms\n";
} catch (PDOException $e) {
    echo 'ERR: ' . $e->getMessage() . PHP_EOL;
}
