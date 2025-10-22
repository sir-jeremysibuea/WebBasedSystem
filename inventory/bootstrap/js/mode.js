// Background Carousel
document.addEventListener('DOMContentLoaded', function() {
    // Carousel background
    const slides = document.querySelectorAll('.carousel-slide');
    let currentSlide = 0;
    
    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    
    // Change slide every 5 seconds
    setInterval(nextSlide, 5000);
    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    
    // Observe all animated elements
    document.querySelectorAll('.fade-in, .fade-in-out, .section-title, .model-card, .feature-item, .about-text, .about-image, .contact-info, .contact-form').forEach(el => {
        observer.observe(el);
    });
    
    // Model detail functionality
    const modelCards = document.querySelectorAll('.model-card');
    const modelDetail = document.getElementById('modelDetail');
    const detailContent = document.getElementById('detailContent');
    const closeBtn = document.querySelector('.close-btn');
    
    modelCards.forEach(card => {
        card.addEventListener('click', function() {
            const modelId = this.getAttribute('data-model');
            loadModelDetail(modelId);
        });
    });
    
    if (closeBtn) {
        closeBtn.addEventListener('click', closeModelDetail);
    }
    
    function loadModelDetail(modelId) {
        // Sample model data
        const modelData = {
            '1': {
                name: 'Valkyrie',
                image: 'inventory/img/hero1.jpg',
                description: 'The Aston Martin Valkyrie is a limited-production hypercar developed in collaboration with Red Bull Racing. Featuring extreme aerodynamics and F1-inspired technology.',
                specs: {
                    'Top Speed': '250+ mph',
                    '0-60 mph': '2.5 sec',
                    'Power': '1,160 hp',
                    'Engine': '6.5L V12 + Hybrid',
                    'Price': '$3,000,000'
                }
            },
            '2': {
                name: 'Vantage',
                image: 'inventory/img/hero2.jpg',
                description: 'The Vantage is Aston Martin\'s definitive sports car, offering breathtaking performance and aggressive styling in a perfectly proportioned package.',
                specs: {
                    'Top Speed': '195 mph',
                    '0-60 mph': '3.5 sec',
                    'Power': '503 hp',
                    'Engine': '4.0L V8 Twin-Turbo',
                    'Price': '$150,000'
                }
            },
            '3': {
                name: 'DBS',
                image: 'inventory/img/hero3.jpg',
                description: 'The DBS Superleggera combines sublime beauty with devastating power. A true grand tourer with supercar performance.',
                specs: {
                    'Top Speed': '211 mph',
                    '0-60 mph': '3.2 sec',
                    'Power': '715 hp',
                    'Engine': '5.2L V12 Twin-Turbo',
                    'Price': '$330,000'
                }
            },
            '4': {
                name: 'DBX',
                image: 'inventory/img/hero4.jpg',
                description: 'The DBX is Aston Martin\'s first SUV, combining sports car performance with SUV practicality and luxury.',
                specs: {
                    'Top Speed': '181 mph',
                    '0-60 mph': '4.3 sec',
                    'Power': '542 hp',
                    'Engine': '4.0L V8 Twin-Turbo',
                    'Price': '$189,000'
                }
            },
            '5': {
                name: 'Valhalla',
                image: 'inventory/img/hero5.jpg',
                description: 'The Valhalla is a mid-engined hybrid supercar that represents the ultimate fusion of road car and race car technology.',
                specs: {
                    'Top Speed': '217 mph',
                    '0-60 mph': '2.5 sec',
                    'Power': '937 hp',
                    'Engine': '3.0L V6 + Hybrid',
                    'Price': '$800,000'
                }
            }
        };
        
        const model = modelData[modelId];
        if (model) {
            detailContent.innerHTML = `
                <img src="${model.image}" alt="${model.name}" class="detail-image">
                <h2 class="detail-title">${model.name}</h2>
                <p class="detail-description">${model.description}</p>
                <div class="specs-grid">
                    ${Object.entries(model.specs).map(([key, value]) => `
                        <div class="spec-item">
                            <div class="spec-value">${value}</div>
                            <div class="spec-label">${key}</div>
                        </div>
                    `).join('')}
                </div>
                <button class="btn btn-dark btn-lg w-100">Schedule Test Drive</button>
            `;
            
            document.body.classList.add('detail-open');
            modelDetail.classList.add('active');
        }
    }
    
    function closeModelDetail() {
        document.body.classList.remove('detail-open');
        if (modelDetail) {
            modelDetail.classList.remove('active');
        }
    }
    
    // Close model detail when clicking outside
    if (modelDetail) {
        modelDetail.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModelDetail();
            }
        });
    }
    
    // Contact Form Handling with JSON
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Send AJAX request
            fetch('contact_process.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Show success message
                    showNotification(data.message, 'success');
                    // Reset form
                    contactForm.reset();
                } else {
                    // Show error message
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Sorry, there was an error sending your message. Please try again.', 'error');
            })
            .finally(() => {
                // Reset button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    }
    
    // Notification function
    function showNotification(message, type) {
        // Remove existing notifications
        const existingNotification = document.querySelector('.form-notification');
        if (existingNotification) {
            existingNotification.remove();
        }
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `form-notification alert alert-${type === 'success' ? 'success' : 'danger'} fade-in`;
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                <span>${message}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Add styles for notification
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border: none;
            border-radius: 10px;
        `;
        
        // Add to page
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
        
        // Close button functionality
        const closeBtn = notification.querySelector('.btn-close');
        closeBtn.addEventListener('click', function() {
            notification.remove();
        });
    }

    const realtimeObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
});

// Observe realtime elements
document.querySelectorAll('.realtime-fade-in, .stat-card').forEach(el => {
    realtimeObserver.observe(el);
});

});

// Background Carousel
document.addEventListener('DOMContentLoaded', function() {
    // Carousel background
    const slides = document.querySelectorAll('.carousel-slide');
    let currentSlide = 0;
    
    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }
    
    // Change slide every 5 seconds
    setInterval(nextSlide, 5000);
    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    
    // Observe all animated elements (DITAMBAH SALES SECTION)
    document.querySelectorAll('.fade-in, .fade-in-out, .section-title, .model-card, .feature-item, .about-text, .about-image, .contact-info, .contact-form, .chart-container, .sales-stats-card, .section-subtitle').forEach(el => {
        observer.observe(el);
    });
    
    // Model detail functionality
    const modelCards = document.querySelectorAll('.model-card');
    const modelDetail = document.getElementById('modelDetail');
    const detailContent = document.getElementById('detailContent');
    const closeBtn = document.querySelector('.close-btn');
    
    modelCards.forEach(card => {
        card.addEventListener('click', function() {
            const modelId = this.getAttribute('data-model');
            loadModelDetail(modelId);
        });
    });
    
    if (closeBtn) {
        closeBtn.addEventListener('click', closeModelDetail);
    }
    
    function loadModelDetail(modelId) {
        // Sample model data
        const modelData = {
            '1': {
                name: 'Valkyrie',
                image: 'inventory/img/hero1.jpg',
                description: 'The Aston Martin Valkyrie is a limited-production hypercar developed in collaboration with Red Bull Racing. Featuring extreme aerodynamics and F1-inspired technology.',
                specs: {
                    'Top Speed': '250+ mph',
                    '0-60 mph': '2.5 sec',
                    'Power': '1,160 hp',
                    'Engine': '6.5L V12 + Hybrid',
                    'Price': '$3,000,000'
                }
            },
            '2': {
                name: 'Vantage',
                image: 'inventory/img/hero2.jpg',
                description: 'The Vantage is Aston Martin\'s definitive sports car, offering breathtaking performance and aggressive styling in a perfectly proportioned package.',
                specs: {
                    'Top Speed': '195 mph',
                    '0-60 mph': '3.5 sec',
                    'Power': '503 hp',
                    'Engine': '4.0L V8 Twin-Turbo',
                    'Price': '$150,000'
                }
            },
            '3': {
                name: 'DBS',
                image: 'inventory/img/hero3.jpg',
                description: 'The DBS Superleggera combines sublime beauty with devastating power. A true grand tourer with supercar performance.',
                specs: {
                    'Top Speed': '211 mph',
                    '0-60 mph': '3.2 sec',
                    'Power': '715 hp',
                    'Engine': '5.2L V12 Twin-Turbo',
                    'Price': '$330,000'
                }
            },
            '4': {
                name: 'DBX',
                image: 'inventory/img/hero4.jpg',
                description: 'The DBX is Aston Martin\'s first SUV, combining sports car performance with SUV practicality and luxury.',
                specs: {
                    'Top Speed': '181 mph',
                    '0-60 mph': '4.3 sec',
                    'Power': '542 hp',
                    'Engine': '4.0L V8 Twin-Turbo',
                    'Price': '$189,000'
                }
            },
            '5': {
                name: 'Valhalla',
                image: 'inventory/img/hero5.jpg',
                description: 'The Valhalla is a mid-engined hybrid supercar that represents the ultimate fusion of road car and race car technology.',
                specs: {
                    'Top Speed': '217 mph',
                    '0-60 mph': '2.5 sec',
                    'Power': '937 hp',
                    'Engine': '3.0L V6 + Hybrid',
                    'Price': '$800,000'
                }
            }
        };
        
        const model = modelData[modelId];
        if (model) {
            detailContent.innerHTML = `
                <img src="${model.image}" alt="${model.name}" class="detail-image">
                <h2 class="detail-title">${model.name}</h2>
                <p class="detail-description">${model.description}</p>
                <div class="specs-grid">
                    ${Object.entries(model.specs).map(([key, value]) => `
                        <div class="spec-item">
                            <div class="spec-value">${value}</div>
                            <div class="spec-label">${key}</div>
                        </div>
                    `).join('')}
                </div>
                <button class="btn btn-dark btn-lg w-100">Schedule Test Drive</button>
            `;
            
            document.body.classList.add('detail-open');
            modelDetail.classList.add('active');
        }
    }
    
    function closeModelDetail() {
        document.body.classList.remove('detail-open');
        if (modelDetail) {
            modelDetail.classList.remove('active');
        }
    }
    
    // Close model detail when clicking outside
    if (modelDetail) {
        modelDetail.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModelDetail();
            }
        });
    }
    
    // Contact Form Handling with JSON
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Send AJAX request
            fetch('contact_process.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Show success message
                    showNotification(data.message, 'success');
                    // Reset form
                    contactForm.reset();
                } else {
                    // Show error message
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Sorry, there was an error sending your message. Please try again.', 'error');
            })
            .finally(() => {
                // Reset button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    }
    
    // Notification function
    function showNotification(message, type) {
        // Remove existing notifications
        const existingNotification = document.querySelector('.form-notification');
        if (existingNotification) {
            existingNotification.remove();
        }
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `form-notification alert alert-${type === 'success' ? 'success' : 'danger'} fade-in`;
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                <span>${message}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        // Add styles for notification
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border: none;
            border-radius: 10px;
        `;
        
        // Add to page
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
        
        // Close button functionality
        const closeBtn = notification.querySelector('.btn-close');
        closeBtn.addEventListener('click', function() {
            notification.remove();
        });
    }
});

