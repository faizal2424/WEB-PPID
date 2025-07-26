const translations = {
    id: {
        'nav-home': 'Beranda',
        'nav-profile': 'Profil',
        'nav-info': 'Informasi Publik',
        'nav-services': 'Standar Layanan',
        'nav-news': 'Berita',
        'nav-report': 'Laporan',
        'nav-gallery': 'Galeri',
        'nav-contact': 'Kontak',
        'hero-title': 'Selamat Datang di Portal PPID Pemerintah Kabupaten Semarang',
        'hero-hours': '🕒 Jam Pelayanan: Pukul 08:00 WIB s/d 16:00 WIB (Hari Senin s/d Jumat)',
        'hero-address': '📍 Jl. Diponegoro Nomor 14, Ungaran, Kabupaten Semarang, Jawa Tengah 50511',
        'hero-contact': '📞 Telp: (024) 123 4567 / Fax: (024) 123 4568',
        'hero-email': '✉️ Email: ppid@semarangkab.go.id',
        'form-public': 'Formulir Informasi Publik',
        'form-objection': 'Formulir Pengajuan Keberatan',
        'service-register': 'Daftar Informasi Publik Daerah',
        'service-status': 'Cek Status Permohonan Informasi Publik',
        'service-objection': 'Cek Status Pengajuan Keberatan Publik',
        'service-stats': 'Statistik Layanan Informasi Publik',
        'service-channel': 'Kanal Pengaduan Resmi',
        'footer-title': 'PPID Pemkab Semarang',
        'footer-address': 'JJl. Diponegoro Nomor 14, Ungaran, Kabupaten Semarang, Jawa Tengah 50511',
        'footer-contact': 'Telp: (024) 76901553',
        'footer-email': 'Email: ppid@semarangkab.go.id',
        'footer-visitors': 'Kunjungan Bulan Ini: 49,746',
        'footer-social': 'Media Sosial',
        'footer-copyright': '© 2025 Dinas Komunikasi, Informatika dan Statistik Kabupaten Semarang'
    },
    en: {
        'nav-home': 'Home',
        'nav-profile': 'Profile',
        'nav-info': 'Public Information',
        'nav-services': 'Service Standards',
        'nav-news': 'News',
        'nav-report': 'Reports',
        'nav-gallery': 'Gallery',
        'nav-contact': 'Contact',
        'hero-title': 'Welcome to the PPID Portal of Semarang Regency Government',
        'hero-hours': '🕒 Service Hours: 08:00 AM to 04:00 PM WIB (Monday to Friday)',
        'hero-address': '📍 St. Diponegoro Number 14, Semarang Regency, Central Java, 50511',
        'hero-contact': '📞 Phone: (024) 76901553',
        'hero-email': '✉️ Email: ppid@semarangkab.go.id',
        'form-public': 'Public Information Form',
        'form-objection': 'Objection Submission Form',
        'service-register': 'List of Regional Public Information',
        'service-status': 'Check Public Information Request Status',
        'service-objection': 'Check Objection Submission Status',
        'service-stats': 'Public Information Service Statistics',
        'service-channel': 'Official Complaint Channel',
        'footer-title': 'PPID Semarang Regency',
        'footer-address': ' St. Diponegoro Number 14, Semarang Regency, Central Java, 50511',
        'footer-contact': 'Phone: (024) 76901553',
        'footer-email': 'Email: ppid@semarangkab.go.id',
        'footer-visitors': 'This Month\'s Visitors: 49,746',
        'footer-social': 'Social Media',
        'footer-copyright': '© 2025 Department of Communication, Informatics, and Statistics of Semarang Regency'
    }
};

function changeLanguage(lang) {
    document.querySelectorAll('[data-lang-id]').forEach(element => {
        const langId = element.getAttribute('data-lang-id');
        element.textContent = translations[lang][langId];
    });

    document.querySelectorAll('.forms a, .services a, .footer-social a').forEach(element => {
        const langId = element.getAttribute('data-lang-id');
        if (langId) {
            element.setAttribute('aria-label', translations[lang][langId]);
        }
    });

    document.documentElement.lang = lang;
    localStorage.setItem('language', lang);
}

function toggleHighContrast() {
    document.body.classList.toggle('high-contrast');
}

function increaseTextSize() {
    document.body.style.fontSize = (parseFloat(getComputedStyle(document.body).fontSize) * 1.2) + 'px';
}

function decreaseTextSize() {
    document.body.style.fontSize = (parseFloat(getComputedStyle(document.body).fontSize) / 1.2) + 'px';
}

function toggleSearchModal() {
            const modal = document.getElementById('searchModal');
            if (modal.style.display === "flex") {
                modal.style.display = "none";
            } else {
                modal.style.display = "flex";
                setTimeout(() => {
                    document.getElementById('searchInput').focus();
                }, 100);
            }
        }

        function filterSearch() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const items = document.querySelectorAll('#searchList li');
            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(input) ? '' : 'none';
            });
        }

