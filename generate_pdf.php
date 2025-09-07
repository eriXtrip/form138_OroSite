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

// Second column (fixed width)
$pdf->Cell($remainingWidth, 5, $student['name'], "B", 0, 'L'); // Second column (empty)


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

// Second column (hardcoded 2 rows)
$xPosition += $column1Width + $columnSpacing; // Move X position to the right
$pdf->SetXY($xPosition, $yPosition);
$pdf->Cell($column2Width, $rowHeight, $teachers['name'], "B", 0, 'C'); // Row 1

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


$pdf->Output();
?>