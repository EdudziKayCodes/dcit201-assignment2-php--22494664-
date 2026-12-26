<?php
// Name: KUAGBEDZI EDUDZI KOFI | Student ID: 22494664 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n";

$tests = [
    ['DCIT 201', 85], ['MATH 223', 79.5], ['STAT 111', 42],
    ['UGRC 110', 105],
    ['DCIT 201', 70],
    ['dcit201', 60],
];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";
foreach (['DCIT 201', 'MATH 223', 'STAT 111', 'UGRC 110'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
