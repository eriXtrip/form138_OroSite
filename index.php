<?php
session_start();
$conn = require 'db.php'; // Import the mysqli connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo "<p style='color:red;'>Username and password are required.</p>";
    } else {
        try {
            // Check if the user is an admin
            $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
            if ($stmt === false) {
                throw new Exception("Prepare failed: " . $conn->error);
            }

            // Bind the username parameter for admin query
            $stmt->bind_param("s", $username); // "s" indicates the parameter is a string
            $stmt->execute();

            // Get the result for admin
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();

            if ($admin && password_verify($password, $admin['password'])) {
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                // Set session variables for admin
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];

                // Redirect to dashboard for admin
                header('Location: dashboard.php');
                exit;
            }

            // Check if the user is a teacher
            $stmt = $conn->prepare("SELECT * FROM teachers WHERE username = ?");
            if ($stmt === false) {
                throw new Exception("Prepare failed: " . $conn->error);
            }

            // Bind the username parameter for teacher query
            $stmt->bind_param("s", $username); // "s" indicates the parameter is a string
            $stmt->execute();

            // Get the result for teacher
            $result = $stmt->get_result();
            $teacher = $result->fetch_assoc();

            if ($teacher && password_verify($password, $teacher['password'])) {
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                // Set session variables for teacher
                $_SESSION['teacher_logged_in'] = true;
                $_SESSION['teacher_username'] = $teacher['username'];
                $_SESSION['advisory_class'] = $teacher['advisory_class'];

                // Redirect to teach_home for teacher
                header('Location: teach_home.php');
                exit;
            }

            // If no match found in either table
            echo "<p style='color:red;'>Invalid username or password.</p>";

        } catch (Exception $e) {
            // Log the error for debugging
            error_log("Error during login: " . $e->getMessage());
            echo "<p style='color:red;'>An unexpected error occurred. Please try again later.</p>";
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Oro Site Form 138 Portal</title>

        <!-- CSS -->
        <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:400,100,300,500">
        <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="assets/css/form-elements.css">
        <link rel="stylesheet" href="assets/css/style.css">

        <!-- Favicon and touch icons -->
        <link rel="shortcut icon" href="assets/img/orosite_logo-removebg.png">
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/ico/apple-touch-icon-144-precomposed.png">
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/ico/apple-touch-icon-114-precomposed.png">
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/ico/apple-touch-icon-72-precomposed.png">
        <link rel="apple-touch-icon-precomposed" href="assets/ico/apple-touch-icon-57-precomposed.png">

    </head>

    <body>

        <!-- Top content -->
        <div class="top-content">
        	
            <div class="inner-bg">
                <div class="container">
                	
                    <div class="row">
                        <div class="col-sm-8 col-sm-offset-2 text">
                            <!-- <h4>Oro Site Form 138 Portal</h4> -->
                            <div class="description">
                            	<p>
	                            	
                            	</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-sm-5 log-in">
                        	<div class="form-box">
	                        	<div class="form-top">
	                        		<div class="form-top-left">
	                        			<h3>Login</h3>
	                            		<p>Enter username and password to log in:</p>
	                        		</div>
	                        		<div class="form-top-right">
	                        			<i class="fa fa-key"></i>
	                        		</div>
	                            </div>
	                            <div class="form-bottom">
				                    <form role="form" method="POST" class="login-form">
				                    	<div class="form-group">
				                    		<label class="sr-only" for="form-username">Email</label>
				                        	<input type="text" name="username" placeholder="Email..." class="form-username form-control" id="form-username">
				                        </div>
				                        <div class="form-group">
				                        	<label class="sr-only" for="form-password">Password</label>
				                        	<input type="password" name="password" placeholder="Password..." class="form-password form-control" id="form-password">
				                        </div>
				                        <button type="submit" class="btn btn-link-1 btn-link-1-twitter" name="login">Log me in!</button>
				                    </form>
			                    </div>
		                    </div>
		                
		                	<div class="social-login">
	                        	<h3>Don't have an account?</h3>
	                        	<div class="social-login-buttons">
		                        	<a class="btn btn-link-1 btn-link-1-google-plus to-signup">
		                        		<i class="fa"></i> Sign Up
		                        	</a>
	                        	</div>
	                        </div>
	                        
                        </div>

                        <div class="col-sm-5 sign-up" style="display: none;">
                            <div class="form-box">
                                <div class="form-top">
                                    <div class="form-top-left">
                                        <h3>Sign up now</h3>
                                        <p>Fill in the form below to get instant access:</p>
                                    </div>
                                    <div class="form-top-right">
                                        <i class="fa fa-pencil"></i>
                                    </div>
                                </div>
                                <div class="form-bottom">
                                    <form role="form" action="signup.php" method="post" class="registration-form">
                                        <!-- Step 1: Personal Information -->
                                        <div class="step step-1">
                                            <div class="form-group">
                                                <label class="sr-only" for="form-first-name">First Name</label>
                                                <input type="text" name="first-name" placeholder="First name..." class="form-first-name form-control" id="form-first-name" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="sr-only" for="form-middle-name">Middle Name</label>
                                                <input type="text" name="middle-name" placeholder="Middle name..." class="form-middle-name form-control" id="form-middle-name">
                                            </div>
                                            <div class="form-group">
                                                <label class="sr-only" for="form-last-name">Last Name</label>
                                                <input type="text" name="last-name" placeholder="Last name..." class="form-last-name form-control" id="form-last-name" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="sr-only" for="form-suffix-name">Suffix</label>
                                                <input type="text" name="suffix-name" placeholder="Suffix ..." class="form-suffix-name form-control" id="form-suffix-name">
                                            </div>
                                            <button type="button" class="btn btn-link-1 btn-link-1-facebook next-btn">Next</button>
                                        </div>

                                        <!-- Step 2: Account Information -->
                                        <div class="step step-2" style="display: none;">
                                            <div class="form-group">
                                                <label class="sr-only" for="form-username-sign">Email</label>
                                                <input type="text" name="userId" placeholder="Email..." class="form-username form-control" id="form-username-sign" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="sr-only" for="form-password-sign">Password</label>
                                                <input type="password" name="userPass" placeholder="Password..." class="form-password form-control" id="form-password-sign" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="sr-only" for="form-confirm-password">Confirm Password</label>
                                                <input type="password" name="userconfirmPass" placeholder="Confirm Password..." class="form-confirm-password form-control" id="form-confirm-password" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-6 text-right">
                                                    <button type="button" class="btn btn-link-1 btn-link-1-facebook prev-btn">Previous</button>
                                                </div>
                                                <div class="col-sm-6 text-left">
                                                    <button type="button" class="btn btn-link-1 btn-link-1-twitter next-btn" id="submit-signup">Sign me up!</button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Step 3: Email Confirmation -->
                                        <div class="step step-3" style="display: none;">
                                            <div class="form-group">
                                                <label class="sr-only" for="form-email-code">Confirmation Code</label>
                                                <div class="input-6digit" style="display: flex; justify-content: center; gap: 0.5rem;">
                                                    <!-- Input for each digit -->
                                                    <input type="num" name="emailCode[]" maxlength="1" class="form-control text-center" style="width: 40px; height: 60px; color: #000;" pattern="\d*" required>
                                                    <input type="num" name="emailCode[]" maxlength="1" class="form-control text-center" style="width: 40px; height: 60px; color: #000;" pattern="\d*" required>
                                                    <input type="num" name="emailCode[]" maxlength="1" class="form-control text-center" style="width: 40px; height: 60px; color: #000;" pattern="\d*" required>
                                                    <input type="num" name="emailCode[]" maxlength="1" class="form-control text-center" style="width: 40px; height: 60px; color: #000;" pattern="\d*" required>
                                                    <input type="num" name="emailCode[]" maxlength="1" class="form-control text-center" style="width: 40px; height: 60px; color: #000;" pattern="\d*" required>
                                                    <input type="num" name="emailCode[]" maxlength="1" class="form-control text-center" style="width: 40px; height: 60px; color: #000;" pattern="\d*" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-6 text-right">
                                                    <button type="button" class="btn prev-btn">Back</button>
                                                </div>
                                                <div class="col-sm-6 text-left">
                                                    <button type="submit" name="reg" class="btn btn-link-1 btn-link-1-google-plus" id="confirm">Confirm</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="social-login">
	                        	<h3>Already have an account?</h3>
	                        	<div class="social-login-buttons">
		                        	<a class="btn btn-link-1 btn-link-1-google-plus to-login">
		                        		<i class="fa"></i> Log in
		                        	</a>
	                        	</div>
	                        </div>

                        </div>
                        
                    </div>
                    
                </div>
            </div>
            
        </div>

        <!-- Footer -->
        <footer>
        	<div class="container">
        		<div class="row">
        			
        			<div class="col-sm-8 col-sm-offset-2">
        				<div class="footer-border"></div>
        				<p>Made by Oro Site High School at <a href="https://orosite.com" target="_blank"><strong>DepEd</strong></a></p>
        			</div>
        			
        		</div>
        	</div>
        </footer>
		
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                // Select the containers for login and signup
                const loginContainer = document.querySelector(".log-in");
                const signupContainer = document.querySelector(".sign-up");

                // Select the buttons
                const toSignupButton = document.querySelector(".to-signup");
                const toLoginButton = document.querySelector(".to-login");

                // Select steps
                const step1 = document.querySelector(".step-1");
                const step2 = document.querySelector(".step-2");
                const step3 = document.querySelector(".step-3");
                const nextBtns = document.querySelectorAll(".next-btn");
                const prevBtns = document.querySelectorAll(".prev-btn");

                // Load saved progress from sessionStorage
                const currentStep = sessionStorage.getItem("currentStep");

                // Check for confirmation code in the URL
                const urlParams = new URLSearchParams(window.location.search);
                const confirmationCode = urlParams.get('code');

                if (confirmationCode) {
                    // Store the confirmation code in sessionStorage or localStorage
                    sessionStorage.setItem('confirmationCode', confirmationCode);
                }

                if (currentStep === "step2") {
                    loginContainer.style.display = "none";
                    signupContainer.style.display = "block";
                    step1.style.display = "none";
                    step2.style.display = "block";
                } else if (currentStep === "step3") {
                    loginContainer.style.display = "none";
                    signupContainer.style.display = "block";
                    step1.style.display = "none";
                    step2.style.display = "none";
                    step3.style.display = "block";
                }

                // Toggle to Sign Up
                toSignupButton.addEventListener("click", function () {
                    loginContainer.style.display = "none";  // Hide the login container
                    signupContainer.style.display = "block"; // Show the signup container
                });

                // Toggle to Log In
                toLoginButton.addEventListener("click", function () {
                    signupContainer.style.display = "none"; // Hide the signup container
                    loginContainer.style.display = "block"; // Show the login container
                });

                // Move to Step 2
                nextBtns[0].addEventListener("click", function () {
                    // Validate Step 1 fields
                    const firstName = document.getElementById("form-first-name").value.trim();
                    const middleName = document.getElementById("form-middle-name").value.trim();
                    const lastName = document.getElementById("form-last-name").value.trim();
                    const suffix = document.getElementById("form-suffix-name").value.trim();

                    if (!firstName || !lastName) {
                        alert("First name and last name are required.");
                        return;
                    }

                    // Save personal information to sessionStorage
                    sessionStorage.setItem("firstName", firstName);
                    sessionStorage.setItem("middleName", middleName);
                    sessionStorage.setItem("lastName", lastName);
                    sessionStorage.setItem("suffix", suffix);

                    step1.style.display = "none";
                    step2.style.display = "block";

                    // Save progress to sessionStorage
                    sessionStorage.setItem("currentStep", "step2");
                });

                // Move to Step 3
                document.getElementById("submit-signup").addEventListener("click", function () {
                    // Validate Step 2 fields
                    const email = document.getElementById("form-username-sign").value.trim();
                    const password = document.getElementById("form-password-sign").value.trim();
                    const confirmPassword = document.getElementById("form-confirm-password").value.trim();

                    if (!email || !password || !confirmPassword) {
                        alert("Email, password, and confirm password are required.");
                        return;
                    }

                    if (password !== confirmPassword) {
                        alert("Passwords do not match.");
                        return;
                    }

                    // Save account information to sessionStorage
                    sessionStorage.setItem("email", email);
                    sessionStorage.setItem("password", password);

                    // Generate a 6-digit random code
                    const confirmationCode = Math.floor(100000 + Math.random() * 900000); // Generates a random 6-digit number
                    sessionStorage.setItem("confirmationCode", confirmationCode);

                    // Create a hidden form and submit it
                    const form = document.createElement("form");
                    form.method = "POST";
                    form.action = "email-code-sender.php";

                    // Add email field
                    const emailInput = document.createElement("input");
                    emailInput.type = "hidden";
                    emailInput.name = "email";
                    emailInput.value = email;
                    form.appendChild(emailInput);

                    // Add subject field
                    const subjectInput = document.createElement("input");
                    subjectInput.type = "hidden";
                    subjectInput.name = "subject";
                    subjectInput.value = "Your Confirmation Code";
                    form.appendChild(subjectInput);

                    // Add message field
                    const messageInput = document.createElement("input");
                    messageInput.type = "hidden";
                    messageInput.name = "message";
                    messageInput.value = `Your confirmation code is: ${confirmationCode}`;
                    form.appendChild(messageInput);

                    // Add confirmation code field (optional, for debugging)
                    const codeInput = document.createElement("input");
                    codeInput.type = "hidden";
                    codeInput.name = "confirmationCode";
                    codeInput.value = confirmationCode;
                    form.appendChild(codeInput);

                    // Append the form to the body and submit it
                    document.body.appendChild(form);
                    form.submit();

                    // Save progress to sessionStorage
                    sessionStorage.setItem("currentStep", "step3");
                });

                // Move back to Step 1
                prevBtns[0].addEventListener("click", function () {
                    step2.style.display = "none";
                    step1.style.display = "block";

                    // Update progress in sessionStorage
                    sessionStorage.setItem("currentStep", "step1");
                });

                // Move back to Step 2
                prevBtns[1].addEventListener("click", function () {
                    step3.style.display = "none";
                    step2.style.display = "block";

                    // Update progress in sessionStorage
                    sessionStorage.setItem("currentStep", "step2");
                });

                const inputs = document.querySelectorAll('input[name="emailCode[]"]');

                inputs.forEach((input, index) => {
                    input.addEventListener("input", function () {
                        if (input.value.length === 1 && index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }

                    });

                    input.addEventListener("keydown", function (e) {
                        if (e.key === "Backspace" && input.value.length === 0 && index > 0) {
                            inputs[index - 1].focus();
                        }
                    });
                });

                
                document.getElementById("confirm").addEventListener("click", function () {

                    const inputs = document.querySelectorAll('input[name="emailCode[]"]');
                    const enteredCode = Array.from(inputs).map(input => input.value.trim()).join('');
                    const storedCode = sessionStorage.getItem('confirmationCode');

                    if (!enteredCode || enteredCode.length !== 6) {
                        alert("Please enter all 6 digits of the confirmation code.");
                        return;
                    }

                    if (enteredCode === storedCode) {
                    // Collect the teacher's data from sessionStorage or other sources
                    const firstName = sessionStorage.getItem("firstName");
                    const middleName = sessionStorage.getItem("middleName");
                    const lastName = sessionStorage.getItem("lastName");
                    const suffix = sessionStorage.getItem("suffix");
                    const email = sessionStorage.getItem("email");
                    const password = sessionStorage.getItem("password");

                    
                    // Send the data to the server using AJAX
                    fetch('signup.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            firstName: firstName,
                            middleName: middleName,
                            lastName: lastName,
                            suffix: suffix,
                            email: email,
                            password: password
                        })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert("We're thrilled you've joined us here!");
                                sessionStorage.removeItem("currentStep"); // Clear progress
                                sessionStorage.removeItem("confirmationCode"); // Clear confirmation code

                                // Redirect to the teacher home page
                                window.location.href = "teach_home.php";
                            } else {
                                alert("An error occurred while registering your account. Please try again.");
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert("An unexpected error occurred. Please try again later.");
                        });
                } else {
                    alert("The confirmation code is incorrect. Please try again.");
                }
                });
            });
        </script>
    </body>

</html>