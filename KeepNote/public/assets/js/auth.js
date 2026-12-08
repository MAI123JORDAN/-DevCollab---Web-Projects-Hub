
// =============================================================================
// auth.js - behaviour for the login and signup pages
//
// Requires script.js to be loaded first.
// This file handles frontend interactions only.
// =============================================================================


// =============================================================================
// 1. SELECT THE FORMS
// Each authentication page contains only one of these forms.
// =============================================================================

const loginForm = document.getElementById('login-form');
const signupForm = document.getElementById('signup-form');



// =============================================================================
// 2. PASSWORD VISIBILITY
// Allows users to show or hide their passwords.
// Uses the existing aria-controls attribute in the HTML.
// =============================================================================


// Updates the button's appearance and accessibility information.
function updatePasswordToggle(toggleButton, isVisible) {

    // Preserve the description, such as "password" or
    // "confirmation password", while changing Show to Hide.
    const currentLabel =
        toggleButton.getAttribute('aria-label') || 'Show password';

    const description = currentLabel
        .replace(/^(show|hide)\s+/i, '')
        .trim() || 'password';

    const action = isVisible ? 'Hide' : 'Show';

    toggleButton.textContent = action;

    toggleButton.setAttribute(
        'aria-label',
        `${action} ${description}`
    );

    // Indicates whether the password is currently visible.
    toggleButton.setAttribute(
        'aria-pressed',
        String(isVisible)
    );
}


// Reveals or hides the password associated with a toggle button.
function togglePasswordVisibility(toggleButton) {

    // Read the input ID from aria-controls.
    const passwordInputId =
        toggleButton.getAttribute('aria-controls');

    if (!passwordInputId) {
        return;
    }

    const passwordInput =
        document.getElementById(passwordInputId);

    // Make sure the associated input exists.
    if (
        !(passwordInput instanceof HTMLInputElement)
    ) {
        return;
    }

    // Determine the new visibility state.
    const shouldShow = passwordInput.type === 'password';

    passwordInput.type = shouldShow ? 'text' : 'password';

    // Update the toggle button.
    updatePasswordToggle(toggleButton, shouldShow);
}


// Find every password toggle button on the current page.
const passwordToggleButtons =
    document.querySelectorAll('.password-toggle');


// Initialize and attach a click listener to every toggle.
for (const toggleButton of passwordToggleButtons) {

    const passwordInputId =
        toggleButton.getAttribute('aria-controls');

    const passwordInput =
        document.getElementById(passwordInputId);

    if (
        !(passwordInput instanceof HTMLInputElement)
    ) {
        continue;
    }

    // Synchronize the initial button state with its input.
    updatePasswordToggle(
        toggleButton,
        passwordInput.type === 'text'
    );

    // Handle clicks.
    toggleButton.addEventListener('click', function () {
        togglePasswordVisibility(toggleButton);
    });
}



// =============================================================================
// 3. SIGNUP FORM VALIDATION
// Checks the signup fields and returns the FIRST problem found.
//
// Returns:
// { field, message } if a problem exists.
// null if all fields are valid.
// =============================================================================


function validateSignupForm(form) {

    // Get the required form fields.
    const fullNameInput = form.querySelector('#full-name');
    const emailInput = form.querySelector('#email');
    const passwordInput = form.querySelector('#password');
    const confirmPasswordInput =
        form.querySelector('#confirm-password');


    // Make sure the expected fields exist.
    if (
        !fullNameInput ||
        !emailInput ||
        !passwordInput ||
        !confirmPasswordInput
    ) {
        return {
            field: null,
            message: 'The signup form is not configured correctly.'
        };
    }


    // -------------------------------------------------------------------------
    // FULL NAME
    // Must contain something other than whitespace.
    // -------------------------------------------------------------------------

    if (fullNameInput.value.trim() === '') {
        return {
            field: fullNameInput,
            message: 'Please enter your full name.'
        };
    }

    if (!fullNameInput.checkValidity()) {
        return {
            field: fullNameInput,
            message: 'Please check your full name.'
        };
    }


    // -------------------------------------------------------------------------
    // EMAIL ADDRESS
    // Must not be empty and must have a valid email format.
    // -------------------------------------------------------------------------

    if (emailInput.value.trim() === '') {
        return {
            field: emailInput,
            message: 'Please enter your email address.'
        };
    }

    if (!emailInput.checkValidity()) {
        return {
            field: emailInput,
            message: 'Please enter a valid email address.'
        };
    }


    // -------------------------------------------------------------------------
    // PASSWORD
    // Must not be empty and must satisfy the minimum length.
    // -------------------------------------------------------------------------

    if (passwordInput.value === '') {
        return {
            field: passwordInput,
            message: 'Please choose a password.'
        };
    }

    // Read the minimum length from the HTML.
    const minimumLength = passwordInput.minLength;

    if (
        minimumLength > 0 &&
        passwordInput.value.length < minimumLength
    ) {
        return {
            field: passwordInput,
            message:
                `Your password must have at least ${minimumLength} characters.`
        };
    }

    // Check any additional HTML constraints.
    if (!passwordInput.checkValidity()) {
        return {
            field: passwordInput,
            message: 'Please check your password requirements.'
        };
    }


    // -------------------------------------------------------------------------
    // CONFIRM PASSWORD
    // Must not be empty and must match the original password.
    // -------------------------------------------------------------------------

    if (confirmPasswordInput.value === '') {
        return {
            field: confirmPasswordInput,
            message: 'Please confirm your password.'
        };
    }

    if (!confirmPasswordInput.checkValidity()) {
        return {
            field: confirmPasswordInput,
            message: 'Please check your confirmation password.'
        };
    }

    if (confirmPasswordInput.value !== passwordInput.value) {
        return {
            field: confirmPasswordInput,
            message: 'The passwords do not match.'
        };
    }


    // All validation checks passed.
    return null;
}



