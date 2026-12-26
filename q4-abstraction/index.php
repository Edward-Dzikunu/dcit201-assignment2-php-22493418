<?php
declare(strict_types=1);

// Name: Dzikunu Edward
// Student ID: 22493418
// Question 4: Abstraction - Report Exporters

require_once 'Report.php';

echo "===== REPORT EXPORTER TEST =====\n\n";

// Sample report data: at least three records
$rows = [
    [
        "Student ID" => "22493418",
        "Name" => "Edward",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "22493419",
        "Name" => "Ama",
        "Course" => "DCIT 202",
        "Score" => 78
    ],
    [
        "Student ID" => "22493420",
        "Name" => "Kwame",
        "Course" => "DCIT 203",
        "Score" => 72
    ]
];

// Create exporter objects
$csvExporter = new CsvExporter(
    "Student Academic Report",
    "2026-12-26"
);

$markdownExporter = new MarkdownExporter(
    "Student Academic Report",
    "2026-12-26"
);

// Export CSV report
echo "----- CSV REPORT -----\n";

echo $csvExporter->export($rows);

// Export Markdown report
echo "\n----- MARKDOWN REPORT -----\n";

echo $markdownExporter->export($rows);

// Save both reports
echo "\n----- SAVING REPORTS -----\n";

$csvPath = saveReport(
    $csvExporter,
    $rows,
    "student_report"
);

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student_report"
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

// Test file extensions
echo "\n----- FILE EXTENSIONS -----\n";

echo "CSV extension: "
    . $csvExporter->getFileExtension() . "\n";

echo "Markdown extension: "
    . $markdownExporter->getFileExtension() . "\n";

// Test abstract class instantiation
echo "\n----- ABSTRACT CLASS TEST -----\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-26"
    );
} catch (Error $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";
