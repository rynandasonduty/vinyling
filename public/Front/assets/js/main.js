/*=============== SEARCH ===============*/
const searchButton = document.getElementById('search-button'),
      searchClose = document.getElementById('search-close'),
      searchContent = document.getElementById('search-content')

/*===== SEARCH SHOW =====*/
if(searchButton){
  searchButton.addEventListener('click', () =>{
    searchContent.classList.add('show-search')
  })
}
  
/*===== SEARCH HIDDEN =====*/
if(searchClose){
  searchClose.addEventListener('click', () =>{
    searchContent.classList.remove('show-search')
  })
}

/*=============== LOGIN ===============*/
const loginButton = document.getElementById('login-button'),
      loginClose = document.getElementById('login-close'),
      loginContent = document.getElementById('login-content')

/*===== LOGIN SHOW =====*/
if(loginButton){
  loginButton.addEventListener('click', () =>{
    loginContent.classList.add('show-login')
  })
}
  
/*===== LOGIN HIDDEN =====*/
if(loginClose){
  loginClose.addEventListener('click', () =>{
    loginContent.classList.remove('show-login')
  })
}

/*=============== ADD SHADOW HEADER ===============*/
const shadowHeader = () =>{
  const header = document.getElementById('header')
  this.scrollY >= 50 ? header.classList.add('shadow-header') 
                      : header.classList.remove('shadow-header')
}
window.addEventListener('scroll', shadowHeader)

/*=============== HOME SWIPER ===============*/
let swiperHome = new Swiper('.home__swiper', {
  loop: true,
  spaceBetween: -24,
  grabCursor: true,
  slidesPerView: 'auto',
  centeredSlides: 'auto',

  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },

  breakpoints:{
    1220: {
      spaceBetween: -32,
    },
  },
})

/*=============== FEATURED SWIPER ===============*/
// Note: This is from your original file. We are not using a swiper for the new "Featured" section.
// If you create a new featured swiper, you can uncomment this.
/*
let swiperFeatured = new Swiper('.featured__swiper', {
  loop: true,
  spaceBetween: 16,
  grabCursor: true,
  slidesPerView: 'auto',
  centeredSlides: 'auto',

  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
  
  breakpoints:{
    1150: {
      slidesPerView: 4,
      centeredSlides: false,
    },
  },
})
*/

/*=============== NEW SWIPER (KATALOG VINYL) ===============*/
// This swiper handles your product catalog.
let swiperNew = new Swiper('.new__swiper', {
  loop: false, // Disarankan false agar tidak aneh saat animasi interval
  spaceBetween: 16,
  slidesPerView: 'auto',
  grabCursor: true,

  breakpoints:{
    1150: {
      slidesPerView: 3,
    },
  },
})

/*=============== TESTIMONIAL SWIPER ===============*/
let swiperTestimonial = new Swiper('.testimonial__swiper', {
  loop: true,
  spaceBetween: 16,
  grabCursor: true,
  slidesPerView: 'auto',
  centeredSlides: 'auto',

  breakpoints:{
    1150: {
      slidesPerView: 3,
      centeredSlides: false,
    },
  },
})

/*=============== SHOW SCROLL UP ===============*/ 
const scrollUp = () =>{
  const scrollUp = document.getElementById('scroll-up')
    // When the scroll is higher than 350 viewport height, add the show-scroll class
  this.scrollY >= 350 ? scrollUp.classList.add('show-scroll')
                      : scrollUp.classList.remove('show-scroll')
}
window.addEventListener('scroll', scrollUp)


/* =====================================================================
  MODIFIKASI DIMULAI DARI SINI
=====================================================================
*/

/*=============== SCROLL SECTIONS ACTIVE LINK (VERSI LEBIH UPDATE) ===============*/
// Kode ini menggantikan versi lama Anda untuk memastikan highlighting navigasi berjalan mulus.
const sections = document.querySelectorAll('section[id]')
    
const scrollActive = () =>{
  const scrollY = window.pageYOffset;

  sections.forEach(current =>{
    const sectionHeight = current.offsetHeight,
          sectionTop = current.offsetTop - 58, // 58px adalah tinggi header
          sectionId = current.getAttribute('id'),
          sectionsClass = document.querySelector('.nav__menu a[href*=' + sectionId + ']')

    if(scrollY > sectionTop && scrollY <= sectionTop + sectionHeight){
      sectionsClass.classList.add('active-link')
    }else{
      sectionsClass.classList.remove('active-link')
    }                                                    
  })
}
window.addEventListener('scroll', scrollActive)


/*=============== DARK LIGHT THEME (TETAP SAMA) ===============*/ 
const themeButton = document.getElementById('theme-button')
const darkTheme = 'dark-theme'
const iconTheme = 'ri-sun-line'

const selectedTheme = localStorage.getItem('selected-theme')
const selectedIcon = localStorage.getItem('selected-icon')

const getCurrentTheme = () => document.body.classList.contains(darkTheme) ? 'dark' : 'light'
const getCurrentIcon = () => themeButton.classList.contains(iconTheme) ? 'ri-moon-line' : 'ri-sun-line'

if (selectedTheme) {
  document.body.classList[selectedTheme === 'dark' ? 'add' : 'remove'](darkTheme)
  themeButton.classList[selectedIcon === 'ri-moon-line' ? 'add' : 'remove'](iconTheme)
}

themeButton.addEventListener('click', () => {
    document.body.classList.toggle(darkTheme)
    themeButton.classList.toggle(iconTheme)
    localStorage.setItem('selected-theme', getCurrentTheme())
    localStorage.setItem('selected-icon', getCurrentIcon())
})


/*=============== MODIFIKASI TOTAL: SCROLL REVEAL ANIMATION (Untuk efek lebih profesional) ===============*/
// Blok ini menggantikan seluruh konfigurasi sr lama Anda dengan yang lebih terperinci dan elegan.
if (typeof ScrollReveal !== 'undefined') {
    const sr = ScrollReveal({
        origin: 'top',      // Animasi default datang dari atas
        distance: '60px',   // Jarak pergerakan animasi
        duration: 2500,     // Durasi animasi dalam milidetik
        delay: 300,         // Delay global sebelum animasi
        reset: false        // Penting: false agar animasi tidak berulang setiap kali scroll
    });

    // Animasikan Hero Section dan Footer
    sr.reveal(`.home__data, .footer__container`);
    sr.reveal(`.home__images`, { origin: 'bottom' });

    // Animasikan seksi "Featured Album"
    sr.reveal(`.featured__image`, { origin: 'left', distance: '80px' });
    sr.reveal(`.featured__data`, { origin: 'right', distance: '80px', delay: 400 });

    // Animasikan kartu Services dan Katalog Produk (vinyl) dengan efek berurutan
    // `interval` akan membuat kartu muncul satu per satu, sangat elegan!
    sr.reveal(`.services__card`, { interval: 100 });
    sr.reveal(`.product-card`, { interval: 100 });

    // Animasikan seksi Testimonial
    sr.reveal(`.testimonial__swiper`, { origin: 'bottom' });
}

/*=============== ANNOUNCEMENTS SWIPER ===============*/
let swiperAnnouncements = new Swiper('.announcements__container', {
  loop: true,
  grabCursor: true,
  slidesPerView: 'auto',
  centeredSlides: 'auto',

  autoplay: {
    delay: 4000, // Ganti slide setiap 5 detik
    disableOnInteraction: false,
  },

  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },
});