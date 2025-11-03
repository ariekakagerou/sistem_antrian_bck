// ===== Animated Counter for Stats =====
function animateCounter() {
    const counters = document.querySelectorAll('.stat-item');
    const speed = 200;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = +counter.getAttribute('data-count');
                const countElement = counter.querySelector('.stat-number');

                const updateCount = () => {
                    const current = +countElement.innerText.replace(/[^0-9]/g, '');
                    const increment = target / speed;

                    if (current < target) {
                        countElement.innerText = Math.ceil(current + increment).toLocaleString();
                        setTimeout(updateCount, 10);
                    } else {
                        countElement.innerText = target.toLocaleString() + (target === 24 ? '' : '+');
                    }
                };

                updateCount();
                observer.unobserve(counter);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
}

// ===== Accordion Functionality =====
function initAccordion() {
    const accordionHeaders = document.querySelectorAll('.accordion-header');

    accordionHeaders.forEach(button => {
        button.addEventListener('click', () => {
            const accordionItem = button.parentElement;
            const isActive = accordionItem.classList.contains('active');

            // Close all accordion items
            document.querySelectorAll('.accordion-item').forEach(item => {
                item.classList.remove('active');
            });

            // Open clicked item if it wasn't active
            if (!isActive) {
                accordionItem.classList.add('active');
            }
        });
    });
}

// ===== Filter Functionality for Klinik Spesialis =====
function initFilter() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const accordionItems = document.querySelectorAll('.accordion-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            button.classList.add('active');

            const filter = button.getAttribute('data-filter');

            accordionItems.forEach(item => {
                // Close all accordions
                item.classList.remove('active');

                if (filter === 'all') {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    const category = item.getAttribute('data-category');
                    if (category === filter) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 10);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                }
            });
        });
    });
}

// ===== Table Search Functionality =====
function initTableSearch() {
    const searchInput = document.getElementById('searchTable');
    const tableBody = document.getElementById('tableBody');

    if (searchInput && tableBody) {
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const rows = tableBody.querySelectorAll('tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                    setTimeout(() => {
                        row.style.opacity = '1';
                        row.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    row.style.opacity = '0';
                    row.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        row.style.display = 'none';
                    }, 300);
                }
            });
        });
    }
}

