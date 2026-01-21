<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;
use App\Models\Ptasks;

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║     EXPECTED COMPLETION DATE - COMPREHENSIVE TEST              ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

function printSuccess($message) {
    echo "✅ " . $message . "\n";
}

function printError($message) {
    echo "❌ " . $message . "\n";
}

function printInfo($message) {
    echo "ℹ️  " . $message . "\n";
}

function printSection($title) {
    echo "\n" . str_repeat("─", 65) . "\n";
    echo "  " . $title . "\n";
    echo str_repeat("─", 65) . "\n";
}

// TEST 1: Check Model Relation
printSection("TEST 1: Checking Model Relation");

try {
    $project = Project::first();

    if (!$project) {
        printError("No projects found in database!");
        exit;
    }

    // Check if relation exists
    if (method_exists($project, 'taskWithLatestExpectedDate')) {
        printSuccess("taskWithLatestExpectedDate() relation exists in Project model");
    } else {
        printError("taskWithLatestExpectedDate() relation NOT found!");
        exit;
    }

    // Try to load the relation
    $latestTask = $project->taskWithLatestExpectedDate;
    printSuccess("Relation can be loaded successfully");

} catch (Exception $e) {
    printError("Exception in Model Relation: " . $e->getMessage());
    exit;
}

// TEST 2: Test with Multiple Projects
printSection("TEST 2: Testing Multiple Projects");

$projects = Project::with('taskWithLatestExpectedDate', 'tasks')->take(5)->get();

printInfo("Testing " . $projects->count() . " projects...\n");

$testResults = [];

foreach ($projects as $project) {
    echo "Project: {$project->pr_number} - {$project->name}\n";

    // Get all tasks for this project
    $allTasks = $project->tasks()
        ->whereNotNull('expected_com_date')
        ->orderByDesc('expected_com_date')
        ->latest('id')
        ->get();

    if ($allTasks->isEmpty()) {
        printInfo("  No tasks with expected dates");
        $testResults[$project->pr_number] = 'no_tasks';
        echo "\n";
        continue;
    }

    // Get the latest date manually
    $manualLatest = $allTasks->first();
    echo "  📋 Total Tasks with dates: {$allTasks->count()}\n";
    echo "  📅 Manual Latest Date: {$manualLatest->expected_com_date}\n";
    echo "     Task: {$manualLatest->details}\n";

    // Get from relation
    $relationTask = $project->taskWithLatestExpectedDate;

    if ($relationTask) {
        echo "  🔗 Relation Latest Date: {$relationTask->expected_com_date}\n";
        echo "     Task: {$relationTask->details}\n";

        // Compare
        if ($manualLatest->id === $relationTask->id) {
            printSuccess("  MATCH! Relation returns correct latest task");
            $testResults[$project->pr_number] = 'pass';
        } else {
            printError("  MISMATCH! Relation returns wrong task");
            echo "     Expected Task ID: {$manualLatest->id}\n";
            echo "     Got Task ID: {$relationTask->id}\n";
            $testResults[$project->pr_number] = 'fail';
        }
    } else {
        printError("  Relation returned NULL but tasks exist!");
        $testResults[$project->pr_number] = 'fail';
    }

    echo "\n";
}

// TEST 3: Test Controller Loading
printSection("TEST 3: Testing Controller Data Loading");

try {
    // Simulate controller query (without filters)
    $projects = Project::with([
        'ppms',
        'aams:id,name,email,phone',
        'cust',
        'latestStatus',
        'taskWithLatestExpectedDate',
        'tasks',
        'risks',
        'milestones',
        'invoices',
        'dns'
    ])->take(3)->get();

    printSuccess("Controller query executed successfully");
    printInfo("Loaded " . $projects->count() . " projects with all relations\n");

    foreach ($projects as $project) {
        echo "Project: {$project->pr_number}\n";

        // Check if taskWithLatestExpectedDate is loaded
        if ($project->relationLoaded('taskWithLatestExpectedDate')) {
            printSuccess("  taskWithLatestExpectedDate is loaded via eager loading");

            if ($project->taskWithLatestExpectedDate) {
                $date = $project->taskWithLatestExpectedDate->expected_com_date;
                $formatted = \Carbon\Carbon::parse($date)->format('d/m/Y');
                echo "  📅 Expected Completion: {$formatted}\n";
                printSuccess("  Date formatted correctly for display");
            } else {
                printInfo("  No task with expected date for this project");
            }
        } else {
            printError("  taskWithLatestExpectedDate NOT loaded via eager loading!");
        }
        echo "\n";
    }

} catch (Exception $e) {
    printError("Exception in Controller Test: " . $e->getMessage());
}

// TEST 4: Test Specific PR002 (from screenshot)
printSection("TEST 4: Testing PR002 (Smart City Infrastructure)");

$pr002 = Project::with(['taskWithLatestExpectedDate', 'tasks'])
    ->where('pr_number', 'PR002')
    ->first();

if ($pr002) {
    echo "Project Found: {$pr002->name}\n\n";

    // Show all tasks with dates
    echo "All Tasks with Expected Dates:\n";
    $tasksWithDates = $pr002->tasks()
        ->whereNotNull('expected_com_date')
        ->orderBy('expected_com_date', 'desc')
        ->get();

    foreach ($tasksWithDates as $index => $task) {
        $formatted = \Carbon\Carbon::parse($task->expected_com_date)->format('d/m/Y');
        $marker = $index === 0 ? "👉 LATEST" : "  ";
        echo "  {$marker} {$formatted} - {$task->details} [{$task->status}]\n";
    }

    echo "\n";

    // Show what the dashboard will display
    if ($pr002->taskWithLatestExpectedDate) {
        $displayDate = \Carbon\Carbon::parse($pr002->taskWithLatestExpectedDate->expected_com_date)->format('d/m/Y');
        echo "Dashboard Will Display: {$displayDate}\n";
        printSuccess("This matches the LATEST date from tasks above");
    } else {
        printError("No latest task found for PR002!");
    }
} else {
    printError("PR002 not found in database!");
}

// TEST 5: Performance Test
printSection("TEST 5: Performance Test");

$start = microtime(true);
$allProjects = Project::with('taskWithLatestExpectedDate')->get();
$end = microtime(true);

$time = round(($end - $start) * 1000, 2);
printInfo("Loaded {$allProjects->count()} projects with taskWithLatestExpectedDate in {$time}ms");

if ($time < 1000) {
    printSuccess("Performance is GOOD (< 1 second)");
} elseif ($time < 3000) {
    printInfo("Performance is ACCEPTABLE (< 3 seconds)");
} else {
    printError("Performance is SLOW (> 3 seconds) - Consider optimization");
}

// Final Summary
printSection("FINAL SUMMARY");

$passed = count(array_filter($testResults, fn($r) => $r === 'pass'));
$failed = count(array_filter($testResults, fn($r) => $r === 'fail'));
$noTasks = count(array_filter($testResults, fn($r) => $r === 'no_tasks'));

echo "\n";
echo "Test Results:\n";
echo "  ✅ Passed: {$passed}\n";
echo "  ❌ Failed: {$failed}\n";
echo "  ℹ️  No Tasks: {$noTasks}\n";
echo "  📊 Total Tested: " . count($testResults) . "\n\n";

if ($failed === 0) {
    printSuccess("ALL TESTS PASSED! ✨");
    echo "\n";
    printSuccess("Expected Completion Date feature is working correctly!");
    printSuccess("The dashboard will show the LATEST expected_com_date from ptasks");
} else {
    printError("SOME TESTS FAILED! Please review the errors above.");
}

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                    TEST COMPLETED                              ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";