// =============================================================================
// 4. VALIDATION FEEDBACK
// Marks invalid fields and displays the appropriate message.
// =============================================================================


// Removes previous JavaScript validation indicators.
function clearValidationErrors(form) {

    const invalidFields =
        form.querySelectorAll('[aria-invalid="true"]');

    for (const field of invalidFields) {

        field.removeAttribute('aria-invalid');

        // Remove only the error association created by this script.
        if (
            field.getAttribute('aria-errormessage') ===
            'form-messages'
        ) {
            field.removeAttribute('aria-errormessage');
        }
    }
}


// Displays a validation problem and focuses the relevant field.
function reportValidationProblem(problem) {

    clearMessages();

    showError(problem.message);

    if (
        problem.field instanceof HTMLElement
    ) {
        problem.field.setAttribute('aria-invalid', 'true');

        // Associate the error message with the invalid field.
        problem.field.setAttribute(
            'aria-errormessage',
            'form-messages'
        );

        problem.field.focus();
    }
}



// =============================================================================
// 5. FORM SUBMISSION STATES
// Displays loading feedback without interfering with normal form submission.
// =============================================================================


// Puts the form into its loading state.
function startSubmitting(form, loadingText) {

    const submitButton =
        form.querySelector('button[type="submit"]');

    clearMessages();

    // Indicate that the form is being processed.
    form.setAttribute('aria-busy', 'true');

    // Keep the submit button enabled so that its name/value is
    // not accidentally excluded from the normal POST request.
    // Duplicate submissions are prevented by the form's submit handler.
    setButtonLoading(submitButton, loadingText, {
        disable: false
    });
}



// =============================================================================
// 6. LOGIN FORM
// Uses the browser's built-in required and email validation.
// =============================================================================

if (loginForm !== null) {

    loginForm.addEventListener('submit', function (event) {

        // Prevent accidental repeated submissions.
        if (loginForm.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        // Lock this form for the current submission.
        loginForm.dataset.submitting = 'true';

        startSubmitting(
            loginForm,
            'Logging in...'
        );
    });
}



// =============================================================================
// 7. SIGNUP FORM
// Uses our custom validation to display errors in the message area.
// =============================================================================

if (signupForm !== null) {

    // Disable browser error bubbles for this form.
    // Custom JavaScript validation will handle the current constraints.
    //
    // This is set in JavaScript rather than HTML so that browser
    // validation still works if this script fails to load.
    signupForm.noValidate = true;


    // Clear a field's validation indicator when the user edits that field.
    signupForm.addEventListener('input', function (event) {

        const field = event.target;

        if (
            field instanceof HTMLInputElement &&
            field.hasAttribute('aria-invalid')
        ) {
            field.removeAttribute('aria-invalid');
            field.removeAttribute('aria-errormessage');

            clearMessages();
        }
    });


    // Handle signup form submission.
    signupForm.addEventListener('submit', function (event) {

        // Prevent another submission while one is already processing.
        if (signupForm.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        // Remove previous validation indicators.
        clearValidationErrors(signupForm);

        // Run custom validation.
        const problem = validateSignupForm(signupForm);


        // If validation fails, prevent the POST request.
        if (problem !== null) {

            event.preventDefault();

            reportValidationProblem(problem);

            return;
        }


        // All checks passed.
        signupForm.dataset.submitting = 'true';

        startSubmitting(
            signupForm,
            'Creating account...'
        );

        // No preventDefault() here.
        // The browser continues with the normal POST request to PHP.
    });
}



// =============================================================================
// 8. RESTORE FORM STATES WHEN RETURNING TO A PAGE
// Handles pages restored from the browser's back/forward cache.
// =============================================================================

window.addEventListener('pageshow', function (event) {

    if (!event.persisted) {
        return;
    }

    // Find all authentication forms.
    const forms =
        document.querySelectorAll('form.auth-form');

    for (const form of forms) {

        // Allow the form to be submitted again.
        delete form.dataset.submitting;

        form.removeAttribute('aria-busy');

        // Restore its submit buttons.
        const submitButtons =
            form.querySelectorAll('button[type="submit"]');

        for (const submitButton of submitButtons) {
            resetButtonLoading(submitButton);
        }
    }
});



// =============================================================================
// 9. BACKEND INTEGRATION NOTES
//
// - Forms submit normally using POST.
// - This script does not use fetch() or pretend to process server responses.
// - PHP receives the submitted values using their HTML name attributes.
// - JavaScript validation is for user experience, not security.
// - PHP must perform its own validation and password verification.
// - PHP can display server-side feedback inside #form-messages.
// - The browser loads a new page after a normal form submission.
// =============================================================================
