<?php
$file = "logs.json";
if (!file_exists($file)) {
    echo "No logs available.";
    exit;
}

$logs = json_decode(file_get_contents($file), true);
$summary = [];

foreach ($logs as $log) {
    $summary[$log['task']] =
        ($summary[$log['task']] ?? 0) + $log['duration'];
}

echo "<h3>Total Hours</h3><ul>";
foreach ($summary as $task => $seconds) {
    $hours = round($seconds / 3600, 2);
    echo "<li><b>$task:</b> $hours hrs</li>";
}
echo "</ul>";
?>