// ===== Multi-Step Form =====
function initMultiStepForm() {
    const form = document.getElementById('bookingForm');
    if (!form) return;

    const formSteps = document.querySelectorAll('.form-step');
    const progressSteps = document.querySelectorAll('.progress-step');
    const progressLines = document.querySelectorAll('.progress-line');
    let currentStep = 0;

    // Next button functionality
    const nextButtons = document.querySelectorAll('.btn-next');
    nextButtons.forEach(button => {
        button.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                if (currentStep === formSteps.length - 2) {
                    updateConfirmation();
                }
                moveToStep(currentStep + 1);
            }
        });
    });

    // Previous button functionality
    const prevButtons = document.querySelectorAll('.btn-prev');
    prevButtons.forEach(button => {
        button.addEventListener('click', () => {
            moveToStep(currentStep - 1);
        });
    });

    function moveToStep(step) {
        if (step < 0 || step >= formSteps.length) return;

        // Update form steps
        formSteps[currentStep].classList.remove('active');
        formSteps[step].classList.add('active');

        // Update progress steps
        progressSteps[currentStep].classList.remove('active');
        progressSteps[step].classList.add('active');

        // Mark completed steps
        for (let i = 0; i < step; i++) {
            progressSteps[i].classList.add('completed');
        }
        for (let i = step; i < progressSteps.length; i++) {
            progressSteps[i].classList.remove('completed');
        }

        // Update progress lines
        progressLines.forEach((line, index) => {
            if (index < step) {
                line.querySelector('::before') || (line.style.background = 'var(--primary-color)');
            }
        });

        currentStep = step;

        // Scroll to top of form
        document.querySelector('.pendaftaran-box').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function validateStep(step) {
        const currentFormStep = formSteps[step];
        const inputs = currentFormStep.querySelectorAll('input[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.style.borderColor = '#dc3545';
                setTimeout(() => {
                    input.style.borderColor = '';
                }, 2000);
            }
        });

        if (!isValid) {
            alert('Mohon lengkapi semua field yang wajib diisi');
        }

        return isValid;
    }

    function updateConfirmation() {
        const nama = document.getElementById('nama').value;
        const layanan = document.getElementById('layanan');
        const layananText = layanan.options[layanan.selectedIndex].text;
        const dokter = document.getElementById('dokter');
        const dokterText = dokter.options[dokter.selectedIndex].text;
        const tanggal = document.getElementById('tanggal').value;
        const waktu = document.getElementById('waktu');
        const waktuText = waktu.options[waktu.selectedIndex].text;

        document.getElementById('confirm-nama').textContent = nama;
        document.getElementById('confirm-layanan').textContent = layananText;
        document.getElementById('confirm-dokter').textContent = dokterText;
        document.getElementById('confirm-tanggal').textContent = formatDate(tanggal);
        document.getElementById('confirm-waktu').textContent = waktuText;
    }

    function formatDate(dateString) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', options);
    }

    // Form submission
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        // Show success message
        const successMessage = document.createElement('div');
        successMessage.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            text-align: center;
            z-index: 10000;
            max-width: 500px;
            animation: slideIn 0.5s ease;
        `;

        successMessage.innerHTML = `
            <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #28A745, #20c997); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-check" style="font-size: 3rem; color: white;"></i>
            </div>
            <h3 style="color: #004080; margin-bottom: 15px; font-size: 1.8rem;">Pendaftaran Berhasil!</h3>
            <p style="color: #666; margin-bottom: 25px; line-height: 1.6;">Terima kasih telah mendaftar. Kami akan mengirimkan konfirmasi ke email Anda segera.</p>
            <button onclick="this.parentElement.remove(); location.reload();" style="background: #1E90FF; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 1rem;">
                OK, Mengerti
            </button>
        `;

        document.body.appendChild(successMessage);

        // Create overlay
        const overlay = document.createElement('div');
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
        `;
        overlay.onclick = () => {
            overlay.remove();
            successMessage.remove();
            location.reload();
        };
        document.body.appendChild(overlay);
    });
}

// ===== Smooth Scrolling for Anchor Links =====
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
}

// ===== AOS (Animate On Scroll) Initialization =====
function initAOS() {
    const animateElements = document.querySelectorAll('[data-aos]');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('aos-animate');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    animateElements.forEach(el => {
        observer.observe(el);
    });
}

// ===== Parallax Effect for Hero =====
function initParallax() {
    const hero = document.querySelector('.hero-section');
    if (!hero) return;

    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = scrolled * 0.5;
        hero.style.transform = `translateY(${parallax}px)`;
    });
}

// ===== Sticky Header Animation =====
function initStickyHeader() {
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;

        // Add shadow to header when scrolling
        const header = document.querySelector('header');
        if (header) {
            if (currentScroll > 100) {
                header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            } else {
                header.style.boxShadow = 'none';
            }
        }

        lastScroll = currentScroll;
    });
}

// ===== Lazy Loading Images =====
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');

    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
}

// ===== Set Minimum Date for Date Input =====
function setMinDate() {
    const dateInput = document.getElementById('tanggal');
    if (dateInput) {
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        dateInput.setAttribute('min', minDate);
    }
}

// ===== Initialize All Functions =====
document.addEventListener('DOMContentLoaded', () => {
    animateCounter();
    initAccordion();
    initFilter();
    initTableSearch();
    initMultiStepForm();
    initSmoothScroll();
    initAOS();
    initParallax();
    initStickyHeader();
    initLazyLoading();
    setMinDate();

    // Add fade-in animation to page load
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
});

// ===== Preloader (Optional) =====
window.addEventListener('load', () => {
    const preloader = document.querySelector('.preloader');
    if (preloader) {
        preloader.style.opacity = '0';
        setTimeout(() => {
            preloader.style.display = 'none';
        }, 300);
    }
});