/**
 * Memento Mori - Scenarios (What-If Analysis)
 * AJAX functionality for "what if" scenarios
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeScenarios();
});

/**
 * Initialize scenario buttons and handlers
 */
function initializeScenarios() {
    const scenarioButtons = document.querySelectorAll('[data-scenario]');
    
    scenarioButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const scenario = this.dataset.scenario;
            calculateScenario(scenario);
        });
    });
}

/**
 * Calculate scenario via AJAX
 */
async function calculateScenario(scenario) {
    const button = document.querySelector(`[data-scenario="${scenario}"]`);
    const originalText = button.textContent;
    
    try {
        // Show loading state
        button.disabled = true;
        button.textContent = 'Расчет...';
        
        const response = await fetch('/calculator/scenario', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ scenario })
        });
        
        if (!response.ok) {
            throw new Error('Failed to calculate scenario');
        }
        
        const data = await response.json();
        displayScenarioResult(data, scenario);
        
    } catch (error) {
        console.error('Scenario calculation error:', error);
        showNotification('Ошибка при расчете сценария', 'error');
    } finally {
        button.disabled = false;
        button.textContent = originalText;
    }
}

/**
 * Display scenario result
 */
function displayScenarioResult(data, scenario) {
    let message = '';
    const gain = data.gain;
    const originalRemaining = data.original_remaining;
    const newRemaining = data.new_remaining;
    
    // Generate human-readable message
    switch(scenario) {
        case 'quit_smoking':
            message = `Если бросить курить: <strong>+${gain.toFixed(1)} года</strong> (${originalRemaining.toFixed(1)} → ${newRemaining.toFixed(1)} лет)`;
            break;
        case 'reduce_alcohol':
            message = `Если уменьшить алкоголь: <strong>+${gain.toFixed(1)} года</strong>`;
            break;
        case 'start_exercise':
            message = `Если начать спорт: <strong>+${gain.toFixed(1)} года</strong>`;
            break;
        case 'improve_diet':
            message = `Если улучшить питание: <strong>+${gain.toFixed(1)} года</strong>`;
            break;
        case 'normalize_sleep':
            message = `Если нормализовать сон: <strong>+${gain.toFixed(1)} года</strong>`;
            break;
        case 'lose_weight':
            message = `Если нормализовать вес: <strong>+${gain.toFixed(1)} года</strong>`;
            break;
        case 'reduce_stress':
            message = `Если снизить стресс: <strong>+${gain.toFixed(1)} года</strong>`;
            break;
    }
    
    showNotification(message, 'success');
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    let notification = document.querySelector('.notification');
    
    if (!notification) {
        notification = document.createElement('div');
        notification.classList.add('notification');
        document.body.insertBefore(notification, document.body.firstChild);
    }
    
    notification.className = `notification notification-${type}`;
    notification.innerHTML = message;
    notification.style.display = 'block';
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        notification.style.display = 'none';
    }, 5000);
}

/**
 * Calculate all scenarios at once
 */
async function calculateAllScenarios() {
    const scenarios = [
        'quit_smoking',
        'reduce_alcohol',
        'start_exercise',
        'improve_diet',
        'normalize_sleep',
        'lose_weight',
        'reduce_stress'
    ];
    
    const results = {};
    
    for (const scenario of scenarios) {
        try {
            const response = await fetch('/calculator/scenario', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ scenario })
            });
            
            if (response.ok) {
                results[scenario] = await response.json();
            }
        } catch (error) {
            console.error(`Error calculating scenario ${scenario}:`, error);
        }
    }
    
    return results;
}

// Export for testing
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        calculateScenario,
        displayScenarioResult,
        calculateAllScenarios
    };
}
