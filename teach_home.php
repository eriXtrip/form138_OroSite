<?php
session_start(); // Start the session

// Check if the teacher is logged in
if (!isset($_SESSION['teacher_logged_in']) || $_SESSION['teacher_logged_in'] !== true) {
    // Redirect to login page if not logged in
    header('Location: index.php');
    exit;
}

// Retrieve session variables
$teacher_username = $_SESSION['teacher_username'];
$advisory_class = $_SESSION['advisory_class'];

// Import the database connection
$conn = require 'db.php';

// Query to fetch students with the matching advisory class (section)
$stmt = $conn->prepare("SELECT * FROM students WHERE section = ?");
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

// Bind the advisory class parameter
$stmt->bind_param("s", $advisory_class); // "s" indicates the parameter is a string
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$students = $result->fetch_all(MYSQLI_ASSOC);

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/teach_home_styles.css">
    <link rel="shortcut icon" href="assets/img/orosite_logo-removebg.png">
</head>

<body>
    <div class="wrapper">
        <aside id="sidebar">
            <div class="d-flex">
                <button class="toggle-btn" type="button">
                    <i class="lni lni-grid-alt"></i>
                </button>
                <div class="sidebar-logo">
                    <a href="#">OroHigh Portal</a>
                </div>
            </div>
            <ul class="sidebar-nav" style="padding-top: 0%;">
                <div class="container text-center">
                    <div class="row row-cols-auto">
                        <div class="col">
                            <img src="assets/img/orosite_logo-removebg.png" alt="Sidebar Logo" style="width: 70%;" class="sidebar-logo">
                        </div>
                    </div>
                </div>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-user"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="teach_home.php" class="sidebar-link">
                        <i class="lni lni-agenda"></i>
                        <span>Students</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#multi" aria-expanded="false" aria-controls="multi">
                        <i class="lni lni-layout"></i>
                        <span>Form 138</span>
                    </a>
                    <ul id="multi" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">Values</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">Attendance</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">Grade</a>
                        </li>
                    </ul>
                </li>
                <!-- <li class="sidebar-item">
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#auth" aria-expanded="false" aria-controls="auth">
                        <i class="lni lni-protection"></i>
                        <span>Auth</span>
                    </a>
                    <ul id="auth" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">Login</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">Register</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebar-item"> 
                    <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                        data-bs-target="#multi" aria-expanded="false" aria-controls="multi">
                        <i class="lni lni-layout"></i>
                        <span>Multi Level</span>
                    </a>
                    <ul id="multi" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse"
                                data-bs-target="#multi-two" aria-expanded="false" aria-controls="multi-two">
                                Two Links
                            </a>
                            <ul id="multi-two" class="sidebar-dropdown list-unstyled collapse">
                                <li class="sidebar-item">
                                    <a href="#" class="sidebar-link">Link 1</a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="#" class="sidebar-link">Link 2</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li> -->
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-popup"></i>
                        <span>Notification</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="lni lni-cog"></i>
                        <span>Setting</span>
                    </a>
                </li>
            </ul>
            <div class="sidebar-footer">
                <a href="index.php" class="sidebar-link">
                    <i class="lni lni-exit"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>
        <div class="main p-3">
            <div class="text-center" style="margin-top: 1rem">
                <h1>
                    STUDENTS
                </h1>
            </div>

            <div class="container">
                <div class="row">
                <?php foreach ($students as $student): ?>
                    <div class="col">
                        <div class="card" style="width: 18rem; margin-top: 2rem;">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <?php
                                        // Construct the complete name dynamically
                                        $complete_name = htmlspecialchars($student['first_name']) . ' ' .
                                                        (isset($student['middle_name']) && !empty($student['middle_name']) 
                                                            ? htmlspecialchars(substr($student['middle_name'], 0, 1)) . '. ' 
                                                            : '') .
                                                        htmlspecialchars($student['last_name']) .
                                                        (isset($student['suffix']) && !empty($student['suffix']) 
                                                            ? ' ' . htmlspecialchars($student['suffix']) 
                                                            : '');
                                        echo $complete_name;
                                    ?></h5>
                                <h6 class="card-subtitle mb-2 text-body-secondary"><?php echo htmlspecialchars($student['LRN']); ?></h6>
                                <p class="card-text">
                                    <?php
                                    // Construct the complete name dynamically
                                    $meta_data = htmlspecialchars($student['grade_level']) . ' ' .
                                                     htmlspecialchars($student['section']);
                                    echo $meta_data;
                                    ?>
                                </p>
                                <a href="#" class="card-link print-pdf-link" data-student-id="<?= $student['id'] ?>">Print Card</a>
                                <a href="#" class="card-link">Another link</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>


            
            
        </div>
    </div>

    <h1>Welcome, <?php echo htmlspecialchars($teacher_username); ?>!</h1>
    <p>Your advisory class is: <?php echo htmlspecialchars($advisory_class); ?></p>

    <h2>Students in Your Advisory Class</h2>

    <?php if (empty($students)): ?>
        <p>No students found in your advisory class.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>LRN</th>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Suffix</th>
                    <th>Age</th>
                    <th>Grade Level</th>
                    <th>Section</th>
                    <th>Sex</th>
                    <th>School Year</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($student['LRN']); ?></td>
                        <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['middle_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($student['suffix']); ?></td>
                        <td><?php echo htmlspecialchars($student['age']); ?></td>
                        <td><?php echo htmlspecialchars($student['grade_level']); ?></td>
                        <td><?php echo htmlspecialchars($student['section']); ?></td>
                        <td><?php echo htmlspecialchars($student['sex']); ?></td>
                        <td><?php echo htmlspecialchars($student['school_year']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>
    <script src="assets/js/sample.js"></script>
    <script>
        // Attach event listeners to all links with the class "print-pdf-link"
        document.querySelectorAll('.print-pdf-link').forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault(); // Prevent the default link behavior

                // Retrieve the student ID from the data attribute
                const studentId = this.getAttribute('data-student-id');
                const pdfUrl = `combined_generate_pdf.php?student_id=${studentId}`;

                // Create an invisible iframe
                const iframe = document.createElement('iframe');
                iframe.style.display = 'none'; // Make it invisible
                iframe.src = pdfUrl;

                // Append the iframe to the body
                document.body.appendChild(iframe);

                // Wait for the iframe to load
                iframe.onload = function() {
                    // Trigger the print preview dialog
                    iframe.contentWindow.print();
                };
            });
        });
    </script>
</body>

</html>