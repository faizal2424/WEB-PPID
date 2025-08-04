// scroll.js

const ScrollModule = (() => {
    const backToTopBtn = document.getElementById('backToTop');
    const waBtn = document.querySelector('.wa-float');

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function toggleButtonVisibility(isVisible) {
        if (backToTopBtn) backToTopBtn.style.display = isVisible ? 'block' : 'none';
        if (waBtn) waBtn.classList.toggle('shift-up', isVisible);
    }

    function onScroll() {
        const shouldShow = window.scrollY > 100;
        toggleButtonVisibility(shouldShow);
    }

    function checkIfScrollNeeded() {
        const { scrollHeight, clientHeight } = document.documentElement;

        if (scrollHeight > clientHeight) {
            window.addEventListener('scroll', onScroll);
            onScroll(); // Initial state
        } else {
            toggleButtonVisibility(false);
        }
    }

    function init() {
        document.addEventListener('DOMContentLoaded', () => {
            checkIfScrollNeeded();
            backToTopBtn?.addEventListener('click', scrollToTop);
        });
    }

    return {
        init
    };
})();

// Initialize scroll behavior
ScrollModule.init();
