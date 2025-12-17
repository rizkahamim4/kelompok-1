<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang Keluar</title>

<style>
    body {font-family: Arial; background:#eef1f7; margin:0; padding:20px;}
    .container {background:#fff; padding:20px; border-radius:10px; max-width:1100px; margin:auto; box-shadow:0 3px 10px rgba(0,0,0,0.1);}
    table {width:100%; border-collapse:collapse; margin-top:20px;}
    th, td {border:1px solid #999; padding:10px;}
    th {background:#f0f0f0;}
    .btn {padding:10px 20px; background:#27ae60; color:#fff; text-decoration:none; border-radius:5px; cursor:pointer;}
    .action a {margin-right:10px; font-weight:bold; cursor:pointer;}
    .edit {color:#e67e22;}
    .hapus {color:#e74c3c;}

    /* Navbar */
    .navbar {
        display:flex;
        justify-content:center;
        background:#2c3e50;
        padding:12px 0;
        margin:20px 0;
        border-radius:6px;
        gap:10px;
        flex-wrap:wrap;
    }
    .navbar a {
        color:#ecf0f1;
        padding:10px 20px;
        text-decoration:none;
        font-weight:bold;
        border-radius:4px;
    }
    .navbar a:hover {background:#34495e;}
    .navbar a.active {background:#fff; color:#2c3e50;}

    /* MODAL */
    .modal {
        display:none;
        position:fixed;
        left:0; top:0;
        width:100%; height:100%;
        background:rgba(0,0,0,0.4);
        justify-content:center;
        align-items:center;
        padding:10px;
    }

    .modal-content {
        background:white;
        padding:25px;
        width:420px;
        border-radius:12px;
        box-shadow:0 5px 15px rgba(0,0,0,0.3);
        animation: fadeIn 0.2s ease-in;
    }

    @keyframes fadeIn {
        from {opacity:0; transform:scale(0.95);}
        to {opacity:1; transform:scale(1);}
    }

    .modal-content h3 {
        margin-top:0;
        text-align:center;
        margin-bottom:20px;
        color:#2c3e50;
    }

    .form-group {
        margin-bottom:15px;
    }

    .form-group label {
        font-weight:bold;
        display:block;
        margin-bottom:6px;
    }

    .form-group input {
        width:100%;
        padding:10px;
        border:1px solid #ccc;
        border-radius:6px;
        font-size:14px;
    }

    #btnSimpan {
        width:100%;
        padding:12px;
        margin-top:10px;
        font-size:16px;
    }
</style>

</head>
<body>

<div class="container">
    <h2>Data Barang Keluar</h2>

    <div class="navbar">
        <a href="beranda.php">Beranda</a>
        <a href="data_barang.php">Data Barang</a>
        <a href="kategori.php">Kategori Barang</a>
        <a href="data_barang_masuk.php">Data Barang Masuk</a>
        <a href="data_barang_keluar.php" class="active">Data Barang Keluar</a>
        <a href="laporan.php">Laporan</a>
    </div>

    <a class="btn" id="btnTambah">+ Tambah Barang</a>

    <table id="tabelKeluar">
        <thead>
            <tr>
                <th>No</th>
                <th>id keluar</th>
                <th>id barang</th>
                <th>jumlah</th>
                <th>tanggal keluar</th>
                <th>keterangan</th>
                <th>aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-content">
        <h3 id="modalTitle">Tambah Barang</h3>

        <div class="form-group">
            <label>id keluar</label>
            <input type="text" id="id_keluar">
        </div>

        <div class="form-group">
            <label>id barang</label>
            <input type="text" id="id_barang">
        </div>

        <div class="form-group">
            <label>jumlah</label>
            <input type="number" id="jumlah">
        </div>

        <div class="form-group">
            <label>tanggal keluar</label>
            <input type="date" id="tanggal_keluar">
        </div>

        <div class="form-group">
            <label>keterangan</label>
            <input type="text" id="keterangan">
        </div>

        <button id="btnSimpan" class="btn">Simpan</button>
    </div>
</div>

<script>
/* ==========================
      KONFIGURASI
========================== */
const KEY_BARANG = "febrilani_barang_ok";
const KEY_KELUAR = "febrilani_barang_keluar_ok";

const tbodyKeluar = document.querySelector("#tabelKeluar tbody");
const modal = document.getElementById("modal");

let editIndex = -1;

/* ==========================
      LOAD DATA
========================== */
function loadKeluar() {
    const data = localStorage.getItem(KEY_KELUAR);
    tbodyKeluar.innerHTML = data || "";
    nomor();
}

/* ==========================
      SIMPAN
========================== */
function saveKeluar() {
    localStorage.setItem(KEY_KELUAR, tbodyKeluar.innerHTML);
}

function nomor() {
    tbodyKeluar.querySelectorAll("tr").forEach((tr, i) => {
        tr.cells[0].textContent = i + 1;
    });
}

/* ==========================
      UPDATE STOK
========================== */
function updateStok(idBarang, perubahan) {
    const temp = document.createElement("tbody");
    temp.innerHTML = localStorage.getItem(KEY_BARANG) || "";

    temp.querySelectorAll("tr").forEach(tr => {
        if (tr.cells[1].textContent.trim() === idBarang.trim()) {

            let stok = parseInt(tr.cells[5].textContent) || 0;
            stok += perubahan;
            if (stok < 0) stok = 0;

            tr.cells[5].textContent = stok;
        }
    });

    localStorage.setItem(KEY_BARANG, temp.innerHTML);
    window.dispatchEvent(new Event("febrilani_stok_updated"));
}

/* ==========================
      TAMBAH DATA
========================== */
document.getElementById("btnTambah").onclick = () => {

    editIndex = -1;
    modal.style.display = "flex";
    modalTitle.textContent = "Tambah Barang Keluar";

    id_keluar.value = "";
    id_barang.value = "";
    jumlah.value = "";
    tanggal_keluar.value = "";
    keterangan.value = "";
};

/* ==========================
      SIMPAN DATA (ADD / EDIT)
========================== */
btnSimpan.onclick = () => {

    let idKeluar = id_keluar.value.trim();
    let idBarang = id_barang.value.trim();
    let jumlahVal = parseInt(jumlah.value);
    let tanggalVal = tanggal_keluar.value;
    let ketVal = keterangan.value.trim();

    if (!idKeluar || !idBarang || !jumlahVal || !tanggalVal) {
        alert("Harap isi semua data!");
        return;
    }

    if (editIndex === -1) {

        const tr = document.createElement("tr");

        tr.innerHTML = `
            <td></td>
            <td>${idKeluar}</td>
            <td>${idBarang}</td>
            <td>${jumlahVal}</td>
            <td>${tanggalVal}</td>
            <td>${ketVal}</td>
            <td class="action">
                <a class="edit">Edit</a>
                <a class="hapus">Hapus</a>
            </td>
        `;

        tbodyKeluar.appendChild(tr);
        updateStok(idBarang, jumlahVal);

    } else {

        const tr = tbodyKeluar.children[editIndex];
        let jumlahLama = parseInt(tr.cells[3].textContent);

        tr.cells[1].textContent = idKeluar;
        tr.cells[2].textContent = idBarang;
        tr.cells[3].textContent = jumlahVal;
        tr.cells[4].textContent = tanggalVal;
        tr.cells[5].textContent = ketVal;

        updateStok(idBarang, jumlahVal - jumlahLama);
    }

    saveKeluar();
    nomor();
    modal.style.display = "none";
};

/* ==========================
      EDIT / HAPUS
========================== */
tbodyKeluar.onclick = (e) => {

    const tr = e.target.closest("tr");
    const index = [...tbodyKeluar.children].indexOf(tr);

    if (e.target.classList.contains("edit")) {

        editIndex = index;

        modal.style.display = "flex";
        modalTitle.textContent = "Edit Barang Keluar";

        id_keluar.value = tr.cells[1].textContent;
        id_barang.value = tr.cells[2].textContent;
        jumlah.value = tr.cells[3].textContent;
        tanggal_keluar.value = tr.cells[4].textContent;
        keterangan.value = tr.cells[5].textContent;

    } else if (e.target.classList.contains("hapus")) {

        let idBarang = tr.cells[2].textContent;
        let jumlahVal = parseInt(tr.cells[3].textContent);

        if (confirm("Hapus data ini?")) {
            updateStok(idBarang, -jumlahVal);
            tr.remove();
            saveKeluar();
            nomor();
        }
    }
};

/* ==========================
      CLOSE MODAL
========================== */
window.onclick = e => {
    if (e.target === modal) modal.style.display = "none";
};

/* ==========================
      START
========================== */
loadKeluar();
</script>

</body>
</html>
