(function() {
    'use strict';

    function validatePhone(input) {
        var val = input.value.replace(/\D/g, '');
        input.value = val.slice(0, 10);
    }

    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showError(input, message) {
        var parent = input.closest('.form-floating, .form-group') || input.parentNode;
        var existing = parent.querySelector('.mmw-field-error');
        if (existing) existing.remove();
        input.classList.add('mmw-field-invalid');
        var err = document.createElement('span');
        err.className = 'mmw-field-error';
        err.textContent = message;
        err.setAttribute('role', 'alert');
        parent.appendChild(err);
    }

    function clearErrors(form) {
        form.querySelectorAll('.mmw-field-error').forEach(function(el) { el.remove(); });
        form.querySelectorAll('.mmw-field-invalid').forEach(function(el) { el.classList.remove('mmw-field-invalid'); });
    }

    function validateForm(form) {
        clearErrors(form);
        var isValid = true;

        var name = form.querySelector('[name="name"]');
        if (name && name.required && !name.value.trim()) {
            showError(name, 'Please enter your name');
            isValid = false;
        }

        var phone = form.querySelector('[name="phone"]');
        if (phone) {
            validatePhone(phone);
            if (phone.required && phone.value.replace(/\D/g, '').length !== 10) {
                showError(phone, 'Please enter valid 10 digit phone number');
                isValid = false;
            }
        }

        var email = form.querySelector('[name="email"]');
        if (email && email.required) {
            if (!email.value.trim()) {
                showError(email, 'Please enter your email');
                isValid = false;
            } else if (!validateEmail(email.value.trim())) {
                showError(email, 'Please enter a valid email address');
                isValid = false;
            }
        }

        var product = form.querySelector('[name="product"]');
        if (product && product.required && (!product.value || product.value === 'Select Product')) {
            showError(product, 'Please select a product');
            isValid = false;
        }

        var message = form.querySelector('[name="message"]');
        if (message && message.required && !message.value.trim()) {
            showError(message, 'Please enter your message');
            isValid = false;
        }

        return isValid;
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('input[name="phone"]').forEach(function(input) {
            input.addEventListener('input', function() { validatePhone(this); });
        });

        document.querySelectorAll('form[action$="sendmail.php"]').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (!validateForm(form)) {
                    e.preventDefault();
                    var firstError = form.querySelector('.mmw-field-invalid');
                    if (firstError) {
                        firstError.focus({ preventScroll: true });
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        });
    });
})();
