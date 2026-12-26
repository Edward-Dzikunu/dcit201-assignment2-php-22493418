<?php
declare(strict_types=1);

// Name: Dzikunu Edward
// Student ID: 22493418
// Question 1: Encapsulation - Student Academic Record

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD TEST =====\n\n";

// Create a student record
$student = new StudentRecord("22493418", "Dzikunu Edward");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";
$student->setName("  Dzikunu Edward  ");
echo "Name after trimming: " . $student->getName() . "\n\n";

// Add valid course scores
echo "----- ADDING VALID SCORES -----\n";

$student->addScore("DCIT 201", 85.0);
$student->addScore("DCIT 202", 78.0);
$student->addScore("DCIT 203", 72.0);
$student->addScore("DCIT 204", 67.0);
$student->addScore("DCIT 205", 62.0);
$student->addScore("DCIT 206", 57.0);
$student->addScore("DCIT 207", 52.0);
$student->addScore("DCIT 208", 47.0);
$student->addScore("DCIT 209", 40.0);

echo "Courses added: " . $student->getCourseCount() . "\n";

// Test invalid scores and course codes
echo "\n----- TESTING INVALID INPUTS -----\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 210", 105.0));

echo "Negative score: ";
var_dump($student->addScore("DCIT 210", -5.0));

echo "Invalid course code: ";
var_dump($student->addScore("dcit 210", 80.0));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

// Display scores and grades
echo "\n----- COURSE SCORES AND GRADES -----\n";

$courses = [
    "DCIT 201", "DCIT 202", "DCIT 203",
    "DCIT 204", "DCIT 205", "DCIT 206",
    "DCIT 207", "DCIT 208", "DCIT 209"
];

foreach ($courses as $course) {
    echo $course . ": "
        . $student->getScore($course)
        . " - Grade: "
        . $student->getGrade($course)
        . "\n";
}

echo "\nAverage Score: " . $student->getAverage() . "\n";
echo "Total Courses: " . $student->getCourseCount() . "\n";

// Test a course that does not exist
echo "Grade for missing course: "
    . $student->getGrade("DCIT 299") . "\n";

// Test empty student name
echo "\n----- TESTING EMPTY NAME -----\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

// Test invalid student ID
echo "\n----- TESTING INVALID STUDENT ID -----\n";

try {
    $invalidStudent = new StudentRecord("12345", "Test Student");
} catch (InvalidArgumentException $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

// Test private property protection
echo "\n----- TESTING ENCAPSULATION -----\n";

try {
    echo $student->scores;
} catch (Error $error) {
    echo "Private scores protected: " . $error->getMessage() . "\n";
}

// Test readonly student ID
try {
    $student->studentId = "12345678";
} catch (Error $error) {
    echo "Readonly student ID protected: " . $error->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";