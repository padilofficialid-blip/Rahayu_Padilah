<<!DOCTYPE html>
<html>
<head>
    <title>Tambah Absensi Mahasiswa UKRI</title>
    <style>
        /* Global Styling */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e9eef7; /* Light off-blue background */
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Start from the top */
            padding-top: 50px;
            min-height: 100vh;
        }

        /* Container untuk Formulir */
        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            width: 100%;
            max-width: 500px; /* Lebar maksimal agar tidak terlalu lebar */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); /* Shadow yang jelas */
            border-top: 5px solid #4285f4; /* Garis biru cerah di atas */
        }

        /* Judul Formulir */
        .form-container h1 {
            text-align: center;
            color: #001f4d; /* Warna biru tua */
            margin-bottom: 30px;
            font-size: 1.8em;
            border-bottom: 2px solid #dcdfe6;
            padding-bottom: 10px;
        }

        /* Label Input */
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a498c; /* Biru sedang */
            font-size: 1em;
        }

        /* Input Fields (Text, Number, File) dan Select */
        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #c8d3e6;
            border-radius: 6px;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #f9fbfd;
        }

        /* Efek Focus pada Input */
        input:focus, select:focus {
            border-color: #4285f4; /* Garis fokus biru cerah */
            box-shadow: 0 0 8px rgba(66, 133, 244, 0.4);
            outline: none;
        }

        /* Tombol Submit */
        button[type="submit"] {
            /* Gradien Tombol Mirip Header */
            background: linear-gradient(90deg, #4285f4 0%, #007bff 100%); 
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 1.1em;
            font-weight: 700;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
        }

        button[type="submit"]:hover {
            background: linear-gradient(90deg, #007bff 0%, #4285f4 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        /* Kembali ke Halaman Utama */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #4285f4;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Tambah Data Absensi Mahasiswa</h1>
        <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
            
            <label for="nama_mahasiswa">Nama Mahasiswa</label>
            <input type="text" id="nama_mahasiswa" name="nama_mahasiswa" required>

            <label for="npm">NPM</label>
            <input type="number" id="npm" name="npm" required>

            <label for="kelas">Kelas</label>
            <input type="text" id="kelas" name="kelas" required>

            <label for="status_kehadiran">Status Kehadiran</label>
            <select id="status_kehadiran" name="status_kehadiran" required>
                <option value="" disabled selected>Pilih Status...</option>
                <option value="Hadir">Hadir</option>
                <option value="Tidak Hadir">Tidak Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
            </select>

            <label for="bukti_foto">Bukti Foto</label>
            <input type="file" id="bukti_foto" name="bukti_foto" accept="image/*" required>

            <button type="submit">Simpan Data Absensi</button>
        </form>
        <a href="index.php" class="back-link">← Kembali ke Daftar Absensi</a>
    </div>
</body>
</html>