<?php
// Set timezone for accurate submitted date and time
date_default_timezone_set('Asia/Kolkata');

/**
 * Helper function to safely escape output and prevent XSS attacks.
 */
function safeOutput($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Check whether the page was accessed via POST request
$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];

if ($isPost) {
    // Retrieve and trim Personal Details
    $fullName = trim($_POST['full_name'] ?? '');
    $usn      = strtoupper(trim($_POST['usn'] ?? ''));
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $dob      = trim($_POST['dob'] ?? '');
    $gender   = trim($_POST['gender'] ?? '');
    $address  = trim($_POST['address'] ?? '');

    // Retrieve and trim Academic Details
    $course   = trim($_POST['course'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $section  = trim($_POST['section'] ?? '');
    $cgpa     = trim($_POST['cgpa'] ?? '');

    // Retrieve Application Details
    $applyingFor = trim($_POST['applying_for'] ?? '');
    $mode        = trim($_POST['mode'] ?? '');
    $motivation  = trim($_POST['motivation'] ?? '');
    $declaration = isset($_POST['declaration']);

    // Allowed options for server-side sanity checks
    $allowedSkills  = ['HTML', 'CSS', 'JavaScript', 'PHP', 'Python', 'Java', 'MySQL'];
    $allowedGenders = ['Female', 'Male', 'Other'];
    $allowedModes   = ['Online', 'Offline', 'Hybrid'];
    $allowedSems    = ['1', '2', '3', '4', '5', '6', '7', '8'];
    $allowedSecs    = ['A', 'B', 'C'];

    // Filter selected skills array safely
    $rawSkills = $_POST['skills'] ?? [];
    $skills = [];
    if (is_array($rawSkills)) {
        foreach ($rawSkills as $skill) {
            if (is_string($skill) && in_array($skill, $allowedSkills, true)) {
                $skills[] = $skill;
            }
        }
    }

    // Handle Resume file name only (do NOT store or move the file)
    $resumeName = '';
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $originalName = basename($_FILES['resume']['name']);
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            if ($extension !== 'pdf') {
                $errors[] = 'Resume must be a PDF (.pdf) file.';
            } else {
                $resumeName = $originalName;
            }
        } else {
            $errors[] = 'There was an issue reading the selected resume file.';
        }
    }

    // --- Server-Side Validation ---

    // Full Name: required, letters and spaces only
    if ($fullName === '') {
        $errors[] = 'Full Name is required.';
    } elseif (!preg_match('/^[A-Za-z\s]+$/', $fullName)) {
        $errors[] = 'Full Name must contain only alphabets and spaces.';
    }

    // USN: required, valid format like 1XX23XX000
    if ($usn === '') {
        $errors[] = 'USN is required.';
    } elseif (!preg_match('/^[1-4][A-Z]{2}[0-9]{2}[A-Z]{2,3}[0-9]{3}$/', $usn)) {
        $errors[] = 'USN must follow a valid format (e.g., 1XX23XX000).';
    }

    // Email: required and valid format
    if ($email === '') {
        $errors[] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Phone: required, exactly 10 digits starting with 6-9
    if ($phone === '') {
        $errors[] = 'Phone Number is required.';
    } elseif (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        $errors[] = 'Phone Number must be exactly 10 digits starting with 6, 7, 8, or 9.';
    }

    // Date of Birth: required and not in the future
    if ($dob === '') {
        $errors[] = 'Date of Birth is required.';
    } else {
        $dobObj = DateTime::createFromFormat('Y-m-d', $dob);
        $todayStr = date('Y-m-d');
        if (!$dobObj || $dobObj->format('Y-m-d') !== $dob) {
            $errors[] = 'Please enter a valid Date of Birth.';
        } elseif ($dob > $todayStr) {
            $errors[] = 'Date of Birth cannot be a future date.';
        }
    }

    // Gender: required
    if ($gender === '' || !in_array($gender, $allowedGenders, true)) {
        $errors[] = 'Please select a valid Gender.';
    }

    // Address: required
    if ($address === '') {
        $errors[] = 'Address is required.';
    }

    // Semester: required (1 to 8)
    if ($semester === '' || !in_array($semester, $allowedSems, true)) {
        $errors[] = 'Please select a valid Semester (1 to 8).';
    }

    // Section: required (A, B, or C)
    if ($section === '' || !in_array($section, $allowedSecs, true)) {
        $errors[] = 'Please select a valid Section (A, B, or C).';
    }

    // CGPA: optional, but if provided must be between 0 and 10
    if ($cgpa !== '') {
        if (!is_numeric($cgpa) || (float)$cgpa < 0 || (float)$cgpa > 10) {
            $errors[] = 'CGPA must be a number between 0 and 10.';
        }
    }

    // Mode: optional, verify valid option if selected
    if ($mode !== '' && !in_array($mode, $allowedModes, true)) {
        $mode = '';
    }

    // Declaration: required
    if (!$declaration) {
        $errors[] = 'You must accept the declaration before submitting.';
    }

    // If valid, generate Application ID, timestamp, and save to MySQL database
    if (empty($errors)) {
        $randomDigits = str_pad((string)random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        $applicationId = 'APP' . date('Ymd') . $randomDigits;
        $submittedAt = date('d M Y, h:i:s A');

        // Format Date of Birth nicely for display
        $dobDisplay = date('d M Y', strtotime($dob));

        // Format optional display values
        $courseDisplay      = ($course !== '') ? $course : 'Not selected';
        $cgpaDisplay        = ($cgpa !== '') ? number_format((float)$cgpa, 2) : 'Not provided';
        $applyingForDisplay = ($applyingFor !== '') ? $applyingFor : 'Not selected';
        $modeDisplay        = ($mode !== '') ? $mode : 'Not selected';
        $motivationDisplay  = ($motivation !== '') ? $motivation : 'Not provided';
        $resumeDisplay      = ($resumeName !== '') ? $resumeName : 'Not uploaded';

        // Database connection credentials (InfinityFree MySQL)
        $dbHost = 'your_db_host';
        $dbUser = 'your_db_username';
        $dbPass = 'your_db_password';
        $dbName = 'your_db_name';

        // Prepare values for database insertion
        $cgpaDb        = ($cgpa !== '') ? number_format((float)$cgpa, 2, '.', '') : null;
        $skillsDb      = !empty($skills) ? implode(', ', $skills) : '';
        $declarationDb = $declaration ? 'Yes' : 'No';

        $conn = null;
        $stmt = null;

        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
            $conn->set_charset('utf8mb4');

            // Create table if it does not already exist
            $createTableSql = "CREATE TABLE IF NOT EXISTS applications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                application_id VARCHAR(30) NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                usn VARCHAR(20) NOT NULL,
                email VARCHAR(150) NOT NULL,
                phone VARCHAR(15) NOT NULL,
                dob DATE NOT NULL,
                gender VARCHAR(20) NOT NULL,
                address TEXT NOT NULL,
                course VARCHAR(100) DEFAULT '',
                semester VARCHAR(10) NOT NULL,
                section VARCHAR(10) NOT NULL,
                cgpa DECIMAL(4,2) NULL,
                applying_for VARCHAR(100) DEFAULT '',
                skills TEXT,
                mode VARCHAR(20) DEFAULT '',
                motivation TEXT,
                resume_name VARCHAR(255) DEFAULT '',
                declaration VARCHAR(10) NOT NULL,
                submitted_at VARCHAR(40) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

            $conn->query($createTableSql);

            // Insert all form values using a prepared statement
            $insertSql = "INSERT INTO applications (
                application_id, full_name, usn, email, phone, dob, gender, address,
                course, semester, section, cgpa, applying_for, skills, mode,
                motivation, resume_name, declaration, submitted_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($insertSql);
            $stmt->bind_param(
                'sssssssssssssssssss',
                $applicationId,
                $fullName,
                $usn,
                $email,
                $phone,
                $dob,
                $gender,
                $address,
                $course,
                $semester,
                $section,
                $cgpaDb,
                $applyingFor,
                $skillsDb,
                $mode,
                $motivation,
                $resumeName,
                $declarationDb,
                $submittedAt
            );
            $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            error_log('Database error: ' . $e->getMessage());
            $errors[] = 'Could not save your application to the database. Please try again later.';
        } finally {
            if ($stmt instanceof mysqli_stmt) {
                $stmt->close();
            }
            if ($conn instanceof mysqli) {
                $conn->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Summary | Admission Application 2026-27</title>

    <!-- Custom CSS (includes print styling) -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Page Header -->
    <header class="site-header">
        <div class="container">
            <span class="badge-label">Student Portal</span>
            <h1>Online Student Application Form</h1>
            <p class="subtitle">Admission Application 2026-27</p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container main-content">
        <?php if (!$isPost): ?>
            <!-- Direct Access Notice -->
            <section class="form-card status-card">
                <div class="notice-box warning-box">
                    <h2>Please fill the form first</h2>
                    <p>This page displays submitted application details. You cannot open it directly without submitting the form.</p>
                    <div class="form-actions centered-actions">
                        <a href="index.php" class="btn btn-primary">Go to Application Form</a>
                    </div>
                </div>
            </section>

        <?php elseif (!empty($errors)): ?>
            <!-- Server-Side Validation Errors -->
            <section class="form-card status-card">
                <div class="notice-box error-box" role="alert">
                    <h2>Submission Failed &mdash; Please Fix the Errors</h2>
                    <p>Some required fields were missing or invalid:</p>
                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo safeOutput($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="form-actions centered-actions">
                        <a href="javascript:history.back()" class="btn btn-primary">Go Back</a>
                        <a href="index.php" class="btn btn-secondary">Fill New Form</a>
                    </div>
                </div>
            </section>

        <?php else: ?>
            <!-- Successful Submission Summary -->
            <section class="form-card summary-card" id="printArea">
                <!-- Success Banner -->
                <div class="success-banner">
                    <span class="success-icon" aria-hidden="true">&#10003;</span>
                    <div>
                        <h2>Application Submitted Successfully</h2>
                        <p>Thank you, <strong><?php echo safeOutput($fullName); ?></strong>. Below is your recorded application summary.</p>
                    </div>
                </div>

                <!-- Application Metadata Strip -->
                <div class="meta-strip">
                    <div class="meta-item">
                        <span class="meta-label">Application ID</span>
                        <span class="meta-value app-id"><?php echo safeOutput($applicationId); ?></span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Submitted Date &amp; Time</span>
                        <span class="meta-value"><?php echo safeOutput($submittedAt); ?></span>
                    </div>
                </div>

                <!-- Personal Details Table -->
                <div class="summary-section">
                    <h3 class="section-title">
                        <span class="step-num">1</span> Personal Details
                    </h3>
                    <div class="table-wrapper">
                        <table class="details-table">
                            <tbody>
                                <tr>
                                    <th>Full Name</th>
                                    <td><?php echo safeOutput($fullName); ?></td>
                                </tr>
                                <tr>
                                    <th>USN</th>
                                    <td><?php echo safeOutput($usn); ?></td>
                                </tr>
                                <tr>
                                    <th>Email Address</th>
                                    <td><?php echo safeOutput($email); ?></td>
                                </tr>
                                <tr>
                                    <th>Phone Number</th>
                                    <td><?php echo safeOutput($phone); ?></td>
                                </tr>
                                <tr>
                                    <th>Date of Birth</th>
                                    <td><?php echo safeOutput($dobDisplay); ?></td>
                                </tr>
                                <tr>
                                    <th>Gender</th>
                                    <td><?php echo safeOutput($gender); ?></td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td><?php echo nl2br(safeOutput($address)); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Academic Details Table -->
                <div class="summary-section">
                    <h3 class="section-title">
                        <span class="step-num">2</span> Academic Details
                    </h3>
                    <div class="table-wrapper">
                        <table class="details-table">
                            <tbody>
                                <tr>
                                    <th>Course</th>
                                    <td><?php echo safeOutput($courseDisplay); ?></td>
                                </tr>
                                <tr>
                                    <th>Semester</th>
                                    <td><?php echo safeOutput($semester); ?></td>
                                </tr>
                                <tr>
                                    <th>Section</th>
                                    <td><?php echo safeOutput($section); ?></td>
                                </tr>
                                <tr>
                                    <th>CGPA</th>
                                    <td><?php echo safeOutput($cgpaDisplay); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Application Details Table -->
                <div class="summary-section">
                    <h3 class="section-title">
                        <span class="step-num">3</span> Application Details
                    </h3>
                    <div class="table-wrapper">
                        <table class="details-table">
                            <tbody>
                                <tr>
                                    <th>Internship / Course Applying For</th>
                                    <td><?php echo safeOutput($applyingForDisplay); ?></td>
                                </tr>
                                <tr>
                                    <th>Skills</th>
                                    <td>
                                        <?php if (!empty($skills)): ?>
                                            <div class="skill-badges">
                                                <?php foreach ($skills as $skill): ?>
                                                    <span class="skill-badge"><?php echo safeOutput($skill); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="muted-text">Not selected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Mode</th>
                                    <td><?php echo safeOutput($modeDisplay); ?></td>
                                </tr>
                                <tr>
                                    <th>Why do you want to apply?</th>
                                    <td><?php echo nl2br(safeOutput($motivationDisplay)); ?></td>
                                </tr>
                                <tr>
                                    <th>Resume File</th>
                                    <td>
                                        <?php if ($resumeName !== ''): ?>
                                            <?php echo safeOutput($resumeDisplay); ?>
                                        <?php else: ?>
                                            <span class="muted-text">Not uploaded</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Declaration</th>
                                    <td>Accepted &mdash; I declare that the above details are true.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Action Buttons (Hidden when printing) -->
                <div class="form-actions no-print">
                    <button type="button" class="btn btn-primary" onclick="window.print();">Print Application</button>
                    <a href="index.php" class="btn btn-secondary">Fill Another Form</a>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <!-- Page Footer -->
    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2026 Online Student Application Portal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
