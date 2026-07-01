/**
 * Aura Premium Salon & Spa - Main Javascript
 * Handles Scroll Animations, Custom Lightbox, Gallery Filters, and Booking Wizard.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Transparent Navbar on Scroll
    const navbar = document.querySelector('.navbar-glass');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // 2. Scroll Reveal Animations
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    const revealOnScroll = () => {
        revealElements.forEach(el => {
            const rect = el.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            if (rect.top < windowHeight * 0.85) {
                el.classList.add('revealed');
            }
        });
    };
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Trigger once on load

    // 3. Gallery Filtering
    const filterButtons = document.querySelectorAll('.gallery-filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    if (filterButtons.length > 0 && galleryItems.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Toggle active class on buttons
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filterValue = btn.getAttribute('data-filter');
                galleryItems.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'block';
                        setTimeout(() => { item.style.opacity = '1'; item.style.transform = 'scale(1)'; }, 50);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        setTimeout(() => { item.style.display = 'none'; }, 300);
                    }
                });
            });
        });
    }

    // 4. Custom Lightbox Modal
    const lightboxModal = document.getElementById('lightbox-modal');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxClose = document.getElementById('lightbox-close');

    if (lightboxModal && lightboxImg) {
        // Attach click handlers to gallery items
        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                const title = item.querySelector('.gallery-item-hover p')?.textContent || '';
                
                lightboxImg.src = img.src;
                lightboxCaption.textContent = title;
                lightboxModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        // Close lightbox
        const closeLightbox = () => {
            lightboxModal.classList.remove('active');
            document.body.style.overflow = 'auto';
            lightboxImg.src = '';
        };

        lightboxClose?.addEventListener('click', closeLightbox);
        lightboxModal.addEventListener('click', (e) => {
            if (e.target === lightboxModal) {
                closeLightbox();
            }
        });

        // Close on Esc key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightboxModal.classList.contains('active')) {
                closeLightbox();
            }
        });
    }

    // 5. Booking Form Wizard
    const bookingForm = document.getElementById('booking-form');
    if (bookingForm) {
        const steps = document.querySelectorAll('.booking-step');
        const stepContents = document.querySelectorAll('.booking-step-content');
        const btnNext = document.querySelectorAll('.btn-next');
        const btnPrev = document.querySelectorAll('.btn-prev');
        let currentStep = 1;

        const updateWizard = () => {
            steps.forEach((step, idx) => {
                const stepNum = idx + 1;
                step.classList.remove('active', 'completed');
                if (stepNum === currentStep) {
                    step.classList.add('active');
                } else if (stepNum < currentStep) {
                    step.classList.add('completed');
                }
            });

            stepContents.forEach((content) => {
                content.style.display = 'none';
                if (parseInt(content.getAttribute('data-step')) === currentStep) {
                    content.style.display = 'block';
                }
            });
        };

        const validateStep = (stepNum) => {
            let isValid = true;
            const content = document.querySelector(`.booking-step-content[data-step="${stepNum}"]`);
            if (!content) return true;

            const inputs = content.querySelectorAll('input[required], select[required], textarea[required]');
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            // Specific validations
            if (stepNum === 1) {
                const service = document.getElementById('service_id');
                if (service && !service.value) isValid = false;
            }
            if (stepNum === 2) {
                const date = document.getElementById('appointment_date');
                const time = document.getElementById('appointment_time');
                if (date && !date.value) isValid = false;
                if (time && !time.value) isValid = false;
            }

            return isValid;
        };

        btnNext.forEach(btn => {
            btn.addEventListener('click', () => {
                if (validateStep(currentStep)) {
                    currentStep++;
                    updateWizard();
                    if (currentStep === 3) {
                        // Populate preview summaries if elements exist
                        const serviceSelect = document.getElementById('service_id');
                        const stylistSelect = document.getElementById('stylist_id');
                        const dateInput = document.getElementById('appointment_date');
                        const timeSelect = document.getElementById('appointment_time');

                        const summaryService = document.getElementById('summary-service');
                        const summaryStylist = document.getElementById('summary-stylist');
                        const summaryDatetime = document.getElementById('summary-datetime');

                        if (summaryService && serviceSelect) {
                            summaryService.textContent = serviceSelect.options[serviceSelect.selectedIndex].text;
                        }
                        if (summaryStylist && stylistSelect) {
                            summaryStylist.textContent = stylistSelect.options[stylistSelect.selectedIndex].text;
                        }
                        if (summaryDatetime && dateInput && timeSelect) {
                            summaryDatetime.textContent = `${dateInput.value} at ${timeSelect.value}`;
                        }
                    }
                } else {
                    showToast('Error', 'Please fill all required fields before proceeding.', 'danger');
                }
            });
        });

        btnPrev.forEach(btn => {
            btn.addEventListener('click', () => {
                currentStep--;
                updateWizard();
            });
        });

        // Initialize view
        updateWizard();
    }
});

// Toast notification helper
function showToast(title, message, type = 'success') {
    const toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '1100';
        document.body.appendChild(container);
    }

    const toastId = 'toast-' + Date.now();
    const bgClass = type === 'danger' ? 'bg-danger text-white' : type === 'warning' ? 'bg-warning text-dark' : 'bg-dark text-white';

    const toastHtml = `
      <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header ${bgClass}">
          <strong class="me-auto">${title}</strong>
          <small>Just now</small>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body bg-white text-dark">
          ${message}
        </div>
      </div>
    `;

    document.getElementById('toast-container').insertAdjacentHTML('beforeend', toastHtml);
    const toastElement = document.getElementById(toastId);
    if (window.bootstrap && window.bootstrap.Toast) {
        const bsToast = new bootstrap.Toast(toastElement, { delay: 4000 });
        bsToast.show();
        toastElement.addEventListener('hidden.bs.toast', () => {
            toastElement.remove();
        });
    }
}
