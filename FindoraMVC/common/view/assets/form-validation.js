// Give quick feedback here. PHP checks the submitted values again.
document.addEventListener('input', function (event) {
    const field = event.target;
    field.setCustomValidity('');
    if (field.name === 'password' && field.form.elements.confirm_password) {
        field.form.elements.confirm_password.setCustomValidity('');
    }
});

document.addEventListener('submit', function (event) {
    const form = event.target;
    if (event.defaultPrevented) return;
    for (const field of form.querySelectorAll('input, select, textarea')) {
        if (field.disabled || field.type === 'hidden' || field.closest('[hidden]')) continue;
        const value = field.value.trim();
        let message = '';
        if (field.required && !value) {
            message = 'Please complete this field.';
        } else if (value && field.minLength > value.length) {
            message = 'Enter at least ' + field.minLength + ' characters.';
        } else if (
            field.name === 'phone' &&
            value &&
            (!/^[0-9+() -]{7,25}$/.test(value) || !/^[0-9]{7,15}$/.test(value.replace(/[^0-9]/g, '')))
        ) {
            message = 'Enter a valid phone number.';
        } else if (
            field.name === 'confirm_password' &&
            field.value !== form.elements.password.value
        ) {
            message = 'Passwords do not match.';
        } else if (
            (form.id === 'signupForm' || (!field.required && value)) &&
            field.name === 'password' &&
            (!/[a-z]/i.test(value) || !/[0-9]/.test(value))
        ) {
            message = 'Use both letters and numbers.';
        } else if (field.type === 'file' && field.files.length) {
            const file = field.files[0];
            const limit = Number(field.dataset.maxBytes || 5242880);
            if (file.size > limit)
                message = 'Maximum size is ' + limit / 1048576 + ' MB.';
            if (
                field.accept.includes('/') &&
                !field.accept.split(',').includes(file.type)
            ) {
                message = 'Choose an allowed file type.';
            }
        }
        field.setCustomValidity(message);
        if (!field.reportValidity()) {
            event.preventDefault();
            return;
        }
    }
});
