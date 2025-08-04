<!-- Modal -->
<div id="searchModal" class="modal">
    <div class="modal-content">

        <input type="text" id="searchInput" class="search-input" placeholder="Cari Daftar atau Dokumen Informasi Publik"
            onkeyup="filterSearch()">

        <ul id="searchList" class="search-list"></ul>

        <div class="modal-footer">
            <button class="btn-ajukan" onclick="toggleSearchModal()">Tutup</button>
        </div>
    </div>
</div>
