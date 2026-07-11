<?php
// Menyambungkan ke file koneksi database
include_once("config.php");

// Logika Pencarian
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($mysqli, $_GET['search']);
    // Mencari berdasarkan nama_alat, merek, atau lokasi
    $query = "SELECT * FROM alat WHERE 
              nama_alat LIKE '%$search%' OR 
              merek LIKE '%$search%' OR 
              lokasi LIKE '%$search%' 
              ORDER BY id DESC";
} else {
    $query = "SELECT * FROM alat ORDER BY id DESC";
}

$result = mysqli_query($mysqli, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sim Rs</title>
    <style type="text/css">
        /* Reset & Background Halaman */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2b2d31; 
            color: #f2f3f5;
            padding: 40px;
            margin: 0;
        }

        /* Struktur Flexbox Atas (Judul vs Identitas Mahasiswa) */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            max-width: 1200px;
            margin-bottom: 25px;
        }

        /* Judul */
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

        /* Kotak Identitas Mahasiswa (Pojok Kanan Atas) */
        .identity-box {
            background-color: #1e1f22;
            border-left: 4px solid #ff7900;
            padding: 10px 18px;
            border-radius: 0 6px 6px 0;
            text-align: right;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .identity-name {
            font-weight: bold;
            color: #ffffff;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        .identity-nim {
            color: #ff7900;
            font-size: 13px;
            margin-top: 2px;
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
        }

        /* Struktur Baris Tombol & Pencarian */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin-bottom: 25px;
        }

        /* Desain Tombol Tambah Alat */
        .btn-tambah {
            display: inline-block;
            background-color: #ff7900;
            color: #1e1f22;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 121, 0, 0.2);
        }
        .btn-tambah:hover {
            background-color: #ff9533;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 121, 0, 0.4);
        }

        /* Komponen Form Pencarian */
        .search-form {
            display: flex;
            gap: 8px;
        }
        .search-input {
            background-color: #1e1f22;
            border: 1px solid #35373c;
            color: #ffffff;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            width: 260px;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-input:focus {
            border-color: #ff7900;
        }
        .btn-search {
            background-color: #35373c;
            color: #ffffff;
            border: 1px solid #4e5058;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }
        .btn-search:hover {
            background-color: #ff7900;
            color: #1e1f22;
            border-color: #ff7900;
        }
        .btn-reset {
            background-color: transparent;
            color: #b5bac1;
            border: 1px solid #35373c;
            padding: 10px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }
        .btn-reset:hover {
            color: #ff4a4a;
            border-color: #ff4a4a;
        }

        /* Wadah Penampung Tabel */
        .table-container {
            width: 100%;
            max-width: 1200px;
            overflow-x: auto;
            background-color: #1e1f22; 
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        }

        /* Desain Tabel Utama */
        .styled-table {
            border-collapse: collapse;
            width: 100%;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Header Tabel */
        .styled-table th {
            background-color: #ff7900;
            color: #1e1f22;
            text-align: left;
            padding: 15px 20px;
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Isi Sel Data */
        .styled-table td {
            padding: 14px 20px;
            border-bottom: 1px solid #35373c;
            font-size: 14px;
            color: #dbdee1;
            vertical-align: middle;
        }

        /* Zebra Effect */
        .styled-table tbody tr:nth-of-type(even) {
            background-color: #2b2d31;
        }

        /* Hover Effect */
        .styled-table tbody tr:hover {
            background-color: #35373c;
            transition: background-color 0.2s ease;
        }

        .text-center {
            text-align: center;
        }

        /* Tombol Aksi */
        .btn-action {
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-right: 5px;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-edit {
            background-color: #2b2d31;
            color: #ff7900;
            border: 1px solid #ff7900;
        }
        .btn-edit:hover {
            background-color: #ff7900;
            color: #1e1f22;
        }
        .btn-delete {
            background-color: #3b2424;
            color: #ff5858;
            border: 1px solid #ff5858;
        }
        .btn-delete:hover {
            background-color: #ff5858;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <!-- Bagian Atas: Judul & Informasi Mahasiswa -->
    <div class="header-top">
        <div>
            <h2>Data Alat Elektromedis</h2>
            <div class="subtitle">Sistem Informasi Manajemen Rumah Sakit (SIM RS)</div>
        </div>
        <div class="identity-box">
            <div class="identity-name">SILVERIUS FREDERIKA PRASTIKA</div>
            <div class="identity-nim">NIM. 2202505069</div>
        </div>
    </div>

    <!-- Bagian Baris Aksi: Tambah Data & Form Pencarian -->
    <div class="action-bar">
        <a href="add.php" class="btn-tambah">+ Tambah Alat Baru</a>
        
        <form action="index.php" method="GET" class="search-form">
            <input type="text" name="search" class="search-input" placeholder="Cari nama alat, merek, atau lokasi..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn-search">Cari</button>
            <?php if($search != ""): ?>
                <a href="index.php" class="btn-reset">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="table-container">
        <table class="styled-table">
            <thead>
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th width="35%">Nama Alat</th>
                    <th width="12%" class="text-center">Tahun</th>
                    <th width="15%">Merek</th>
                    <th width="15%">Lokasi</th>
                    <th width="18%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                // Cek jika data ditemukan
                if (mysqli_num_rows($result) > 0) {
                    while($user_data = mysqli_fetch_array($result)) {         
                        echo "<tr>";
                        echo "<td class='text-center'>".$no++."</td>";
                        echo "<td>".$user_data['nama_alat']."</td>"; 
                        echo "<td class='text-center'>".$user_data['tahun']."</td>"; 
                        echo "<td>".$user_data['merek']."</td>"; 
                        echo "<td>".$user_data['lokasi']."</td>"; 
                        echo "<td class='text-center'>
                                <a href='edit.php?id=$user_data[id]' class='btn-action btn-edit'>Edit</a> 
                                <a href='delete.php?id=$user_data[id]' class='btn-action btn-delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Delete</a>
                              </td>";
                        echo "</tr>";        
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center' style='padding: 30px; color: #8f8f9d;'>Data tidak ditemukan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>