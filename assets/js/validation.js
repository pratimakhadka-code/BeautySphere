(function () {
    'use strict';

    const patterns = {
        name: /^[a-zA-Z\s.'-]{2,100}$/,
        fullName: /^[a-zA-Z\s.'-]{3,200}$/,
        email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
        phone: /^[0-9]{10,15}$/,
        password: /^(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{8,}$/,
    };

    function showError(input, message) {
        clearError(input);
        input.classList.add('input-error');
        const el = document.createElement('span');
        el.className = 'field-error';
        el.setAttribute('data-for', input.name || input.id);
        el.textContent = message;
        input.parentNode.appendChild(el);
    }

    function clearError(input) {
        input.classList.remove('input-error');
        const parent = input.parentNode;
        const existing = parent.querySelector('.field-error[data-for="' + (input.name || input.id) + '"]');
        if (existing) {
            existing.remove();
        }
    }

    function validateName(input, label) {
        const v = input.value.trim();
        if (!v) {
            showError(input, label + ' is required.');
            return false;
        }
        if (!patterns.name.test(v)) {
            showError(input, label + ' contains invalid characters.');
            return false;
        }
        clearError(input);
        return true;
    }

    function validateFullName(input) {
        const v = input.value.trim();
        if (!v) {
            showError(input, 'Full name is required.');
            return false;
        }
        if (!patterns.fullName.test(v)) {
            showError(input, 'Enter a valid full name.');
            return false;
        }
        clearError(input);
        return true;
    }

    function validateEmail(input) {
        const v = input.value.trim();
        if (!v) {
            showError(input, 'Email address is required.');
            return false;
        }
        if (!patterns.email.test(v)) {
            showError(input, 'Please enter a valid email address.');
            return false;
        }
        clearError(input);
        return true;
    }

    function validatePassword(input) {
        const v = input.value;
        if (!v) {
            showError(input, 'Password is required.');
            return false;
        }
        if (v.length < 8) {
            showError(input, 'Password must be at least 8 characters.');
            return false;
        }
        if (!/[A-Z]/.test(v)) {
            showError(input, 'Include at least one uppercase letter.');
            return false;
        }
        if (!/[0-9]/.test(v)) {
            showError(input, 'Include at least one number.');
            return false;
        }
        if (!/[^a-zA-Z0-9]/.test(v)) {
            showError(input, 'Include at least one special character.');
            return false;
        }
        clearError(input);
        return true;
    }

    function validatePhone(input, required) {
        const digits = input.value.replace(/\D/g, '');
        if (!digits && required) {
            showError(input, 'Phone number is required.');
            return false;
        }
        if (digits && !patterns.phone.test(digits)) {
            showError(input, 'Phone must be 10–15 digits.');
            return false;
        }
        clearError(input);
        return true;
    }

    function validateAddress(input, required) {
        const v = input.value.trim();
        if (!v && required) {
            showError(input, 'Address is required.');
            return false;
        }
        if (required && v.length < 10) {
            showError(input, 'Address must be at least 10 characters.');
            return false;
        }
        clearError(input);
        return true;
    }

    function validateQuantity(input) {
        const v = parseInt(input.value, 10);
        const max = parseInt(input.getAttribute('max') || '99', 10);
        if (isNaN(v) || v < 1) {
            showError(input, 'Quantity must be at least 1.');
            return false;
        }
        if (v > max) {
            showError(input, 'Quantity exceeds available stock.');
            return false;
        }
        clearError(input);
        return true;
    }

    function bindForm(form, rules) {
        if (!form) return;

        form.addEventListener('submit', function (e) {
            let valid = true;
            rules.forEach(function (rule) {
                const input = form.querySelector(rule.selector);
                if (!input) return;
                if (!rule.fn(input)) {
                    valid = false;
                }
            });
            if (!valid) {
                e.preventDefault();
            }
        });

        rules.forEach(function (rule) {
            const input = form.querySelector(rule.selector);
            if (input) {
                input.addEventListener('blur', function () {
                    rule.fn(input);
                });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        bindForm(document.getElementById('register-form'), [
            { selector: '#first_name', fn: function (i) { return validateName(i, 'First name'); } },
            { selector: '#last_name', fn: function (i) { return validateName(i, 'Last name'); } },
            { selector: '#email', fn: validateEmail },
            { selector: '#phone', fn: function (i) { return validatePhone(i, false); } },
            { selector: '#address', fn: function (i) { return validateAddress(i, false); } },
            { selector: '#password', fn: validatePassword },
            {
                selector: '#confirm_password',
                fn: function (i) {
                    const pass = document.getElementById('password');
                    if (i.value !== pass.value) {
                        showError(i, 'Passwords do not match.');
                        return false;
                    }
                    clearError(i);
                    return true;
                },
            },
        ]);

        bindForm(document.getElementById('login-form'), [
            { selector: '#email', fn: validateEmail },
            {
                selector: '#password',
                fn: function (i) {
                    if (!i.value) {
                        showError(i, 'Password is required.');
                        return false;
                    }
                    clearError(i);
                    return true;
                },
            },
        ]);

        bindForm(document.getElementById('staff-login-form'), [
            { selector: '#email', fn: validateEmail },
            {
                selector: '#password',
                fn: function (i) {
                    if (!i.value) {
                        showError(i, 'Password is required.');
                        return false;
                    }
                    clearError(i);
                    return true;
                },
            },
        ]);

        bindForm(document.getElementById('checkout-form'), [
            { selector: '#shipping_name', fn: validateFullName },
            { selector: '#shipping_phone', fn: function (i) { return validatePhone(i, true); } },
            { selector: '#shipping_address', fn: function (i) { return validateAddress(i, true); } },
        ]);

        bindForm(document.getElementById('add-cart-form'), [
            { selector: '#quantity', fn: validateQuantity },
        ]);

        bindForm(document.getElementById('product-form'), [
            { selector: '#name', fn: function (i) {
                if (!i.value.trim()) { showError(i, 'Product name is required.'); return false; }
                clearError(i); return true;
            }},
            { selector: '#price', fn: function (i) {
                if (isNaN(parseFloat(i.value)) || parseFloat(i.value) < 0) {
                    showError(i, 'Enter a valid price.'); return false;
                }
                clearError(i); return true;
            }},
            { selector: '#stock', fn: function (i) {
                if (isNaN(parseInt(i.value, 10)) || parseInt(i.value, 10) < 0) {
                    showError(i, 'Enter valid stock.'); return false;
                }
                clearError(i); return true;
            }},
        ]);

        bindForm(document.getElementById('staff-add-form'), [
            { selector: '#first_name', fn: function (i) { return validateName(i, 'First name'); } },
            { selector: '#last_name', fn: function (i) { return validateName(i, 'Last name'); } },
            { selector: '#email', fn: validateEmail },
            { selector: '#password', fn: validatePassword },
        ]);
    });
})();
