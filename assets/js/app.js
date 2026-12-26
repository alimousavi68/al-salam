document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    // ==========================================
    // Header Logic
    // ==========================================
    (function () {
        const toggleBtn = document.getElementById('mobile-menu-toggle');
        const closeBtn = document.getElementById('mobile-menu-close');
        const menu = document.getElementById('mobile-menu');

        function openMenu() {
            menu.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                menu.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                menu.classList.add('opacity-100', 'scale-100');
            }, 20);
            toggleBtn.setAttribute('aria-expanded', 'true');
        }

        function closeMenu() {
            menu.classList.remove('opacity-100', 'scale-100');
            menu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            document.body.style.overflow = '';
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 300);
            toggleBtn.setAttribute('aria-expanded', 'false');
        }

        if (toggleBtn && menu) {
            toggleBtn.addEventListener('click', openMenu);
        }
        if (closeBtn) {
            closeBtn.addEventListener('click', closeMenu);
        }
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1280 && menu && !menu.classList.contains('hidden')) {
                closeMenu();
            }
        });

        // ==========================================
        // Mobile Language Panel Logic
        // ==========================================
        const langPanelToggle = document.getElementById('mobile-lang-toggle');
        const langPanelClose = document.getElementById('mobile-lang-panel-close');
        const langPanel = document.getElementById('mobile-lang-panel');

        function openLangPanel() {
            if (!langPanel) return;
            langPanel.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                langPanel.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                langPanel.classList.add('opacity-100', 'scale-100');
            }, 20);
            if (langPanelToggle) langPanelToggle.setAttribute('aria-expanded', 'true');
        }

        function closeLangPanel() {
            if (!langPanel) return;
            langPanel.classList.remove('opacity-100', 'scale-100');
            langPanel.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            document.body.style.overflow = '';
            setTimeout(() => {
                langPanel.classList.add('hidden');
            }, 300);
            if (langPanelToggle) langPanelToggle.setAttribute('aria-expanded', 'false');
        }

        if (langPanelToggle && langPanel) {
            langPanelToggle.addEventListener('click', openLangPanel);
        }
        if (langPanelClose) {
            langPanelClose.addEventListener('click', closeLangPanel);
        }

        // Close lang panel on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeLangPanel();
            }
        });

        // Active State Management for Navigation
        const navLinks = document.querySelectorAll('[data-nav-link]');
        const mobileLinks = document.querySelectorAll('[data-nav-link-mobile]');

        function updateActiveState(targetUrl) {
            // Desktop
            navLinks.forEach(function (link) {
                const url = link.getAttribute('href');
                const dot = link.querySelector('.nav-dot');
                const label = link.querySelector('.nav-label');
                if (url === targetUrl) {
                    if (dot) { dot.classList.remove('opacity-0', 'scale-0'); dot.classList.add('opacity-100', 'scale-100'); }
                    if (label) { label.classList.add('text-primary-light', 'font-semibold'); }
                } else {
                    if (dot) { dot.classList.add('opacity-0', 'scale-0'); dot.classList.remove('opacity-100', 'scale-100'); }
                    if (label) { label.classList.remove('text-primary-light', 'font-semibold'); }
                }
            });

            // Mobile
            mobileLinks.forEach(function (link) {
                const url = link.getAttribute('href');
                const label = link.querySelector('span');
                if (url === targetUrl) {
                    if (label) { label.classList.add('text-primary-light'); }
                } else {
                    if (label) { label.classList.remove('text-primary-light'); }
                }
            });
        }

        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                updateActiveState(this.getAttribute('href'));
            });
        });

        mobileLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                updateActiveState(this.getAttribute('href'));
                closeMenu();
            });
        });

        // Desktop Nav Dropdown Toggle (click / keyboard / outside click)
        const dropdownItems = document.querySelectorAll('.nav-dropdown-item');
        function closeAllNavDropdowns() {
            dropdownItems.forEach(function (item) {
                item.classList.remove('is-open');
                const btn = item.querySelector('.nav-dropdown-toggle');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
        }
        dropdownItems.forEach(function (item) {
            const btn = item.querySelector('.nav-dropdown-toggle');
            if (!btn) return;
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const willOpen = !item.classList.contains('is-open');
                closeAllNavDropdowns();
                if (willOpen) {
                    item.classList.add('is-open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.nav-dropdown-item')) {
                closeAllNavDropdowns();
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAllNavDropdowns();
            }
        });

        // Mobile Drawer Submenu Accordion
        const mobileSubmenuToggles = document.querySelectorAll('.mobile-submenu-toggle');
        mobileSubmenuToggles.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const li = btn.closest('li');
                if (!li) return;
                const submenu = li.querySelector('.mobile-submenu');
                const chevron = btn.querySelector('.mobile-submenu-chevron');
                if (!submenu) return;

                const isHidden = submenu.classList.contains('hidden');
                if (isHidden) {
                    submenu.classList.remove('hidden');
                    submenu.classList.add('flex');
                    btn.setAttribute('aria-expanded', 'true');
                    if (chevron) chevron.classList.add('rotate-180');
                } else {
                    submenu.classList.add('hidden');
                    submenu.classList.remove('flex');
                    btn.setAttribute('aria-expanded', 'false');
                    if (chevron) chevron.classList.remove('rotate-180');
                }
            });
        });

        // Language Switcher Dropdown Logic
        const langBtn = document.getElementById('lang-switcher-btn');
        const langMenu = document.getElementById('lang-dropdown-menu');
        const langChevron = document.getElementById('lang-chevron');

        if (langBtn && langMenu) {
            // Toggle dropdown using custom show class (avoids JIT dynamic class compilation issues)
            const toggleDropdown = (show) => {
                const isOpen = langMenu.classList.contains('show');
                const shouldOpen = show !== undefined ? show : !isOpen;

                if (shouldOpen) {
                    langMenu.classList.add('show');
                    if (langChevron) langChevron.classList.add('rotate-180');
                } else {
                    langMenu.classList.remove('show');
                    if (langChevron) langChevron.classList.remove('rotate-180');
                }
            };

            langBtn.addEventListener('click', (e) => {
                toggleDropdown();
            });

            // Close when clicking outside using modern container check
            document.addEventListener('click', (e) => {
                const container = document.getElementById('language-switcher-container');
                if (container && !container.contains(e.target)) {
                    toggleDropdown(false);
                }
            });

            // Close dropdown when a language is clicked
            const langButtons = document.querySelectorAll('[data-lang-btn]');
            langButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    toggleDropdown(false);
                });
            });
        }
    })();

    // ==========================================
    // Hero Logic
    // ==========================================
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slide-indicator-dot');
    const prevBtn = document.getElementById('slide-prev');
    const nextBtn = document.getElementById('slide-next');
    const sliderContainer = document.getElementById('hero-slider');
    let currentSlide = 0;
    let autoplayTimer;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.remove('hidden');
                setTimeout(() => {
                    slide.classList.remove('opacity-0', 'translate-y-4');
                    slide.classList.add('opacity-100', 'translate-y-0');
                }, 30);
            } else {
                slide.classList.add('hidden', 'opacity-0', 'translate-y-4');
                slide.classList.remove('opacity-100', 'translate-y-0');
            }
        });

        dots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.remove('bg-white/40');
                dot.classList.add('bg-white', 'w-4');
            } else {
                dot.classList.remove('bg-white', 'w-4');
                dot.classList.add('bg-white/40');
            }
        });

        currentSlide = index;
        resetAutoplay();
    }

    function nextSlide() {
        if (slides.length > 0) {
            let nextIndex = (currentSlide + 1) % slides.length;
            showSlide(nextIndex);
        }
    }

    function prevSlide() {
        if (slides.length > 0) {
            let prevIndex = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(prevIndex);
        }
    }

    function startAutoplay() {
        autoplayTimer = setInterval(nextSlide, 7000);
    }

    function resetAutoplay() {
        clearInterval(autoplayTimer);
        startAutoplay();
    }

    if (slides.length > 0) {
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => showSlide(index));
        });

        if (sliderContainer) {
            let touchStartX = 0;
            let touchEndX = 0;

            sliderContainer.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            sliderContainer.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                handleGesture();
            }, { passive: true });

            function handleGesture() {
                if (touchEndX < touchStartX - 50) {
                    nextSlide();
                }
                if (touchEndX > touchStartX + 50) {
                    prevSlide();
                }
            }
        }

        showSlide(0);
        startAutoplay();
    }

    const playBtn = document.getElementById('play-video-btn');
    const modal = document.getElementById('video-modal');
    const closeModal = document.getElementById('close-modal');

    if (playBtn && modal && closeModal) {
        const modalIframe = modal.querySelector('iframe[data-embed-src]');
        const modalVideo  = modal.querySelector('video[data-video-src]');

        function openVideoModal() {
            if (modalIframe && !modalIframe.getAttribute('data-loaded')) {
                modalIframe.setAttribute('src', modalIframe.getAttribute('data-embed-src'));
                modalIframe.setAttribute('data-loaded', '1');
            }
            if (modalVideo && !modalVideo.getAttribute('data-loaded')) {
                modalVideo.setAttribute('src', modalVideo.getAttribute('data-video-src'));
                modalVideo.setAttribute('data-loaded', '1');
                modalVideo.play().catch(() => {});
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeVideoModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (modalIframe && modalIframe.getAttribute('data-loaded')) {
                modalIframe.setAttribute('src', 'about:blank');
                modalIframe.removeAttribute('data-loaded');
            }
            if (modalVideo) {
                modalVideo.pause();
            }
        }

        playBtn.addEventListener('click', openVideoModal);
        closeModal.addEventListener('click', closeVideoModal);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeVideoModal();
            }
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeVideoModal();
            }
        });
    }

    // ==========================================
    // Products Swiper Logic
    // ==========================================
    if (typeof Swiper !== 'undefined' && document.querySelector('.swiper-container-products')) {
        const productsSwiper = new Swiper('.swiper-container-products', {
            slidesPerView: 3,
            centeredSlides: true,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            navigation: {
                nextEl: '.products-section .custom-next',
                prevEl: '.products-section .custom-prev',
            },
            pagination: {
                el: '.products-section .swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                320: { slidesPerView: 1.15, spaceBetween: 16 },
                640: { slidesPerView: 2, spaceBetween: 20 },
                768: { slidesPerView: 2.2, spaceBetween: 24 },
                1024: { slidesPerView: 3, spaceBetween: 30 }
            }
        });
    }

    // ==========================================
    // Gallery Accordion Logic
    // ==========================================
    const galleryAccordion = document.getElementById('gallery-accordion');
    if (galleryAccordion) {
        const items = galleryAccordion.querySelectorAll('.gallery-item');
        const prevBtn = document.getElementById('gallery-prev');
        const nextBtn = document.getElementById('gallery-next');
        let currentIndex = 2; // Default active item (center of 5)

        function updateGallery(index) {
            items.forEach((item, i) => {
                if (i === index) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
            currentIndex = index;
        }

        // Initialize
        updateGallery(currentIndex);

        // Click event for items
        items.forEach((item, index) => {
            item.addEventListener('click', (e) => {
                if (!item.classList.contains('active')) {
                    e.preventDefault();
                    updateGallery(index);
                }
            });
        });

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                let nextIndex = (currentIndex + 1) % items.length;
                updateGallery(nextIndex);
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                let prevIndex = (currentIndex - 1 + items.length) % items.length;
                updateGallery(prevIndex);
            });
        }
    }

    // ==========================================
    // News Swiper Logic
    // ==========================================
    // ==========================================
    // News Swiper Logic & Category Filtering
    // ==========================================
    const newsSwiperEl = document.querySelector('.news-swiper');
    const newsWrapperEl = newsSwiperEl ? newsSwiperEl.querySelector('.swiper-wrapper') : null;
    const cachedNewsSlides = newsWrapperEl
        ? Array.from(newsWrapperEl.querySelectorAll('.swiper-slide')).map((el) => el.cloneNode(true))
        : [];

    function initNewsSwiperForCategory(category) {
        if (!newsSwiperEl || !newsWrapperEl) return;

        if (window.newsSwiper && typeof window.newsSwiper.destroy === 'function') {
            window.newsSwiper.destroy(true, true);
            window.newsSwiper = null;
        }

        let matched = cachedNewsSlides.filter((el) => el.getAttribute('data-category') === category);
        if (!matched.length) {
            matched = cachedNewsSlides;
        }

        // Duplicate cleanly up to 6 slides when <= 4 items so Swiper infinite loop works seamlessly at 3 slides/view
        const renderList = [...matched];
        while (renderList.length > 0 && renderList.length < 6) {
            matched.forEach((node) => {
                if (renderList.length < 6) {
                    renderList.push(node);
                }
            });
        }

        newsWrapperEl.innerHTML = '';
        renderList.forEach((node) => {
            newsWrapperEl.appendChild(node.cloneNode(true));
        });

        window.newsSwiper = new Swiper('.news-swiper', {
            slidesPerView: 1,
            centeredSlides: true,
            spaceBetween: 16,
            loop: renderList.length > 3,
            speed: 600,
            grabCursor: true,
            pagination: {
                el: '.news-swiper-container .swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                640: { slidesPerView: 2, centeredSlides: false, spaceBetween: 18 },
                768: { slidesPerView: 2, centeredSlides: false, spaceBetween: 24 },
                1024: { slidesPerView: 3, centeredSlides: true, spaceBetween: 30 }
            }
        });
    }

    if (typeof Swiper !== 'undefined' && newsSwiperEl) {
        window.__alsalamFilterNews = initNewsSwiperForCategory;
        initNewsSwiperForCategory('latest');

        document.querySelectorAll('.news-swiper-container .news-prev').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (window.newsSwiper) window.newsSwiper.slidePrev();
            });
        });

        document.querySelectorAll('.news-swiper-container .news-next').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (window.newsSwiper) window.newsSwiper.slideNext();
            });
        });
    }

    // ==========================================
    // Testimonials Swiper Logic
    // ==========================================
    if (typeof Swiper !== 'undefined' && document.querySelector('.comment-swiper')) {
        const commentSwiper = new Swiper('.comment-swiper', {
            slidesPerView: 1,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.comment-pagination',
                clickable: true,
            }
        });

        document.querySelectorAll('.comment-prev').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                commentSwiper.slidePrev();
            });
        });

        document.querySelectorAll('.comment-next').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                commentSwiper.slideNext();
            });
        });
    }

    // ==========================================
    // Capability Sticky Jump Bar Active Highlight (Scrollspy)
    // ==========================================
    const capJumpLinks = Array.from(document.querySelectorAll('.cap-jump-link[data-cap-jump]'));
    if (capJumpLinks.length > 0) {
        function setActiveJumpLink(targetId) {
            capJumpLinks.forEach(link => {
                const isMatch = link.getAttribute('data-cap-jump') === targetId;
                if (isMatch) {
                    link.classList.add('is-active', 'bg-[#071D2C]', 'text-white');
                    link.classList.remove('bg-[#F4F7FE]', 'text-slate-700');
                } else {
                    link.classList.remove('is-active', 'bg-[#071D2C]', 'text-white');
                    link.classList.add('bg-[#F4F7FE]', 'text-slate-700');
                }
            });
        }

        capJumpLinks.forEach(link => {
            link.addEventListener('click', () => {
                setActiveJumpLink(link.getAttribute('data-cap-jump'));
            });
        });

        const observedSections = capJumpLinks
            .map(l => document.getElementById(l.getAttribute('data-cap-jump')))
            .filter(Boolean);

        if ('IntersectionObserver' in window && observedSections.length > 0) {
            const capObserver = new IntersectionObserver((entries) => {
                if (window.scrollY < 260) {
                    setActiveJumpLink(capJumpLinks[0].getAttribute('data-cap-jump'));
                    return;
                }
                const visible = entries
                    .filter(e => e.isIntersecting)
                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
                if (visible.length > 0) {
                    setActiveJumpLink(visible[0].target.id);
                }
            }, {
                rootMargin: '-120px 0px -55% 0px',
                threshold: 0.01,
            });
            observedSections.forEach(sec => capObserver.observe(sec));
            window.addEventListener('scroll', () => {
                if (window.scrollY < 260) {
                    setActiveJumpLink(capJumpLinks[0].getAttribute('data-cap-jump'));
                }
            }, { passive: true });
        }
    }

});

