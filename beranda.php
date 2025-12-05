<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beranda - FEBRILANI HIJAB</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body{margin:0;font-family:Arial;background:#eef1f7;}
    .sidebar{width:230px;height:100vh;background:#1e2a38;position:fixed;top:0;left:0;padding-top:20px;color:white;}
    .sidebar h2{text-align:center;margin-bottom:30px;font-size:24px;color:#4fc3f7;}
    .sidebar a{display:block;padding:14px 20px;color:#cfd8dc;text-decoration:none;font-size:16px;}
    .sidebar a.active,.sidebar a:hover{background:#263445;color:white;font-weight:bold;}
    .navbar{margin-left:230px;height:60px;background:#2196F3;display:flex;align-items:center;justify-content:space-between;padding:0 30px;color:white;font-size:18px;}
    .content{margin-left:250px;padding:30px;}
    .welcome{background:white;padding:20px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.1);margin-bottom:25px;font-size:18px;}
    .card{width:240px;height:140px;border-radius:12px;padding:20px;color:white;display:inline-block;margin:12px;position:relative;box-shadow:0 6px 15px rgba(0,0,0,0.2);transition:0.3s;}
    .card:hover{transform:translateY(-8px);}
    .card i{position:absolute;right:15px;top:15px;font-size:50px;opacity:0.3;}
    .card .angka{font-size:36px;font-weight:bold;margin-top:10px;}
    .card .judul{font-size:18px;margin-top:8px;font-weight:bold;}
    .card a{position:absolute;bottom:15px;right:15px;font-size:26px;color:white;text-decoration:none;}
</style>
</head>
<body>
<div class="sidebar">
    <h2>FEBRILANI HIJAB</h2>
    <a href="beranda.php" class="active">Beranda</a>
    <a href="data_barang.php">Data Barang</a>
    <a href="kategori.php">Kategori Barang</a>
    <a href="barang_masuk.php">Data Barang Masuk</a>
    <a href="barang_keluar.php">Data Barang Keluar</a>
    <a href="laporan_stok.php">Laporan Stok</a>
</div>

<div class="navbar">
    <div>Beranda</div>
    <div>Admin</div>
</div>

<div class="content">
    <div class="welcome"><strong>Selamat Datang di Aplikasi Pengelolaan Stok Hijab FEBRILANI</strong></div>
   
    <div class="card" style="background:#2196F3;">
        <i class="fa fa-box"></i>
        <div class="angka" id="total">0</div>
        <div class="judul">Total Barang</div>
        <a href="data_barang.php"><i class="fas fa-arrow-right"></i></a>
    </div>
   
    <div class="card" id="cardAman">
        <i class="fa fa-check-circle"></i>
        <div class="angka" id="aman">0</div>
        <div class="judul">Stok Aman</div>
    </div>
   
    <div class="card" id="cardMenipis">
        <i class="fa fa-exclamation-triangle"></i>
        <div class="angka" id="menipis">0</div>
        <div class="judul">Stok Menipis</div>
    </div>
   
    <div class="card" id="cardHabis">
        <i class="fa fa-times-circle"></i>
        <div class="angka" id="habis">0</div>
        <div class="judul">Stok Habis</div>
    </div>
</div>

<script>
    // KEY HARUS SAMA DENGAN YANG DI data_barang.php !!!
    const KEY = "febrilani_barang_ok";

    function updateDashboard() {
        const savedHTML = localStorage.getItem(KEY) || "";
        const temp = document.createElement("tbody");
        temp.innerHTML = savedHTML;

        let total = 0;
        let aman = 0;
        let menipis = 0;
        let habis = 0;

        temp.querySelectorAll("tr").forEach(tr => {
            const stokText = tr.cells[5]?.textContent || "0";
            const stok = parseInt(stokText) || 0;
            total++;
            if (stok > 20) aman++;
            else if (stok > 0 && stok <= 20) menipis++;
            else if (stok === 0) habis++;
        });

        document.getElementById('total').textContent = total;
        document.getElementById('aman').textContent = aman;
        document.getElementById('menipis').textContent = menipis;
        document.getElementById('habis').textContent = habis;

        // WARNA LANGSUNG MUNCUL!
        document.getElementById('cardAman').style.background     = aman > 0 ? '#4CAF50' : '#95a5a6';
        document.getElementById('cardMenipis').style.background  = menipis > 0 ? '#FF9800' : '#95a5a6';
        document.getElementById('cardHabis').style.background    = habis > 0 ? '#F44336' : '#95a5a6';
    }

    // Update saat buka halaman
    updateDashboard();

    // Update setiap 1 detik (pasti langsung muncul)
    setInterval(updateDashboard, 1000);

    // Tangkap trigger dari halaman lain (data_barang.php)
    window.addEventListener('storage', () => updateDashboard());
    window.addEventListener('febrilani_stok_updated', updateDashboard);
</script>
</body>
</html>