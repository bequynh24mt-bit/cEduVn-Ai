<?php
use App\Models\UserModel;
use App\Models\AssignmentModel;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

// Manually verify
echo "--- USERS ---\n";
foreach (UserModel::all() as $u) {
    echo "ID: {$u->id}, Name: {$u->name}, Class: {$u->class}, Role: {$u->role}\n";
}

echo "\n--- ASSIGNMENTS ---\n";
foreach (AssignmentModel::all() as $a) {
    echo "ID: {$a->id}, Title: {$a->title}, Subject: {$a->subject}, Target: {$a->class_target}\n";
}
