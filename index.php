<?php
// Set timezone so today's date (for DOB max attribute) matches local time
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Application Form | Admission Application 2026-27</title>

    <!-- Custom CSS (No frameworks used) -->
    <link rel="stylesheet" href="css/style.css">

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>

    <!-- Custom JavaScript / jQuery Validation and Effects -->
    <script src="js/script.js" defer></script>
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
        <div class="form-card" id="formCard">
            <div class="card-intro">
                <h2>Student Registration &amp; Application</h2>
                <p>Please fill in all required fields marked with <span class="required-mark">*</span> accurately.</p>
            </div>

            <!-- Application Form -->
            <form id="applicationForm" action="submit.php" method="post" enctype="multipart/form-data">

                <!-- Section 1: Personal Details -->
                <section class="form-section" aria-labelledby="personalHeading">
                    <h3 class="section-title" id="personalHeading">
                        <span class="step-num">1</span> Personal Details
                    </h3>

                    <div class="form-grid">
                        <!-- Full Name -->
                        <div class="form-group">
                            <label for="fullName">Full Name <span class="required-mark">*</span></label>
                            <input
                                type="text"
                                id="fullName"
                                name="full_name"
                                placeholder="Enter your full name"
                                pattern="[A-Za-z\s]+"
                                maxlength="100"
                                title="Only alphabets and spaces are allowed"
                                autocomplete="name"
                                required
                            >
                            <small class="field-hint">Only alphabets and spaces are allowed.</small>
                            <span class="error-msg" id="fullNameError" role="alert"></span>
                        </div>

                        <!-- USN -->
                        <div class="form-group">
                            <label for="usn">USN <span class="required-mark">*</span></label>
                            <input
                                type="text"
                                id="usn"
                                name="usn"
                                placeholder="e.g. 1XX23XX000"
                                pattern="[1-4][A-Za-z]{2}[0-9]{2}[A-Za-z]{2,3}[0-9]{3}"
                                maxlength="11"
                                title="Enter a valid USN format like 1XX23XX000"
                                required
                            >
                            <small class="field-hint">Format: 1XX23XX000</small>
                            <span class="error-msg" id="usnError" role="alert"></span>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email Address <span class="required-mark">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="e.g., student@example.com"
                                autocomplete="email"
                                required
                            >
                            <span class="error-msg" id="emailError" role="alert"></span>
                        </div>

                        <!-- Phone Number -->
                        <div class="form-group">
                            <label for="phone">Phone Number <span class="required-mark">*</span></label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                placeholder="10-digit mobile number"
                                pattern="[6-9][0-9]{9}"
                                maxlength="10"
                                inputmode="numeric"
                                title="Enter a valid 10-digit phone number starting with 6-9"
                                autocomplete="tel"
                                required
                            >
                            <small class="field-hint">Exactly 10 digits, starting with 6, 7, 8, or 9.</small>
                            <span class="error-msg" id="phoneError" role="alert"></span>
                        </div>

                        <!-- Date of Birth -->
                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="required-mark">*</span></label>
                            <input
                                type="date"
                                id="dob"
                                name="dob"
                                max="<?php echo htmlspecialchars($today, ENT_QUOTES, 'UTF-8'); ?>"
                                required
                            >
                            <span class="error-msg" id="dobError" role="alert"></span>
                        </div>

                        <!-- Gender (Radio Group) -->
                        <div class="form-group">
                            <span class="field-label">Gender <span class="required-mark">*</span></span>
                            <div class="option-group inline-options" id="genderGroup">
                                <label class="option-item" for="genderFemale">
                                    <input type="radio" id="genderFemale" name="gender" value="Female" required>
                                    <span>Female</span>
                                </label>
                                <label class="option-item" for="genderMale">
                                    <input type="radio" id="genderMale" name="gender" value="Male" required>
                                    <span>Male</span>
                                </label>
                                <label class="option-item" for="genderOther">
                                    <input type="radio" id="genderOther" name="gender" value="Other" required>
                                    <span>Other</span>
                                </label>
                            </div>
                            <span class="error-msg" id="genderError" role="alert"></span>
                        </div>

                        <!-- Address (Full Width) -->
                        <div class="form-group full-width">
                            <label for="address">Address <span class="required-mark">*</span></label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="Enter your full residential address"
                                required
                            ></textarea>
                            <span class="error-msg" id="addressError" role="alert"></span>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Academic Details -->
                <section class="form-section" aria-labelledby="academicHeading">
                    <h3 class="section-title" id="academicHeading">
                        <span class="step-num">2</span> Academic Details
                    </h3>

                    <div class="form-grid">
                        <!-- Course -->
                        <div class="form-group full-width">
                            <label for="course">Course</label>
                            <select id="course" name="course">
                                <option value="">-- Select Course --</option>
                                <option value="B.E. Computer Science and Engineering">B.E. Computer Science and Engineering</option>
                                <option value="B.E. Information Science">B.E. Information Science</option>
                                <option value="B.E. Electronics and Communication">B.E. Electronics and Communication</option>
                                <option value="B.E. Mechanical">B.E. Mechanical</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="error-msg" id="courseError" role="alert"></span>
                        </div>

                        <!-- Semester -->
                        <div class="form-group">
                            <label for="semester">Semester <span class="required-mark">*</span></label>
                            <select id="semester" name="semester" required>
                                <option value="">-- Select Semester --</option>
                                <option value="1">1st Semester</option>
                                <option value="2">2nd Semester</option>
                                <option value="3">3rd Semester</option>
                                <option value="4">4th Semester</option>
                                <option value="5">5th Semester</option>
                                <option value="6">6th Semester</option>
                                <option value="7">7th Semester</option>
                                <option value="8">8th Semester</option>
                            </select>
                            <span class="error-msg" id="semesterError" role="alert"></span>
                        </div>

                        <!-- Section -->
                        <div class="form-group">
                            <label for="section">Section <span class="required-mark">*</span></label>
                            <select id="section" name="section" required>
                                <option value="">-- Select Section --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                            <span class="error-msg" id="sectionError" role="alert"></span>
                        </div>

                        <!-- CGPA -->
                        <div class="form-group">
                            <label for="cgpa">CGPA</label>
                            <input
                                type="number"
                                id="cgpa"
                                name="cgpa"
                                placeholder="e.g., 8.75"
                                step="0.01"
                                min="0"
                                max="10"
                            >
                            <small class="field-hint">Enter a value between 0.00 and 10.00.</small>
                            <span class="error-msg" id="cgpaError" role="alert"></span>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Application Details -->
                <section class="form-section" aria-labelledby="applicationHeading">
                    <h3 class="section-title" id="applicationHeading">
                        <span class="step-num">3</span> Application Details
                    </h3>

                    <div class="form-grid">
                        <!-- Internship / Course Applying For -->
                        <div class="form-group">
                            <label for="applyingFor">Internship / Course Applying For</label>
                            <select id="applyingFor" name="applying_for">
                                <option value="">-- Select Domain --</option>
                                <option value="Web Development">Web Development</option>
                                <option value="Data Science">Data Science</option>
                                <option value="Artificial Intelligence">Artificial Intelligence</option>
                                <option value="Cyber Security">Cyber Security</option>
                                <option value="Cloud Computing">Cloud Computing</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="error-msg" id="applyingForError" role="alert"></span>
                        </div>

                        <!-- Mode (Radio Group) -->
                        <div class="form-group">
                            <span class="field-label">Mode</span>
                            <div class="option-group inline-options" id="modeGroup">
                                <label class="option-item" for="modeOnline">
                                    <input type="radio" id="modeOnline" name="mode" value="Online">
                                    <span>Online</span>
                                </label>
                                <label class="option-item" for="modeOffline">
                                    <input type="radio" id="modeOffline" name="mode" value="Offline">
                                    <span>Offline</span>
                                </label>
                                <label class="option-item" for="modeHybrid">
                                    <input type="radio" id="modeHybrid" name="mode" value="Hybrid">
                                    <span>Hybrid</span>
                                </label>
                            </div>
                        </div>

                        <!-- Skills (Checkboxes) -->
                        <div class="form-group full-width">
                            <div class="label-with-meta">
                                <span class="field-label">Skills</span>
                                <span class="meta-pill" id="skillsCount">0 of 7 selected</span>
                            </div>
                            <div class="option-group checkbox-grid" id="skillsGroup">
                                <label class="option-item chip-item" for="skillHtml">
                                    <input type="checkbox" id="skillHtml" name="skills[]" value="HTML">
                                    <span>HTML</span>
                                </label>
                                <label class="option-item chip-item" for="skillCss">
                                    <input type="checkbox" id="skillCss" name="skills[]" value="CSS">
                                    <span>CSS</span>
                                </label>
                                <label class="option-item chip-item" for="skillJs">
                                    <input type="checkbox" id="skillJs" name="skills[]" value="JavaScript">
                                    <span>JavaScript</span>
                                </label>
                                <label class="option-item chip-item" for="skillPhp">
                                    <input type="checkbox" id="skillPhp" name="skills[]" value="PHP">
                                    <span>PHP</span>
                                </label>
                                <label class="option-item chip-item" for="skillPython">
                                    <input type="checkbox" id="skillPython" name="skills[]" value="Python">
                                    <span>Python</span>
                                </label>
                                <label class="option-item chip-item" for="skillJava">
                                    <input type="checkbox" id="skillJava" name="skills[]" value="Java">
                                    <span>Java</span>
                                </label>
                                <label class="option-item chip-item" for="skillMysql">
                                    <input type="checkbox" id="skillMysql" name="skills[]" value="MySQL">
                                    <span>MySQL</span>
                                </label>
                            </div>
                        </div>

                        <!-- Why do you want to apply? -->
                        <div class="form-group full-width">
                            <div class="label-with-meta">
                                <label for="motivation">Why do you want to apply?</label>
                                <span class="meta-count" id="charCount">0 / 500 characters</span>
                            </div>
                            <textarea
                                id="motivation"
                                name="motivation"
                                rows="4"
                                maxlength="500"
                                placeholder="Share your interest, goals, or relevant experience..."
                            ></textarea>
                            <span class="error-msg" id="motivationError" role="alert"></span>
                        </div>

                        <!-- Upload Resume (Note Field - Name Only, Not Stored) -->
                        <div class="form-group full-width">
                            <label for="resume">Upload Resume (PDF only, optional)</label>
                            <input
                                type="file"
                                id="resume"
                                name="resume"
                                accept=".pdf,application/pdf"
                            >
                            <small class="field-hint" id="resumeNote">
                                Note: File is not stored on the server; only the selected PDF file name is displayed in the summary.
                            </small>
                            <span class="error-msg" id="resumeError" role="alert"></span>
                        </div>

                        <!-- Declaration -->
                        <div class="form-group full-width declaration-box">
                            <label class="option-item checkbox-declaration" for="declaration">
                                <input type="checkbox" id="declaration" name="declaration" value="Yes" required>
                                <span>I declare that the above details are true <span class="required-mark">*</span></span>
                            </label>
                            <span class="error-msg" id="declarationError" role="alert"></span>
                        </div>
                    </div>
                </section>

                <!-- Form Buttons -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="submitBtn">Submit Application</button>
                    <button type="reset" class="btn btn-secondary" id="resetBtn">Reset Form</button>
                </div>
            </form>
        </div>
    </main>

    <!-- Page Footer -->
    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2026 Online Student Application Portal. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
