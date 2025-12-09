<?php
include 'koneksi.php';

// Validasi: Cek apakah ada ID di URL
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // --- QUERY AMAN (SECURE) ---
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $koneksi->error);
    }

    $stmt->bind_param("i", $id); // "i" artinya integer
    $stmt->execute();
    
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
    
    // Jika ID tidak ditemukan
    if (!$data) {
        echo "<script>alert('Data mahasiswa tidak ditemukan!');window.location='index.php';</script>";
        exit();
    }
} else {
    // Jika user membuka detail.php tanpa membawa ID
    echo "<script>alert('Silakan pilih mahasiswa terlebih dahulu.');window.location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa - <?php echo htmlspecialchars($data['nama_mahasiswa']); ?></title>
    <style>
        /* CSS Sederhana untuk Tampilan Card */
        body { font-family: sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container {
            background-color: white;
            max-width: 800px;
            margin: auto;
            padding: 20px;
            box-shadow: 0 4px 4px rgba(0,0,0,0.2);
            border-radius: 5px;
            overflow: hidden;
        }
        .bukti-foto {
            float: left;
            width: 40%;
            text-align: center;
            box-sizing: border-box;
            padding-right: 20px;
        }
        .bukti-foto img {
            max-width: 100%;
            border-radius: 4px;
        }
        .info {
            float: right;
            width: 55%;
            box-sizing: border-box;
        }
        .npm {
            color: #d35400;
            font-size: 20px;
            font-weight: bold;
            margin: 8px 0;
        }
        .tombol-kembali {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background-color: #333;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
        }
        .tombol-kembali:hover { background-color: #555; }
        @media (max-width: 600px) {
            .bukti-foto, .info { float: none; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Detail Mahasiswa</h1>
        <hr>
        
        <div class="bukti-foto">
            <img src="gambar/<?php echo htmlspecialchars($data['bukti_foto']); ?>" alt="<?php echo htmlspecialchars($data['nama_mahasiswa']); ?>">
        </div>

        <div class="info">
            <h2><?php echo htmlspecialchars($data['nama_mahasiswa']); ?></h2>
            
            <p class="npm"><?php echo htmlspecialchars($data['npm']); ?></p>
    
            <p><strong>Kelas:</strong> <?php echo htmlspecialchars($data['kelas']); ?></p>
            <p><strong>Status Kehadiran:</strong> <?php echo htmlspecialchars($data['status_kehadiran']); ?></p>
            
            <p><strong>Deskripsi:</strong><br>
            Halaman detail untuk mahasiswa <?php echo htmlspecialchars($data['nama_mahasiswa']); ?>. Anda bisa menampilkan informasi tambahan di sini.
            </p>

            <a href="index.php" class="tombol-kembali">&laquo; Kembali ke Daftar</a>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>