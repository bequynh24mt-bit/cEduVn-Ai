<?php
use App\Models\UserModel;
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$u = UserModel::where('name', 'like', '%Nguyễn Thành Duy%')->first();
file_put_contents('user_class.txt', "User: {$u->name} | Class: '{$u->class}'");
