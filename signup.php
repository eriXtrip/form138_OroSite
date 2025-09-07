<?php
session_start();
require 'db.php'; // Import the mysqli connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $firstName = $data['firstName'];
    $middleName = $data['middleName'];
    $lastName = $data['lastName'];
    $suffix = $data['suffix'];
    $email = $data['email'];
    $password = password_hash($data['password'], PASSWORD_BCRYPT); // Hash the password

    try {
        // Insert the teacher's data into the database
        $stmt = $conn->prepare("INSERT INTO teachers (first_name, middle_name, last_name, suffix, username, password) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ssssss", $firstName, $middleName, $lastName, $suffix, $email, $password);
        $stmt->execute();

        // Fetch the newly inserted teacher's data
        $stmt = $conn->prepare("SELECT * FROM teachers WHERE username = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $teacher = $result->fetch_assoc();

        if ($teacher) {
            // Set session variables for the teacher
            $_SESSION['teacher_logged_in'] = true;
            $_SESSION['teacher_username'] = $teacher['username'];
            $_SESSION['advisory_class'] = $teacher['advisory_class'];

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to fetch teacher data.']);
        }
    } catch (Exception $e) {
        // Log the error for debugging
        error_log("Error during signup: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An unexpected error occurred.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>