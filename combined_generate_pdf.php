<?php

session_start();
require 'db.php';
require('./fpdf/fpdf.php');

// Fetch all students from the database
$stmt = $conn->query("SELECT * FROM schools");
$schools = $stmt->fetch_all(MYSQLI_ASSOC);
$school = $schools[0];

$studentId = $_GET['student_id'];

// Fetch the specific student from the database
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $studentId); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$student = $result->fetch_assoc();


$teacher_id = $student['teacher_id'];

// Fetch the specific student from the database
$stmt = $conn->prepare("SELECT * FROM teachers WHERE id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $teacher_id); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$teachers = $result->fetch_assoc();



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

// Fetch all rows as an associative array
$attendance = $result->fetch_all(MYSQLI_ASSOC);

// Debugging: Print the fetched attendance records
// echo "<pre>";
// print_r($attendance);
// echo "</pre>";


// Fetch the specific student from the database
$stmt = $conn->prepare("SELECT * FROM total_attendance WHERE student_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $studentId); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$total_attendance = $result->fetch_assoc();

// Fetch attendance records for the specific student
$stmt = $conn->prepare("SELECT * FROM subject_grades WHERE student_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $studentId); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Fetch all rows as an associative array
$subject_grades = $result->fetch_all(MYSQLI_ASSOC);

// Debugging: Print the fetched attendance records
// echo "<pre>";
// print_r($subject_grades);
// echo "</pre>";

$stmt = $conn->prepare("SELECT * FROM mapeh_prgress WHERE student_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $studentId); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Fetch all rows as an associative array
$mapeh_grades = $result->fetch_all(MYSQLI_ASSOC);

// Debugging: Print the fetched attendance records
// echo "<pre>";
// print_r($mapeh_grades);
// echo "</pre>";


$stmt = $conn->prepare("SELECT * FROM learning_progress WHERE student_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $studentId); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Fetch all rows as an associative array
$learning_progress = $result->fetch_all(MYSQLI_ASSOC);

// Debugging: Print the fetched attendance records
// echo "<pre>";
// print_r($learning_progress);
// echo "</pre>";

$stmt = $conn->prepare("SELECT * FROM general_average WHERE student_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $studentId); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Fetch all rows as an associative array
$general_average = $result->fetch_all(MYSQLI_ASSOC);

// Debugging: Print the fetched attendance records
// echo "<pre>";
// print_r($general_average);
// echo "</pre>";


$stmt = $conn->prepare("SELECT * FROM core_values WHERE student_id = ?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind the parameter
$stmt->bind_param('i', $studentId); // 'i' specifies the parameter type as integer

// Execute the query
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Fetch all rows as an associative array
$core_values = $result->fetch_all(MYSQLI_ASSOC);

// Debugging: Print the fetched attendance records
// echo "<pre>";
// print_r($core_values);
// echo "</pre>";


$pdf = new FPDF('L', 'mm', 'letter'); // Landscape orientation, millimeters as unit, letter size

$pdf->SetAutoPageBreak(true, 1);

$pdf->AddPage();

// Set line thickness for the border (e.g., 1 mm)
$pdf->SetLineWidth(0.5);

// Draw a rectangle around the entire page
// The dimensions of the letter size in landscape are 279.4 mm (width) x 215.9 mm (height)
$pdf->Rect(1, 1, 279.4 - 2, 215.9 - 2); // Adjusted for margins (1mm on each side)

$pdf->SetFont('Arial', 'B', 20);

// Define column widths and spacing
$columnWidth = 130; // Width of each column
$columnSpacing = 8; // Space between columns

// Table headers


//    * * * * * Column 1: Left-aligned content * * * * *
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetXY(5, 1); // Position for the first column (10mm from left, 30mm from top)
$pdf->Cell($columnWidth, 10, '', 0, 1, '');
$pdf->SetXY(5, 13);
$pdf->Cell($columnWidth, 10, 'REPORT ON ATTENDANCE', 0, 1, 'C');


// Create 13 smaller columns inside this cell
$pdf->SetXY(5, 25);
$pdf->SetLineWidth(0.2);
$pdf->SetFont('Arial', 'B', 10);

// Define widths for the 13 columns
$largeColumnWidth = 17; // Larger width for columns 1 and 13
$smallColumnWidth = ($columnWidth - 2 * $largeColumnWidth) / 11; // Equal width for columns 2 to 12

// First large column (empty)
$xPosition = 5; // Starting X position
$pdf->SetXY($xPosition, 25);
$pdf->Cell($largeColumnWidth, 10, "", 1, 0, 'C'); // Larger column 1 (empty)

// Hardcoded placement of months
$xPosition += $largeColumnWidth; // Move X position for the next column
$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Jun", 'T', 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Jul", 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Aug", 'T', 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Sept", 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Oct", 'T', 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Nov", 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Dec", 'T', 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Jan", 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Feb", 'T', 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Mar", 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 25);
$pdf->Cell($smallColumnWidth, 10, "Apr", 'T', 0, 'C');
$xPosition += $smallColumnWidth;

// Last large column (Total)
$pdf->SetXY($xPosition, 25);
$pdf->Cell($largeColumnWidth, 10, "Total", 1, 0, 'C'); // Larger column 13 (Total)



// Create 13 smaller columns inside this cell
$pdf->SetXY(5, 35);
$pdf->SetLineWidth(0.2);
$pdf->SetFont('Arial', 'B', 10);

// Define widths for the 13 columns
$largeColumnWidth = 17; // Larger width for columns 1 and 13
$smallColumnWidth = ($columnWidth - 2 * $largeColumnWidth) / 11; // Equal width for columns 2 to 12

// First large column (empty)
$xPosition = 5; // Starting X position
$pdf->SetXY($xPosition, 35);
$pdf->MultiCell(17, 8, "No. of school days", 'L', 'L'); // Multi-line text

$pdf->SetFont('Arial', '', 10);

// Hardcoded placement of months
$xPosition += $largeColumnWidth; // Move X position for the next column
$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24,  $attendance[0]['no_of_school_days'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24,  $attendance[1]['no_of_school_days'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[2]['no_of_school_days'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[3]['no_of_school_days'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[4]['no_of_school_days'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[5]['no_of_school_days'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[6]['no_of_school_days'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[7]['no_of_school_days'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[8]['no_of_school_days'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[9]['no_of_school_days'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 35);
$pdf->Cell($smallColumnWidth, 24, $attendance[10]['no_of_school_days'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

// Last large column (Total)
$pdf->SetXY($xPosition, 35);
$pdf->Cell($largeColumnWidth, 24, $total_attendance['total_school_days'], "R", 0, 'C'); // Larger column 13 (Total)


// Create 13 smaller columns inside this cell
$pdf->SetXY(5, 59);
$pdf->SetLineWidth(0.2);
$pdf->SetFont('Arial', 'B', 10);

// Define widths for the 13 columns
$largeColumnWidth = 17; // Larger width for columns 1 and 13
$smallColumnWidth = ($columnWidth - 2 * $largeColumnWidth) / 11; // Equal width for columns 2 to 12

// First large column (empty)
$xPosition = 5; // Starting X position
$pdf->SetXY($xPosition, 59);
$pdf->MultiCell(17, 8, "No. of days present", 1, 'L'); // Multi-line text

$pdf->SetFont('Arial', '', 10);

// Hardcoded placement of months
$xPosition += $largeColumnWidth; // Move X position for the next column
$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[0]['no_of_days_present'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[1]['no_of_days_present'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[2]['no_of_days_present'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[3]['no_of_days_present'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[4]['no_of_days_present'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[5]['no_of_days_present'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[6]['no_of_days_present'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[7]['no_of_days_present'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[8]['no_of_days_present'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[9]['no_of_days_present'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 59);
$pdf->Cell($smallColumnWidth, 24, $attendance[10]['no_of_days_present'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

// Last large column (Total)
$pdf->SetXY($xPosition, 59);
$pdf->Cell($largeColumnWidth, 24, $total_attendance['total_days_present'], 1, 0, 'C'); // Larger column 13 (Total)


// Create 13 smaller columns inside this cell
$pdf->SetXY(5, 83);
$pdf->SetLineWidth(0.2);
$pdf->SetFont('Arial', 'B', 10);

// Define widths for the 13 columns
$largeColumnWidth = 17; // Larger width for columns 1 and 13
$smallColumnWidth = ($columnWidth - 2 * $largeColumnWidth) / 11; // Equal width for columns 2 to 12

// First large column (empty)
$xPosition = 5; // Starting X position
$pdf->SetXY($xPosition, 83);
$pdf->MultiCell(17, 8, "No. of days absent", "LB", 'L'); // Multi-line text

$pdf->SetFont('Arial', '', 10);

// Hardcoded placement of months
$xPosition += $largeColumnWidth; // Move X position for the next column
$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[0]['no_of_days_absent'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[1]['no_of_days_absent'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[2]['no_of_days_absent'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[3]['no_of_days_absent'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[4]['no_of_days_absent'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[5]['no_of_days_absent'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[6]['no_of_days_absent'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[7]['no_of_days_absent'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[8]['no_of_days_absent'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[9]['no_of_days_absent'], "B", 0, 'C');
$xPosition += $smallColumnWidth;

$pdf->SetXY($xPosition, 83);
$pdf->Cell($smallColumnWidth, 24, $attendance[10]['no_of_days_absent'], 1, 0, 'C');
$xPosition += $smallColumnWidth;

// Last large column (Total)
$pdf->SetXY($xPosition, 83);
$pdf->Cell($largeColumnWidth, 24, $total_attendance['total_days_absent'], "RB", 0, 'C'); // Larger column 13 (Total)





$pdf->SetFont('Arial', 'B', 14);
$pdf->SetXY(5, 120);
$pdf->Cell($columnWidth, 10, "PARENT / GUARDIAN'S SIGNATURE", 0, 1, 'C');

// Define column widths for the two columns
$smallColumnWidth = 45; // Width of the first (smaller) column
$largeColumnWidth = $columnWidth - $smallColumnWidth; // Width of the second (larger) column

// Position for the two columns
$xPosition = 5; // Starting X position
$yPosition = 135; // Y position below the signature text

// First column (smaller width)
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($smallColumnWidth, 15, "1st QUARTER", 0, 0, 'C'); // Smaller column with content


$pdf->SetFont('Arial', '', 12);
// Second column (larger width)
$xPosition += $smallColumnWidth; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($largeColumnWidth, 15, "_______________________________       ", 0, 0, 'C'); // Larger column with content


// Position for the two columns
$xPosition = 5; // Starting X position
$yPosition = 150; // Y position below the signature text

$pdf->SetFont('Arial', 'B', 14);
// First column (smaller width)
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($smallColumnWidth, 15, "2nd QUARTER", 0, 0, 'C'); // Smaller column with content


$pdf->SetFont('Arial', '', 12);
// Second column (larger width)
$xPosition += $smallColumnWidth; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($largeColumnWidth, 15, "_______________________________       ", 0, 0, 'C'); // Larger column with content

// Position for the two columns
$xPosition = 5; // Starting X position
$yPosition = 165; // Y position below the signature text

$pdf->SetFont('Arial', 'B', 14);
// First column (smaller width)
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($smallColumnWidth, 15, "3rd QUARTER", 0, 0, 'C'); // Smaller column with content


$pdf->SetFont('Arial', '', 12);
// Second column (larger width)
$xPosition += $smallColumnWidth; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($largeColumnWidth, 15, "_______________________________       ", 0, 0, 'C'); // Larger column with content


// Position for the two columns
$xPosition = 5; // Starting X position
$yPosition = 180; // Y position below the signature text

$pdf->SetFont('Arial', 'B', 14);
// First column (smaller width)
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($smallColumnWidth, 15, "4th QUARTER", 0, 0, 'C'); // Smaller column with content

$pdf->SetFont('Arial', '', 12);
// Second column (larger width)
$xPosition += $smallColumnWidth; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($largeColumnWidth, 15, "_______________________________       ", 0, 0, 'C'); // Larger column with content










//  * * * * * Column 2: Right-aligned content * * * * * 
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY(5 + $columnWidth + $columnSpacing, 1); // Position for the second column
$pdf->Cell($columnWidth, 10, 'DepEd Form 138-E', 0, 1, 'L');
$pdf->SetXY(5 + $columnWidth + $columnSpacing, 11);
$pdf->Cell($columnWidth, 5, 'Republic of the Philippines', 0, 1, 'C');


// Position for the second column
$pdf->SetXY(5 + $columnWidth + $columnSpacing, 18);

// Define column widths
$smallColumnWidth = 20; // Width of the first and third columns
$largeColumnWidth = $columnWidth - 2 * $smallColumnWidth; // Width of the second column

// First column (smaller width)
$xPosition = 5 + $columnWidth + $columnSpacing; // Starting X position
$yPosition = 16; // Y position
$pdf->SetXY($xPosition, $yPosition);

// Add the School logo image
$imagePath = 'C:\xampp\htdocs\form138\assets\img\orosite_logo.jpeg'; // Path to the image file
$imageWidth = 20; // Width of the image (same as the column width)
$imageHeight = 20; // Height of the image (matches the cell height)

$pdf->Image($imagePath, $xPosition, $yPosition, $imageWidth, $imageHeight, '', '', '', false, 300);

// Second column (larger width with 4 rows)
$xPosition += $smallColumnWidth; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition);

// Draw 4 rows inside the second column (hardcoded)
$rowHeight = 5; // Height of each row

// Row 1
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($largeColumnWidth, $rowHeight, "Department of Education", 0, 0, 'C');

// Row 2
$pdf->SetXY($xPosition, $yPosition + $rowHeight);
$pdf->Cell($largeColumnWidth, $rowHeight, "Region: " . $school['region'], 0, 0, 'C');

// Row 3
$pdf->SetXY($xPosition, $yPosition + 2 * $rowHeight);
$pdf->Cell($largeColumnWidth, $rowHeight, "SCHOOLS DIVISION OFFICE OF "  . $school['city'], 0, 0, 'C');

// Row 4: Two-column layout
$pdf->SetXY($xPosition, $yPosition + 3 * $rowHeight);

// First column: District: L
$pdf->Cell($largeColumnWidth / 2, $rowHeight, "District: ", 0, 0, 'R');

$pdf->SetXY($xPosition + $largeColumnWidth / 2 , $yPosition + 3 * $rowHeight);
// Second column: Empty cell with a bottom border
$pdf->Cell($largeColumnWidth / 4, $rowHeight, $school['district'], "B", 0, 'C');

// Third column (smaller width)
$xPosition += $largeColumnWidth; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition);

// Add the DepEd logo image
$imagePath = 'C:\xampp\htdocs\form138\assets\img\deped_logo.jpg'; // Path to the image file
$imageWidth = 20; // Width of the image (same as the column width)
$imageHeight = 20; // Height of the image (matches the cell height)

$pdf->Image($imagePath, $xPosition, $yPosition, $imageWidth, $imageHeight, '', '', '', false, 300);


$pdf->SetXY(5 + $columnWidth + $columnSpacing, 43); // Position for the second column

// Define column widths
$schoolLabelWidth = 50; // Width of the "School:" column (smaller)
$schoolInputWidth = $columnWidth - $schoolLabelWidth; // Width of the input column (larger)

$pdf->SetFont('Arial', 'B', 11);
// First column (smaller width for "School:")
$pdf->Cell($schoolLabelWidth, 5, "School: ", 0, 0, 'R'); // Smaller column with label
$pdf->SetFont('Arial', '', 11);
// Second column (larger width for underscores)
$pdf->Cell(50, 5, $school['school_name'], "B", 1, 'C'); // Larger column with underscores
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetXY(5 + $columnWidth + $columnSpacing, 51);
$pdf->Cell($columnWidth, 5, 'PROGRESS REPORT CARD', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($columnWidth + $columnSpacing - 5, 58);
$syInputWidth = $columnWidth / 2; // Width of the input column (larger)
$pdf->SetFont('Arial', '', 10);
// First column (smaller width for "School:")
$pdf->Cell($syInputWidth, 5, "S.Y. ", 0, 0, 'R'); // Smaller column with label
// Second column (larger width for underscores)
$pdf->Cell($syInputWidth - 40, 5, $school['start_school_year'] . " - " . $school['end_school_year'], "B", 1, 'C'); // Larger column with underscores


$pdf->SetXY(5 + $columnWidth + $columnSpacing, 65); // Position for the second column

// Define column widths
$fixedColumnWidth = 20; // Width of the first and second columns
$remainingWidth = $columnWidth - $fixedColumnWidth; // Remaining width after the first two columns

$pdf->SetFont('Arial', '', 10);

// First column (fixed width)
$pdf->Cell($fixedColumnWidth, 5, "Name:", 0, 0, 'L'); // First column with label

$student_name = htmlspecialchars($student['first_name']) . ' ' .
(isset($student['middle_name']) && !empty($student['middle_name']) 
? htmlspecialchars(substr($student['middle_name'], 0, 1)) . '. ' 
: '') .
htmlspecialchars($student['last_name']) .
(isset($student['suffix']) && !empty($student['suffix']) 
? ' ' . htmlspecialchars($student['suffix']) 
: '');
// Second column (fixed width)
$pdf->Cell($remainingWidth, 5, $student_name, "B", 0, 'L'); // Second column (empty)


$pdf->SetXY(5 + $columnWidth + $columnSpacing, 70); // Position for the second column

// Define column widths
$fixedColumnWidth = 20; // Width of the first and second columns
$remainingWidth = $columnWidth - 2 * $fixedColumnWidth; // Remaining width after the first two columns
$secondColumnWidth = $remainingWidth / 2; // Width of the third column
$fourthColumnWidth = $remainingWidth / 2; // Width of the fourth column

$pdf->SetFont('Arial', '', 10);

// First column (fixed width)
$pdf->Cell($fixedColumnWidth, 5, "Age:", 0, 0, 'L'); // First column with label

// Second column (fixed width)
$pdf->Cell($secondColumnWidth, 5, $student['age'], "B", 0, 'C'); // Second column (empty)

// Third column (half of remaining width)
$pdf->Cell($fixedColumnWidth, 5, "Sex:", 0, 0, 'L'); // Third column (empty)

// Fourth column (half of remaining width)
$pdf->Cell($fourthColumnWidth, 5, $student['sex'], "B", 1, 'C'); // Fourth column (empty)


$pdf->SetXY(5 + $columnWidth + $columnSpacing, 75); // Position for the second column

// Define column widths
$fixedColumnWidth = 20; // Width of the first and second columns
$remainingWidth = $columnWidth - 2 * $fixedColumnWidth; // Remaining width after the first two columns
$secondColumnWidth = $remainingWidth / 2; // Width of the third column
$fourthColumnWidth = $remainingWidth / 2; // Width of the fourth column

$pdf->SetFont('Arial', '', 10);

// First column (fixed width)
$pdf->Cell($fixedColumnWidth, 5, "Grade:", 0, 0, 'L'); // First column with label

// Second column (fixed width)
$pdf->Cell($secondColumnWidth, 5, $student['grade_level'], "B", 0, 'C'); // Second column (empty)

// Third column (half of remaining width)
$pdf->Cell($fixedColumnWidth, 5, "Section:", 0, 0, 'L'); // Third column (empty)

// Fourth column (half of remaining width)
$pdf->Cell($fourthColumnWidth, 5, $student['section'], "B", 1, 'C'); // Fourth column (empty)



$pdf->SetXY(5 + $columnWidth + $columnSpacing, 80); // Position for the second column

// Define column widths
$fixedColumnWidth = 20; // Width of the first and second columns
$remainingWidth = $columnWidth - 2 * $fixedColumnWidth; // Remaining width after the first two columns
$secondColumnWidth = $remainingWidth / 2; // Width of the third column
$fourthColumnWidth = $remainingWidth / 2; // Width of the fourth column

$pdf->SetFont('Arial', '', 10);

// First column (fixed width)
$pdf->Cell($fixedColumnWidth, 5, "School Year:", 0, 0, 'L'); // First column with label

// Second column (fixed width)
$pdf->Cell($secondColumnWidth, 5, $student['school_year'], "B", 0, 'C'); // Second column (empty)

// Third column (half of remaining width)
$pdf->Cell($fixedColumnWidth, 5, "LRN:", 0, 0, 'L'); // Third column (empty)

// Fourth column (half of remaining width)
$pdf->Cell($fourthColumnWidth, 5, $student['LRN'], "B", 1, 'C'); // Fourth column (empty)



$pdf->SetXY(5 + $columnWidth + $columnSpacing, 90); // Position for the second column
$pdf->SetFont('Arial', '', 11);
// First column (fixed width)
$pdf->Cell($fixedColumnWidth, 5, "Dear Parent,", 0, 0, 'L');

$pdf->SetXY(5 + $columnWidth + $columnSpacing, 98); // Position for the second column
$pdf->SetFont('Arial', '', 11);

// Define the width of the MultiCell
$multiCellWidth = $columnWidth; // Use the full width of the column

// Add the multi-line text using MultiCell
$pdf->MultiCell($multiCellWidth, 5, "            This report card shows the ability and progress your child has made in the different learning areas as well as his/her core values.", 0, 'L');


$pdf->SetXY(5 + $columnWidth + $columnSpacing, 113); // Position for the second column
$pdf->SetFont('Arial', '', 11);

// Define the width of the MultiCell
$multiCellWidth = $columnWidth; // Use the full width of the column

// Add the multi-line text using MultiCell
$pdf->MultiCell($multiCellWidth, 5, "            The school welcomes you should you desire to know more about your child's progress.", 0, 'L');



$pdf->SetXY(5 + $columnWidth + $columnSpacing, 115); // Position for the second column
$pdf->SetFont('Arial', '', 10);

// Define the width of the MultiCell
$multiCellWidth = $columnWidth; // Use the full width of the column

// Define column widths and spacing
$column1Width = ($columnWidth - 2) / 2; // Width of the first column
$column2Width = ($columnWidth - 2) / 2; // Width of the second column
$columnSpacing = 5; // Space between the two columns
$rowHeight = 5; // Height of each row

// Starting position for the two columns
$xPosition = 5 + $columnWidth + $columnSpacing; // X position
$yPosition = $pdf->GetY() + 10; // Y position (below the MultiCell)

// First column (hardcoded 2 rows)
$pdf->SetXY($xPosition, $yPosition + 1 * $rowHeight);
$pdf->Cell($column1Width, $rowHeight, $school['principal'], "B", 0, 'C'); // Row 2

$pdf->SetXY($xPosition, $yPosition + 2 * $rowHeight);
$pdf->Cell($column1Width, $rowHeight, "Principal", 0, 0, 'C'); // Row 3

$teacher_name = htmlspecialchars($teachers['first_name']) . ' ' .
(isset($teachers['middle_name']) && !empty($teachers['middle_name']) 
? htmlspecialchars(substr($teachers['middle_name'], 0, 1)) . '. ' 
: '') .
htmlspecialchars($teachers['last_name']) .
(isset($teachers['suffix']) && !empty($teachers['suffix']) 
? ' ' . htmlspecialchars($teachers['suffix']) 
: '');
// Second column (hardcoded 2 rows)
$xPosition += $column1Width + $columnSpacing; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($column2Width, $rowHeight, $teacher_name, "B", 0, 'C'); // Row 1

$pdf->SetXY($xPosition, $yPosition + $rowHeight);
$pdf->Cell($column2Width, $rowHeight, "Teacher", 0, 0, 'C'); // Row 2


$pdf->SetXY(5 + $columnWidth + $columnSpacing, 143); // Position for the second column
$pdf->SetFont('Arial', 'B', 11);
// First column (fixed width)
$pdf->Cell(5 + $columnWidth + $columnSpacing, 5, "Certificate of Transfer", 0, 0, 'C');


$pdf->SetXY(5 + $columnWidth + $columnSpacing, 150); // Position for the second column
$pdf->SetFont('Arial', '', 10);

// Define column widths
$fixedColumnWidth = 20; // Width of the 1st and 3rd columns
$remainingWidth = $columnWidth - 2 * $fixedColumnWidth; // Remaining width after the fixed columns
$secondColumnWidth = $remainingWidth / 2; // Width of the 2nd column
$fourthColumnWidth = $remainingWidth / 2; // Width of the 4th column

// First column (fixed width)
$pdf->Cell($fixedColumnWidth + 13, 5, "Admitted to Grade: ", 0, 0, 'L'); // 1st column with content

// Second column (half of remaining width)
$pdf->Cell($secondColumnWidth - 8, 5, "", "B", 0, 'C'); // 2nd column with content

// Third column (fixed width)
$pdf->Cell($fixedColumnWidth - 5, 5, "Section:", 0, 0, 'L'); // 3rd column with content

// Fourth column (half of remaining width)
$pdf->Cell($fourthColumnWidth, 5, "", "B", 1, 'C'); // 4th column with content

$pdf->SetXY(5 + $columnWidth + $columnSpacing, 157); // Position for the second column
$pdf->SetFont('Arial', '', 10);

// Define column widths
$fixedColumnWidth = 55; // Width of the 1st columns
$remainingWidth = $columnWidth - $fixedColumnWidth; // Remaining width after the fixed columns

// First column (fixed width)
$pdf->Cell($fixedColumnWidth, 5, "Eligibility for admission to Grade: ", 0, 0, 'L'); // 1st column with content

// Second column (half of remaining width)
$pdf->Cell($remainingWidth, 5, "", "B", 0, 'C'); // 2nd column with content



$pdf->SetXY(5 + $columnWidth + $columnSpacing, 165); // Position for the second column
$pdf->SetFont('Arial', '', 10);
// First column (fixed width)
$pdf->Cell(5 + $columnWidth + $columnSpacing, 5, "Approved: ", 0, 0, 'L');



$pdf->SetXY(5 + $columnWidth + $columnSpacing, 152); // Position for the second column
$pdf->SetFont('Arial', '', 10);

// Define the width of the MultiCell
$multiCellWidth = $columnWidth; // Use the full width of the column

// Define column widths and spacing
$column1Width = ($columnWidth - 2) / 2; // Width of the first column
$column2Width = ($columnWidth - 2) / 2; // Width of the second column
$columnSpacing = 5; // Space between the two columns
$rowHeight = 5; // Height of each row

// Starting position for the two columns
$xPosition = 5 + $columnWidth + $columnSpacing; // X position
$yPosition = $pdf->GetY() + 17; // Y position (below the MultiCell)

// First column (hardcoded 2 rows)
$pdf->SetXY($xPosition, $yPosition + 1 * $rowHeight);
$pdf->Cell($column1Width, $rowHeight, "", "B", 0, 'C'); // Row 2

$pdf->SetXY($xPosition, $yPosition + 2 * $rowHeight);
$pdf->Cell($column1Width, $rowHeight, "Principal", 0, 0, 'C'); // Row 3

// Second column (hardcoded 2 rows)
$xPosition += $column1Width + $columnSpacing; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition - 3);
$pdf->Cell($column2Width, $rowHeight, "", "B", 0, 'C'); // Row 1

$pdf->SetXY($xPosition, $yPosition + $rowHeight - 3);
$pdf->Cell($column2Width, $rowHeight, "Teacher", 0, 0, 'C'); // Row 2


$pdf->SetXY(5 + $columnWidth + $columnSpacing, 184); // Position for the second column
$pdf->SetFont('Arial', 'B', 11);
// First column (fixed width)
$pdf->Cell(5 + $columnWidth + $columnSpacing, 5, "Cancellation of Eligibility to Transfer", 0, 0, 'C');


$pdf->SetFont('Arial', '', 10);
// Define column widths
$column1Width = $columnWidth / 4; // Width of the first column
$column2Width = $columnWidth / 4; // Width of the second column
$column3Width = $columnWidth / 4; // Width of the third column
$column4Width = $columnWidth / 4; // Width of the fourth column
$column3and4Width = $column3Width + $column4Width;
$rowHeight = 5; // Height of each row

// Starting position for the four columns
$xPosition1 = 5 + $columnWidth + $columnSpacing; // X position for the first column
$xPosition2 = $xPosition1 + $column1Width; // X position for the second column
$xPosition3 = $xPosition2 + $column2Width; // X position for the third column
$xPosition4 = $xPosition3 + $column3Width; // X position for the fourth column
$yPosition = $pdf->GetY() + 8; // Y position (below the text)

// First column (hardcoded 4 rows)
$pdf->SetXY($xPosition1, $yPosition - 3);
$pdf->Cell($column1Width, $rowHeight, "Admitted in:", 0, 0, 'L'); // Row 1

$pdf->SetXY($xPosition1, $yPosition + $rowHeight - 1);
$pdf->Cell($column1Width, $rowHeight, "Date:", 0, 0, 'L'); // Row 2

$pdf->SetXY($xPosition1, $yPosition + 2 * $rowHeight);
$pdf->Cell($column1Width, $rowHeight, "", 0, 0, 'C'); // Row 3

$pdf->SetXY($xPosition1, $yPosition + 3 * $rowHeight);
$pdf->Cell($column1Width, $rowHeight, "", 0, 0, 'C'); // Row 4

// Second column (hardcoded 4 rows)
$pdf->SetXY($xPosition2, $yPosition - 3);
$pdf->Cell($column2Width, $rowHeight, "", "B", 0, 'C'); // Row 1

$pdf->SetXY($xPosition2, $yPosition + $rowHeight - 1);
$pdf->Cell($column2Width, $rowHeight, "", "B", 0, 'C'); // Row 2

$pdf->SetXY($xPosition2, $yPosition + 2 * $rowHeight);
$pdf->Cell($column2Width, $rowHeight, "", 0, 0, 'C'); // Row 3

$pdf->SetXY($xPosition2, $yPosition + 3 * $rowHeight);
$pdf->Cell($column2Width, $rowHeight, "", 0, 0, 'C'); // Row 4

// Third column (hardcoded 4 rows)
$pdf->SetXY($xPosition3, $yPosition);
$pdf->Cell($column3and4Width, $rowHeight, "", 0, 0, 'C'); // Row 1

$pdf->SetXY($xPosition3, $yPosition + $rowHeight);
$pdf->Cell($column3and4Width, $rowHeight, "", 0, 0, 'C'); // Row 2

$pdf->SetXY($xPosition3, $yPosition + 2 * $rowHeight);
$pdf->Cell($column3and4Width, $rowHeight, "", "B", 0, 'C'); // Row 3

$pdf->SetXY($xPosition3, $yPosition + 3 * $rowHeight);
$pdf->Cell($column3and4Width, $rowHeight, "Principal", 0, 0, 'C'); // Row 4


$pdf->AddPage();

// Set line thickness for the border (e.g., 1 mm)
$pdf->SetLineWidth(0.5);

// Draw a rectangle around the entire page
// The dimensions of the letter size in landscape are 279.4 mm (width) x 215.9 mm (height)
$pdf->Rect(1, 1, 279.4 - 2, 215.9 - 2); // Adjusted for margins (1mm on each side)

$pdf->SetFont('Arial', 'B', 20);

// Define column widths and spacing
$columnWidth = 135; // Width of each column
$columnSpacing = 4; // Space between columns




//    * * * * * Column 1: Left-aligned content * * * * *
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetXY(5, 5);
$pdf->Cell($columnWidth, 5, 'REPORT ON LEARNING PROGRESS AND ACHIEVEMENT', 0, 1, 'C');

// Define column widths and spacing
$columnWidth_LearningAreas = 58; // Width of the "Learning Areas" column
$columnWidth_Quarter = 9;       // Width of each "Quarter" sub-column
$columnWidth_FinalGrade = 21;    // Width of the "Final Grade" column
$columnWidth_Remarks = 20;       // Width of the "Remarks" column

// Start position for the table
$xPosition = 5;
$yPosition = 15;

// Header Row
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($columnWidth_LearningAreas, 12, "Learning Areas", "TLB", 0, 'C'); // Learning Areas column

// Quarter column (spanning 4 sub-columns)
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter * 4, 5, "Quarter", "TBL", 0, 'C'); // Quarter column (spanning 4 sub-columns)

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 12, "Final Grade", "TBL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 12, "Remarks", 1, 1, 'C'); // Remarks column

// Sub-columns for "Quarter"
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 7, "1", "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 7, "2", "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 7, "3", "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 7, "4", "BL", 1, 'C'); // Quarter 4


// Start position for the table
$xPosition = 5;
$yPosition = 22;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "Filipino", "LTB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter,9, $subject_grades[0]['FIL'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[1]['FIL'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[2]['FIL'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[3]['FIL'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, $learning_progress[0]['FIL'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, $learning_progress[0]['FIL_remarks'], "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 31;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "English", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[0]['ENG'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[1]['ENG'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[2]['ENG'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[3]['ENG'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, $learning_progress[0]['ENG'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, $learning_progress[0]['ENG_remarks'], "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 40;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "Mathematics", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[0]['MATH'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[1]['MATH'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[2]['MATH'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[3]['MATH'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, $learning_progress[0]['MATH'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, $learning_progress[0]['MATH_remarks'], "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 49;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "Science", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[0]['SCI'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[1]['SCI'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[2]['SCI'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[3]['SCI'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, $learning_progress[0]['SCI'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, $learning_progress[0]['SCI_remarks'], "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 58;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "Araling Panlipunan (AP)", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[0]['AP'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[1]['AP'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[2]['AP'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[3]['AP'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, $learning_progress[0]['AP'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, $learning_progress[0]['AP_remarks'], "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 67;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 10; // Height of the cell
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + 5);
$pdf->MultiCell($columnWidth_LearningAreas, 5.5, "Technology & Livelihood Education (TLE)", "LB", 'L');

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 11, $subject_grades[0]['TLE'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 11, $subject_grades[1]['TLE'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 11, $subject_grades[2]['TLE'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 11, $subject_grades[3]['TLE'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 11, $learning_progress[0]['TLE'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 11, $learning_progress[0]['TLE_remarks'], "BRL", 1, 'C'); // Remarks column

// Start position for the table
$xPosition = 5;
$yPosition = 78;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "MAPEH", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[0]['MAPEH'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[1]['MAPEH'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[2]['MAPEH'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[3]['MAPEH'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, $learning_progress[0]['MAPEH'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, $learning_progress[0]['MAPEH_remarks'], "BRL", 1, 'C'); // Remarks column

// Start position for the table
$xPosition = 5;
$yPosition = 87;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "      Music", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[0]['MUSIC'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[1]['MUSIC'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[2]['MUSIC'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[3]['MUSIC'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, " ", "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, " ", "BRL", 1, 'C'); // Remarks column

// Start position for the table
$xPosition = 5;
$yPosition = 96;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "      Arts", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[0]['ARTS'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[1]['ARTS'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[2]['ARTS'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[3]['ARTS'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, " ", "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, " ", "BRL", 1, 'C'); // Remarks column

// Start position for the table
$xPosition = 5;
$yPosition = 105;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "      Physical Education (PE)", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[0]['PE'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[1]['PE'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[2]['PE'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[3]['PE'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, " ", "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, " ", "BRL", 1, 'C'); // Remarks column

// Start position for the table
$xPosition = 5;
$yPosition = 114;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "      Health", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[0]['HEALTH'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[1]['HEALTH'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[2]['HEALTH'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $mapeh_grades[3]['HEALTH'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, " ", "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, " ", "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 123;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "Edukasyon sa Pagpapakatao (EsP)", "LB", 0, 'L'); // Learning Areas column

$pdf->SetFont('Arial', '', 8);
// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[0]['ESP'], "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[1]['ESP'], "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[2]['ESP'], "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, $subject_grades[3]['ESP'], "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, $learning_progress[0]['ESP'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, $learning_progress[0]['ESP_remarks'], "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 132;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 9, "", "LB", 0, 'L'); // Learning Areas column

// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter, 9, " ", "BL", 0, 'C'); // Quarter 1
$pdf->Cell($columnWidth_Quarter, 9, " ", "BL", 0, 'C'); // Quarter 2
$pdf->Cell($columnWidth_Quarter, 9, " ", "BL", 0, 'C'); // Quarter 3
$pdf->Cell($columnWidth_Quarter, 9, " ", "BL", 1, 'C'); // Quarter 4

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 9, " ", "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 9, " ", "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 146;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 5; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas + ($columnWidth_Quarter * 4), 13, "General Average", "LB", 0, 'C'); // Learning Areas column

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade, 13, $general_average[0]['general_average'], "BL", 0, 'C'); // Final Grade column

// Remarks column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4) + $columnWidth_FinalGrade, $yPosition);
$pdf->Cell($columnWidth_Remarks, 13, $general_average[0]['remarks'], "BRL", 1, 'C'); // Remarks column


// Start position for the table
$xPosition = 5;
$yPosition = 160;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 8, "Descriptors", 0, 0, 'C'); // Descriptors

// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter * 4, 8, "Grading Scale", 0, 0, 'C'); // Grading Scale

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade + $columnWidth_Remarks, 8, "Remarks", 0, 0, 'C'); // Remarks


// Start position for the table
$xPosition = 5;
$yPosition = 165;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 8, "Outstanding", 0, 0, 'L'); // Descriptors

// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter * 4, 8, "90-100", 0, 0, 'C'); // Grading Scale

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade + $columnWidth_Remarks, 8, "Passed", 0, 0, 'C'); // Remarks


// Start position for the table
$xPosition = 5;
$yPosition = 170;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 8, "Very Satisfactory", 0, 0, 'L'); // Descriptors

// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter * 4, 8, "85-89", 0, 0, 'C'); // Grading Scale

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade + $columnWidth_Remarks, 8, "Passed", 0, 0, 'C'); // Remarks


// Start position for the table
$xPosition = 5;
$yPosition = 175;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 8, "Satisfactory", 0, 0, 'L'); // Descriptors

// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter * 4, 8, "80-84", 0, 0, 'C'); // Grading Scale

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade + $columnWidth_Remarks, 8, "Passed", 0, 0, 'C'); // Remarks


// Start position for the table
$xPosition = 5;
$yPosition = 180;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 8, "Fairly Satisfactory", 0, 0, 'L'); // Descriptors

// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter * 4, 8, "75-79", 0, 0, 'C'); // Grading Scale

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade + $columnWidth_Remarks, 8, "Passed", 0, 0, 'C'); // Remarks

// Start position for the table
$xPosition = 5;
$yPosition = 185;
// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 15; // Height of the cell
$verticalPadding = ($cellHeight - $textHeight) / 2; // Padding to center the text vertically
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition, $yPosition + $verticalPadding);
$pdf->Cell($columnWidth_LearningAreas, 8, "Did Not Meet Expectations", 0, 0, 'L'); // Descriptors

// Quarter column (spanning 4 sub-columns)
$yPosition += 5; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_LearningAreas, $yPosition);
$pdf->Cell($columnWidth_Quarter * 4, 8, "Below 75", 0, 0, 'C'); // Grading Scale

// Final Grade column
$pdf->SetXY($xPosition + $columnWidth_LearningAreas + ($columnWidth_Quarter * 4), $yPosition);
$pdf->Cell($columnWidth_FinalGrade + $columnWidth_Remarks, 8, "Failed", 0, 0, 'C'); // Remarks






//  * * * * * Column 2: Right-aligned content * * * * * 
// Define column widths and spacing
$columnWidth_CoreValues = 30; // Width of the "Core Values" column
$columnWidth_BehaviorStatements = 55; // Width of the "Behavior Statements" column
$columnWidth_Quarter = 10; // Width of each "Quarter" sub-column

// Start position for the table
$xPosition = 10 + $columnWidth + $columnSpacing;
$yPosition = 10; // Adjust this based on your existing content

$pdf->SetFont('Arial', 'B', 12);
$pdf->SetXY(10 + $columnWidth + $columnSpacing, 5);
$pdf->Cell($columnWidth - 10, 5, "REPORT ON LEARNER'S OBSERVED VALUES", 0, 1, 'C');


// Move down to start the table
$yPosition += 5;


// Header Row
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($columnWidth_CoreValues, 17, "Core Values", 1, 0, 'C'); // Core Values column

$pdf->SetXY($xPosition + $columnWidth_CoreValues, $yPosition);
$pdf->Cell($columnWidth_BehaviorStatements, 17, "Behavior Statements", "TB", 0, 'C'); // Behavior Statements column

$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition);
$pdf->Cell($columnWidth_Quarter * 4, 10, "Quarter", 1, 1, 'C'); // Quarter column (spanning 4 sub-columns)

// Sub-columns for "Quarter" (Hardcoded Q1 to Q4)
$yPosition += 10; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition);

// Hardcoded cells for Q1, Q2, Q3, Q4
$pdf->Cell($columnWidth_Quarter, 7, "1", "LRB", 0, 'C'); // Q1
$pdf->Cell($columnWidth_Quarter, 7, "2", "RB", 0, 'C'); // Q2
$pdf->Cell($columnWidth_Quarter, 7, "3", "RB", 0, 'C'); // Q3
$pdf->Cell($columnWidth_Quarter, 7, "4", "RB", 1, 'C'); // Q4

// Move down to start the table
$yPosition += 5;
$yPosition = 32;

// Header Row
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($columnWidth_CoreValues, 34, "1 Maka-Diyos", "LRB", 0, 'L'); // Core Values column

// Calculate vertical centering offset
$textHeight = 6; // Approximate height of the text (depends on font size)
$cellHeight = 6; // Height of the cell
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition + $columnWidth_CoreValues, $yPosition);
$pdf->MultiCell($columnWidth_BehaviorStatements, 6, "Expresses one's spiritual beliefs while respecting the spiritual beliefs of others.", "B", "L", 0);


// Sub-columns for "Quarter" (Hardcoded Q1 to Q4)
$yPosition += 10; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition - 10);

// Hardcoded cells for Q1, Q2, Q3, Q4
$pdf->Cell($columnWidth_Quarter, 18, $core_values[0]['Maka_Diyos1'], "LRB", 0, 'C'); // Q1
$pdf->Cell($columnWidth_Quarter, 18, $core_values[1]['Maka_Diyos1'], "RB", 0, 'C'); // Q2
$pdf->Cell($columnWidth_Quarter, 18, $core_values[2]['Maka_Diyos1'], "RB", 0, 'C'); // Q3
$pdf->Cell($columnWidth_Quarter, 18, $core_values[3]['Maka_Diyos1'], "RB", 1, 'C'); // Q4


// Move down to start the table
$yPosition += 5;
$yPosition = 50;

// Calculate vertical centering offset
$textHeight = 8; // Approximate height of the text (depends on font size)
$cellHeight = 8; // Height of the cell
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition + $columnWidth_CoreValues, $yPosition);
$pdf->MultiCell($columnWidth_BehaviorStatements, 8, "Shows adherence to ethical principles by upholding truth. ", "B", "L", 0);


// Sub-columns for "Quarter" (Hardcoded Q1 to Q4)
$yPosition += 10; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition - 10);

// Hardcoded cells for Q1, Q2, Q3, Q4
$pdf->Cell($columnWidth_Quarter, 16, $core_values[0]['Maka_Diyos2'], "LRB", 0, 'C'); // Q1
$pdf->Cell($columnWidth_Quarter, 16, $core_values[1]['Maka_Diyos2'], "RB", 0, 'C'); // Q2
$pdf->Cell($columnWidth_Quarter, 16, $core_values[2]['Maka_Diyos2'], "RB", 0, 'C'); // Q3
$pdf->Cell($columnWidth_Quarter, 16, $core_values[3]['Maka_Diyos2'], "RB", 1, 'C'); // Q4

// Move down to start the table
$yPosition += 5;
$yPosition = 66;

// Header Row
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($columnWidth_CoreValues, 24, "2 Makatao", "LRB", 0, 'L'); // Core Values column

// Calculate vertical centering offset
$textHeight = 6; // Approximate height of the text (depends on font size)
$cellHeight = 6; // Height of the cell
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition + $columnWidth_CoreValues, $yPosition);
$pdf->MultiCell($columnWidth_BehaviorStatements, 6, "Is sensitive to individual, social, and cultural differences.", "B", "L", 0);


// Sub-columns for "Quarter" (Hardcoded Q1 to Q4)
$yPosition += 10; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition - 10);

// Hardcoded cells for Q1, Q2, Q3, Q4
$pdf->Cell($columnWidth_Quarter, 12, $core_values[0]['Makatao1'], "LRB", 0, 'C'); // Q1
$pdf->Cell($columnWidth_Quarter, 12, $core_values[1]['Makatao1'], "RB", 0, 'C'); // Q2
$pdf->Cell($columnWidth_Quarter, 12, $core_values[2]['Makatao1'], "RB", 0, 'C'); // Q3
$pdf->Cell($columnWidth_Quarter, 12, $core_values[3]['Makatao1'], "RB", 1, 'C'); // Q4

// Move down to start the table
$yPosition += 5;
$yPosition = 78;

// Calculate vertical centering offset
$textHeight = 8; // Approximate height of the text (depends on font size)
$cellHeight = 8; // Height of the cell
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition + $columnWidth_CoreValues, $yPosition);
$pdf->MultiCell($columnWidth_BehaviorStatements, 6, "Shows adherence to ethical principles by upholding truth. ", "B", "L", 0);


// Sub-columns for "Quarter" (Hardcoded Q1 to Q4)
$yPosition += 10; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition - 10);

// Hardcoded cells for Q1, Q2, Q3, Q4
$pdf->Cell($columnWidth_Quarter, 12, $core_values[0]['Makatao2'], "LRB", 0, 'C'); // Q1
$pdf->Cell($columnWidth_Quarter, 12, $core_values[1]['Makatao2'], "RB", 0, 'C'); // Q2
$pdf->Cell($columnWidth_Quarter, 12, $core_values[2]['Makatao2'], "RB", 0, 'C'); // Q3
$pdf->Cell($columnWidth_Quarter, 12, $core_values[3]['Makatao2'], "RB", 1, 'C'); // Q4

// Move down to start the table
$yPosition += 5;
$yPosition = 90;

// Header Row
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($columnWidth_CoreValues, 21, "3 Makakalikasan", "LRB", 0, 'L'); // Core Values column

// Calculate vertical centering offset
$textHeight = 6; // Approximate height of the text (depends on font size)
$cellHeight = 6; // Height of the cell
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition + $columnWidth_CoreValues, $yPosition);
$pdf->MultiCell($columnWidth_BehaviorStatements, 7, "Cares for the environment and utilizes resources wisely, judiciously, and economically.", "B", "L", 0);


// Sub-columns for "Quarter" (Hardcoded Q1 to Q4)
$yPosition += 10; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition - 10);

// Hardcoded cells for Q1, Q2, Q3, Q4
$pdf->Cell($columnWidth_Quarter, 21, $core_values[0]['Makakalikasan1'], "LRB", 0, 'C'); // Q1
$pdf->Cell($columnWidth_Quarter, 21, $core_values[1]['Makakalikasan1'], "RB", 0, 'C'); // Q2
$pdf->Cell($columnWidth_Quarter, 21, $core_values[2]['Makakalikasan1'], "RB", 0, 'C'); // Q3
$pdf->Cell($columnWidth_Quarter, 21, $core_values[3]['Makakalikasan1'], "RB", 1, 'C'); // Q4


// Move down to start the table
$yPosition += 5;
$yPosition = 111;

// Header Row
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($columnWidth_CoreValues, 48, "4 Makabansa", "LRB", 0, 'L'); // Core Values column

// Calculate vertical centering offset
$textHeight = 5; // Approximate height of the text (depends on font size)
$cellHeight = 5; // Height of the cell
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition + $columnWidth_CoreValues, $yPosition);
$pdf->MultiCell($columnWidth_BehaviorStatements, 6, "Demonstrates pride in being a Filipino; exercises the rights and responsibilities of a Filipino citizen.", "B", "L", 0);


// Sub-columns for "Quarter" (Hardcoded Q1 to Q4)
$yPosition += 10; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition - 10);

// Hardcoded cells for Q1, Q2, Q3, Q4
$pdf->Cell($columnWidth_Quarter, 24, $core_values[0]['Makabansa1'], "LRB", 0, 'C'); // Q1
$pdf->Cell($columnWidth_Quarter, 24, $core_values[1]['Makabansa1'], "RB", 0, 'C'); // Q2
$pdf->Cell($columnWidth_Quarter, 24, $core_values[2]['Makabansa1'], "RB", 0, 'C'); // Q3
$pdf->Cell($columnWidth_Quarter, 24, $core_values[3]['Makabansa1'], "RB", 1, 'C'); // Q4


// Move down to start the table
$yPosition += 5;
$yPosition = 135;

// Calculate vertical centering offset
$textHeight = 6; // Approximate height of the text (depends on font size)
$cellHeight = 6; // Height of the cell
// Header Row
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY($xPosition + $columnWidth_CoreValues, $yPosition);
$pdf->MultiCell($columnWidth_BehaviorStatements, 6, "Demonstrates appropriate behavior in carrying out activities in the school, community, and country.", "B", "L", 0);


// Sub-columns for "Quarter" (Hardcoded Q1 to Q4)
$yPosition += 10; // Move down to the next row
$pdf->SetXY($xPosition + $columnWidth_CoreValues + $columnWidth_BehaviorStatements, $yPosition - 10);

// Hardcoded cells for Q1, Q2, Q3, Q4
$pdf->Cell($columnWidth_Quarter, 24, $core_values[0]['Makabansa2'], "LRB", 0, 'C'); // Q1
$pdf->Cell($columnWidth_Quarter, 24, $core_values[1]['Makabansa2'], "RB", 0, 'C'); // Q2
$pdf->Cell($columnWidth_Quarter, 24, $core_values[2]['Makabansa2'], "RB", 0, 'C'); // Q3
$pdf->Cell($columnWidth_Quarter, 24, $core_values[3]['Makabansa2'], "RB", 1, 'C'); // Q4

// Move down to start the table
$yPosition += 5;
$yPosition = 165;

// Header Row for the new two-column table
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetXY($xPosition + $columnWidth_CoreValues - 20, $yPosition);
$pdf->Cell(20, 6, "Marking", 0, 0, 'C'); // First column: Marking
$pdf->Cell(80, 6, "Non-numerical Rating", 0, 1, 'C'); // Second column: Non-numerical Rating

// Data Rows for the two-column table
$pdf->SetFont('Arial', '', 10);

// Row 1
$pdf->SetXY($xPosition + $columnWidth_CoreValues - 20, 170);
$pdf->Cell(20, 6, "AO", 0, 0, 'C'); // Marking
$pdf->Cell(80, 6, "Always Observed", 0, 1, 'C'); // Non-numerical Rating

// Row 2
$pdf->SetXY($xPosition + $columnWidth_CoreValues - 20, 175);
$pdf->Cell(20, 6, "SO", 0, 0, 'C'); // Marking
$pdf->Cell(80, 6, "Sometimes Observed", 0, 1, 'C'); // Non-numerical Rating

// Row 3
$pdf->SetXY($xPosition + $columnWidth_CoreValues - 20, 180);
$pdf->Cell(20, 6, "RO", 0, 0, 'C'); // Marking
$pdf->Cell(80, 6, "Rarely Observed", 0, 1, 'C'); // Non-numerical Rating

// Row 4
$pdf->SetXY($xPosition + $columnWidth_CoreValues - 20, 185);
$pdf->Cell(20, 6, "NO", 0, 0, 'C'); // Marking
$pdf->Cell(80, 6, "Not Observed", 0, 1, 'C'); // Non-numerical Rating

$pdf->Output();
// Output the PDF as a string
$output = $pdf->Output('S'); // 'S' returns the PDF as a string

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form 138 Print</title>
    <link rel="shortcut icon" href="assets/img/orosite_logo-removebg.png">
</head>
<body>
</body>
</html>