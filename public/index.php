
<?php

require_once __DIR__ . '/../classroom-data.php';
require_once __DIR__ . '/../app/StudentGenerator.php';

$generator = new StudentGenerator();
$allStudents = $generator->createList();


$selectedClass = $_GET['class'] ?? null;

$students = $selectedClass
    ? array_filter($allStudents, fn($s) => $s->className === $selectedClass)
    : $allStudents;


$selectedStudent = null;

if (isset($_GET['student']) && is_numeric($_GET['student'])) {
    $studentId = (int) $_GET['student'];

    foreach ($allStudents as $student) {
        if ($student->id === $studentId) {
            $selectedStudent = $student;
            break;
        }
    }
}



require_once __DIR__ . '/../view/menu.php';
require_once __DIR__ . '/../view/students-table.php';

if ($selectedStudent !== null) {
    require_once __DIR__ . '/../view/student-details.php';
}

