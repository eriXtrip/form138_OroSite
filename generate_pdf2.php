<?php

session_start();
require 'db.php';
require('./fpdf/fpdf.php');

$studentId = $_GET['student_id'];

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
?>