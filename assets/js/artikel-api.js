const API_URL = "/lab11_php_auth/api/artikel.php";
const POST_URL = "/lab11_php_auth/api/post_handler.php";

const formArtikel = document.getElementById("formArtikel");
const daftarArtikel = document.getElementById("daftar-artikel");
const pesan = document.getElementById("pesan");

// Menampilkan pesan
function tampilkanPesan(teks, berhasil = true) {
    pesan.textContent = teks;
    pesan.style.color = berhasil ? "green" : "red";
}

// Mengambil dan menampilkan artikel
async function tampilkanArtikel() {
    try {
        const response = await fetch(API_URL);
        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || "Gagal mengambil artikel.");
        }

        daftarArtikel.replaceChildren();

        if (hasil.data.length === 0) {
            const kosong = document.createElement("p");
            kosong.textContent = "Belum ada artikel.";
            daftarArtikel.appendChild(kosong);
            return;
        }

        hasil.data.forEach((artikel) => {
            const card = document.createElement("div");
            card.className = "card";

            const judul = document.createElement("h4");
            judul.textContent = artikel.judul;

            const isi = document.createElement("p");
            isi.textContent = artikel.isi;

            card.appendChild(judul);
            card.appendChild(isi);

            // Tombol edit dan hapus hanya ditampilkan untuk admin
            if (window.userRole === "admin") {
                const tombolEdit = document.createElement("button");
                tombolEdit.type = "button";
                tombolEdit.textContent = "Edit";
                tombolEdit.className = "btn btn-success";

                tombolEdit.addEventListener("click", () => {
                    editArtikel(artikel);
                });

                const tombolHapus = document.createElement("button");
                tombolHapus.type = "button";
                tombolHapus.textContent = "Hapus";
                tombolHapus.className = "btn btn-danger";

                tombolHapus.addEventListener("click", () => {
                    hapusArtikel(artikel.id);
                });

                card.appendChild(tombolEdit);
                card.appendChild(tombolHapus);
            }

            daftarArtikel.appendChild(card);
        });

    } catch (error) {
        daftarArtikel.textContent = error.message;
    }
}

// Menambahkan artikel menggunakan POST
formArtikel.addEventListener("submit", async function (event) {
    event.preventDefault();

    const judul = document.getElementById("judul").value.trim();
    const isi = document.getElementById("isi").value.trim();

    if (judul === "" || isi === "") {
        tampilkanPesan("Judul dan isi artikel wajib diisi.", false);
        return;
    }

    try {
        const response = await fetch(POST_URL, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": window.csrfToken
            },
            body: JSON.stringify({
                judul: judul,
                isi: isi
            })
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || "Artikel gagal ditambahkan.");
        }

        tampilkanPesan(hasil.message);
        formArtikel.reset();

        tampilkanArtikel();

    } catch (error) {
        tampilkanPesan(error.message, false);
    }
});

// Mengubah artikel menggunakan PUT
async function editArtikel(artikel) {
    const judulBaru = prompt("Masukkan judul artikel:", artikel.judul);

    if (judulBaru === null) {
        return;
    }

    const isiBaru = prompt("Masukkan isi artikel:", artikel.isi);

    if (isiBaru === null) {
        return;
    }

    if (judulBaru.trim() === "" || isiBaru.trim() === "") {
        alert("Judul dan isi artikel tidak boleh kosong.");
        return;
    }

    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(artikel.id)}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": window.csrfToken
            },
            body: JSON.stringify({
                judul: judulBaru.trim(),
                isi: isiBaru.trim()
            })
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || "Artikel gagal diperbarui.");
        }

        tampilkanPesan(hasil.message);
        tampilkanArtikel();

    } catch (error) {
        tampilkanPesan(error.message, false);
    }
}

// Menghapus artikel menggunakan DELETE
async function hapusArtikel(id) {
    const yakin = confirm("Apakah kamu yakin ingin menghapus artikel ini?");

    if (!yakin) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}?id=${encodeURIComponent(id)}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-Token": window.csrfToken
            }
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || "Artikel gagal dihapus.");
        }

        tampilkanPesan(hasil.message);
        tampilkanArtikel();

    } catch (error) {
        tampilkanPesan(error.message, false);
    }
}

// Jalankan ketika halaman dibuka
tampilkanArtikel();