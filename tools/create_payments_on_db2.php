<?php
// Creates payments table on secondary DB connection (db2) if not exists.
require __DIR__ . '/../vendor/autoload.php';
// Boot CodeIgniter environment minimally
// We can use Config\Database to connect
require __DIR__ . '/../app/Config/Database.php';

try {
    $db2 = \Config\Database::connect('db2');
    $sql = "CREATE TABLE IF NOT EXISTS payments (
        id BIGSERIAL PRIMARY KEY,
        reservation_id BIGINT,
        amount NUMERIC(12,2) DEFAULT 0,
        method VARCHAR(50),
        status VARCHAR(50) DEFAULT 'pending',
        metadata TEXT,
        created_at TIMESTAMP,
        updated_at TIMESTAMP
    );";
    $db2->simpleQuery($sql);
    echo "payments table ensured on db2\n";
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
