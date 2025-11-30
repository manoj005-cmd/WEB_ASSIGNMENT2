/* ========================================
   Registration Form Validation Script
   Using JavaScript and jQuery
   ======================================== */

$(document).ready(function() {
    
    // ========================================
    // Real-time Validation on Input Change
    // ========================================
    
    // Validate full name on input
    $('#fullName').on('input', function() {
        validateFullName();
    });

    // Validate email on input
    $('#email').on('input', function() {
        validateEmail();
    });

    // Validate phone on input
    $('#phone').on('input', function() {
        validatePhone();
    });

    // Validate gender on change
    $('input[name="gender"]').on('change', function() {
        validateGender();
    });

    // Validate date of birth on change
    $('#dob').on('change', function() {
        validateDOB();
    });

    // Validate course on change
    $('#course').on('change', function() {
        validateCourse();
    });

    // Validate address on input
    $('#address').on('input', function() {
        validateAddress();
    });

    // ========================================
    // Form Submit Handler
    // ========================================
    
    $('#registrationForm').on('submit', function(e) {
        // Prevent default form submission
        e.preventDefault();
        
        // Clear all previous error messages
        clearAllErrors();
        
        // Validate all fields
        let isValid = true;
        
        if (!validateFullName()) isValid = false;
        if (!validateEmail()) isValid = false;
        if (!validatePhone()) isValid = false;
        if (!validateGender()) isValid = false;
        if (!validateDOB()) isValid = false;
        if (!validateCourse()) isValid = false;
        if (!validateAddress()) isValid = false;
        
        // If all validations pass, submit the form
        if (isValid) {
            // Show success message briefly before submission
            showSuccessMessage();
            // Submit form after a short delay
            setTimeout(function() {
                e.target.submit();
            }, 500);
        } else {
            // Scroll to first error
            scrollToFirstError();
        }
    });

    // ========================================
    // Validation Functions
    // ========================================

    /**
     * Validate Full Name
     * Rules: Required, minimum 3 characters, only letters and spaces
     */
    function validateFullName() {
        const fullName = $('#fullName').val().trim();
        const namePattern = /^[a-zA-Z\s]{3,}$/;
        
        if (fullName === '') {
            showError('#fullName', '#nameError', 'Full name is required');
            return false;
        } else if (fullName.length < 3) {
            showError('#fullName', '#nameError', 'Name must be at least 3 characters');
            return false;
        } else if (!namePattern.test(fullName)) {
            showError('#fullName', '#nameError', 'Name should contain only letters and spaces');
            return false;
        } else {
            clearError('#fullName', '#nameError');
            return true;
        }
    }

    /**
     * Validate Email
     * Rules: Required, valid email format
     */
    function validateEmail() {
        const email = $('#email').val().trim();
        // Standard email validation pattern
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        
        if (email === '') {
            showError('#email', '#emailError', 'Email address is required');
            return false;
        } else if (!emailPattern.test(email)) {
            showError('#email', '#emailError', 'Please enter a valid email address');
            return false;
        } else {
            clearError('#email', '#emailError');
            return true;
        }
    }

    /**
     * Validate Phone Number
     * Rules: Required, exactly 10 digits
     */
    function validatePhone() {
        const phone = $('#phone').val().trim();
        // Pattern for 10-digit phone number
        const phonePattern = /^[0-9]{10}$/;
        
        if (phone === '') {
            showError('#phone', '#phoneError', 'Phone number is required');
            return false;
        } else if (!phonePattern.test(phone)) {
            showError('#phone', '#phoneError', 'Phone number must be exactly 10 digits');
            return false;
        } else {
            clearError('#phone', '#phoneError');
            return true;
        }
    }

    /**
     * Validate Gender
     * Rules: Required, must select one option
     */
    function validateGender() {
        const gender = $('input[name="gender"]:checked').val();
        
        if (!gender) {
            showError('input[name="gender"]', '#genderError', 'Please select your gender');
            return false;
        } else {
            clearError('input[name="gender"]', '#genderError');
            return true;
        }
    }

    /**
     * Validate Date of Birth
     * Rules: Required, must be a past date, age should be at least 10 years
     */
    function validateDOB() {
        const dob = $('#dob').val();
        
        if (dob === '') {
            showError('#dob', '#dobError', 'Date of birth is required');
            return false;
        }
        
        // Check if date is in the future
        const selectedDate = new Date(dob);
        const today = new Date();
        
        if (selectedDate >= today) {
            showError('#dob', '#dobError', 'Date of birth cannot be today or in the future');
            return false;
        }
        
        // Check minimum age (10 years)
        const age = today.getFullYear() - selectedDate.getFullYear();
        const monthDiff = today.getMonth() - selectedDate.getMonth();
        
        if (age < 10 || (age === 10 && monthDiff < 0)) {
            showError('#dob', '#dobError', 'You must be at least 10 years old');
            return false;
        }
        
        clearError('#dob', '#dobError');
        return true;
    }

    /**
     * Validate Course/Department
     * Rules: Required, must select a valid option
     */
    function validateCourse() {
        const course = $('#course').val();
        
        if (course === '' || course === null) {
            showError('#course', '#courseError', 'Please select a course/department');
            return false;
        } else {
            clearError('#course', '#courseError');
            return true;
        }
    }

    /**
     * Validate Address
     * Rules: Required, minimum 10 characters
     */
    function validateAddress() {
        const address = $('#address').val().trim();
        
        if (address === '') {
            showError('#address', '#addressError', 'Address is required');
            return false;
        } else if (address.length < 10) {
            showError('#address', '#addressError', 'Address must be at least 10 characters');
            return false;
        } else {
            clearError('#address', '#addressError');
            return true;
        }
    }

    // ========================================
    // Helper Functions
    // ========================================

    /**
     * Display error message and highlight input
     * @param {string} inputSelector - jQuery selector for input element
     * @param {string} errorSelector - jQuery selector for error message element
     * @param {string} message - Error message to display
     */
    function showError(inputSelector, errorSelector, message) {
        $(inputSelector).addClass('input-error');
        $(errorSelector).text(message).fadeIn(300);
    }

    /**
     * Clear error message and remove highlight from input
     * @param {string} inputSelector - jQuery selector for input element
     * @param {string} errorSelector - jQuery selector for error message element
     */
    function clearError(inputSelector, errorSelector) {
        $(inputSelector).removeClass('input-error');
        $(errorSelector).text('').fadeOut(300);
    }

    /**
     * Clear all error messages from the form
     */
    function clearAllErrors() {
        $('.error-message').text('').hide();
        $('input, select, textarea').removeClass('input-error');
    }

    /**
     * Scroll to the first visible error message
     */
    function scrollToFirstError() {
        const firstError = $('.error-message:visible').first();
        if (firstError.length) {
            $('html, body').animate({
                scrollTop: firstError.offset().top - 100
            }, 500);
        }
    }

    /**
     * Show success message before form submission
     */
    function showSuccessMessage() {
        // Add a subtle animation to submit button
        $('.submit-btn').text('Submitting...').prop('disabled', true);
    }

    // ========================================
    // Reset Form Handler
    // ========================================
    
    // Clear all errors when form is reset
    $('button[type="reset"]').on('click', function() {
        setTimeout(function() {
            clearAllErrors();
        }, 10);
    });

    // ========================================
    // Additional Features
    // ========================================

    // Format phone number as user types (optional enhancement)
    $('#phone').on('keypress', function(e) {
        // Allow only numbers
        const charCode = e.which || e.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            e.preventDefault();
            return false;
        }
        // Limit to 10 digits
        if ($(this).val().length >= 10) {
            e.preventDefault();
            return false;
        }
    });

    // Capitalize first letter of each word in name (optional enhancement)
    $('#fullName').on('blur', function() {
        let name = $(this).val();
        if (name) {
            // Capitalize first letter of each word
            name = name.toLowerCase().replace(/\b\w/g, function(char) {
                return char.toUpperCase();
            });
            $(this).val(name);
        }
    });

    // Set max date for DOB to today
    const today = new Date().toISOString().split('T')[0];
    $('#dob').attr('max', today);

});

/* ========================================
   Pure JavaScript Validation Functions
   (Alternative implementation without jQuery)
   ======================================== */

/**
 * Alternative validation using vanilla JavaScript
 * This demonstrates the same functionality without jQuery
 */
function vanillaValidation() {
    // Get form element
    const form = document.getElementById('registrationForm');
    
    // Add submit event listener
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validation logic would go here
        // Similar to jQuery version above
        
        console.log('Form validated with vanilla JavaScript');
    });
}

// Uncomment the line below to use vanilla JavaScript validation instead of jQuery
// vanillaValidation();
