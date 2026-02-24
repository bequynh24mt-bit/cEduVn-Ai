<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $columns = Illuminate\Support\Facades\DB::select("SHOW FULL COLUMNS FROM submissions WHERE Field = 'status'");
    if (empty($columns)) {
        echo "Column 'status' NOT FOUND in 'submissions' table.\n";
    } else {
        echo "Column 'status' FOUND:\n";
        print_r($columns[0]);
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
