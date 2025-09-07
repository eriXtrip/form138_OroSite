<?php
session_start();
require 'db.php';

// Redirect to login if the user is not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

// Fetch all students from the database
$stmt = $conn->query("SELECT id, name, LRN FROM students");
$students = [];

while ($row = $stmt->fetch_assoc()) {
    $students[] = $row; // Add each row to the $students array
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Log In Successful</title>
</head>
<body>
    <h2>Select a Student</h2>
    <ul>
        <?php foreach ($students as $student): ?>
            <li>
                <a href="combined_generate_pdf.php?student_id=<?= $student['id'] ?>">
                    <?= htmlspecialchars($student['name']) ?> (LRN: <?= htmlspecialchars($student['LRN']) ?>)
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <a href="index.php">Logout</a>
</body>
</html>