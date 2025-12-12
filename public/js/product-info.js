document.addEventListener('DOMContentLoaded', function() {
    const heroTitle = document.getElementById('hero-title');
    let hasScrolled = false;

    function fadeOutHero() {
        if (!hasScrolled) {
            hasScrolled = true;
            heroTitle.style.opacity = '0';
            setTimeout(() => {
                heroTitle.style.display = 'none';
                heroTitle.style.visibility = 'hidden';
            }, 1000);
        }
    }

    // Fade on scroll
    window.addEventListener('scroll', fadeOutHero, { once: true });

    // Fade on any mouse wheel movement
    window.addEventListener('wheel', fadeOutHero, { once: true });

    // Fade on touch move (for mobile)
    window.addEventListener('touchmove', fadeOutHero, { once: true });

    // Optional: Also fade on any key press
    window.addEventListener('keydown', fadeOutHero, { once: true });
});