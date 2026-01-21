<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;

echo "======================================\n";
echo "Checking Expected Completion Date\n";
echo "======================================\n\n";

$project = Project::where('pr_number', 'PR002')->first();

if (!$project) {
    echo "Project PR002 not found!\n";
    exit;
}

echo "Project: {$project->name}\n";
echo "PR Number: {$project->pr_number}\n\n";

echo "--- All Tasks ---\n";
$tasks = $project->tasks()->orderBy('expected_com_date', 'desc')->get();

foreach ($tasks as $task) {
    echo "Task: {$task->details}\n";
    echo "  Expected Date: " . ($task->expected_com_date ?? 'Not Set') . "\n";
    echo "  Status: {$task->status}\n\n";
}

echo "--- Latest Expected Date Task ---\n";
$latestTask = $project->taskWithLatestExpectedDate;

if ($latestTask) {
    echo "Task: {$latestTask->details}\n";
    echo "Expected Date: {$latestTask->expected_com_date}\n";
    echo "Status: {$latestTask->status}\n";
} else {
    echo "No task with expected date found!\n";
}
