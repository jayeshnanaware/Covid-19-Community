/**
 * Centralized API Helper Module
 * COVID-19 Information Portal - Frontend JS
 * All backend calls go through this module.
 */

// Determine the correct path prefix depending on which folder the page is in
const PATH_PREFIX = window.location.pathname.includes('/pages/') ? '../' : '';
const API_BASE = PATH_PREFIX + 'api';

/** Stored CSRF token (fetched once per session) */
let _csrfToken = null;

/**
 * Fetch a fresh CSRF token from the server
 * @returns {Promise<string>}
 */
async function fetchCsrfToken() {
    if (_csrfToken) return _csrfToken;
    try {
        const res = await fetch(`${API_BASE}/csrf.php`);
        const data = await res.json();
        _csrfToken = data.token || '';
        return _csrfToken;
    } catch {
        return '';
    }
}

/**
 * Get current logged-in user from session API
 * @returns {Promise<object|null>}
 */
async function apiGetSession() {
    try {
        const res = await fetch(`${API_BASE}/session.php`);
        const data = await res.json();
        return data.success ? data.user : null;
    } catch {
        return null;
    }
}

/**
 * Register a new citizen account
 * @param {object} formData
 * @returns {Promise<object>}
 */
async function apiRegister(formData) {
    const token = await fetchCsrfToken();
    const res = await fetch(`${API_BASE}/register.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ...formData, csrf_token: token })
    });
    return res.json();
}

/**
 * Log in with email and password
 * @param {string} email
 * @param {string} password
 * @returns {Promise<object>}
 */
async function apiLogin(email, password) {
    const token = await fetchCsrfToken();
    const res = await fetch(`${API_BASE}/login.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password, csrf_token: token })
    });
    return res.json();
}

/**
 * Log out and destroy session
 * @returns {Promise<object>}
 */
async function apiLogout() {
    const token = await fetchCsrfToken();
    const res = await fetch(`${API_BASE}/logout.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ csrf_token: token })
    });
    _csrfToken = null; // Clear cached token after logout
    return res.json();
}

/**
 * Fetch all community comments
 * @returns {Promise<Array>}
 */
async function apiGetComments() {
    try {
        const res = await fetch(`${API_BASE}/comments.php?_t=${Date.now()}`, {
            cache: 'no-store',
            headers: { 'Cache-Control': 'no-cache, no-store, must-revalidate' }
        });
        const data = await res.json();
        return data.success ? data.data : [];
    } catch {
        return [];
    }
}

/**
 * Post a new community comment
 * @param {string} commentText
 * @returns {Promise<object>}
 */
async function apiPostComment(commentText) {
    const token = await fetchCsrfToken();
    const res = await fetch(`${API_BASE}/comments.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ comment_text: commentText, csrf_token: token, action: 'add' })
    });
    return res.json();
}

/**
 * Delete a comment by ID
 * @param {number|string} commentId
 * @returns {Promise<object>}
 */
async function apiDeleteComment(commentId) {
    const token = await fetchCsrfToken();
    const res = await fetch(`${API_BASE}/comments.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete', comment_id: Number(commentId), csrf_token: token })
    });
    return res.json();
}

/**
 * Get current user's appointments
 * @returns {Promise<Array>}
 */
async function apiGetAppointments() {
    const res = await fetch(`${API_BASE}/appointments.php`);
    const data = await res.json();
    return data.success ? data.data : [];
}

/**
 * Book a new appointment
 * @param {object} formData
 * @returns {Promise<object>}
 */
async function apiBookAppointment(formData) {
    const token = await fetchCsrfToken();
    const res = await fetch(`${API_BASE}/appointments.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ...formData, csrf_token: token })
    });
    return res.json();
}

/**
 * Submit contact inquiry
 * @param {object} formData
 * @returns {Promise<object>}
 */
async function apiPostContact(formData) {
    const token = await fetchCsrfToken();
    const res = await fetch(`${API_BASE}/contact.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ...formData, csrf_token: token })
    });
    return res.json();
}

/**
 * Navigate to a page relative to the project root
 * @param {string} path  e.g. 'pages/login.html'
 */
function goTo(path) {
    window.location.href = PATH_PREFIX + path;
}

/**
 * Show a toast-style alert banner
 * @param {string} message
 * @param {'success'|'danger'|'warning'|'info'} type
 */
function showAlert(message, type = 'info') {
    const container = document.getElementById('alert-container');
    if (!container) return;

    const icons = { success: '✓', danger: '⚠', warning: '!', info: 'ℹ' };
    const div = document.createElement('div');
    div.className = `alert alert-${type}`;
    div.setAttribute('role', 'alert');
    div.innerHTML = `
        <span class="alert-icon">${icons[type] || 'ℹ'}</span>
        <div class="alert-content">${message}</div>
        <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Close">&times;</button>
    `;

    container.innerHTML = '';
    container.appendChild(div);

    // Auto-dismiss after 7 seconds
    setTimeout(() => div.remove(), 7000);
    div.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

/**
 * Display server-side field errors under form inputs
 * @param {object} errors - { fieldName: 'error message' }
 */
function showFieldErrors(errors) {
    // Clear previous errors
    document.querySelectorAll('.validation-feedback.feedback-error').forEach(el => {
        el.textContent = '';
        el.className = 'validation-feedback feedback-hint';
    });
    document.querySelectorAll('.form-control.is-invalid').forEach(el => el.classList.remove('is-invalid'));

    Object.entries(errors).forEach(([field, msg]) => {
        const input = document.querySelector(`[name="${field}"]`);
        const errEl = document.getElementById(`error-${field}`);
        if (input) input.classList.add('is-invalid');
        if (errEl) {
            errEl.textContent = msg;
            errEl.className = 'validation-feedback feedback-error';
        }
    });
}

/**
 * Format timestamp to readable date/time string
 * @param {string} ts - ISO timestamp or MySQL datetime
 * @returns {string}
 */
function formatDate(ts) {
    if (!ts) return 'N/A';
    const d = new Date(ts.replace(' ', 'T'));
    return d.toLocaleString('en-IN', {
        day: 'numeric', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
}

/**
 * Return "time ago" label
 * @param {string} ts
 * @returns {string}
 */
function timeAgo(ts) {
    const diff = Math.floor((Date.now() - new Date(ts.replace(' ', 'T'))) / 1000);
    if (diff < 60) return 'Just now';
    if (diff < 3600) return `${Math.floor(diff / 60)} min${diff >= 120 ? 's' : ''} ago`;
    if (diff < 86400) return `${Math.floor(diff / 3600)} hr${diff >= 7200 ? 's' : ''} ago`;
    if (diff < 604800) return `${Math.floor(diff / 86400)} day${diff >= 172800 ? 's' : ''} ago`;
    return formatDate(ts).split(',')[0];
}

/**
 * Capitalize first letter of a string
 * @param {string} s
 * @returns {string}
 */
function ucfirst(s) {
    return s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
}
