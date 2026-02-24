<?php
use App\Models\UserModel;
use App\Models\AssignmentModel;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$user = UserModel::where('name', 'like', '%Nguyễn Thành Duy%')->first();
if ($user) {
    echo "USER: {$user->name} | Class: [{$user->class}]\n";
}

$assignments = AssignmentModel::all();
foreach ($assignments as $a) {
    echo "TASK: {$a->title} | Target: [{$a->class_target}]\n";
}
