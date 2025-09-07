<?php

session_start();
require 'db.php'; // Database connection file (MySQLi)
require('./fpdf/fpdf.php'); // FPDF library

// Retrieve the student_id from the URL
if (!isset($_GET['student_id']) || !is_numeric($_GET['student_id'])) {
    die("Invalid or missing student ID.");
}

$studentId = $_GET['student_id'];

// Fetch attendance records for the specific student
$stmt = $conn->prepare("SELECT * FROM attendance WHERE student_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $studentId); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$attendanceRecords = $result->fetch_all(MYSQLI_ASSOC);

// Check if any attendance records exist
if (empty($attendanceRecords)) {
    die("No attendance records found for student ID: $studentId");
}

// Organize attendance data into a multi-dimensional array
$multiDimensionalArray = [];
foreach ($attendanceRecords as $record) {
    // Each row is an array with 6 elements
    $row = [
        $record['date'] ?? 'N/A',           // Column 1: Date
        $record['total_days'] ?? 'N/A',     // Column 2: Total Days
        $record['days_present'] ?? 'N/A',   // Column 3: Days Present
        $record['days_absent'] ?? 'N/A',    // Column 4: Days Absent
        '',                                 // Column 5: Placeholder for additional data (optional)
        '',                                 // Column 6: Placeholder for additional data (optional)
    ];
    $multiDimensionalArray[] = $row; // Add the row to the multi-dimensional array
}

// Initialize PDF
$pdf = new FPDF('P', 'mm', 'letter'); // Portrait orientation
$pdf->SetAutoPageBreak(true, 10); // Enable auto page break
$pdf->AddPage(); // Add a new page

// Define layout variables
$xPosition = 10;
$yPosition = 10;
$rowHeight = 10;
$columnWidths = [30, 30, 30, 30, 30, 30]; // Widths for each column

// Row 1: Title
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell(array_sum($columnWidths), $rowHeight, "Attendance Report", 0, 0, 'C');

// Add spacing
$pdf->Ln(20);

// Set font for content
$pdf->SetFont('Arial', '', 12);

// Table headers
$headers = ['Date', 'Total Days', 'Days Present', 'Days Absent', 'Column 5', 'Column 6'];

// Draw table headers
$pdf->SetFillColor(200, 200, 200); // Light gray background for headers
foreach ($headers as $i => $header) {
    $pdf->Cell($columnWidths[$i], $rowHeight, $header, 1, 0, 'C', true); // Header cells with borders and background
}
$pdf->Ln(); // Move to the next line after headers

// Populate the table with attendance data
$pdf->SetFont('Arial', '', 10);
$pdf->SetFillColor(255, 255, 255); // White background for content
foreach ($multiDimensionalArray as $row) {
    foreach ($row as $i => $cell) {
        $pdf->Cell($columnWidths[$i], $rowHeight, $cell, 1, 0, 'C'); // Each cell in the row
    }
    $pdf->Ln(); // Move to the next line after each row
}

// Output the PDF
$pdf->Output('D', 'attendance_report.pdf'); // Download the PDF file
?>