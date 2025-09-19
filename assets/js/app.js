// Global variables and utilities
let alertTimeout;

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Set up global event listeners
    setupGlobalEventListeners();
});

// Global event listeners
function setupGlobalEventListeners() {
    // Handle logout
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            logout();
        });
    }
    
    // Handle login form
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    // Handle register form
    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }
}

// Authentication functions
function handleLogin(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    // Conversão totalmente compatível com versões antigas do JavaScript
    const data = {};
    var entries = Array.from ? Array.from(formData.entries()) : [];
    if (entries.length === 0) {
        // Fallback para navegadores muito antigos
        var inputs = e.target.elements;
        for (var i = 0; i < inputs.length; i++) {
            if (inputs[i].name && inputs[i].value !== undefined) {
                data[inputs[i].name] = inputs[i].value;
            }
        }
    } else {
        for (var i = 0; i < entries.length; i++) {
            data[entries[i][0]] = entries[i][1];
        }
    }
    
    // Basic validation
    if (!data.email || !data.password) {
        showAlert('Por favor, preencha todos os campos.', 'danger');
        return;
    }
    
    const submitBtn = document.getElementById('login-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Entrando...';
    submitBtn.disabled = true;
    
    fetch('api/auth.php?action=login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            setTimeout(() => {
                window.location.href = 'index.php?page=dashboard';
            }, 1000);
        } else {
            showAlert(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Login error:', error);
        showAlert('Erro ao fazer login. Tente novamente.', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function handleRegister(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    // Conversão totalmente compatível com versões antigas do JavaScript
    const data = {};
    var entries = Array.from ? Array.from(formData.entries()) : [];
    if (entries.length === 0) {
        // Fallback para navegadores muito antigos
        var inputs = e.target.elements;
        for (var i = 0; i < inputs.length; i++) {
            if (inputs[i].name && inputs[i].value !== undefined) {
                data[inputs[i].name] = inputs[i].value;
            }
        }
    } else {
        for (var i = 0; i < entries.length; i++) {
            data[entries[i][0]] = entries[i][1];
        }
    }
    
    // Validation
    if (!data.name || !data.email || !data.password || !data.password_confirm) {
        showAlert('Por favor, preencha todos os campos.', 'danger');
        return;
    }
    
    if (data.password !== data.password_confirm) {
        showAlert('As senhas não coincidem.', 'danger');
        return;
    }
    
    if (data.password.length < 6) {
        showAlert('A senha deve ter pelo menos 6 caracteres.', 'danger');
        return;
    }
    
    const submitBtn = document.getElementById('register-btn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Criando conta...';
    submitBtn.disabled = true;
    
    fetch('api/auth.php?action=register', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 1000);
        } else {
            showAlert(data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Register error:', error);
        showAlert('Erro ao criar conta. Tente novamente.', 'danger');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function logout() {
    if (confirm('Tem certeza que deseja sair?')) {
        fetch('api/auth.php?action=logout', {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            showAlert(data.message, data.success ? 'success' : 'danger');
            if (data.success) {
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1000);
            }
        })
        .catch(error => {
            console.error('Logout error:', error);
            window.location.href = 'login.php';
        });
    }
}

// Utility functions
function showAlert(message, type = 'info') {
    const alertContainer = document.getElementById('alert-container') || createAlertContainer();
    
    // Clear existing timeout
    if (alertTimeout) {
        clearTimeout(alertTimeout);
    }
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    alertContainer.innerHTML = '';
    alertContainer.appendChild(alertDiv);
    
    // Auto-dismiss after 5 seconds
    alertTimeout = setTimeout(() => {
        const alert = bootstrap.Alert.getOrCreateInstance(alertDiv);
        if (alert) {
            alert.close();
        }
    }, 5000);
}

function createAlertContainer() {
    const container = document.createElement('div');
    container.id = 'alert-container';
    container.style.position = 'fixed';
    container.style.top = '20px';
    container.style.right = '20px';
    container.style.zIndex = '9999';
    container.style.minWidth = '300px';
    document.body.appendChild(container);
    return container;
}

function formatCurrency(value) {
    // Fallback para ambientes que não suportam Intl.NumberFormat
    if (typeof Intl !== 'undefined' && Intl.NumberFormat) {
        try {
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            }).format(value);
        } catch (e) {
            // Se Intl falhar, usa formatação manual
        }
    }
    
    // Formatação manual compatível
    var num = parseFloat(value);
    if (isNaN(num)) num = 0;
    return 'R$ ' + num.toFixed(2).replace('.', ',').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('pt-BR');
}

function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString('pt-BR');
}

function getAccountTypeName(type) {
    const types = {
        'checking': 'Conta Corrente',
        'savings': 'Conta Poupança',
        'credit_card': 'Cartão de Crédito',
        'digital_wallet': 'Carteira Digital',
        'cash': 'Dinheiro em Espécie'
    };
    return types[type] || type;
}

function getAccountTypeIcon(type) {
    const icons = {
        'checking': 'fas fa-university',
        'savings': 'fas fa-piggy-bank',
        'credit_card': 'fas fa-credit-card',
        'digital_wallet': 'fas fa-mobile-alt',
        'cash': 'fas fa-money-bill-wave'
    };
    return icons[type] || 'fas fa-wallet';
}

// Form validation utilities
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validateRequired(value) {
    return value && value.toString().trim().length > 0;
}

function validateNumber(value) {
    return !isNaN(value) && isFinite(value);
}

function validatePositiveNumber(value) {
    return validateNumber(value) && parseFloat(value) > 0;
}

// AJAX utility functions
function makeRequest(url, options = {}) {
    const defaultOptions = {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        },
    };
    
    const finalOptions = { ...defaultOptions, ...options };
    
    return fetch(url, finalOptions)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .catch(error => {
            console.error('Request failed:', error);
            throw error;
        });
}

// Local storage utilities
function saveToLocalStorage(key, data) {
    try {
        localStorage.setItem(key, JSON.stringify(data));
    } catch (error) {
        console.error('Error saving to localStorage:', error);
    }
}

function getFromLocalStorage(key) {
    try {
        const data = localStorage.getItem(key);
        return data ? JSON.parse(data) : null;
    } catch (error) {
        console.error('Error reading from localStorage:', error);
        return null;
    }
}

function removeFromLocalStorage(key) {
    try {
        localStorage.removeItem(key);
    } catch (error) {
        console.error('Error removing from localStorage:', error);
    }
}

// Export functions for global access
window.app = {
    showAlert,
    formatCurrency,
    formatDate,
    formatDateTime,
    getAccountTypeName,
    getAccountTypeIcon,
    validateEmail,
    validateRequired,
    validateNumber,
    validatePositiveNumber,
    makeRequest,
    saveToLocalStorage,
    getFromLocalStorage,
    removeFromLocalStorage
};
