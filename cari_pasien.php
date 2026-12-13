<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style_pencarian.css">
</head>
<body>
        <!-- BAGIAN FILTER & TABEL DATA (METHOD GET) -->
    <div class="box">
        <h3>Cari Data Pasien</h3>

        <form action="nilai_mahasiswa.php" method="get" style="display: flex; gap: 10px; align-items: flex-end;">
            <div style="flex: 2;">
                <label for="cari">Cari No. Telp / Nama:</label>
                <input type="text" id="cari" name="cari" value="<?= e($cariKataKunci) ?>" placeholder="Ketik no. telp atau nama...">
            </div>
            <div>
                <button type="submit" style="margin-top: 0;">Cari (GET)</button>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tamu</th>
                    <th>Nomor Telpon</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($dataTampil)): ?>
                    <tr>
                        <td colspan="3">Data tamu tidak ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($dataTampil as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="kiri"><?= e($row['nama']) ?></td>
                            <td><?= e($row['no_telp']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</body>
</html>