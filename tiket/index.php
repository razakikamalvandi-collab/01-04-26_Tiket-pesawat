<?php
session_start();
include 'config.php';

$isLoggedIn = isset($_SESSION['user']);
$hasil = false;

if (isset($_POST['simpan'])) {

    // VALIDASI INPUT
    if (
        empty($_POST['nama']) ||
        empty($_POST['maskapai']) ||
        empty($_POST['kelas']) ||
        empty($_POST['jumlah'])
    ) {
        echo "<script>alert('Semua field wajib diisi!');</script>";
    } else {

        $nama = $_POST['nama'];
        $maskapai_id = $_POST['maskapai'];
        $kelas_id = $_POST['kelas'];
        $jumlah = $_POST['jumlah'];

        // CEK MASKAPAI
        $m_query = $conn->query("SELECT * FROM maskapai WHERE id='$maskapai_id'");
        if ($m_query->num_rows == 0) {
            die("Maskapai tidak valid!");
        }
        $m = $m_query->fetch_assoc();

        // CEK KELAS
        $k_query = $conn->query("SELECT * FROM kelas WHERE id='$kelas_id'");
        if ($k_query->num_rows == 0) {
            die("Kelas tidak valid!");
        }
        $k = $k_query->fetch_assoc();

        // AMBIL DATA
        $pesawat = $m['nama_maskapai'];
        $kelas_nama = $k['nama_kelas'];
        $harga = $k['harga'];

        $total = $harga * $jumlah;

        // SIMPAN (PAKAI USER ID AMAN)
        $user_id = 1; // sementara

        $conn->query("INSERT INTO pemesanan 
            (user_id, nama_pemesan, maskapai_id, kelas_id, harga, jumlah, total)
            VALUES ('$user_id','$nama','$maskapai_id','$kelas_id','$harga','$jumlah','$total')");

        $hasil = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SkyTicket</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            color: #e2e8f0;
        }

        .app {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(15px);
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            animation: fadeIn 0.8s ease;
        }

        .header {
            text-align: center;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            margin: 10px 0;
            background: #020617;
            color: white;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg,#3b82f6,#1d4ed8);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.05);
        }

        .ticket {
            background: linear-gradient(135deg,#1e293b,#0f172a);
            border-radius: 20px;
            padding: 25px;
            position: relative;
        }

        .ticket .row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
        }

        .total {
            margin-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #38bdf8;
        }

        @keyframes fadeIn {
            from {opacity:0; transform:translateY(20px);}
            to {opacity:1; transform:translateY(0);}
        }

    .logout-btn {
        padding: 8px 15px;
        border-radius: 10px;
        background: linear-gradient(135deg,#3b82f6,#1d4ed8);
        color: white;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
        font-weight: 600;
        margin-left: 10px;
        display: inline-block;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .logout-btn:hover {
        transform: scale(1.05);
        background: linear-gradient(135deg,#2563eb,#1e40af);
        box-shadow: 0 5px 20px rgba(59,130,246,0.4);
    }
    </style>
</head>

<body>

<div class="app">


    <!-- HEADER -->
    <div class="card header">
        <h1>✈️ SkyTicket</h1>
        <p>Modern Airline Booking</p>
    </div>

    <!-- GREETING -->
    <div style="text-align:center;margin-bottom:20px;">
        <h4>Halo, <?= $_SESSION['nama'] ?? 'Guest' ?></h4>
    </div>

    <!-- FORM -->
    <div class="card">

        <?php if (!$isLoggedIn): ?>
            <h3>Login</h3>
            <form method="post" action="login.php">
                <input type="text" name="email" placeholder="Email">
                <input type="password" name="password" placeholder="Password">
                <button>Login</button>
            </form>

        <?php else: ?>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3>Pesan Tiket</h3>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
            <form method="post">

                <input type="text" name="nama" placeholder="Nama Pemesan" required>

                <select name="maskapai" required>
    <option value="">-- Pilih Maskapai --</option>
    <?php
    $maskapai = $conn->query("SELECT * FROM maskapai");
    while($m = $maskapai->fetch_assoc()){
        echo "<option value='{$m['id']}'>{$m['nama_maskapai']}</option>";
    }
    ?>
</select>

                <select name="kelas" required>
     <option value="">-- Pilih Kelas --</option>
    <?php
    $kelas = $conn->query("SELECT * FROM kelas");
    while($k = $kelas->fetch_assoc()){
        echo "<option value='{$k['id']}'>{$k['nama_kelas']} - Rp ".number_format($k['harga'])."</option>";
    }
    ?>
</select>

                <input type="number" name="jumlah" placeholder="Jumlah tiket" required>

                <button name="simpan">🎟️ Pesan Tiket</button>

            </form>

        <?php endif; ?>
    </div>

    <!-- E-TICKET -->
    <?php if ($hasil): ?>
    <div class="card ticket">
        <h2>🧾 E-Ticket</h2>

        <div class="row"><span>Nama</span><b><?= $nama ?></b></div>
        <div class="row"><span>Maskapai</span><b><?= $pesawat ?></b></div>
        <div class="row"><span>Kelas</span><b><?= $kelas_nama ?></b></div>
        <div class="row"><span>Harga</span><b>Rp <?= number_format($harga,0,',','.') ?></b></div>
        <div class="row"><span>Jumlah</span><b><?= $jumlah ?></b></div>

        <div class="total">
            Total: Rp <?= number_format($total,0,',','.') ?>
        </div>
    </div>
    <?php endif; ?>

</div>

</body>
</html>