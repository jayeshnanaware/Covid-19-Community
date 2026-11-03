/**
 * Client-Side Regular Expression & Form Validation
 * COVID-19 Information Portal
 *
 * Patterns here match PHP Validator class in includes/validators.php
 */

const RegexPatterns = {
  name: /^[A-Za-z.'][A-Za-z\s.']{2,49}$/,
  email: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
  phone: /^(?:(?:\+91|91|0)[\s\-]?)?[6-9]\d{9}$/,
  password: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=\[\]{}|:;,.]).{8,64}$/,
  aadhaar: /^(\d{4}[\s\-]?\d{4}[\s\-]?\d{4}|\d{12})$/,
  pan: /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/,
  voter: /^[A-Z]{3}[0-9]{7}$/,
  passport: /^[A-Z]{1}[0-9]{7}$/
};

/**
 * Validation rules and descriptive error messages
 */
const ValidationRules = {
  full_name: (val) => {
    val = (val || '').trim();
    if (!val) return 'Full name is required.';
    if (val.length < 3) return 'Name must be at least 3 characters long.';
    if (val.length > 50) return 'Name cannot exceed 50 characters.';
    if (!RegexPatterns.name.test(val)) {
      return 'Name can only contain alphabets, spaces, dots, and apostrophes.';
    }
    return '';
  },

  name: (val) => {
    return ValidationRules.full_name(val);
  },

  email: (val) => {
    val = (val || '').trim();
    if (!val) return 'Email address is required.';
    if (val.length > 150) return 'Email cannot exceed 150 characters.';
    if (!RegexPatterns.email.test(val)) {
      return 'Please enter a valid email address (e.g., name@example.com).';
    }
    return '';
  },

  mobile: (val) => {
    val = (val || '').trim();
    if (!val) return 'Mobile number is required.';
    if (!RegexPatterns.phone.test(val)) {
      return 'Enter a valid 10-digit Indian mobile number (e.g. 9876543210 or +91 9876543210).';
    }
    return '';
  },

  phone: (val) => {
    return ValidationRules.mobile(val);
  },

  password: (val) => {
    if (!val) return 'Password is required.';
    if (val.length < 8) return 'Password must be at least 8 characters long.';
    if (val.length > 64) return 'Password cannot exceed 64 characters.';
    if (!/[a-z]/.test(val)) return 'Password must contain at least one lowercase letter.';
    if (!/[A-Z]/.test(val)) return 'Password must contain at least one uppercase letter.';
    if (!/\d/.test(val)) return 'Password must contain at least one digit (0-9).';
    if (!/[@$!%*?&#^()_\-+=\[\]{}|:;,.]/.test(val)) {
      return 'Password must contain at least one special character (@$!%*?&#^()_-+=[]{}|:;,.).';
    }
    if (!RegexPatterns.password.test(val)) {
      return 'Password contains invalid characters or does not meet complexity requirements.';
    }
    return '';
  },

  confirm_password: (val, form) => {
    const passwordInput = form.querySelector('[name="password"]');
    if (!val) return 'Please confirm your password.';
    if (passwordInput && val !== passwordInput.value) {
      return 'Passwords do not match.';
    }
    return '';
  },

  subject: (val) => {
    val = (val || '').trim();
    if (!val) return 'Subject is required.';
    if (val.length < 3) return 'Subject must be at least 3 characters long.';
    if (val.length > 150) return 'Subject cannot exceed 150 characters.';
    return '';
  },

  message: (val) => {
    val = (val || '').trim();
    if (!val) return 'Message is required.';
    if (val.length < 10) return 'Message must be at least 10 characters long.';
    if (val.length > 3000) return 'Message cannot exceed 3000 characters.';
    return '';
  },

  comment_text: (val) => {
    val = (val || '').trim();
    if (!val) return 'Comment cannot be empty.';
    if (val.length < 5) return 'Comment must be at least 5 characters long.';
    if (val.length > 1000) return 'Comment cannot exceed 1000 characters.';
    return '';
  },

  id_proof_number: (val, form) => {
    val = (val || '').trim().toUpperCase();
    if (!val) return 'ID proof number is required.';
    const typeSelect = form ? form.querySelector('[name="id_proof_type"]') : null;
    const type = typeSelect ? typeSelect.value : 'aadhaar';

    switch (type) {
      case 'aadhaar':
        if (!RegexPatterns.aadhaar.test(val)) {
          return 'Enter valid 12-digit Aadhaar number (e.g. 1234 5678 9012 or 123456789012).';
        }
        break;
      case 'pan':
        if (!RegexPatterns.pan.test(val)) {
          return 'Enter valid PAN (e.g. ABCDE1234F).';
        }
        break;
      case 'voter_id':
        if (!RegexPatterns.voter.test(val)) {
          return 'Enter valid Voter ID (e.g. ABC1234567).';
        }
        break;
      case 'passport':
        if (!RegexPatterns.passport.test(val)) {
          return 'Enter valid Passport number (e.g. A1234567).';
        }
        break;
    }
    return '';
  }
};

/**
 * Validate a specific form input element and display feedback
 */
function validateInput(input) {
  const name = input.name;
  const form = input.form;
  if (!name || !ValidationRules[name]) return true;

  const error = ValidationRules[name](input.value, form);
  const feedbackEl = form.querySelector(`#error-${name}`);

  if (error) {
    input.classList.remove('is-valid');
    input.classList.add('is-invalid');
    if (feedbackEl) {
      feedbackEl.textContent = error;
      feedbackEl.className = 'validation-feedback feedback-error';
    }
    return false;
  } else {
    input.classList.remove('is-invalid');
    input.classList.add('is-valid');
    if (feedbackEl) {
      feedbackEl.textContent = '✓ Looks good';
      feedbackEl.className = 'validation-feedback text-success';
    }
    return true;
  }
}

/**
 * Calculate password strength and update meter
 */
function updatePasswordStrength(val) {
  const meter = document.getElementById('passwordStrengthBar');
  const text = document.getElementById('passwordStrengthText');
  if (!meter) return;

  let score = 0;
  if (val.length >= 8) score++;
  if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
  if (/\d/.test(val)) score++;
  if (/[@$!%*?&#^()_\-+=\[\]{}|:;,.]/.test(val)) score++;
  if (val.length >= 12) score++;

  meter.className = 'password-meter-fill';

  if (val.length === 0) {
    meter.style.width = '0%';
    if (text) text.textContent = '';
  } else if (score <= 2) {
    meter.classList.add('weak');
    if (text) text.textContent = 'Weak Password';
  } else if (score <= 4) {
    meter.classList.add('medium');
    if (text) text.textContent = 'Moderate Password';
  } else {
    meter.classList.add('strong');
    if (text) text.textContent = 'Strong Password';
  }
}

/**
 * Initialize validation on all forms marked with .validate-form
 */
document.addEventListener('DOMContentLoaded', () => {
  const forms = document.querySelectorAll('.validate-form');

  forms.forEach((form) => {
    // Attach real-time input and blur events
    const inputs = form.querySelectorAll('input, textarea, select');
    inputs.forEach((input) => {
      input.addEventListener('input', () => {
        validateInput(input);
        if (input.name === 'password') {
          updatePasswordStrength(input.value);
          // If confirm password exists, re-check match
          const confirmInput = form.querySelector('[name="confirm_password"]');
          if (confirmInput && confirmInput.value) {
            validateInput(confirmInput);
          }
        }
      });

      input.addEventListener('blur', () => {
        validateInput(input);
      });
    });

    // Form submit interception
    form.addEventListener('submit', (e) => {
      let isFormValid = true;
      let firstInvalid = null;

      inputs.forEach((input) => {
        // Skip hidden or non-required inputs without rules
        if (input.type === 'hidden') return;
        const valid = validateInput(input);
        if (!valid) {
          isFormValid = false;
          if (!firstInvalid) firstInvalid = input;
        }
      });

      if (!isFormValid) {
        e.preventDefault();
        if (firstInvalid) {
          firstInvalid.focus();
        }
      }
    });
  });
});

/**
 * FormValidator facade for programmatic and testing use
 */
const FormValidator = {
  validateFullName(val) {
    const err = ValidationRules.full_name(val);
    return [!err, err];
  },
  validateEmail(val) {
    const err = ValidationRules.email(val);
    return [!err, err];
  },
  validatePhone(val) {
    const err = ValidationRules.mobile(val);
    return [!err, err];
  },
  validateMobile(val) {
    const err = ValidationRules.mobile(val);
    return [!err, err];
  },
  validatePassword(val) {
    const err = ValidationRules.password(val);
    return [!err, err];
  },
  validateComment(val) {
    const err = ValidationRules.comment_text(val);
    return [!err, err];
  },
  validateIdProof(type, val) {
    const fakeForm = { querySelector: () => ({ value: type }) };
    const err = ValidationRules.id_proof_number(val, fakeForm);
    return [!err, err];
  }
};