// chat-arjuna.js
let isSpeechActive = localStorage.getItem('speechActive') === 'true';
let utterance = null;

document.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById('speech-popup');
    const toggleBtn = document.getElementById('speech-toggle');
    const statusLabel = document.getElementById('speech-status');

    // Tampilkan popup jika belum ada pengaturan
    if (localStorage.getItem('speechActive') === null) {
        popup.style.display = 'flex';
    }

    // Update UI tombol
    updateToggleButton();

    // Tambahkan event toggle
    toggleBtn.addEventListener('click', () => {
        isSpeechActive = !isSpeechActive;
        localStorage.setItem('speechActive', isSpeechActive);
        updateToggleButton();
    });

    // Hover listener untuk semua elemen (delegasi suara)
    document.body.addEventListener('mouseover', (e) => {
        if (isSpeechActive && e.target && e.target.textContent) {
            speakText(e.target.textContent.trim());
        }
    });
});

function activateSpeech(enable) {
    localStorage.setItem('speechActive', enable);
    isSpeechActive = enable;
    document.getElementById('speech-popup').style.display = 'none';
    updateToggleButton();
}

function updateToggleButton() {
    const statusLabel = document.getElementById('speech-status');
    if (isSpeechActive) {
        statusLabel.textContent = 'Turn Off';
    } else {
        stopSpeech();
        statusLabel.textContent = 'Turn On';
    }
}

function speakText(text) {
    stopSpeech();
    utterance = new SpeechSynthesisUtterance(text);
    utterance.rate = 1;
    utterance.lang = 'id-ID';
    speechSynthesis.speak(utterance);
}

function stopSpeech() {
    if (speechSynthesis.speaking || speechSynthesis.paused) {
        speechSynthesis.cancel();
    }
    utterance = null;
}

// toogle button nav
// document.getElementById("menu-toggle").addEventListener("click", function () {
//     const menu = document.getElementById("main-menu");
//     menu.classList.toggle("active");
// });

// Untuk submenu klik di mobile
document.querySelectorAll("nav ul li > a").forEach(link => {
    link.addEventListener("click", function (e) {
        const submenu = this.nextElementSibling;
        if (submenu && submenu.tagName === "UL" && window.innerWidth <= 768) {
            e.preventDefault();
            submenu.style.display = submenu.style.display === "block" ? "none" : "block";
        }
    });
});

// Initialize everything in a single DOMContentLoaded event listener
document.addEventListener('DOMContentLoaded', () => {
    const savedLang = localStorage.getItem('language') || 'id';
    changeLanguage(savedLang);

    document.querySelectorAll('a, button').forEach(element => {
        element.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                element.click();
            }
        });
    });

    const accessibilityToggle = document.getElementById('accessibility-toggle');
    const accessibilityOptions = document.getElementById('accessibility-options');
    if (accessibilityToggle && accessibilityOptions) {
        accessibilityToggle.addEventListener('click', () => {
            const isExpanded = accessibilityToggle.getAttribute('aria-expanded') === 'true';
            accessibilityToggle.setAttribute('aria-expanded', !isExpanded);
            accessibilityOptions.style.display = isExpanded ? 'none' : 'block';
        });
    }

    const speechToggle = document.getElementById('speech-toggle');
    const speechControls = document.getElementById('speech-controls');
    if (speechToggle && speechControls) {
        speechToggle.addEventListener('click', () => {
            const isExpanded = speechToggle.getAttribute('aria-expanded') === 'true';
            speechToggle.setAttribute('aria-expanded', !isExpanded);
            speechControls.style.display = isExpanded ? 'none' : 'block';
        });
    }

});

    $(document).ready(function () {
        $('.datatable-profil').DataTable({
            responsive: true,
            paging: true,
            searching: true,
            ordering: true,
            info: true
        });
    });


        function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function checkIfScrollNeeded() {
        const backToTopBtn = document.getElementById('backToTop');
        const waBtn = document.querySelector('.wa-float');

        const scrollHeight = document.documentElement.scrollHeight;
        const clientHeight = document.documentElement.clientHeight;

        if (scrollHeight > clientHeight) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    backToTopBtn.style.display = 'block';
                    if (waBtn) waBtn.classList.add('shift-up');
                } else {
                    backToTopBtn.style.display = 'none';
                    if (waBtn) waBtn.classList.remove('shift-up');
                }
            });
        } else {
            backToTopBtn.style.display = 'none';
            if (waBtn) waBtn.classList.remove('shift-up');
        }
    }

    document.addEventListener('DOMContentLoaded', checkIfScrollNeeded);
