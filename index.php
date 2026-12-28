<?php
// Name: Joseph Sackey | Student ID: 22471518 | Question 1
declare(strict_types=1);

require 'StudentRecord.php';

$r = new StudentRecord('12345678', '  Ama Mensah  ');
echo $r->studentId . ' ' . $r->getName() . PHP_EOL;
echo 'Average with no scores: ' . $r->getAverage() . PHP_EOL;

$tests = [['DCIT 201', 85], ['DCIT 203', 72.5], ['MATH 223', 44], ['DCIT 205', 101],
          ['DCIT 205', -1], ['DCIT 201', 60], ['dcit201', 70]];
foreach ($tests as [$code, $score]) {
    echo "Add $code $score: " . ($r->addScore($code, $score) ? 'added' : 'rejected') . PHP_EOL;
}

echo 'Score DCIT 201: ' . $r->getScore('DCIT 201') . PHP_EOL;
echo 'Courses: ' . $r->getCourseCount() . PHP_EOL;
echo 'Average: ' . $r->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'DCIT 999'] as $code) {
    echo "Grade $code: " . $r->getGrade($code) . PHP_EOL;
}

try { new StudentRecord('123', 'Kofi'); }
catch (InvalidArgumentException $e) { echo 'Caught: ' . $e->getMessage() . PHP_EOL; }

try { $r->setName('   '); }
catch (InvalidArgumentException $e) { echo 'Caught: ' . $e->getMessage() . PHP_EOL; }

try { echo $r->scores['DCIT 201']; }
catch (Error $e) { echo 'Caught: ' . $e->getMessage() . PHP_EOL; }

try { $r->studentId = '87654321'; }
catch (Error $e) { echo 'Caught: ' . $e->getMessage() . PHP_EOL; }
