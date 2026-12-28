<?php

require_once __DIR__ . '/StudentRecord.php'; // if not already autoloaded

$record = new StudentRecord(/* ... */);

try {
    $record->setName(' ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    echo $record->scores['DCIT 201'];
} catch (Throwable $e) {
    echo "Cannot access \$scores: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "Cannot modify \$studentId: " . $e->getMessage() . "\n";
}