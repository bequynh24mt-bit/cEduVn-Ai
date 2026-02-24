<?php
use App\Models\UserModel;
use App\Models\AssignmentModel;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

echo "\n========== USER DATA ==========\n";
// Find user by name from screenshot
$user = UserModel::where('name', 'like', '%Nguyễn Thành Duy%')->first();
if ($user) {
    echo "ID: " . $user->id . "\n";
    echo "Name: " . $user->name . "\n";
    echo "Class: '" . $user->class . "' (Len: " . strlen($user->class) . ")\n";
} else {
    echo "User 'Nguyễn Thành Duy' not found.\n";
    // List all users to be sure
    foreach (UserModel::all() as $u) {
        echo "- {$u->name} [{$u->class}]\n";
    }
}

echo "\n========== ASSIGNMENTS ==========\n";
foreach (AssignmentModel::all() as $a) {
    echo "ID: {$a->id} | Title: {$a->title} | TargetClass: '{$a->class_target}' | Status: {$a->status}\n";
}
