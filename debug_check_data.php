<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

ob_start();

$teacher = App\Models\UserModel::where('role', 'teacher')->first();

if (!$teacher) {
    echo "No teacher found.\n";
    $output = ob_get_clean();
    file_put_contents('debug_log.txt', $output);
    exit;
}

echo "Teacher Class: " . $teacher->class . "\n";
echo "Teacher ID: " . $teacher->id . "\n";

echo "\n--- Assignments ---\n";
$assignments = App\Models\AssignmentModel::where('teacher_id', $teacher->id)->get();

foreach ($assignments as $assignment) {
    $submissionCount = App\Models\SubmissionModel::where('assignment_id', $assignment->id)->count();
    $cleanTitle = preg_replace('/[^A-Za-z0-9 ]/', '', $assignment->title);
    echo "ID: {$assignment->id} | Title: {$cleanTitle} | Target: {$assignment->class_target} | Grade: {$assignment->grade_level} | Submissions: {$submissionCount}\n";

    $subs = App\Models\SubmissionModel::where('assignment_id', $assignment->id)->with('student')->get();
    foreach ($subs as $sub) {
        $sName = preg_replace('/[^A-Za-z0-9 ]/', '', $sub->student->name ?? 'Unknown');
        $sClass = $sub->student->class ?? 'Unknown';
        echo "  - Sub ID: {$sub->id} | Student: {$sName} | Class: {$sClass} \n";
    }
}

echo "\n--- Students in Teacher Class ---\n";
$students = App\Models\UserModel::where('role', 'student')
    ->where('school', $teacher->school)
    ->where('class', $teacher->class)
    ->get();

foreach ($students as $student) {
    $cleanName = preg_replace('/[^A-Za-z0-9 ]/', '', $student->name);
    echo "ID: {$student->id} | Name: {$cleanName} | Class: {$student->class}\n";
}

echo "\n--- New Logic Calculation ---\n";

$totalExpectedNew = 0;
foreach ($assignments as $assignment) {
    echo "Assignment {$assignment->id} Target: " . ($assignment->class_target ?: 'None') . " Grade: " . ($assignment->grade_level ?: 'None') . "\n";

    $query = App\Models\UserModel::where('role', 'student')->where('school', $teacher->school);

    if ($assignment->class_target && $assignment->class_target !== 'all') {
        echo "  - Filtering by class: {$assignment->class_target}\n";
        $query->where('class', $assignment->class_target);
    } elseif ($assignment->grade_level) {
        // This mirrors the logic I put in Controller: if class_target is empty/all, check grade
        if (!$assignment->class_target || $assignment->class_target === 'all') {
            echo "  - Filtering by grade: {$assignment->grade_level}\n";
            $query->where('class', 'like', $assignment->grade_level . '%');
        } else {
            echo "  - Has grade but class_target set to {$assignment->class_target}, using class_target logic above (should be skipped here)\n";
        }
    } else {
        echo "  - No specific filter in first pass.\n";
    }

    $eligibleStudents = $query->count();
    echo "  - Count after filters: {$eligibleStudents}\n";

    // Fallback logic check
    if ($eligibleStudents == 0 && ($assignment->class_target === 'all' || !$assignment->class_target)) {
        echo "  - Fallback to all students in school\n";
        $eligibleStudents = App\Models\UserModel::where('role', 'student')
            ->where('school', $teacher->school)
            ->count();
    }

    echo "  -> Final Eligible for Assign {$assignment->id}: {$eligibleStudents}\n";
    $totalExpectedNew += $eligibleStudents;
}

$totalSubmitted = App\Models\SubmissionModel::whereHas('assignment', function ($q) use ($teacher) {
    $q->where('teacher_id', $teacher->id);
})->count();

$completionRateNew = $totalExpectedNew > 0 ? round(($totalSubmitted / $totalExpectedNew) * 100) : 0;

echo "Total Expected (New): {$totalExpectedNew}\n";
echo "Total Submitted: {$totalSubmitted}\n";
echo "Rate (New): {$completionRateNew}%\n";

$output = ob_get_clean();
file_put_contents('debug_log.txt', $output);
echo "Log written to debug_log.txt";
