<?php
declare(strict_types=1);

/*
Name: Christabel Naa Dedei Tagoe
Student ID: 22469764
Question: 4 - Abstraction
*/

require_once 'Exportable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    [
        "Student" => "Ama Mensah",
        "DCIT 201" => 85,
        "DCIT 202" => 78
    ],
    [
        "Student" => "Kofi Asare",
        "DCIT 201" => 72,
        "DCIT 202" => 68
    ],
    [
        "Student" => "Abena Owusu",
        "DCIT 201" => 90,
        "DCIT 202" => 88
    ]
];

$csvExporter = new CsvExporter("Lab Scores Report", "2026-12-26");
$markdownExporter = new MarkdownExporter(
    "Lab Scores Report",
    "2026-12-26"
);

echo "CSV REPORT\n";
echo "----------\n";
echo $csvExporter->export($rows) . "\n\n";

echo "MARKDOWN REPORT\n";
echo "---------------\n";
echo $markdownExporter->export($rows) . "\n\n";

echo "SAVING REPORTS\n";
echo "--------------\n";

$csvPath = saveReport($csvExporter, $rows, "lab_scores");
$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "lab_scores"
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

echo "\nTESTING ABSTRACT CLASS\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-26");
} catch (Error $error) {
    echo "Error: ReportExporter is abstract and cannot be instantiated.\n";
}
