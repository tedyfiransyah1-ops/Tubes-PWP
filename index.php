<?php

session_start();
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

$no_telp = '';
$nama = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        header("location: cari_pasien.php");

        $nama = $_POST['nama'];
        $no_telp = $_POST['no_telp'];
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db = 'rumah_sakit';

        $conn = new mysqli($host, $user, $pass, $db);
        if (!$conn){
            die('Koneksi database gagal:'. mysqli_connect_error());
        }

        $sql = " 
        INSERT INTO tamu(nama_tamu, no_hp)
        VALUES ('$nama', '$no_telp');";

        if ($conn->query($sql) === False) {
        echo "Error: " . $sql . "<br>" . $conn->error;
        }
        $conn->close();

    };

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><b>Registrasi Tamu</b></title>
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="style_main.css">
</head>
<body>

    <!-- BAGIAN FORM INPUT (METHOD POST) -->
    <div class="header">
        <p style="font-size:40px"><b>REGISTRASI PENGUNJUNG</b></p>
    </div>
    <div class="main">
        <div class="progress">
            <div class="bar" style="background-color:#0F766E;"> </div>
            <div class="bar"> </div>
            <div class="bar"> </div>
        </div>
    
        <div class="info">
            <table>
                <tr style="height: 100px;">
                    <th style="width: 50%; margin: 0 0 0 20px;"><i data-feather="clock" style="margin-right:10px"></i><b> JAM BESUK HARIAN</b></th>
                    <th style="width: 100%; text-align: right; margin-right:40px"><b>2 Sesi - WIB</b></th>
                </tr>
                <tr style="height:100px;">
                    <td><b>Sesi 1: 10:00-12:00</b></td>
                    <td><b>Sesi 2: 16-00-18:30</b></td>
                </tr>
            </table>
        </div>
        <br>
        <p style="font-size:40px;"><b>Data Diri Tamu</b><p>
        <p style="font-size:20px">Lengkapi data diri Anda sebelum mencari pasien.</p>
        <form action="index.php" method="post">
            <input type="hidden" name="aksi" value="simpan">
                    <label for="nama"><b>Nama Lengkap</b></label>
                    <input class="input-box" type="text" id="nama" name="nama" value="<?= e($nama) ?>" placeholder="Contoh: Budi Santoso" required>
                <br>
                    <label for="no_telp"><b>Nomor Telpon/WhatsApp</b></label>
                    <input class="input-box" type="text" id="no_telp" name="no_telp" value="<?= e($no_telp) ?>" placeholder="Contoh: 081234567890" pattern="^(08|\+628)[0-9]{10,13}" required>
                <br>
                    <input class="input-check" type="checkbox" value="setuju" id="check" required>
                    <label for="check" style="color:#334155; font-size: 30px;"><b>Saya menyatakan berusia diatas 17 tahun</b></label>
                <br>
            
            <div class="ketentuan">
                <p style="font-size:30px; color:#0F766E"><b>Ketentuan Kunjungan</b></p>
                - Maksimal 4 pengunjung bersamaan untuk 1 tamu
            </div>

            <button type="submit">Lanjut Cari Pasien <li data-feather="arrow-right"></li></button> 
        </form>
    </div>

    <script>
        feather.replace()
    </script>
</body>
</html>