// main.js
// Функция для инициализации года
function initYear() {
    const yearElement = document.getElementById("year");
    if (yearElement) {
        yearElement.textContent = new Date().getFullYear();
    }
}

// Мобильное меню
document.addEventListener("DOMContentLoaded", () => {
    const navToggle = document.getElementById("navToggle");
    const mainNav = document.getElementById("mainNav");

    if (!navToggle || !mainNav) return;

    navToggle.addEventListener("click", () => {
        mainNav.classList.toggle("open");
        navToggle.classList.toggle("open");
    });

    // Если расширили окно – показать горизонтальное меню
    window.addEventListener("resize", () => {
        if (window.innerWidth >= 992) {
            mainNav.classList.remove("open");
            navToggle.classList.remove("open");
        }
    });
});

class ImageCarousel {
    constructor() {
        this.carousel = document.querySelector('.gallery-carousel');
        if (!this.carousel) return;

        this.slides = document.querySelectorAll('.carousel-slide');
        this.indicators = document.querySelectorAll('.indicator');
        this.prevBtn = this.carousel.querySelector('.prev-btn');
        this.nextBtn = this.carousel.querySelector('.next-btn');
        this.playBtn = document.getElementById('playCarousel');
        this.pauseBtn = document.getElementById('pauseCarousel');

        this.currentSlide = 0;
        this.totalSlides = this.slides.length;
        this.isAutoPlaying = true;
        this.interval = null;

        this.init();
    }

    init() {
        this.updateSlidePosition();

        this.prevBtn.addEventListener('click', () => this.prevSlide());
        this.nextBtn.addEventListener('click', () => this.nextSlide());

        this.indicators.forEach((indicator, i) =>
            indicator.addEventListener('click', () => this.goToSlide(i))
        );

        this.playBtn.addEventListener('click', () => this.startAutoPlay());
        this.pauseBtn.addEventListener('click', () => this.stopAutoPlay());

        this.startAutoPlay();
    }

    updateSlidePosition() {
        this.slides.forEach((slide, i) => {
            slide.style.transform = `translateX(${(i - this.currentSlide) * 100}%)`;
        });

        this.indicators.forEach((ind, i) =>
            ind.classList.toggle('active', i === this.currentSlide)
        );

        this.playBtn.style.display = this.isAutoPlaying ? "none" : "flex";
        this.pauseBtn.style.display = this.isAutoPlaying ? "flex" : "none";
    }

    nextSlide() {
        this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
        this.updateSlidePosition();
    }

    prevSlide() {
        this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
        this.updateSlidePosition();
    }

    goToSlide(i) {
        this.currentSlide = i;
        this.updateSlidePosition();
        this.restartAutoPlay();
    }

    startAutoPlay() {
        this.stopAutoPlay();
        this.isAutoPlaying = true;
        this.interval = setInterval(() => this.nextSlide(), 5000);
        this.updateSlidePosition();
    }

    stopAutoPlay() {
        this.isAutoPlaying = false;
        clearInterval(this.interval);
        this.updateSlidePosition();
    }

    restartAutoPlay() {
        if (this.isAutoPlaying) this.startAutoPlay();
    }
}

document.addEventListener("DOMContentLoaded", () => new ImageCarousel());



