<?php
// Name: King Tei Jedidiah Otum | Student ID: 22468382 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord("22468382", "  Ama Mensah  ");
echo "Student: {$record->getName()} ({$record->studentId})\n";

// Valid scores
var_dump($record->addScore("DCIT 201", 85));
var_dump($record->addScore("DCIT 203", 72.5));
var_dump($record->addScore("MATH 223", 44));

// Rejected: above 100, duplicate, bad format
var_dump($record->addScore("DCIT 205", 101));
var_dump($record->addScore("DCIT 201", 60));
var_dump($record->addScore("dcit201", 60));

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

foreach (["DCIT 201", "DCIT 203", "MATH 223", "DCIT 207"] as $course) {
    echo "$course: {$record->getGrade($course)}\n";
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}