/* =========================================================
   BCS504L Web Technology Lab - Part B
   Client-Side Validation & Effects using JavaScript + jQuery
   ========================================================= */

$(document).ready(function () {
    var $form = $('#applicationForm');
    var $card = $('#formCard');
    var maxMotivationChars = 500;
    var defaultResumeNote = 'Note: File is not stored on the server; only the selected PDF file name is displayed in the summary.';

    // 1. jQuery Effect: Smooth fade-in of the form card on page load
    $card.hide().fadeIn(650);

    // 2. jQuery Effect: Highlight active form group on input focus
    $form.on('focus', 'input, select, textarea', function () {
        $(this).closest('.form-group').addClass('is-focused');
    }).on('blur', 'input, select, textarea', function () {
        $(this).closest('.form-group').removeClass('is-focused');
    });

    // Helper: Get today's date in YYYY-MM-DD (local time)
    function getTodayString() {
        var now = new Date();
        var year = now.getFullYear();
        var month = String(now.getMonth() + 1).padStart(2, '0');
        var day = String(now.getDate()).padStart(2, '0');
        return year + '-' + month + '-' + day;
    }

    // Helper: Show red error message below a field
    function showError($field, errorSelector, message) {
        $(errorSelector).text(message).addClass('visible');
        if ($field && $field.length) {
            $field.addClass('input-error');
        }
    }

    // Helper: Clear error message below a field
    function clearError($field, errorSelector) {
        $(errorSelector).text('').removeClass('visible');
        if ($field && $field.length) {
            $field.removeClass('input-error');
        }
    }

    // --- Live Character Counter for "Why do you want to apply?" ---
    function updateCharCount() {
        var len = $('#motivation').val().length;
        var $counter = $('#charCount');
        $counter.text(len + ' / ' + maxMotivationChars + ' characters');
        if (len >= 450) {
            $counter.addClass('near-limit');
        } else {
            $counter.removeClass('near-limit');
        }
    }

    $('#motivation').on('input', updateCharCount);
    updateCharCount();

    // --- Live Selected Skills Counter + Chip Highlight ---
    function updateSkillsCount() {
        var $allSkills = $('input[name="skills[]"]');
        var selected = $allSkills.filter(':checked').length;
        var total = $allSkills.length;
        $('#skillsCount').text(selected + ' of ' + total + ' selected');

        $allSkills.each(function () {
            $(this).closest('.chip-item').toggleClass('is-checked', this.checked);
        });
    }

    $('input[name="skills[]"]').on('change', updateSkillsCount);
    updateSkillsCount();

    // --- Individual Field Validators ---

    // Full Name: required, only alphabets and spaces
    function validateFullName() {
        var $el = $('#fullName');
        var val = $el.val().trim();
        var nameRegex = /^[A-Za-z\s]+$/;

        if (val === '') {
            showError($el, '#fullNameError', 'Full Name is required.');
            return false;
        }
        if (!nameRegex.test(val)) {
            showError($el, '#fullNameError', 'Only alphabets and spaces are allowed in Full Name.');
            return false;
        }
        clearError($el, '#fullNameError');
        return true;
    }

    // USN: required, format like 1XX23XX000
    function validateUSN() {
        var $el = $('#usn');
        var val = $el.val().trim().toUpperCase();
        var usnRegex = /^[1-4][A-Z]{2}[0-9]{2}[A-Z]{2,3}[0-9]{3}$/;

        if (val === '') {
            showError($el, '#usnError', 'USN is required.');
            return false;
        }
        if (!usnRegex.test(val)) {
            showError($el, '#usnError', 'Enter a valid USN format (e.g., 1XX23XX000).');
            return false;
        }
        clearError($el, '#usnError');
        return true;
    }

    // Email: required and valid format
    function validateEmail() {
        var $el = $('#email');
        var val = $el.val().trim();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        if (val === '') {
            showError($el, '#emailError', 'Email address is required.');
            return false;
        }
        if (!emailRegex.test(val)) {
            showError($el, '#emailError', 'Please enter a valid email address.');
            return false;
        }
        clearError($el, '#emailError');
        return true;
    }

    // Phone Number: required, exactly 10 digits starting with 6-9
    function validatePhone() {
        var $el = $('#phone');
        var val = $el.val().trim();
        var phoneRegex = /^[6-9][0-9]{9}$/;

        if (val === '') {
            showError($el, '#phoneError', 'Phone Number is required.');
            return false;
        }
        if (!phoneRegex.test(val)) {
            showError($el, '#phoneError', 'Enter a valid 10-digit phone number starting with 6, 7, 8, or 9.');
            return false;
        }
        clearError($el, '#phoneError');
        return true;
    }

    // Date of Birth: required, cannot be a future date
    function validateDOB() {
        var $el = $('#dob');
        var val = $el.val();
        var today = getTodayString();

        if (val === '') {
            showError($el, '#dobError', 'Date of Birth is required.');
            return false;
        }
        if (val > today) {
            showError($el, '#dobError', 'Date of Birth cannot be a future date.');
            return false;
        }
        clearError($el, '#dobError');
        return true;
    }

    // Gender: required radio group
    function validateGender() {
        if ($('input[name="gender"]:checked').length === 0) {
            showError(null, '#genderError', 'Please select your Gender.');
            return false;
        }
        clearError(null, '#genderError');
        return true;
    }

    // Address: required textarea
    function validateAddress() {
        var $el = $('#address');
        if ($el.val().trim() === '') {
            showError($el, '#addressError', 'Address is required.');
            return false;
        }
        clearError($el, '#addressError');
        return true;
    }

    // Semester: required select
    function validateSemester() {
        var $el = $('#semester');
        if ($el.val() === '') {
            showError($el, '#semesterError', 'Please select your Semester.');
            return false;
        }
        clearError($el, '#semesterError');
        return true;
    }

    // Section: required select
    function validateSection() {
        var $el = $('#section');
        if ($el.val() === '') {
            showError($el, '#sectionError', 'Please select your Section.');
            return false;
        }
        clearError($el, '#sectionError');
        return true;
    }

    // CGPA: optional, but if entered must be between 0 and 10
    function validateCGPA() {
        var $el = $('#cgpa');
        var val = $el.val().trim();

        if (val === '') {
            clearError($el, '#cgpaError');
            return true;
        }
        var num = parseFloat(val);
        if (isNaN(num) || num < 0 || num > 10) {
            showError($el, '#cgpaError', 'CGPA must be between 0 and 10.');
            return false;
        }
        clearError($el, '#cgpaError');
        return true;
    }

    // Resume: optional, only allow .pdf files
    function validateResume() {
        var $el = $('#resume');
        var files = $el[0].files;
        var $note = $('#resumeNote');

        if (!files || files.length === 0) {
            $note.text(defaultResumeNote);
            clearError($el, '#resumeError');
            return true;
        }

        var fileName = files[0].name;
        if (!/\.pdf$/i.test(fileName)) {
            showError($el, '#resumeError', 'Only PDF (.pdf) files are allowed.');
            $note.text(defaultResumeNote);
            return false;
        }

        clearError($el, '#resumeError');
        $note.text('Selected file: ' + fileName + ' (name only will be shown; file is not uploaded).');
        return true;
    }

    // Declaration: required checkbox
    function validateDeclaration() {
        var $el = $('#declaration');
        if (!$el.is(':checked')) {
            showError($el, '#declarationError', 'Please confirm the declaration to submit.');
            return false;
        }
        clearError($el, '#declarationError');
        return true;
    }

    // --- Real-Time Input Restrictions & Event Binding ---

    // Full Name: allow only alphabets and spaces
    $('#fullName').on('input', function () {
        var raw = $(this).val();
        var cleaned = raw.replace(/[^A-Za-z\s]/g, '');
        if (raw !== cleaned) {
            $(this).val(cleaned);
            showError($(this), '#fullNameError', 'Only alphabets and spaces are allowed.');
        } else {
            validateFullName();
        }
    }).on('blur', validateFullName);

    // USN: auto-uppercase and validate
    $('#usn').on('input', function () {
        var upper = $(this).val().toUpperCase().replace(/[^A-Z0-9]/g, '');
        $(this).val(upper);
        clearError($(this), '#usnError');
    }).on('blur', validateUSN);

    // Email validation
    $('#email').on('blur input', function () {
        if ($(this).val().trim() !== '' || $(this).hasClass('input-error')) {
            validateEmail();
        }
    });

    // Phone Number: allow digits only, max 10 digits
    $('#phone').on('input', function () {
        var raw = $(this).val();
        var digitsOnly = raw.replace(/\D/g, '').slice(0, 10);
        if (raw !== digitsOnly) {
            $(this).val(digitsOnly);
            showError($(this), '#phoneError', 'Only numeric digits (0-9) are allowed, up to 10 digits.');
        } else if (digitsOnly.length === 10) {
            validatePhone();
        } else {
            clearError($(this), '#phoneError');
        }
    }).on('blur', validatePhone);

    $('#dob').on('change blur', validateDOB);
    $('input[name="gender"]').on('change', validateGender);
    $('#address').on('blur input', function () {
        if ($(this).hasClass('input-error') || $(this).val().trim() !== '') {
            validateAddress();
        }
    });
    $('#semester').on('change blur', validateSemester);
    $('#section').on('change blur', validateSection);
    $('#cgpa').on('input blur', validateCGPA);
    $('#resume').on('change', validateResume);
    $('#declaration').on('change', validateDeclaration);

    // Map field IDs to their validator so HTML5 invalid events also show inline red errors
    var validators = {
        fullName: validateFullName,
        usn: validateUSN,
        email: validateEmail,
        phone: validatePhone,
        dob: validateDOB,
        genderFemale: validateGender,
        genderMale: validateGender,
        genderOther: validateGender,
        address: validateAddress,
        semester: validateSemester,
        section: validateSection,
        cgpa: validateCGPA,
        resume: validateResume,
        declaration: validateDeclaration
    };

    // Capture HTML5 invalid events (they do not bubble) to show inline red error messages
    if ($form.length) {
        $form[0].addEventListener('invalid', function (event) {
            var fn = validators[event.target.id];
            if (typeof fn === 'function') {
                fn();
            }
        }, true);
    }

    // Full form validation on submit
    $form.on('submit', function (event) {
        var results = [
            validateFullName(),
            validateUSN(),
            validateEmail(),
            validatePhone(),
            validateDOB(),
            validateGender(),
            validateAddress(),
            validateSemester(),
            validateSection(),
            validateCGPA(),
            validateResume(),
            validateDeclaration()
        ];

        var isValid = results.every(function (ok) {
            return ok === true;
        });

        if (!isValid) {
            event.preventDefault();
            var $firstError = $('.error-msg.visible').first();
            if ($firstError.length) {
                $('html, body').animate({
                    scrollTop: $firstError.closest('.form-group').offset().top - 24
                }, 350);
            }
        }
    });

    // Clear all errors and reset live counters when Reset Form is clicked
    $form.on('reset', function () {
        setTimeout(function () {
            $('.error-msg').text('').removeClass('visible');
            $('.input-error').removeClass('input-error');
            $('#resumeNote').text(defaultResumeNote);
            updateCharCount();
            updateSkillsCount();
        }, 0);
    });
});
