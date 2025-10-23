// Main JavaScript file for SACCO system

// Form validation functions
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input, select');
    let isValid = true;

    inputs.forEach(input => {
        if (input.hasAttribute('required') && !input.value) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    return isValid;
}

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// Format date
function formatDate(date) {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

// Handle AJAX requests
async function makeRequest(url, method = 'GET', data = null) {
    try {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            }
        };

        if (data && (method === 'POST' || method === 'PUT')) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Request failed');
        }

        return result;
    } catch (error) {
        showAlert(error.message, 'danger');
        throw error;
    }
}

// Show alert message
function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;

    const container = document.querySelector('.container');
    container.insertBefore(alertDiv, container.firstChild);

    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Calculate loan details
function calculateLoan() {
    const amount = parseFloat(document.getElementById('loan_amount').value);
    const period = parseInt(document.getElementById('repayment_period').value);
    const interestRate = parseFloat(document.getElementById('interest_rate').value);

    if (isNaN(amount) || isNaN(period) || isNaN(interestRate)) {
        showAlert('Please enter valid numbers', 'danger');
        return;
    }

    const monthlyInterest = interestRate / 100 / 12;
    const monthlyPayment = (amount * monthlyInterest * Math.pow(1 + monthlyInterest, period)) / 
                          (Math.pow(1 + monthlyInterest, period) - 1);

    document.getElementById('monthly_payment').textContent = formatCurrency(monthlyPayment);
    document.getElementById('total_payment').textContent = formatCurrency(monthlyPayment * period);
    document.getElementById('total_interest').textContent = formatCurrency((monthlyPayment * period) - amount);
}

// Handle member registration
async function registerMember(event) {
    event.preventDefault();

    if (!validateForm('registration_form')) {
        showAlert('Please fill in all required fields', 'danger');
        return;
    }

    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData.entries());

    try {
        const result = await makeRequest('api/members/register.php', 'POST', data);
        showAlert('Registration successful!');
        window.location.href = 'login.php';
    } catch (error) {
        console.error('Registration failed:', error);
    }
}

// Handle login
async function login(event) {
    event.preventDefault();

    if (!validateForm('login_form')) {
        showAlert('Please enter your email and password', 'danger');
        return;
    }

    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData.entries());

    try {
        const result = await makeRequest('api/auth/login.php', 'POST', data);
        showAlert('Login successful!');
        window.location.href = 'dashboard.php';
    } catch (error) {
        console.error('Login failed:', error);
    }
}

// Update dashboard statistics
async function updateDashboardStats() {
    try {
        const stats = await makeRequest('api/dashboard/stats.php');
        
        document.getElementById('total_savings').textContent = formatCurrency(stats.totalSavings);
        document.getElementById('total_loans').textContent = formatCurrency(stats.totalLoans);
        document.getElementById('active_loans').textContent = stats.activeLoans;
        document.getElementById('subscription_status').textContent = stats.subscriptionStatus;
    } catch (error) {
        console.error('Failed to update dashboard:', error);
    }
}

// Initialize datatables
function initializeTables() {
    const tables = document.querySelectorAll('.data-table');
    tables.forEach(table => {
        $(table).DataTable({
            responsive: true,
            pageLength: 10,
            order: [[0, 'desc']]
        });
    });
}

// Event listeners
document.addEventListener('DOMContentLoaded', () => {
    // Initialize datatables if they exist
    if (document.querySelector('.data-table')) {
        initializeTables();
    }

    // Update dashboard stats if on dashboard page
    if (document.getElementById('dashboard-stats')) {
        updateDashboardStats();
    }

    // Add event listeners to forms
    const registrationForm = document.getElementById('registration_form');
    if (registrationForm) {
        registrationForm.addEventListener('submit', registerMember);
    }

    const loginForm = document.getElementById('login_form');
    if (loginForm) {
        loginForm.addEventListener('submit', login);
    }

    // Add loan calculator event listeners
    const loanInputs = document.querySelectorAll('.loan-input');
    if (loanInputs.length) {
        loanInputs.forEach(input => {
            input.addEventListener('input', calculateLoan);
        });
    }
});