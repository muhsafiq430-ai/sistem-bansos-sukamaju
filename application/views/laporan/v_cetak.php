<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Penerima Bansos</title>
    <style>
        /* CSS Sederhana untuk Tabel Cetak */
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; padding: 8px; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .judul { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="judul">
        <h2>LAPORAN HASIL SELEKSI PENERIMA BANSOS</h2>
        <p>Desa Sukamaju, Kecamatan Melati, Tahun 2026</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Ranking</th>
                <th>NIK</th>
                <th>Nama Warga</th>
                <th>Total Skor</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($hasil as $h): ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= $h['nik']; ?></td>
                <td><?= $h['nama_lengkap']; ?></td>
                <td class="text-center"><?= $h['total_skor']; ?></td>
                <td class="text-center"><?= $h['status_akhir']; ?></td>
                <td>
                    <?php if($h['status_akhir'] == 'Sangat Layak' || $h['status_akhir'] == 'Layak'): ?>
                        DITERIMA
                    <?php else: ?>
                        DITOLAK
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br><br>
    <div style="float: right; text-align: center; width: 200px;">
        <p>Mengetahui,<br>Kepala Desa</p>
        <br><br><br>
        <p><b>( ..................................... )</b></p>
    </div>

    <script>
        window.print();
    </script>

</body>
</html>