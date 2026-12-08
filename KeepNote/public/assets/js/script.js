
// =============================================================================
// script.js - shared helpers for all KeepNote pages
// Load this file before page-specific JavaScript files.
// =============================================================================


// =============================================================================
// 1. MESSAGE HELPERS
// Show and clear error/success messages.
// HTML container: <div id="form-messages"></div>
// =============================================================================

const MESSAGE_AREA_ID = 'form-messages';


// Removes all messages from the message area.
function clearMessages() {
    const messageArea = document.getElementById(MESSAGE_AREA_ID);

    if (messageArea === null) {
        return;
    }

    messageArea.textContent = '';
}


// Displays an error or success message.
function showMessage(type, text) {
    const messageArea = document.getElementById(MESSAGE_AREA_ID);

    // Stop if this page has no message container.
    if (messageArea === null) {
        return;
    }

    // Only allow the two supported message types.
    if (type !== 'error' && type !== 'success') {
        return;
    }

    // Convert the message to text and remove unnecessary whitespace.
    const messageText = String(text ?? '').trim();

    if (messageText === '') {
        return;
    }

    // Remove the previous message.
    clearMessages();

    // Create the message element safely.
    const messageElement = document.createElement('p');

    messageElement.className = `message message--${type}`;
    messageElement.textContent = messageText;

    // Display the message.
    messageArea.appendChild(messageElement);
}


// Shortcut for error messages.
function showError(text) {
    showMessage('error', text);
}


// Shortcut for success messages.
function showSuccess(text) {
    showMessage('success', text);
}



// =============================================================================
// 2. BUTTON LOADING STATE
// Changes the button text while an operation is taking place.
// =============================================================================


// Activates a button's loading state.
function setButtonLoading(
    button,
    loadingText = 'Please wait...',
    options = {}
) {
    // Make sure the supplied element is a button.
    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    // Do not overwrite the original state if already loading.
    if (button.dataset.loading === 'true') {
        return;
    }

    // By default, this helper can disable the button.
    // A form submission can pass { disable: false } to preserve
    // the submit button in the form's POST data.
    const shouldDisable = options?.disable !== false;

    // Remember the button's original state.
    button.dataset.originalText = button.textContent;
    button.dataset.originalDisabled = String(button.disabled);

    button.dataset.hadAriaBusy = String(
        button.hasAttribute('aria-busy')
    );

    button.dataset.originalAriaBusy =
        button.getAttribute('aria-busy') ?? '';

    button.dataset.hadAriaDisabled = String(
        button.hasAttribute('aria-disabled')
    );

    button.dataset.originalAriaDisabled =
        button.getAttribute('aria-disabled') ?? '';

    // Change the button's appearance.
    button.textContent = loadingText;

    // Disable it when requested.
    if (shouldDisable) {
        button.disabled = true;
    } else {
        button.setAttribute('aria-disabled', 'true');
    }

    button.setAttribute('aria-busy', 'true');

    // Mark the button as loading.
    button.dataset.loading = 'true';
}


// Restores the button to its original state.
function resetButtonLoading(button) {

    if (
        !(button instanceof HTMLButtonElement) ||
        button.dataset.loading !== 'true'
    ) {
        return;
    }

    // Restore the original text and disabled state.
    button.textContent = button.dataset.originalText ?? '';

    button.disabled = button.dataset.originalDisabled === 'true';

    // Restore the original aria-busy attribute.
    if (button.dataset.hadAriaBusy === 'true') {
        button.setAttribute(
            'aria-busy',
            button.dataset.originalAriaBusy
        );
    } else {
        button.removeAttribute('aria-busy');
    }

    // Restore the original aria-disabled attribute.
    if (button.dataset.hadAriaDisabled === 'true') {
        button.setAttribute(
            'aria-disabled',
            button.dataset.originalAriaDisabled
        );
    } else {
        button.removeAttribute('aria-disabled');
    }

    // Remove the temporary saved state.
    delete button.dataset.originalText;
    delete button.dataset.originalDisabled;
    delete button.dataset.hadAriaBusy;
    delete button.dataset.originalAriaBusy;
    delete button.dataset.hadAriaDisabled;
    delete button.dataset.originalAriaDisabled;
    delete button.dataset.loading;
}
