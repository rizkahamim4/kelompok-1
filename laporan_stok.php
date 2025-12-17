<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Stok - FEBRILANI HIJAB</title>

<!-- jsPDF + autoTable CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<style>

    /* ===== GLOBAL PAGE ===== */
    body {
        font-family: Arial, sans-serif;
        background:#eef1f6;
        margin: 40px;
    }

    .container {
        background:#fff;
        border-radius:10px;
        padding:25px;
        box-shadow:0 5px 20px rgba(0,0,0,0.12);
        max-width:1200px;
        margin:auto;
    }

    /* ===== HEADER & NAV ===== */
    .header {
        font-size:24px;
        font-weight:bold;
        padding-bottom:10px;
        border-bottom:3px solid #34495e;
    }

    .navbar {
        display:flex;
        justify-content:center;
        gap:10px;
        background:#34495e;
        padding:12px;
        margin-top:20px;
        border-radius:6px;
        flex-wrap:wrap;
    }
    .navbar a {
        color:#ecf0f1;
        padding:10px 20px;
        text-decoration:none;
        border-radius:4px;
        font-weight:bold;
    }
    .navbar a.active {
        background:white;
        color:#34495e;
    }
    .navbar a:hover { background:#2c3e50; }

    /* ===== LAPORAN STOK BOX ===== */
    .laporan-box {
        margin-top:30px;
        padding:20px;
        border:2px solid #000;
        border-radius:8px;
        background:#fafafa;
    }

    .judul-laporan {
        font-size:22px;
        font-weight:bold;
        border-bottom:3px solid #000;
        display:inline-block;
        padding-bottom:5px;
    }

    .header-line {
        height:35px;
        border-bottom:3px solid #000;
        margin:20px 0 35px;
    }

    /* ===== TABEL ===== */
    .tabel-container {
        border:2px solid #000;
        border-radius:5px;
        padding:10px;
        background:white;
    }

    table {
        width:100%;
        border-collapse:collapse;
        margin-top:10px;
    }

    th, td {
        border:2px solid #000;
        padding:8px;
        text-align:center;
        font-size:14px;
    }

    th {
        background:#f3f3f3;
        font-weight:bold;
    }

    /* ===== BUTTON PDF ===== */
    .btn-area {
        text-align:right;
        margin-top:20px;
    }
    .btn-pdf {
        padding:12px 25px;
        background:#27ae60;
        border:none;
        font-size:16px;
        color:white;
        border-radius:30px;
        cursor:pointer;
        font-weight:bold;
        box-shadow:0 3px 8px rgba(0,0,0,0.2);
    }
    .btn-pdf:hover { background:#1e8f4a; }

</style>
</head>

<body>

<div class="container">

    <div class="header">Laporan Stok</div>

    <div class="navbar">
        <a href="beranda.php">Beranda</a>
        <a href="data_barang.php">Data Barang</a>
        <a href="kategori.php">Kategori Barang</a>
        <a href="data_barang_masuk.php">Data Barang Masuk</a>
        <a href="data_barang_keluar.php">Data Barang Keluar</a>
        <a href="laporan_stok.php" class="active">Laporan</a>
    </div>

    <!-- ========= LAPORAN STOK ========= -->
    <div class="laporan-box">

        <div class="tabel-container">
            <table id="tabelLaporan">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok Awal</th>
                        <th>Stok Masuk</th>
                        <th>Stok Keluar</th>
                        <th>Stok Akhir</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="btn-area">
            <button class="btn-pdf" onclick="unduhPDF()">📄 Unduh PDF</button>
        </div>
    </div>

</div>

<script>

/* ============================================
   AMBIL DATA DARI localStorage (Data Barang)
   ============================================ */

const KEY = "febrilani_barang_ok";
const tbody = document.querySelector("#tabelLaporan tbody");

function loadLaporan() {
    const data = localStorage.getItem(KEY);
    if (data) {
        tbody.innerHTML = data;
        urut();
    }
}

function urut() {
    tbody.querySelectorAll("tr").forEach((tr, i) => {
        tr.cells[0].textContent = i + 1;
    });
}

window.onload = loadLaporan;

/* ============================================
   GENERATE PDF MENGGUNAKAN jsPDF + autoTable
   ============================================ */

function unduhPDF() {
    const { jsPDF } = window.jspdf;

    const doc = new jsPDF({
        orientation: "landscape",
        unit: "pt",
        format: "a4"
    });

    doc.setFontSize(16);
    doc.text("LAPORAN STOK - FEBRILANI HIJAB", 40, 40);

    doc.autoTable({
        html: "#tabelLaporan",
        startY: 60,
        theme: "grid",
        headStyles: { fillColor: [60, 60, 60] },
        styles: { fontSize: 10, cellPadding: 4 },
        tableWidth: "auto"
    });

    doc.save("Laporan_Stok.pdf");
}

</script>

</body>
</html>
