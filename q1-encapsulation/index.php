<?php
// Name: Kleku Jeffrey | Student ID: 22451517 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'accepted' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('22451517', '  Kleku Jeffrey  ');
echo "Record: {$record->studentId}, {$record->getName()}" . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('DCIT 203, 72.5', $record->addScore('DCIT 203', 72.5));
show('MATH 223, 64', $record->addScore('MATH 223', 64));
show('CBAS 210, 105', $record->addScore('CBAS 210', 105));
show('DCIT 201 again', $record->addScore('DCIT 201', 90));
show('dcit201, 50', $record->addScore('dcit201', 50));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord('123', 'Ama');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
