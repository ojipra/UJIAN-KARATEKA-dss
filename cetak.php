<?php
require_once('includes/init.php');

$user_role = get_role();
if ($user_role == 'admin' || $user_role == 'user' || $user_role == 'Penguji') {

    // Ambil nama dan DAN dari database
    $q = mysqli_query($koneksi, "SELECT nama, dan FROM penandatangan LIMIT 1");
    $d = mysqli_fetch_assoc($q);
    $nama_penandatangan = $d['nama'] ?? "Drs. EFRIADI, MM";
    $tingkat_dan = $d['dan'] ?? "DAN V";
?>

<html>
<head>
    <title>Cetak Hasil Penilaian Karateka</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            margin: 40px;
        }

        .header-wrapper {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .logo-kiri, .logo-kanan {
            display: table-cell;
            width: 20%;
            vertical-align: middle;
            text-align: center;
        }

        .logo-kiri img, .logo-kanan img {
            max-width: 80px;
            height: auto;
        }

        .judul-header {
            display: table-cell;
            text-align: center;
            vertical-align: middle;
            font-size: 20pt;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        .ttd-wrapper {
            margin-top: 60px;
            width: 100%;
            display: none;
            justify-content: flex-end;
            padding-right: 80px;
        }

        .footer-teks {
            text-align: center;
            font-size: 14pt;
            margin-top: 40px;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 20mm;
            }

            .ttd-wrapper {
                display: flex !important;
            }

            .ttd-wrapper div {
                text-align: center;
                font-size: 12pt;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body onload="window.print();">

<?php
$tahun = $_SESSION['tahun_aktif'];
$semester = $_SESSION['semester_aktif'];

function getKeteranganLengkap($id_alternatif, $koneksi, $tahun, $semester) {
    $query = mysqli_query($koneksi, "
        SELECT k.nama AS kriteria, s.nama AS sub
        FROM penilaian p
        JOIN kriteria k ON p.id_kriteria = k.id_kriteria
        JOIN sub_kriteria s ON p.nilai = s.id_sub_kriteria
        WHERE p.id_alternatif = '$id_alternatif'
        AND p.tahun = '$tahun' AND p.semester = '$semester'
    ");

    $hasil = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $hasil[] = "{$row['kriteria']}: {$row['sub']}";
    }
    return implode("<br>", $hasil);
}
?>

<div class="header-wrapper">
    <div class="logo-kiri">
        <img src="assets/img/logo-kiri.png" alt="Logo Kiri">
    </div>
    <div class="judul-header">
        HASIL UJIAN KARATEKA <br>
        INKANAS SUMATERA BARAT
    </div>
    <div class="logo-kanan">
        <img src="assets/img/logo-kanan.png" alt="Logo Kanan">
    </div>
</div>

<p style="font-size: 13pt; margin-top: 10px; margin-bottom: 5px;">
    <b>Periode:</b> <?= $semester ?> <?= $tahun ?>
</p>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th>Nama Alternatif</th>
            <th>Nilai</th>
            <th width="30%">Keterangan</th>
            <th width="10%">Kyu Sekarang</th>
            <th width="10%">Hasil Kyu</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 0;
        $query = mysqli_query($koneksi, "
            SELECT hasil.*, alternatif.nama, alternatif.kyu 
            FROM hasil 
            JOIN alternatif ON hasil.id_alternatif = alternatif.id_alternatif
            WHERE hasil.id_alternatif IN (
                SELECT DISTINCT id_alternatif FROM penilaian 
                WHERE tahun = '$tahun' AND semester = '$semester'
            )
            ORDER BY hasil.nilai DESC
        ");

        while ($data = mysqli_fetch_array($query)) {
            $no++;
        ?>
        <tr>
            <td><?= $no ?></td>
            <td align="left"><?= $data['nama'] ?></td>
            <td><?= number_format($data['nilai'], 2) ?></td>
            <td align="left">
                <?= getKeteranganLengkap($data['id_alternatif'], $koneksi, $tahun, $semester); ?><br>
                <b>
                    <?php 
                    if ($data['nilai'] <= 0.5) {
                        echo "<span style='color:red'>Tidak Layak</span>";
                    } else {
                        echo "<span style='color:green'>Layak Untuk Naik Tingkat</span>";
                    }
                    ?>
                </b>
            </td>
            <td><?= $data['kyu'] ?></td>
            <td>
                <?php
                $kyu_now = floatval($data['kyu']);
                $kyu_new = ($data['nilai'] > 0.5) ? max($kyu_now - 0.5, 1) : $kyu_now;
                echo $kyu_new;
                ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<!-- Tanda Tangan -->
<div class="ttd-wrapper">
    <div>
        Padang, <?= date('d F Y') ?><br>
        <b>Sekretaris Majelis Sabuk Hitam</b><br>Secretary of Black Belt Committee<br><br><br><br>
        <b><?= $nama_penandatangan; ?></b><br>
        KARATEKA DAN-<?= strtoupper($tingkat_dan); ?>
    </div>
</div>


</body>
</html>

<?php
} else {
    header('Location: login.php');
}
?>
