<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Absensi UKRI</title>
    <style>
        /* Global Styling */
        body {
            font-family: 'Poppins', sans-serif; /* Menggunakan font yang lebih modern */
            margin: 0;
            padding: 0;
            background-color: #e9eef7; /* Light off-blue background */
        }
        
        /* --- FUTURISTIC HEADER STYLING --- */
        .header-container {
            /* Gradien Biru Tua ke Ungu (Modern Tech Vibe) */
            font-weight: 700;
            font-weight: 700;
            background: linear-gradient(135deg, #1a498c 0%, #1a498c 100%); 
            color: #ffffff;
            padding: 30px 50px; 
            margin-bottom: 30px;
            
            /* Efek Neon/Glow pada tepi bawah */
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4), 0 0 20px rgba(66, 133, 244, 0.5); 
            
            text-align: center;
            border-bottom: 8px solid #4285f4; /* Garis pemisah biru cerah */
        }

        .header-container h1 {
            font-size: 2.5em;
            margin: 0;
            font-weight: 700;
            letter-spacing: 2px;
            /* Efek Tekstual */
            text-transform: uppercase;
            text-shadow: 0 0 5px #4285f4, 0 0 10px #4285f4; 
        }

        .header-container p {
            font-size: 1.1em;
            margin-top: 5px;
            opacity: 0.8;
        }
        /* ---------------------------------- */

        .content {
            margin: 20px;
            padding: 0 20px;
        }

        /* Tombol Tambah Lebih Mencolok */
        a.tambah-btn {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 12px 25px;
            margin-bottom: 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        a.tambah-btn:hover {
            background-color: #1e7e34;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }

        /* Tabel Styling */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15); /* Shadow lebih tebal */
            background-color: white;
            border-radius: 10px;
            overflow: hidden; /* Penting untuk radius di tabel */
        }

        th, td {
            border: 1px solid #dcdfe6;
            padding: 15px 10px; /* Padding lebih besar */
            text-align: center;
            font-size: 0.95em;
        }

        th {
            background-color: #007bff; 
            color: white;
            font-weight: 700;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f6f8fa; /* Light grey for zebra */
        }

        tr:hover {
            background-color: #cce5ff; /* Efek hover biru muda */
            cursor: pointer;
        }

        img {
            border-radius: 6px;
            width: 90px; 
            height: 60px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        img:hover {
            transform: scale(1.05); /* Zoom in effect on hover */
        }

        td a {
            margin: 0 5px;
            color: #007bff;
            font-weight: 600;
        }

        td a:hover {
            color: #0056b3;
            text-decoration: underline;
        }
    </style>
    </head>

<body>
    <div class="header-container">
        <h1>ABSENSI MAHASISWA</h1>
        <p>UNIVERSITAS KEBANGSAAN REPUBLIK INDONESIA</p>
    </div>

    <div class="content">
        <a href="tambah.php" class="tambah-btn">➕ Tambah Mahasiswa Baru</a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>NPM</th>
                    <th>Status Kehadiran</th>
                    <th>Bukti Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $query = "SELECT * FROM absensi_ukri ORDER BY id ASC";
                $result = mysqli_query($koneksi, $query);
                $no = 1;

                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= htmlspecialchars($row['nama_mahasiswa']); ?></td>
                    <td><?= htmlspecialchars($row['npm']); ?></td>
                    <td><?= htmlspecialchars($row['status_kehadiran']); ?></td>

                    <td>
                        <img src="gambar/<?= htmlspecialchars($row['bukti_foto']); ?>" 
                             alt="Foto Bukti Absensi">
                    </td>

                    <td>
                        <a href="detail.php?id=<?= $row['id']; ?>">Detail</a> |
                        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
                        <a href="hapus.php?id=<?= $row['id']; ?>" 
                           onclick="return confirm('Yakin hapus data ini? Tindakan ini tidak dapat dibatalkan.')">Hapus</a>
                    </td>
                </tr>
                <?php
                        $no++;
                    }
                } else {
                    echo '<tr><td colspan="6">Data absensi masih kosong. Silakan tambahkan data baru.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>