// public/js/search.js

let currentAbortController = null;

function ucwords(str) {
    return str.toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
}

async function fetchGuestToken() {
    try {
        const res = await fetch('/token');
        const json = await res.json();
        return json.token;
    } catch (e) {
        console.error('Gagal ambil token:', e);
        return null;
    }
}

async function filterSearch() {
    const query = document.getElementById('searchInput').value.trim();
    const listContainer = document.getElementById('searchList');
    listContainer.innerHTML = '';

    if (query.length < 2) return;

    // Batalkan request sebelumnya
    if (currentAbortController) {
        currentAbortController.abort();
    }
    currentAbortController = new AbortController();

    const token = await fetchGuestToken();
    if (!token) {
        listContainer.innerHTML = '<li>Token tidak tersedia.</li>';
        return;
    }

    try {
        const response = await fetch(`/data/search?q=${encodeURIComponent(query)}`, {
            headers: {
                'Authorization': `Bearer ${token}`
            },
            signal: currentAbortController.signal
        });

        const result = await response.json();
        const data = result.data || [];
        listContainer.innerHTML = '';

        if (data.length === 0) {
            listContainer.innerHTML = '<li>Tidak ditemukan.</li>';
            return;
        }

        data.forEach(item => {
            const li = document.createElement('li');
            const typeLabel = item.type === 'Dokumen Informasi Publik' ? (item.opd || 'Dokumen') : item.type;
            const formattedLabel = ucwords(typeLabel || '');
            const formattedJudul = ucwords(item.judul || '');

            li.innerHTML = `<a href="${item.url}" class="search-result-link">${formattedJudul} <span class="search-meta">(${formattedLabel})</span></a>`;
            listContainer.appendChild(li);
        });

    } catch (error) {
        if (error.name === 'AbortError') return;
        console.error('Error:', error);
        listContainer.innerHTML = '<li>Terjadi kesalahan.</li>';
    }
}

// Toggle menu
document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.getElementById("menu-toggle");
    const menu = document.getElementById("main-menu");

    if (toggleBtn && menu) {
        toggleBtn.addEventListener("click", function () {
            menu.classList.toggle("active");
        });
    }

    // Optional: trigger search when typing
    const input = document.getElementById('searchInput');
    if (input) {
        input.addEventListener('input', filterSearch);
    }
});
