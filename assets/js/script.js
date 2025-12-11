document.addEventListener('DOMContentLoaded', () => {
    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Smooth scroll for anchor links (if not supported natively or for more control)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
                // Close mobile menu if open
                if (!mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                }
            }
        });
    });

    // Initialize AOS Animation
    if (typeof AOS !== 'undefined') {
        // 1. Sections: Subtle fade up to reveal content blocks
        document.querySelectorAll('section').forEach(sec => {
            if (!sec.hasAttribute('data-aos')) {
                sec.setAttribute('data-aos', 'fade-up');
                sec.setAttribute('data-aos-duration', '1000');
            }
        });

        // 2. Headings: Dynamic entrances
        document.querySelectorAll('h1').forEach(h1 => {
            if (!h1.hasAttribute('data-aos')) {
                h1.setAttribute('data-aos', 'zoom-in-down'); // Hero titles
                h1.setAttribute('data-aos-delay', '200');
            }
        });

        document.querySelectorAll('h2').forEach(h2 => {
            if (!h2.hasAttribute('data-aos')) {
                h2.setAttribute('data-aos', 'fade-right'); // Section titles from left
            }
        });

        document.querySelectorAll('h3').forEach(h3 => {
            if (!h3.hasAttribute('data-aos')) {
                h3.setAttribute('data-aos', 'fade-left'); // Subtitles from right
            }
        });

        // 3. Images: Pop in effect (excluding logo/icons in header/footer)
        document.querySelectorAll('img').forEach(img => {
            if (!img.hasAttribute('data-aos') && !img.closest('nav') && !img.closest('header') && !img.closest('footer')) {
                img.setAttribute('data-aos', 'zoom-in');
                img.setAttribute('data-aos-duration', '800');
            }
        });

        // 4. Cards & Interactive Elements: Staggered fade up
        // Target common card patterns: styling classes
        const cards = document.querySelectorAll('.shadow-lg, .shadow-md, .shadow-sm, .bg-white.rounded-xl, .bg-white.rounded-lg');
        cards.forEach(card => {
            if (!card.hasAttribute('data-aos') && !card.closest('nav') && !card.closest('header') && !card.closest('footer')) {
                card.setAttribute('data-aos', 'fade-up');

                // Add staggered delay based on position in parent
                const siblings = Array.from(card.parentNode.children).filter(c => c.tagName === 'DIV' || c.tagName === 'A');
                const index = siblings.indexOf(card);
                if (index > -1) {
                    // Cap delay to avoid waiting too long for last items
                    const delay = Math.min(index * 150, 600);
                    card.setAttribute('data-aos-delay', delay.toString());
                }
            }
        });

        AOS.init({
            duration: 800,
            allowTouchMove: true,
            once: true,
            offset: 60,
            easing: 'ease-out-cubic'
        });
    }
});
