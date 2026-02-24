<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Modifying 'status' column in 'submissions' table...\n";
    Illuminate\Support\Facades\DB::statement("ALTER TABLE submissions MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");
    echo "Column 'status' modified successfully to VARCHAR(20).\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
