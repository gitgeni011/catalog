<?php
declare(strict_types=1);

// Front controller for the application. This file boots CodeIgniter 4.

// Path to the front controller directory
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

// Load our paths configuration
require __DIR__ . '/../app/Config/Paths.php';
$paths = new Config\Paths();

// If Composer's autoload exists, load it. Not required but recommended.
if (is_file(__DIR__ . '/../vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php';
}

// Load the framework Boot class file directly (safe fallback if composer autoload not present)
$systemBoot = rtrim($paths->systemDirectory, "\\/ ") . DIRECTORY_SEPARATOR . 'Boot.php';
if (! is_file($systemBoot)) {
    // If the system Boot is missing, show a helpful message.
    header('HTTP/1.1 500 Internal Server Error', true, 500);
    echo "Framework Boot file not found: {$systemBoot}";
    exit(1);
}

require_once $systemBoot;

// Boot the application for web requests and exit with the returned code.
exit(\CodeIgniter\Boot::bootWeb($paths));