// Global functions (like switchNewsTab)
window.switchNewsTab = function (category) {
    const tabLatest = document.getElementById('tab-latest');
    const tabEducational = document.getElementById('tab-educational');
    if (!tabLatest || !tabEducational) return;

    const activeCls = 'px-4 sm:px-6 py-2 bg-teal-500 text-white font-medium rounded-full cursor-pointer shadow-md transition-all duration-300 whitespace-nowrap text-sm sm:text-base';
    const inactiveCls = 'px-4 sm:px-6 py-2 text-teal-600 font-medium rounded-full cursor-pointer transition-all duration-300 hover:text-teal-700 whitespace-nowrap text-sm sm:text-base';

    if (category === 'latest') {
        tabLatest.className = activeCls;
        tabLatest.setAttribute('aria-pressed', 'true');
        tabEducational.className = inactiveCls;
        tabEducational.setAttribute('aria-pressed', 'false');
    } else {
        tabLatest.className = inactiveCls;
        tabLatest.setAttribute('aria-pressed', 'false');
        tabEducational.className = activeCls;
        tabEducational.setAttribute('aria-pressed', 'true');
    }

    if (typeof window.__alsalamFilterNews === 'function') {
        window.__alsalamFilterNews(category);
    } else if (window.newsSwiper) {
        const slides = window.newsSwiper.slides;
        let targetIndex = -1;
        for (let i = 0; i < slides.length; i++) {
            if (slides[i].getAttribute('data-category') === category) {
                targetIndex = i;
                break;
            }
        }
        if (targetIndex !== -1) {
            window.newsSwiper.slideTo(targetIndex);
        }
    }
};
