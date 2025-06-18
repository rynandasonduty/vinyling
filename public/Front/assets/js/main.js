/*=============== UI INTERACTIONS ===============*/
const setupUIInteractions = () => {
    // Search Popup
    const searchButton = document.getElementById('search-button');
    const searchClose = document.getElementById('search-close');
    const searchContent = document.getElementById('search-content');
    if (searchButton) {
        searchButton.addEventListener('click', () => searchContent.classList.add('show-search'));
    }
    if (searchClose) {
        searchClose.addEventListener('click', () => searchContent.classList.remove('show-search'));
    }

    // Login Popup (jika masih digunakan di suatu tempat)
    const loginButton = document.getElementById('login-button');
    const loginClose = document.getElementById('login-close');
    const loginContent = document.getElementById('login-content');
    if (loginButton) {
        loginButton.addEventListener('click', () => loginContent.classList.add('show-login'));
    }
    if (loginClose) {
        loginClose.addEventListener('click', () => loginContent.classList.remove('show-login'));
    }

    // Shadow on Header Scroll
    const shadowHeader = () => {
        const header = document.getElementById('header');
        if (header) {
            window.scrollY >= 50 ? header.classList.add('shadow-header') : header.classList.remove('shadow-header');
        }
    };
    window.addEventListener('scroll', shadowHeader);

    // Show Scroll Up Button
    const scrollUp = () => {
        const scrollUpButton = document.getElementById('scroll-up');
        if (scrollUpButton) {
            window.scrollY >= 350 ? scrollUpButton.classList.add('show-scroll') : scrollUpButton.classList.remove('show-scroll');
        }
    };
    window.addEventListener('scroll', scrollUp);
};

/*=============== LIBRARY INITIALIZATIONS ===============*/
const setupLibraries = () => {
    // Home Swiper
    if (document.querySelector('.home__swiper')) {
        new Swiper('.home__swiper', {
            loop: true,
            spaceBetween: -24,
            grabCursor: true,
            slidesPerView: 'auto',
            centeredSlides: true,
            autoplay: { delay: 3000, disableOnInteraction: false },
            breakpoints: { 1220: { spaceBetween: -32 } },
        });
    }

    // Announcements Swiper
    if (document.querySelector('.announcements__container')) {
        new Swiper('.announcements__container', {
            loop: true,
            grabCursor: true,
            slidesPerView: 'auto',
            centeredSlides: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
        });
    }

    // Testimonial Swiper
    if (document.querySelector('.testimonial__swiper')) {
        new Swiper('.testimonial__swiper', {
            loop: true,
            spaceBetween: 16,
            grabCursor: true,
            slidesPerView: 'auto',
            centeredSlides: true,
            breakpoints: { 1150: { slidesPerView: 3, centeredSlides: false } },
        });
    }

    // ScrollReveal Animation
    if (typeof ScrollReveal !== 'undefined') {
        const sr = ScrollReveal({
            origin: 'top',
            distance: '60px',
            duration: 2500,
            delay: 300,
            reset: false
        });
        sr.reveal('.home__data, .footer__container');
        sr.reveal('.home__images, .testimonial__swiper', { origin: 'bottom' });
        sr.reveal('.featured__image, .announcements__container', { origin: 'left' });
        sr.reveal('.featured__data', { origin: 'right' });
        sr.reveal('.philosophy__card, .product-card', { interval: 100 });
    }
};

/*=============== DYNAMIC PAGE FEATURES ===============*/
const setupPageFeatures = () => {
    // Scroll Sections Active Link
    const sections = document.querySelectorAll('section[id]');
    const scrollActive = () => {
        const scrollY = window.pageYOffset;
        sections.forEach(current => {
            const sectionHeight = current.offsetHeight;
            const sectionTop = current.offsetTop - 58;
            const sectionId = current.getAttribute('id');
            const navLink = document.querySelector('.nav__menu a[href*=' + sectionId + ']');
            if (navLink) {
                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    navLink.classList.add('active-link');
                } else {
                    navLink.classList.remove('active-link');
                }
            }
        });
    };
    window.addEventListener('scroll', scrollActive);

    // Dark/Light Theme
    const themeButton = document.getElementById('theme-button');
    if (themeButton) {
        const darkTheme = 'dark-theme';
        const iconTheme = 'ri-sun-line';
        const selectedTheme = localStorage.getItem('selected-theme');
        const selectedIcon = localStorage.getItem('selected-icon');
        const getCurrentTheme = () => document.body.classList.contains(darkTheme) ? 'dark' : 'light';
        const getCurrentIcon = () => themeButton.classList.contains(iconTheme) ? 'ri-moon-line' : 'ri-sun-line';

        if (selectedTheme) {
            document.body.classList[selectedTheme === 'dark' ? 'add' : 'remove'](darkTheme);
            themeButton.classList[selectedIcon === 'ri-moon-line' ? 'add' : 'remove'](iconTheme);
        }
        themeButton.addEventListener('click', () => {
            document.body.classList.toggle(darkTheme);
            themeButton.classList.toggle(iconTheme);
            localStorage.setItem('selected-theme', getCurrentTheme());
            localStorage.setItem('selected-icon', getCurrentIcon());
        });
    }
};

/*=============== EXECUTION ===============*/
document.addEventListener('DOMContentLoaded', () => {
    setupUIInteractions();
    setupLibraries();
    setupPageFeatures();
});

const setupAjaxCart = () => {
    document.querySelectorAll('form[action*="/cart/add/"]').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault(); // Hentikan submit form biasa

            const action = this.getAttribute('action');
            const button = this.querySelector('button[type="submit"]');
            const icon = button.querySelector('i');
            const originalIconClass = icon.className;

            // Tampilkan loading state
            icon.className = 'ri-loader-4-line ri-spin';
            button.disabled = true;

            fetch(action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: new FormData(this)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Tampilkan notifikasi sukses (akan kita buat stylingnya)
                    showToast(data.message);

                    // Update angka di ikon keranjang (jika ada)
                    // const cartCountElement = document.getElementById('cart-count');
                    // if(cartCountElement) cartCountElement.innerText = data.cart_count;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred.', 'error');
            })
            .finally(() => {
                // Kembalikan tombol ke keadaan semula
                setTimeout(() => {
                    icon.className = 'ri-check-line'; // Tampilkan centang sesaat
                    setTimeout(() => {
                         icon.className = originalIconClass;
                         button.disabled = false;
                    }, 1000);
                }, 500);
            });
        });
    });
}

// Fungsi untuk menampilkan notifikasi toast
const showToast = (message, type = 'success') => {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerText = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.classList.add('show'), 100);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => document.body.removeChild(toast), 500);
    }, 3000);
}

// Panggil fungsi ini saat DOM dimuat
// document.addEventListener('DOMContentLoaded', () => { ... setupAjaxCart(); ... });
