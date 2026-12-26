<?php
declare(strict_types=1);

/*
Name: Christabel Naa Dedei Tagoe
Student ID: 22469764
Question: 1 - Encapsulation
*/

require_once 'StudentRecord.php';

try {
    $student = new StudentRecord("22469764", "Christabel Tagoe");

    echo "STUDENT ACADEMIC RECORD\n";
    echo "-----------------------\n";

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    echo "ADDING COURSE SCORES\n";

    var_dump($student->addScore("DCIT 201", 85.0));
    var_dump($student->addScore("DCIT 202", 76.0));
    var_dump($student->addScore("DCIT 203", 68.0));

    echo "\nTESTING INVALID SCORES\n";

    var_dump($student->addScore("DCIT 204", 105.0));
    var_dump($student->addScore("DCIT 201", 90.0));
    var_dump($student->addScore("dcit 205", 80.0));

    echo "\nACADEMIC SUMMARY\n";
    echo "Course Count: " . $student->getCourseCount() . "\n";
    echo "Average Score: " . $student->getAverage() . "\n";

    echo "\nCOURSE GRADES\n";
    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
    echo "DCIT 204: " . $student->getGrade("DCIT 204") . "\n";

    echo "\nTESTING EMPTY NAME\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $error) {
        echo "Error: " . $error->getMessage() . "\n";
    }

    echo "\nTESTING PRIVATE SCORES PROPERTY\n";

    try {
        var_dump($student->scores);
    } catch (Error $error) {
        echo "Error: Cannot access private scores property.\n";
    }

    echo "\nTESTING READONLY STUDENT ID\n";

    try {
        $student->studentId = "12345678";
    } catch (Error $error) {
        echo "Error: Cannot change readonly student ID.\n";
    }

} catch (InvalidArgumentException $error) {
    echo "Error: " . $error->getMessage() . "\n";
}