// ===== ИНИЦИАЛИЗАЦИЯ ПРИ ЗАГРУЗКЕ СТРАНИЦЫ =====
document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM полностью загружен");
    
    // Инициализация года
    initYear();
    
    // Инициализация мобильного меню
    initMobileMenu();
    
    // Инициализация карусели
    const carousel = new ImageCarousel();
    
    // Инициализация счетчика онлайн пользователей
    initOnlineCounter();
    
    // Добавление динамического описания для ARIA
    const slides = document.querySelectorAll('.carousel-slide');
    slides.forEach((slide, index) => {
        slide.setAttribute('aria-label', `Слайд ${index + 1} из ${slides.length}`);
        slide.setAttribute('role', 'group');
    });
    
    // Клавиатурная навигация для карусели
    document.addEventListener('keydown', (e) => {
        const carouselElement = document.querySelector('.gallery-carousel');
        if (!carouselElement) return;
        
        switch(e.key) {
            case 'ArrowLeft':
                e.preventDefault();
                const prevBtn = carouselElement.querySelector('.prev-btn');
                if (prevBtn) prevBtn.click();
                break;
            case 'ArrowRight':
                e.preventDefault();
                const nextBtn = carouselElement.querySelector('.next-btn');
                if (nextBtn) nextBtn.click();
                break;
            case ' ':
            case 'Spacebar':
                e.preventDefault();
                const playBtn = document.getElementById('playCarousel');
                const pauseBtn = document.getElementById('pauseCarousel');
                if (playBtn && playBtn.style.display !== 'none') {
                    playBtn.click();
                } else if (pauseBtn) {
                    pauseBtn.click();
                }
                break;
        }
    });
    
    // Отладка: выводим в консоль все элементы карусели
    console.log("=== Отладка карусели ===");
    console.log("Элемент .gallery-carousel:", document.querySelector('.gallery-carousel'));
    console.log("Элементы .carousel-slide:", document.querySelectorAll('.carousel-slide').length);
    console.log("Кнопка .prev-btn:", document.querySelector('.prev-btn'));
    console.log("Кнопка .next-btn:", document.querySelector('.next-btn'));
});
// Отключение выделения текста
document.addEventListener('selectstart', function (e) {
    e.preventDefault();
});

// Отключение контекстного меню (ПКМ)
document.addEventListener('contextmenu', function (e) {
    e.preventDefault();
});

// Блокировка горячих клавиш (Ctrl+C, Ctrl+V, Ctrl+X, Ctrl+U, Ctrl+S, PrintScreen, F12)
document.addEventListener('keydown', function (e) {
    // Ctrl + что-то
    if (e.ctrlKey) {
        if (
            e.key === 'c' || // копирование
            e.key === 'v' || // вставка
            e.key === 'x' || // вырезать
            e.key === 'u' || // код страницы
            e.key === 's' || // сохранить
            e.key === 'p'    // печать
        ) {
            e.preventDefault();
        }
    }

    // F12 (инструменты разработчика)
    if (e.key === 'F12') {
        e.preventDefault();
    }
});

// Отключение перетаскивания элементов
document.addEventListener('dragstart', function (e) {
    e.preventDefault();
});

// NAV TOGGLE (универсально — будет работать на всех страницах)
document.addEventListener('DOMContentLoaded', function () {
  const navToggle = document.getElementById('navToggle');
  const mainNav = document.getElementById('mainNav');

  if (navToggle && mainNav) {
    navToggle.addEventListener('click', () => {
      const expanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!expanded));
      mainNav.style.display = expanded ? 'none' : 'flex';
      mainNav.style.flexDirection = 'column';
      mainNav.style.gap = '0.5rem';
      mainNav.style.background = 'linear-gradient(180deg,#16283a,#22344a)';
      mainNav.style.padding = '1rem';
      mainNav.style.position = 'absolute';
      mainNav.style.top = '100%';
      mainNav.style.right = '1rem';
      mainNav.style.borderRadius = '8px';
      mainNav.style.boxShadow = '0 8px 24px rgba(0,0,0,0.25)';
    });
  }

  // По ресайзу убираем inline-стили и показываем/скрываем корректно
  window.addEventListener('resize', () => {
    if (window.innerWidth >= 992) {
      mainNav && (mainNav.style.display = 'flex');
      navToggle && (navToggle.setAttribute('aria-expanded', 'false'));
    } else {
      mainNav && (mainNav.style.display = 'none');
    }
  });

  // Инициализация состояния в момент загрузки
  if (window.innerWidth >= 992) {
    mainNav && (mainNav.style.display = 'flex');
  } else {
    mainNav && (mainNav.style.display = 'none');
  }
});
