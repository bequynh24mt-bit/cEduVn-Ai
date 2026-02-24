<?php
$id = 20;
$assignment = \App\Models\AssignmentModel::find($id);
$authId = \Illuminate\Support\Facades\Auth::id();
$sessionId = session('user_id');

echo "Assignment ID: " . $id . "\n";
echo "Assignment Teacher ID: " . ($assignment ? $assignment->teacher_id : 'Not Found') . "\n";
echo "Auth ID: " . ($authId ?? 'NULL') . "\n";
echo "Session user_id: " . ($sessionId ?? 'NULL') . "\n";
