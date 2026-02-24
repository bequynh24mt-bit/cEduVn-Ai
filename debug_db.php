<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    echo "Checking connection...\n";
    DB::connection()->getPdo();
    echo "Connected successfully.\n";

    echo "Checking assignments table...\n";
    if (Schema::hasTable('assignments')) {
        echo "Table 'assignments' exists.\n";
        if (!Schema::hasColumn('assignments', 'status')) {
            echo "Adding status column...\n";
            DB::statement("ALTER TABLE assignments ADD COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'");
            echo "Column added successfully.\n";
        } else {
            echo "Column 'status' already exists.\n";
        }
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
