/**
 * Golden Bull Main JavaScript
 */
document.addEventListener("DOMContentLoaded", function () {

    // --- HOME SLIDER ---
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dots .dot');
    let currentSlide = 0;
    let autoSlideInterval;

    if (slides.length > 0) {
        function showSlide(index) {
            slides.forEach(s => {
                s.classList.remove('active');
                // Reset Ken Burns effect by briefly removing image
                const img = s.querySelector('.slide-image');
                if (img) img.style.animation = 'none';
            });
            dots.forEach(d => d.classList.remove('active'));

            currentSlide = index;
            if (currentSlide >= slides.length) currentSlide = 0;
            if (currentSlide < 0) currentSlide = slides.length - 1;

            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');

            // Re-trigger progress bar for premium feel
            resetProgressBar();
        }

        function resetProgressBar() {
            const activeDot = dots[currentSlide];
            if (activeDot) {
                // We'll use a CSS animation transition on the dot width or a separate bar
            }
        }

        function nextSlide() { showSlide(currentSlide + 1); }
        function prevSlide() { showSlide(currentSlide - 1); }

        document.querySelector('.slider-arrow.next')?.addEventListener('click', () => { nextSlide(); resetInterval(); });
        document.querySelector('.slider-arrow.prev')?.addEventListener('click', () => { prevSlide(); resetInterval(); });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => { showSlide(index); resetInterval(); });
        });

        function resetInterval() {
            clearInterval(autoSlideInterval);
            autoSlideInterval = setInterval(nextSlide, 7000); // 7 seconds for slower Ken Burns
        }

        autoSlideInterval = setInterval(nextSlide, 7000);
    }

    // --- SUPPORT PAGE FAQ ---
    document.querySelectorAll('.faq-question').forEach(button => {
        button.addEventListener('click', () => {
            const faqItem = button.parentElement;
            faqItem.classList.toggle('active');
            const span = button.querySelector('span');
            if (span) {
                span.textContent = faqItem.classList.contains('active') ? '−' : '+';
            }
        });
    });

    // --- PRODUCT TABS ---
    window.openTab = function (evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].classList.remove("active");
        }
        tablinks = document.getElementsByClassName("tab-link");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }
        const targetTab = document.getElementById(tabName);
        if (targetTab) {
            targetTab.classList.add("active");
        }
        if (evt && evt.currentTarget) {
            evt.currentTarget.classList.add("active");
        }
    }

    // --- CATEGORY SLIDER ---
    const catTrack = document.querySelector('.cat-slider-track');
    const catItems = document.querySelectorAll('.cat-item');
    const nextCatBtn = document.querySelector('.next-cat');
    const prevCatBtn = document.querySelector('.prev-cat');
    let catIndex = 0;

    if (catTrack && catItems.length > 0) {
        const getVisibleItems = () => {
            if (window.innerWidth <= 600) return 2;
            if (window.innerWidth <= 1024) return 3;
            return 5;
        };

        const updateCatSlider = () => {
            const containerWidth = document.querySelector('.cat-slider-track-container').offsetWidth;
            const visibleItems = getVisibleItems();
            const itemWidth = containerWidth / visibleItems;

            // Calculate max index to avoid empty space at the end
            const maxIndex = Math.max(0, catItems.length - visibleItems);
            if (catIndex > maxIndex) catIndex = maxIndex;
            if (catIndex < 0) catIndex = 0;

            // Determine which item is in the center
            // We want the item at catIndex + floor(visibleItems / 2) to be active
            const centerOffset = Math.floor(visibleItems / 2);
            const activeIndex = catIndex + centerOffset;

            catItems.forEach((item, index) => {
                item.classList.remove('active');
                if (index === activeIndex) {
                    item.classList.add('active');
                }
            });

            catTrack.style.transform = `translateX(-${catIndex * itemWidth}px)`;

            // Disable buttons if at ends
            if (prevCatBtn) {
                prevCatBtn.style.opacity = catIndex === 0 ? '0.3' : '1';
                prevCatBtn.style.pointerEvents = catIndex === 0 ? 'none' : 'auto';
            }
            if (nextCatBtn) {
                nextCatBtn.style.opacity = catIndex >= maxIndex ? '0.3' : '1';
                nextCatBtn.style.pointerEvents = catIndex >= maxIndex ? 'none' : 'auto';
            }
        };

        nextCatBtn?.addEventListener('click', () => {
            catIndex++;
            updateCatSlider();
        });

        prevCatBtn?.addEventListener('click', () => {
            catIndex--;
            updateCatSlider();
        });

        window.addEventListener('resize', updateCatSlider);
        updateCatSlider();

        // Mouse-move interaction: Slider follows the mouse pointer
        const catSection = document.querySelector('.category-section');
        if (catSection) {
            catSection.addEventListener('mousemove', (e) => {
                const rect = catSection.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const percentage = x / rect.width;

                const containerWidth = document.querySelector('.cat-slider-track-container').offsetWidth;
                const totalWidth = catTrack.scrollWidth;
                const maxTranslate = totalWidth - containerWidth;

                if (maxTranslate > 0) {
                    const translate = percentage * maxTranslate;
                    catTrack.style.transform = `translateX(-${translate}px)`;

                    // Update active state based on closest item to center
                    const visibleItems = getVisibleItems();
                    const itemWidth = totalWidth / catItems.length;
                    const centerPoint = translate + (containerWidth / 2);
                    const activeIndex = Math.floor(centerPoint / itemWidth);

                    catItems.forEach((item, index) => {
                        item.classList.toggle('active', index === activeIndex);
                    });
                }
            });
        }
    }

    // --- MOBILE MENU TOGGLE ---
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const siteHeader = document.querySelector('.site-header');
    const bottomBar = document.querySelector('.bottom-bar');

    if (mobileToggle && siteHeader && bottomBar) {
        mobileToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            siteHeader.classList.toggle('menu-open');
        });

        // Close menu if clicking anywhere outside the header
        document.addEventListener('click', function (e) {
            if (!siteHeader.contains(e.target) && siteHeader.classList.contains('menu-open')) {
                siteHeader.classList.remove('menu-open');
            }
        });
    }

    // --- DYNAMIC HERO & CATEGORY SWIPER INITIALIZATIONS ---
    if (typeof Swiper !== 'undefined') {
        const heroSwiperEl = document.querySelector('.hero-swiper');
        if (heroSwiperEl) {
            new Swiper('.hero-swiper', {
                parallax: true,
                speed: 1200,
                loop: true,
                autoplay: {
                    delay: 6000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.hero-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.hero-nav-next',
                    prevEl: '.hero-nav-prev',
                },
                effect: 'creative',
                creativeEffect: {
                    prev: {
                        shadow: true,
                        translate: ['-20%', 0, -1],
                    },
                    next: {
                        translate: ['100%', 0, 0],
                    },
                }
            });
        }

        const categorySwiperEl = document.querySelector('.category-swiper');
        if (categorySwiperEl) {
            new Swiper('.category-swiper', {
                slidesPerView: 1,
                spaceBetween: 0,
                centeredSlides: true,
                loop: true,
                speed: 800,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    640: { slidesPerView: 3 },
                    1024: { slidesPerView: 5 }
                }
            });
        }
    }

    // --- KEYWORD TAB FILTERS (ARCHIVE & TAXONOMY) ---
    const filterButtons = document.querySelectorAll('.filter-tabs-premium .tab-btn-premium, #keyword-filter-tabs .tab-btn-premium');
    const toolCards = document.querySelectorAll('.premium-tool-grid .premium-tool-card, #main-tool-grid .premium-tool-card');

    if (filterButtons.length > 0 && toolCards.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                const filter = this.getAttribute('data-filter');

                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                toolCards.forEach(card => {
                    if (filter === 'all') {
                        card.classList.remove('hidden');
                    } else {
                        const keywords = (card.getAttribute('data-keywords') || '').split(',');
                        if (keywords.includes(filter)) {
                            card.classList.remove('hidden');
                        } else {
                            card.classList.add('hidden');
                        }
                    }
                });
            });
        });
    }

    // --- TECHNICAL DETAILS TABS (SINGLE EQUIPMENT) ---
    const tabTriggers = document.querySelectorAll('.product-tabs-premium .tab-trigger, .tab-triggers .tab-trigger');
    const tabPanels = document.querySelectorAll('.product-tabs-premium .tab-panel, .tab-content-wrap .tab-panel');

    if (tabTriggers.length > 0 && tabPanels.length > 0) {
        tabTriggers.forEach(trigger => {
            trigger.addEventListener('click', function () {
                const target = this.getAttribute('data-target');
                const targetPanel = document.getElementById(target);

                if (targetPanel) {
                    tabTriggers.forEach(t => t.classList.remove('active'));
                    tabPanels.forEach(p => p.classList.remove('active'));

                    this.classList.add('active');
                    targetPanel.classList.add('active');
                }
            });
        });
    }
});
