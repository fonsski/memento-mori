/**
 * Memento Mori - Calculator Form Validation
 * Progressive enhancement for form validation
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeFormValidation();
    initializeConditionalFields();
    initializeRealTimeCalculations();
});

/**
 * Initialize form validation
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
                showErrors(form);
            }
        });

        // Real-time validation on blur
        const inputs = form.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
    });
}

/**
 * Validate entire form
 */
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('[required]');
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Validate single field
 */
function validateField(field) {
    const value = field.value.trim();
    const name = field.name;
    const type = field.type;
    
    // Remove previous error
    removeError(field);
    
    // Required check
    if (field.required && !value) {
        showFieldError(field, 'Это поле обязательно');
        return false;
    }
    
    // Field-specific validation
    switch(name) {
        case 'age':
            if (value && (isNaN(value) || value < 18 || value > 120)) {
                showFieldError(field, 'Возраст должен быть от 18 до 120');
                return false;
            }
            break;
            
        case 'height':
            if (value && (isNaN(value) || value < 130 || value > 230)) {
                showFieldError(field, 'Рост должен быть от 130 до 230 см');
                return false;
            }
            break;
            
        case 'weight':
            if (value && (isNaN(value) || value < 30 || value > 300)) {
                showFieldError(field, 'Вес должен быть от 30 до 300 кг');
                return false;
            }
            break;
            
        case 'sleep':
            if (value && (isNaN(value) || value < 3 || value > 12)) {
                showFieldError(field, 'Количество часов должно быть от 3 до 12');
                return false;
            }
            break;
    }
    
    return true;
}

/**
 * Show field error
 */
function showFieldError(field, message) {
    field.classList.add('error');
    
    let errorDiv = field.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('error-message')) {
        errorDiv = document.createElement('div');
        errorDiv.classList.add('error-message');
        field.parentNode.insertBefore(errorDiv, field.nextSibling);
    }
    
    errorDiv.textContent = message;
}

/**
 * Remove error
 */
function removeError(field) {
    field.classList.remove('error');
    const errorDiv = field.nextElementSibling;
    if (errorDiv && errorDiv.classList.contains('error-message')) {
        errorDiv.remove();
    }
}

/**
 * Show all errors
 */
function showErrors(form) {
    const inputs = form.querySelectorAll('[required]');
    inputs.forEach(input => {
        if (!input.value.trim()) {
            showFieldError(input, 'Это поле обязательно');
        }
    });
}

/**
 * Initialize conditional field visibility
 */
function initializeConditionalFields() {
    const smokingSelect = document.querySelector('select[name="smoking"]');
    
    if (smokingSelect) {
        smokingSelect.addEventListener('change', function() {
            updateSmokingFields();
        });
        updateSmokingFields();
    }
}

/**
 * Update smoking-related fields
 */
function updateSmokingFields() {
    const smokingSelect = document.querySelector('select[name="smoking"]');
    const smokingDetails = document.querySelector('.smoking-details');
    
    if (!smokingSelect) return;
    
    const isSmoker = !['non_smoker', 'former_smoker'].includes(smokingSelect.value);
    
    if (smokingDetails) {
        smokingDetails.style.display = isSmoker ? 'block' : 'none';
    }
}

/**
 * Real-time calculations (BMI, etc)
 */
function initializeRealTimeCalculations() {
    const heightInput = document.querySelector('input[name="height"]');
    const weightInput = document.querySelector('input[name="weight"]');
    
    if (heightInput && weightInput) {
        heightInput.addEventListener('input', calculateBMI);
        weightInput.addEventListener('input', calculateBMI);
    }
}

/**
 * Calculate and display BMI
 */
function calculateBMI() {
    const heightInput = document.querySelector('input[name="height"]');
    const weightInput = document.querySelector('input[name="weight"]');
    
    if (!heightInput || !weightInput) return;
    
    const height = parseFloat(heightInput.value);
    const weight = parseFloat(weightInput.value);
    
    if (!height || !weight) return;
    
    const heightInMeters = height / 100;
    const bmi = weight / (heightInMeters * heightInMeters);
    
    let bmiDisplay = document.querySelector('.bmi-display');
    if (!bmiDisplay) {
        bmiDisplay = document.createElement('div');
        bmiDisplay.classList.add('bmi-display');
        weightInput.parentNode.appendChild(bmiDisplay);
    }
    
    let category = '';
    let color = '';
    
    if (bmi < 18.5) {
        category = 'Недостаточный вес';
        color = '#f57c00';
    } else if (bmi < 25) {
        category = 'Нормальный вес';
        color = '#4caf50';
    } else if (bmi < 30) {
        category = 'Избыточный вес';
        color = '#f57c00';
    } else {
        category = 'Ожирение';
        color = '#ef5350';
    }
    
    bmiDisplay.innerHTML = `<div style="color: ${color}; margin-top: 8px; font-size: 12px;">BMI: ${bmi.toFixed(1)} (${category})</div>`;
}

/**
 * Format number input
 */
function formatNumberInput(value) {
    return parseFloat(value).toFixed(1);
}

// Export for testing
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        validateForm,
        validateField,
        calculateBMI
    };
}
