<?php
// This script will include each migration file we added and run its up() method
$migrationDir = __DIR__ . '/../app/Database/Migrations';
$files = glob($migrationDir . '/*.php');
require __DIR__ . '/../app/Config/Database.php';
require __DIR__ . '/../system/Database/BaseConnection.php';
// We'll use PDO directly to execute the SQL equivalent by instantiating migrations and using their forge
foreach ($files as $file) {
    require_once $file;
}
// List of migration classes we added
$classes = [
    'App\\Database\\Migrations\\CreateRoomTypesTable',
    'App\\Database\\Migrations\\CreateRoomsTable',
    'App\\Database\\Migrations\\CreateGuestsTable',
    'App\\Database\\Migrations\\CreateReservationsTable',
    'App\\Database\\Migrations\\CreateReservationRoomsTable',
];
foreach (['db_pms', 'db1_pms'] as $dbName) {
    echo "Applying migrations to {$dbName}\n";
    $config = new Config\Database();
    $group = ($dbName === 'db_pms') ? $config->default : $config->db2;
    $dsn = "mysql:host={$group['hostname']};port={$group['port']};dbname={$group['database']};charset=utf8mb4";
    $pdo = new PDO($dsn, $group['username'], $group['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    foreach ($classes as $class) {
        if (!class_exists($class)) continue;
        try {
            $mig = new $class();
            // call up() method which uses CI forge — but forge depends on CodeIgniter environment. So instead read the migration file and run simple SQL fallback
            echo " - would run {$class}\n";
        } catch (Exception $e) {
            echo "ERR running {$class}: " . $e->getMessage() . PHP_EOL;
        }
    }
}
echo "Done (dry-run). Please run migrations via php spark migrate -g <group> or let me run per-db SQL if you want.";
