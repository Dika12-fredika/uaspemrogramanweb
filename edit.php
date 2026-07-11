<?php
// Menyambungkan ke file koneksi database
include_once("config.php");

// Mengecek apakah form dikirim untuk update data
if(isset($_POST['update']))
{   
    $id = mysqli_real_escape_string($mysqli, $_POST['id']);
    $nama_alat = mysqli_real_escape_string($mysqli, $_POST['nama_alat']);
    $tahun = mysqli_real_escape_string($mysqli, $_POST['tahun']);
    $merek = mysqli_real_escape_string($mysqli, $_POST['merek']);
    $lokasi = mysqli_real_escape_string($mysqli, $_POST['lokasi']);
        
    // Update data ke database
    $result = mysqli_query($mysqli, "UPDATE alat SET nama_alat='$nama_alat', tahun='$tahun', merek='$merek', lokasi='$lokasi' WHERE id=$id");
    
    // Mengalihkan kembali ke halaman utama setelah sukses update
    header("Location: index.php");
    exit;
}
?>
<?php
// Mengambil id dari URL
$id = $_GET['id'];

// Mengambil data lama berdasarkan id
$result = mysqli_query($mysqli, "SELECT * FROM alat WHERE id=$id");

while($user_data = mysqli_fetch_array($result))
{
    $nama_alat = $user_data['nama_alat'];
    $tahun = $user_data['tahun'];
    $merek = $user_data['merek'];
    $lokasi = $user_data['lokasi'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alat</title>
    <style type="text/css">
        /* Reset & Background Halaman (Ganti ke Abu-Abu Gelap) */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2b2d31; 
            color: #f2f3f5;
            padding: 40px;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Container Pembungkus Atas (Judul & Identitas) */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            width: 100%;
            max-width: 600px;
            margin-bottom: 30px;
        }

        h2 {
            color: #ffffff;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }
        .subtitle {
            color: #b5bac1;
            font-size: 14px;
        }

        /* Kotak Identitas Mahasiswa */
        .identity-box {
            background-color: #1e1f22;
            border-left: 4px solid #ff7900;
            padding: 8px 14px;
            border-radius: 0 6px 6px 0;
            text-align: right;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .identity-name {
            font-weight: bold;
            color: #ffffff;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .identity-nim {
            color: #ff7900;
            font-size: 11px;
            margin-top: 2px;
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
        }

        /* Card Pembungkus Form */
        .form-card {
            background-color: #1e1f22;
            width: 100%;
            max-width: 600px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
            box-sizing: border-box;
        }

        /* Grup Input Form */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #dbdee1;
            font-size: 14px;
            font-weight: 600;
        }

        /* Desain Kolom Input Text */
        .form-control {
            width: 100%;
            background-color: #2b2d31;
            border: 1px solid #35373c;
            color: #ffffff;
            padding: 12px 16px;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            border-color: #ff7900;
        }

        /* Baris Tombol */
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        /* Tombol Update */
        .btn-update {
            flex: 2;
            background-color: #ff7900;
            color: #1e1f22;
            border: none;
            padding: 12px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 121, 0, 0.15);
        }
        .btn-update:hover {
            background-color: #ff9533;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 121, 0, 0.3);
        }

        /* Tombol Kembali / Home */
        .btn-back {
            flex: 1;
            background-color: transparent;
            color: #b5bac1;
            border: 1px solid #35373c;
            padding: 12px;
            border-radius: 6px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            box-sizing: border-box;
        }
        .btn-back:hover {
            background-color: #35373c;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <!-- Bagian Atas: Judul & Informasi Mahasiswa -->
    <div class="header-top">
        <div>
            <h2>Edit Alat</h2>
            <div class="subtitle">Perbarui Informasi Alat Elektromedis</div>
        </div>
        <div class="identity-box">
            <div class="identity-name">SILVERIUS FREDERIKA PRASTIKA</div>
            <div class="identity-nim">2202505069</div>
        </div>
    </div>

    <!-- Kotak Form Card -->
    <div class="form-card">
        <form name="update_alat" method="post" action="edit.php">
            
            <div class="form-group">
                <label for="nama_alat">Nama Alat</label>
                <input type="text" id="nama_alat" name="nama_alat" class="form-control" value="<?php echo htmlspecialchars($nama_alat); ?>" required>
            </div>

            <div class="form-group">
                <label for="tahun">Tahun</label>
                <input type="text" id="tahun" name="tahun" class="form-control" value="<?php echo htmlspecialchars($tahun); ?>" required>
            </div>

            <div class="form-group">
                <label for="merek">Merek</label>
                <input type="text" id="merek" name="merek" class="form-control" value="<?php echo htmlspecialchars($merek); ?>" required>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" class="form-control" value="<?php echo htmlspecialchars($lokasi); ?>" required>
            </div>

            <!-- Menyimpan ID Tersembunyi -->
            <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">

            <div class="btn-group">
                <a href="index.php" class="btn-back">Kembali</a>
                <button type="submit" name="update" class="btn-update">Simpan Perubahan</button>
            </div>

        </form>
    </div>

</body>
</html>