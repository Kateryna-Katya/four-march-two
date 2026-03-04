document.addEventListener('DOMContentLoaded', () => {
    // --- 1. ИНИЦИАЛИЗАЦИЯ БИБЛИОТЕК ---
    if (typeof lucide !== 'undefined') lucide.createIcons();
    
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic'
        });
    }

    // --- 2. ЭФФЕКТЫ ШАПКИ ---
    const header = document.querySelector('.header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.padding = '12px 0';
            header.style.boxShadow = '0 10px 30px rgba(0,0,0,0.05)';
        } else {
            header.style.padding = '20px 0';
            header.style.boxShadow = 'none';
        }
    });

    // --- 3. HERO АНИМАЦИЯ (ФИГУРЫ) ---
    const initHeroAnimation = () => {
        const bg = document.getElementById('hero-canvas');
        if (!bg) return;
        const shapeCount = 15;
        for (let i = 0; i < shapeCount; i++) {
            const shape = document.createElement('div');
            shape.classList.add('hero-shape');
            const size = Math.random() * 100 + 50;
            shape.style.width = `${size}px`;
            shape.style.height = `${size}px`;
            shape.style.left = `${Math.random() * 100}%`;
            shape.style.top = `${Math.random() * 100}%`;
            bg.appendChild(shape);

            anime({
                targets: shape,
                translateX: () => anime.random(-100, 100),
                translateY: () => anime.random(-100, 100),
                scale: () => [Math.random(), Math.random() + 0.5],
                opacity: [0.05, 0.15],
                duration: () => anime.random(3000, 6000),
                direction: 'alternate',
                loop: true,
                easing: 'easeInOutQuad'
            });
        }
    };
    initHeroAnimation();

    // --- 4. МОБИЛЬНОЕ МЕНЮ (ИСПРАВЛЕНО) ---
    const burgerOpen = document.getElementById('burger-menu');
    const burgerClose = document.getElementById('close-menu');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-nav__link');

    const toggleMenu = (isOpen) => {
        if (isOpen) {
            mobileMenu.style.display = 'flex';
            anime({
                targets: mobileMenu,
                opacity: [0, 1],
                translateY: [-20, 0],
                duration: 400,
                easing: 'easeOutQuad'
            });
            document.body.style.overflow = 'hidden';
        } else {
            anime({
                targets: mobileMenu,
                opacity: 0,
                translateY: -20,
                duration: 300,
                easing: 'easeInQuad',
                complete: () => {
                    mobileMenu.style.display = 'none';
                    document.body.style.overflow = '';
                }
            });
        }
    };

    if (burgerOpen) burgerOpen.addEventListener('click', () => toggleMenu(true));
    if (burgerClose) burgerClose.addEventListener('click', () => toggleMenu(false));
    mobileLinks.forEach(link => link.addEventListener('click', () => toggleMenu(false)));

    // --- 5. ЛОГИКА ФОРМЫ (ИСПРАВЛЕНО) ---
    const form = document.getElementById('ajax-form');
    if (form) {
        const captchaText = document.getElementById('captcha-question');
        const submitBtn = document.getElementById('submit-btn');
        let captchaResult;

        const generateCaptcha = () => {
            const a = Math.floor(Math.random() * 10) + 1;
            const b = Math.floor(Math.random() * 10) + 1;
            captchaResult = a + b;
            if (captchaText) captchaText.innerText = `${a} + ${b} = ?`;
        };
        generateCaptcha();

        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^\d]/g, '');
            });
        }

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const userCaptcha = document.getElementById('captcha').value;
            const successMsg = document.getElementById('form-success');
            const errorMsg = document.getElementById('form-error');

            successMsg.style.display = 'none';
            errorMsg.style.display = 'none';

            if (parseInt(userCaptcha) !== captchaResult) {
                errorMsg.style.display = 'flex';
                generateCaptcha();
                return;
            }

            submitBtn.disabled = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span>Отправка...</span>';

            setTimeout(() => {
                submitBtn.style.display = 'none';
                successMsg.style.display = 'flex';
                anime({
                    targets: successMsg,
                    scale: [0.9, 1],
                    opacity: [0, 1],
                    duration: 500,
                    easing: 'easeOutBack'
                });
                form.reset();
            }, 1500);
        }); // <-- Скобка была пропущена здесь
    }

    // --- 6. COOKIE POPUP ---
    const cookiePopup = document.getElementById('cookie-popup');
    const acceptBtn = document.getElementById('accept-cookies');

    if (cookiePopup && !localStorage.getItem('cookies-accepted')) {
        setTimeout(() => {
            cookiePopup.classList.add('cookie-popup--active');
        }, 2000);
    }

    if (acceptBtn) {
        acceptBtn.addEventListener('click', () => {
            localStorage.setItem('cookies-accepted', 'true');
            cookiePopup.classList.remove('cookie-popup--active');
        });
    }

    // --- 7. ПРОЧИЕ АНИМАЦИИ (About, Tech, Reviews) ---
    anime({
        targets: '.floating-node',
        translateY: [-10, 10],
        duration: 3000,
        direction: 'alternate',
        loop: true,
        easing: 'easeInOutSine'
    });

    anime({
        targets: '.tech-box',
        translateY: [0, -10],
        delay: anime.stagger(200),
        duration: 2000,
        direction: 'alternate',
        loop: true,
        easing: 'easeInOutQuad'
    });

    // Плавный скролл
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});