<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;
use App\Models\Ptasks;

$project = Project::where('pr_number', 'PR003')->first();

echo "\n=== PR003 Detailed Analysis ===\n\n";

$tasks = Ptasks::where('pr_number', $project->id)
    ->whereNotNull('expected_com_date')
    ->orderByDesc('expected_com_date')
    ->orderByDesc('id')
    ->get();

echo "All tasks ordered by expected_com_date DESC, then id DESC:\n\n";

foreach ($tasks as $task) {
    echo "ID: {$task->id} | Date: {$task->expected_com_date} | {$task->details}\n";
}

echo "\n\nRelation query result:\n";
$relationTask = $project->taskWithLatestExpectedDate;
echo "ID: {$relationTask->id} | Date: {$relationTask->expected_com_date} | {$relationTask->details}\n";

echo "\n\nExpected: ID 11 (first in ordered list)\n";
echo "Got: ID {$relationTask->id}\n";

if ($relationTask->id == 15) {
    echo "\n⚠️ Issue: hasOne() is returning the LAST row from the ordered query, not the FIRST!\n";
    echo "This is because hasOne() uses ->first() internally on the query.\n";
}
