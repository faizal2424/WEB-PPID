{{-- resources/views/components/scroll-to-top.blade.php --}}
<style>
    .scroll-to-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        background: #800000;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        z-index: 9997;
        /* Di bawah chat button (9999) dan chat box (9998) */
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .scroll-to-top:hover {
        background: #a00000;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .scroll-to-top.show {
        display: flex;
    }

    /* Responsive: Turunkan posisi di mobile agar tidak bertabrakan */
    @media (max-width: 768px) {
        .scroll-to-top {
            bottom: 20px;
            /* Tetap di bawah, chat button naik ke 90px */
            right: 15px;
            width: 45px;
            height: 45px;
            font-size: 18px;
        }
    }
</style>

<button class="scroll-to-top" id="scrollToTop" aria-label="Kembali ke atas">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
    const scrollBtn = document.getElementById('scrollToTop');

    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    });

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
