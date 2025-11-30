<?php
/**
 * ========================================
 * Online Registration Form - Backend Processor
 * ========================================
 * This file receives form data via POST method,
 * sanitizes inputs, and displays the submitted
 * information in a formatted layout
 */

// Start output buffering
ob_start();

// Initialize variables to store sanitized data
$fullName = '';
$email = '';
$phone = '';
$gender = '';
$dob = '';
$course = '';
$address = '';
$errors = array();

// Check if form was submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    /**
     * ========================================
     * Data Sanitization and Validation
     * ========================================
     */
    
    // Sanitize and validate Full Name
    if (isset($_POST['fullName']) && !empty(trim($_POST['fullName']))) {
        $fullName = sanitizeInput($_POST['fullName']);
        // Additional validation: check if name contains only letters and spaces
        if (!preg_match("/^[a-zA-Z\s]+$/", $fullName)) {
            $errors[] = "Full name should contain only letters and spaces";
        }
    } else {
        $errors[] = "Full name is required";
    }
    
    // Sanitize and validate Email
    if (isset($_POST['email']) && !empty(trim($_POST['email']))) {
        $email = sanitizeInput($_POST['email']);
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
    } else {
        $errors[] = "Email is required";
    }
    
    // Sanitize and validate Phone Number
    if (isset($_POST['phone']) && !empty(trim($_POST['phone']))) {
        $phone = sanitizeInput($_POST['phone']);
        // Validate phone number (10 digits)
        if (!preg_match("/^[0-9]{10}$/", $phone)) {
            $errors[] = "Phone number must be exactly 10 digits";
        }
    } else {
        $errors[] = "Phone number is required";
    }
    
    // Sanitize and validate Gender
    if (isset($_POST['gender']) && !empty($_POST['gender'])) {
        $gender = sanitizeInput($_POST['gender']);
        // Validate against allowed values
        $allowedGenders = array('Male', 'Female', 'Other');
        if (!in_array($gender, $allowedGenders)) {
            $errors[] = "Invalid gender selection";
        }
    } else {
        $errors[] = "Gender is required";
    }
    
    // Sanitize and validate Date of Birth
    if (isset($_POST['dob']) && !empty($_POST['dob'])) {
        $dob = sanitizeInput($_POST['dob']);
        // Validate date format and check if it's a past date
        $dobDate = DateTime::createFromFormat('Y-m-d', $dob);
        $today = new DateTime();
        if (!$dobDate || $dobDate >= $today) {
            $errors[] = "Invalid date of birth";
        }
    } else {
        $errors[] = "Date of birth is required";
    }
    
    // Sanitize and validate Course
    if (isset($_POST['course']) && !empty($_POST['course'])) {
        $course = sanitizeInput($_POST['course']);
    } else {
        $errors[] = "Course/Department is required";
    }
    
    // Sanitize and validate Address
    if (isset($_POST['address']) && !empty(trim($_POST['address']))) {
        $address = sanitizeInput($_POST['address']);
        if (strlen($address) < 10) {
            $errors[] = "Address must be at least 10 characters";
        }
    } else {
        $errors[] = "Address is required";
    }
    
} else {
    // If accessed directly without POST data
    header("Location: index.html");
    exit();
}

/**
 * Sanitize input data
 * Removes unwanted characters and prevents XSS attacks
 * 
 * @param string $data - Input data to sanitize
 * @return string - Sanitized data
 */
function sanitizeInput($data) {
    $data = trim($data);                          // Remove whitespace
    $data = stripslashes($data);                  // Remove backslashes
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8'); // Convert special characters
    return $data;
}

/**
 * Format date for display
 * Converts date from Y-m-d to more readable format
 * 
 * @param string $date - Date in Y-m-d format
 * @return string - Formatted date
 */
function formatDate($date) {
    $dateObj = DateTime::createFromFormat('Y-m-d', $date);
    if ($dateObj) {
        return $dateObj->format('F d, Y'); // e.g., January 15, 2000
    }
    return $date;
}

/**
 * Calculate age from date of birth
 * 
 * @param string $dob - Date of birth in Y-m-d format
 * @return int - Age in years
 */
