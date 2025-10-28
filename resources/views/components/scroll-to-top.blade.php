{{-- Back to Top Component --}}
<button id="backToTop" class="back-to-top-btn" aria-label="Kembali ke atas">
    <img src="{{ asset('img/website/top.png') }}" alt="Back to Top">
</button>

<style>
    .back-to-top-btn {
        position: fixed;
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        z-index: 9997;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        opacity: 0;
        visibility: hidden;
        transform: scale(0.8) translateY(10px);
    }

    .back-to-top-btn.visible {
        opacity: 1;
        visibility: visible;
        transform: scale(1) translateY(0);
    }

    .back-to-top-btn:hover {
        transform: scale(1.1) translateY(-2px);
    }

    .back-to-top-btn:active {
        transform: scale(0.95) translateY(0);
    }

    .back-to-top-btn img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        transition: box-shadow 0.3s ease;
        display: block;
    }

    .back-to-top-btn:hover img {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .back-to-top-btn {
            width: 45px;
            height: 45px;
            bottom: 20px;
            right: 15px;
        }
    }

    @media (max-width: 480px) {
        .back-to-top-btn {
            width: 42px;
            height: 42px;
            right: 10px;
        }
    }

    @media (max-width: 360px) {
        .back-to-top-btn {
            width: 40px;
            height: 40px;
            bottom: 15px;
            right: 8px;
        }
    }

    /* Landscape orientation */
    @media (max-height: 500px) and (orientation: landscape) {
        .back-to-top-btn {
            width: 40px;
            height: 40px;
            bottom: 15px;
        }
    }
</style>

<script>
    (function() {
        'use strict';

        const btn = document.getElementById('backToTop');
        if (!btn) return;

        let ticking = false;
        const scrollThreshold = 300;

        // Throttled scroll handler untuk performa
        function onScroll() {
            if (!ticking) {
                window.requestAnimationFrame(function() {
                    toggleButtonVisibility();
                    ticking = false;
                });
                ticking = true;
            }
        }

        // Toggle visibility
        function toggleButtonVisibility() {
            if (window.pageYOffset > scrollThreshold) {
                btn.classList.add('visible');
            } else {
                btn.classList.remove('visible');
            }
        }

        // Smooth scroll to top
        function scrollToTop(e) {
            e.preventDefault();

            const duration = 600;
            const start = window.pageYOffset;
            const startTime = performance.now();

            function scroll(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);

                // Easing function (ease-out-cubic)
                const easing = 1 - Math.pow(1 - progress, 3);

                window.scrollTo(0, start * (1 - easing));

                if (progress < 1) {
                    requestAnimationFrame(scroll);
                }
            }

            requestAnimationFrame(scroll);
        }

        // Event listeners
        window.addEventListener('scroll', onScroll, { passive: true });
        btn.addEventListener('click', scrollToTop);

        // Initial check
        toggleButtonVisibility();

        // Optional: keyboard accessibility
        btn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                scrollToTop(e);
            }
        });
    })();
</script>
