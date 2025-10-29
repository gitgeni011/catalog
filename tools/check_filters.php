<?php

require __DIR__ . '/../app/Config/Filters.php';

// instantiate the Config\Filters class and print aliases
$filters = new Config\Filters();
if (property_exists($filters, 'aliases')) {
    echo "ALIASES:\n";
    foreach ($filters->aliases as $k => $v) {
        echo $k . " => ";
        if (is_array($v)) {
            echo implode(',', $v) . "\n";
        } else {
            echo (is_string($v) ? $v : gettype($v)) . "\n";
        }
    }
} else {
    echo "No aliases property\n";
}
