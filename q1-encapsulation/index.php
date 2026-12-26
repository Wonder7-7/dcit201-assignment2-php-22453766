<?php
declare(strict_types=1);
// Name: Steve Donkor Hark, Student ID: 22453766, Question 1

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22453766', 'Steve Donkor Hark');

echo "Add DCIT 201: " . var_export($student->addScore('DCIT 201', 82), true) . PHP_EOL;
echo "Add DCIT 203: " . var_export($student->addScore('DCIT 203', 71.5), true) . PHP_EOL;
echo "Add MATH 223: " . var_export($student->addScore('MATH 223', 64), true) . PHP_EOL;

echo "Score above 100: " . var_export($student->addScore('DCIT 205', 105), true) . PHP_EOL;
echo "Duplicate course: " . var_export($student->addScore('DCIT 201', 90), true) . PHP_EOL;
echo "Bad course code: " . var_export($student->addScore('dcit201', 60), true) . PHP_EOL;

echo "Courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

echo "DCIT 201 grade: " . $student->getGrade('DCIT 201') . PHP_EOL;
echo "DCIT 203 grade: " . $student->getGrade('DCIT 203') . PHP_EOL;
echo "MATH 223 grade: " . $student->getGrade('MATH 223') . PHP_EOL;
echo "STAT 111 grade: " . $student->getGrade('STAT 111') . PHP_EOL;

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    echo count($student->scores);
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '11111111';
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}