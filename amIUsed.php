<?php

$inputFile = 'amIUsed.txt';
$outputFile = 'used.txt';

if (!is_readable($inputFile)) {
    exit("Error: Unable to read {$inputFile}\n");
}

// Read lines while stripping line endings (\n or \r\n) and skipping blank lines
$lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
echo 'Line count: ' . count($lines) . "\n";

$usedItems = [];

foreach ($lines as $line) {
    // Skip lines that do not contain the delimiter
    if (!str_contains($line, '^')) {
        continue;
    }

    [$name, $usageCount] = explode('^', $line, 2);

    if ((float) trim($usageCount) > 0) {
        $usedItems[] = trim($name);
    }
}

// Write all matched items to the file at once
$outputData = $usedItems ? implode("\n", $usedItems) . "\n" : '';
file_put_contents($outputFile, $outputData);

echo 'Total: ' . count($usedItems) . "\n";
