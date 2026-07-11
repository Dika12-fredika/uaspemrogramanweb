<?php
// Menyambungkan ke file koneksi database
include_once("config.php");

// Mengambil semua data dari tabel 'alat'
$result = mysqli_query($mysqli, "SELECT * FROM alat ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sim Rs</title>
    <style type="text/css">
        /* Reset & Background Halaman (Ganti ke Abu-Abu Gelap) */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2b2d31; /* Abu-abu gelap modern */
            color: #f2f3f5;
            padding: 40px;
            margin: 0;
        }

        /* Judul Besar */
        h2 {
            color: #ffffff;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        /* Subtitle Deskripsi */
        .subtitle {
            color: #b5bac1;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* Desain Tombol Tambah Alat (+ Tambah) */
        .btn-tambah {
            display: inline-block;
            background-color: #ff7900;
            color: #1e1f22;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 25px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 121, 0, 0.2);
        }
        .btn-tambah:hover {
            background-color: #ff9533;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 121, 0, 0.4);
        }

        /* Wadah Penampung Tabel */
        .table-container {
            width: 100%;
            max-width: 1200px;
            overflow-x: auto;
            background-color: #1e1f22; /* Kontainer tabel abu-abu lebih pekat */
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

        /* Bagian Kepala/Header Tabel */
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

        /* Bagian Isi Kolom Data (Sel) */
        .styled-table td {
            padding: 14px 20px;
            border-bottom: 1px solid #35373c;
            font-size: 14px;
            color: #dbdee1;
            vertical-align: middle;
        }

        /* Efek Striping Ganjil-Genap (Zebra Effect dengan Abu-Abu Lembut) */
        .styled-table tbody tr:nth-of-type(even) {
            background-color: #2b2d31;
        }

        /* Efek Hover Saat Baris Disorot */
        .styled-table tbody tr:hover {
            background-color: #35373c;
            transition: background-color 0.2s ease;
        }

        /* Class Pembantu Posisi Tengah */
        .text-center {
            text-align: center;
        }

        /* Desain Tombol Aksi (Edit & Delete) */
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

    <h2>Data Alat Elektromedis</h2>
    <div class="subtitle">Sistem Informasi Manajemen Rumah Sakit (SIM RS)</div>

    <a href="add.php" class="btn-tambah">+ Tambah Alat Baru</a>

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
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>