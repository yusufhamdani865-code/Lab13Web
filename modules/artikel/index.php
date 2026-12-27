<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Membuat token CSRF jika belum tersedia
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];
$userRole = $_SESSION["user"]["role"] ?? "";
?>

<h2>Manajemen Artikel</h2>

<?php if (Auth::check()): ?>
<div class="card">
    <h3>Tambah Artikel</h3>

    <form id="formArtikel">
        <div class="form-group">
            <label for="judul">Judul Artikel</label>
            <input
                type="text"
                id="judul"
                name="judul"
                class="form-control"
                placeholder="Masukkan judul artikel"
                required
            >
        </div>

        <div class="form-group">
            <label for="isi">Isi Artikel</label>
            <textarea
                id="isi"
                name="isi"
                class="form-control"
                rows="5"
                placeholder="Masukkan isi artikel"
                required
            ></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan Artikel
        </button>
    </form>

    <p id="pesan"></p>
</div>
<?php else: ?>
<p id="pesan">Login untuk menambah artikel.</p>
<?php endif; ?>

<div class="card">
    <h3>Daftar Artikel</h3>

    <label for="keyword">Cari artikel</label>
    <input type="search" id="keyword" class="form-control" placeholder="Ketik judul artikel..." autocomplete="off">
    <p id="status" aria-live="polite"></p>

    <div id="daftar-artikel">
        Memuat artikel...
    </div>

    <div id="pagination"></div>
</div>

<script>
    window.csrfToken = <?= json_encode($csrfToken) ?>;
    window.userRole = <?= json_encode($userRole) ?>;
</script>

<script src="/lab11_php_auth/assets/js/artikel-api.js"></script>