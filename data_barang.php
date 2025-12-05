<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - FEBRILANI HIJAB</title>
    <style>
        body {font-family: Arial, sans-serif; background:#f0f2f5; margin:40px;}
        .container {background:#fff; border:1px solid #ccc; border-radius:8px; padding:20px; box-shadow:0 4px 15px rgba(0,0,0,0.1); max-width:1100px; margin:0 auto;}
        .header {font-weight:bold; font-size:20px; padding:12px 20px; border-bottom:2px solid #000;}
        .navbar {display:flex; justify-content:center; background:#2c3e50; padding:12px 0; margin:20px 0; border-radius:6px; gap:10px; flex-wrap:wrap;}
        .navbar a {color:#ecf0f1; padding:10px 20px; text-decoration:none; font-weight:bold; border-radius:4px;}
        .navbar a:hover {background:#34495e;}
        .navbar a.active {background:#fff; color:#2c3e50;}
        table {width:100%; border-collapse:collapse; margin:20px 0;}
        th, td {border:1px solid #999; padding:12px 10px; text-align:left;}
        th {background:#f0f0f0; font-weight:bold;}
        tr:nth-child(even) {background:#f9f9f9;}
        tr:hover {background:#fffbe6;}
        .action-buttons a {margin:0 8px; text-decoration:none; font-weight:bold;}
        .edit-btn {color:#e67e22;}
        .delete-btn {color:#e74c3c;}
        .footer-actions {margin-top:20px;}
        .btn-tambah {padding:12px 30px; background:#27ae60; color:white; border-radius:6px; font-weight:bold; text-decoration:none;}
        .btn-tambah:hover {background:#219653;}
        .modal {display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;}
        .modal-content {background:white; padding:30px; border-radius:10px; width:500px; max-width:90%; box-shadow:0 10px 30px rgba(0,0,0,0.3);}
        .close {float:right; font-size:28px; cursor:pointer; color:#aaa;}
        .close:hover {color:#000;}
        input, select, button {width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:4px; box-sizing:border-box;}
        button[type="submit"] {background:#27ae60; color:white; font-weight:bold; cursor:pointer;}
    </style>
</head>
<body>
<div class="container">
    <div class="header">Data Barang</div>
    <div class="navbar">
        <a href="beranda.php">Beranda</a>
        <a href="data_barang.php" class="active">Data Barang</a>
        <a href="#">Kategori Barang</a>
        <a href="#">Data Barang Masuk</a>
        <a href="#">Data Barang Keluar</a>
        <a href="#">Laporan</a>
    </div>

    <table id="tabelBarang">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <div class="footer-actions">
        <a href="#" id="btnTambah" class="btn-tambah">+ Baru</a>
    </div>
</div>

<!-- Modal -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <span class="close">×</span>
        <h2 id="modalTitle">Tambah Barang Baru</h2>
        <form id="formBarang">
            <input type="text" id="kode" placeholder="Kode Barang (contoh: HJ-001)" required>
            <input type="text" id="nama" placeholder="Nama Barang" required>
            <select id="kategori" required>
                <option value="">Pilih Kategori</option>
                <option>Hijab Segi Empat</option>
                <option>Hijab Pashmina</option>
                <option>Hijab Instan</option>
                <option>Inner & Aksesoris</option>
            </select>
            <input type="number" id="harga" placeholder="Harga Jual" required>
            <input type="number" id="stok" placeholder="Stok Awal" required>
            <button type="submit">Simpan Barang</button>
        </form>
    </div>
</div>

<script>
    // === BERSIHKAN DATA LAMA YANG RUSAK (sekali jalan saja) ===
    if (localStorage.getItem("febrilani_barang")) {
        localStorage.removeItem("febrilani_barang");
        location.reload();
    }

    const modal = document.getElementById("modalForm");
    const btnTambah = document.getElementById("btnTambah");
    const closeBtn = document.querySelector(".close");
    const form = document.getElementById("formBarang");
    const tbody = document.querySelector("#tabelBarang tbody");
    const KEY = "febrilani_barang_ok";

    // Load data dari localStorage
    function load() {
        const data = localStorage.getItem(KEY);
        if (data) tbody.innerHTML = data;
        nomor();
    }

    // Simpan ke localStorage
    function save() {
        localStorage.setItem(KEY, tbody.innerHTML);
    }

    // Nomor urut otomatis
    function nomor() {
        tbody.querySelectorAll("tr").forEach((tr, i) => {
            tr.cells[0].textContent = i + 1;
        });
    }

    // FUNGSI PENTING: Beritahu beranda.php bahwa stok berubah
    function triggerDashboardUpdate() {
        // Custom event (langsung update di tab ini juga)
        window.dispatchEvent(new Event('febrilani_stok_updated'));

        // Paksa storage event untuk tab lain
        localStorage.setItem('trigger_dashboard', Date.now());
        localStorage.removeItem('trigger_dashboard');
    }

    // Buka modal tambah
    btnTambah.onclick = e => {
        e.preventDefault();
        form.reset();
        document.getElementById("modalTitle").textContent = "Tambah Barang Baru";
        modal.style.display = "flex";
    };

    // Tutup modal
    closeBtn.onclick = () => modal.style.display = "none";
    window.onclick = e => { if (e.target === modal) modal.style.display = "none"; };

    // SIMPAN / TAMBAH BARANG BARU
    form.onsubmit = e => {
        e.preventDefault();
        const kode = document.getElementById("kode").value.trim();
        const nama = document.getElementById("nama").value.trim();
        const kat = document.getElementById("kategori").value;
        const hrg = parseInt(document.getElementById("harga").value) || 0;
        const stk = document.getElementById("stok").value;

        if (!kode || !nama || !kat || hrg === 0 || !stk) {
            alert("Harap isi semua kolom!");
            return;
        }

        const tr = document.createElement("tr");
        tr.innerHTML = `<td></td>
                        <td>${kode}</td>
                        <td>${nama}</td>
                        <td>${kat}</td>
                        <td>Rp ${hrg.toLocaleString('id-ID')}</td>
                        <td>${stk}</td>
                        <td class="action-buttons">
                            <a href="#" class="edit-btn">Edit</a> 
                            <a href="#" class="delete-btn">Delete</a>
                        </td>`;

        tbody.appendChild(tr);
        nomor();
        save();
        modal.style.display = "none";
        form.reset();

        // UPDATE LANGSUNG DI BERANDA!
        triggerDashboardUpdate();
    };

    // KLIK EDIT ATAU DELETE
    tbody.onclick = e => {
        e.preventDefault();
        const t = e.target;

        if (t.classList.contains("edit-btn")) {
            const r = t.closest("tr");
            document.getElementById("modalTitle").textContent = "Edit Barang";
            document.getElementById("kode").value = r.cells[1].textContent;
            document.getElementById("nama").value = r.cells[2].textContent;
            document.getElementById("kategori").value = r.cells[3].textContent;
            document.getElementById("harga").value = r.cells[4].textContent.replace(/[^0-9]/g, "");
            document.getElementById("stok").value = r.cells[5].textContent;

            r.remove();
            nomor();
            save();
            modal.style.display = "flex";

            triggerDashboardUpdate(); // stok berubah → update beranda
        }

        if (t.classList.contains("delete-btn")) {
            if (confirm("Yakin ingin menghapus barang ini?")) {
                t.closest("tr").remove();
                nomor();
                save();

                triggerDashboardUpdate(); // stok berubah → update beranda
            }
        }
    };

    // Jalankan saat halaman dibuka
    window.onload = load;
</script>
</body>
</html>