// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if(hamburger) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
    }
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if(!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#ff4757';
                    showError(input, 'This field is required');
                } else {
                    input.style.borderColor = '#e0e0e0';
                    hideError(input);
                }
                
                // Email validation
                if(input.type === 'email' && input.value) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if(!emailRegex.test(input.value)) {
                        isValid = false;
                        input.style.borderColor = '#ff4757';
                        showError(input, 'Please enter a valid email address');
                    }
                }
            });
            
            if(!isValid) {
                e.preventDefault();
            }
        });
    });
    
    function showError(input, message) {
        let error = input.parentElement.querySelector('.error-message');
        if(!error) {
            error = document.createElement('div');
            error.className = 'error-message';
            error.style.color = '#ff4757';
            error.style.fontSize = '0.875rem';
            error.style.marginTop = '0.25rem';
            input.parentElement.appendChild(error);
        }
        error.textContent = message;
    }
    
    function hideError(input) {
        const error = input.parentElement.querySelector('.error-message');
        if(error) {
            error.remove();
        }
    }
    
    // Contact form AJAX (optional)
    const contactForm = document.getElementById('contactForm');
    if(contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(contactForm);
            
            try {
                const response = await fetch('contact.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                const messageDiv = document.getElementById('formMessage');
                if(result.success) {
                    messageDiv.innerHTML = '<div class="alert alert-success">Message sent successfully!</div>';
                    contactForm.reset();
                } else {
                    messageDiv.innerHTML = '<div class="alert alert-error">' + result.message + '</div>';
                }
            } catch(error) {
                console.error('Error:', error);
            }
        });
    }
});

// Countdown timer for collaboration deadlines (example)
function updateCountdown() {
    const deadline = new Date('December 31, 2025 23:59:59').getTime();
    const now = new Date().getTime();
    const distance = deadline - now;
    
    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
    const countdownElement = document.getElementById('countdown');
    if(countdownElement) {
        countdownElement.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    }
}

setInterval(updateCountdown, 1000);