function calculateAge($dob) {
    $dobDate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($dobDate);
    return $age->y;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <!-- Link to the same CSS file for consistent styling -->
    <link rel="stylesheet" href="style.css">
    <style>
        /* Additional styles specific to result page */
        .print-btn {
            display: inline-block;
            padding: 12px 30px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 10px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .print-btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-container {
            text-align: center;
            margin-top: 30px;
        }
        
        @media print {
            .btn-container, .back-btn, .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (empty($errors)): ?>
            <!-- ========================================
                 SUCCESS: Display Submitted Data
                 ======================================== -->
            <div class="result-wrapper">
                <!-- Header Section -->
                <div class="result-header">
                    <div class="success-icon">✓</div>
                    <h1>Registration Successful!</h1>
                    <p>Your application has been submitted successfully</p>
                </div>

                <!-- Display Data in Table Format -->
                <h2 style="color: #333; margin-bottom: 20px; font-size: 20px;">Application Details</h2>
                
                <table class="data-table">
                    <tr>
                        <td>Full Name</td>
                        <td><?php echo $fullName; ?></td>
                    </tr>
                    <tr>
                        <td>Email Address</td>
                        <td><?php echo $email; ?></td>
                    </tr>
                    <tr>
                        <td>Phone Number</td>
                        <td><?php echo $phone; ?></td>
                    </tr>
                    <tr>
                        <td>Gender</td>
                        <td><?php echo $gender; ?></td>
                    </tr>
                    <tr>
                        <td>Date of Birth</td>
                        <td><?php echo formatDate($dob); ?> (Age: <?php echo calculateAge($dob); ?> years)</td>
                    </tr>
                    <tr>
                        <td>Course/Department</td>
                        <td><?php echo $course; ?></td>
                    </tr>
                    <tr>
                        <td>Address</td>
                        <td><?php echo nl2br($address); ?></td>
                    </tr>
                    <tr>
                        <td>Submission Date</td>
                        <td><?php echo date('F d, Y - h:i A'); ?></td>
                    </tr>
                </table>

                <!-- Alternative Card Layout (commented out - can be used instead of table) -->
                <!--
                <div class="info-card">
                    <div class="label">Full Name</div>
                    <div class="value"><?php echo $fullName; ?></div>
                </div>
                
                <div class="info-card">
                    <div class="label">Email Address</div>
                    <div class="value"><?php echo $email; ?></div>
                </div>
                
                <div class="info-card">
                    <div class="label">Phone Number</div>
                    <div class="value"><?php echo $phone; ?></div>
                </div>
                
                <div class="info-card">
                    <div class="label">Gender</div>
                    <div class="value"><?php echo $gender; ?></div>
                </div>
                
                <div class="info-card">
                    <div class="label">Date of Birth</div>
                    <div class="value"><?php echo formatDate($dob); ?> (Age: <?php echo calculateAge($dob); ?> years)</div>
                </div>
                
                <div class="info-card">
                    <div class="label">Course/Department</div>
                    <div class="value"><?php echo $course; ?></div>
                </div>
                
                <div class="info-card">
                    <div class="label">Address</div>
                    <div class="value"><?php echo nl2br($address); ?></div>
                </div>
                -->

                <!-- Additional Information -->
                <div style="margin-top: 30px; padding: 20px; background: #e8f5e9; border-radius: 8px; border-left: 4px solid #27ae60;">
                    <p style="margin: 0; color: #27ae60; font-weight: 600;">
                        <strong>Note:</strong> Your application has been recorded. 
                        You will receive a confirmation email at <strong><?php echo $email; ?></strong> shortly.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="btn-container">
                    <a href="index.html" class="back-btn">Submit Another Application</a>
                    <button onclick="window.print()" class="print-btn">Print Application</button>
                </div>
            </div>
            
        <?php else: ?>
            <!-- ========================================
                 ERROR: Display Validation Errors
                 ======================================== -->
            <div class="result-wrapper">
                <div class="result-header" style="border-bottom-color: #e74c3c;">
                    <div class="success-icon" style="color: #e74c3c;">✗</div>
                    <h1 style="color: #e74c3c;">Registration Failed</h1>
                    <p>Please correct the following errors</p>
                </div>

                <div style="background: #fff5f5; padding: 20px; border-radius: 8px; border-left: 4px solid #e74c3c; margin-bottom: 30px;">
                    <h3 style="color: #e74c3c; margin-bottom: 15px;">Errors Found:</h3>
                    <ul style="color: #c0392b; line-height: 2;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="btn-container">
                    <a href="index.html" class="back-btn" style="background: #e74c3c;">Go Back to Form</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
// End output buffering and flush
ob_end_flush();
?>
