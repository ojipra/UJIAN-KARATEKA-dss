<?php
require_once('includes/init.php');

$user_role = get_role();
if($user_role == 'admin' || $user_role == 'user'|| $user_role == 'Penguji') {

$page = "Hasil";
require_once('template/header.php');

// Ambil tahun dan semester aktif dari session
$tahun = $_SESSION['tahun_aktif'];
$semester = $_SESSION['semester_aktif'];
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-chart-area"></i> Data Hasil Akhir</h1>
    <a href="cetak.php" target="_blank" class="btn btn-primary"> <i class="fa fa-print"></i> Cetak Data </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark"><i class="fa fa-table"></i> Hasil Akhir Perankingan</h6>
	</div>
    <div class="card-body">
		<div class="table-responsive">

<?php
function getKeteranganLengkap($id_alternatif, $koneksi, $tahun, $semester) {
	$query = mysqli_query($koneksi, "
		SELECT k.nama AS kriteria, s.nama AS sub
		FROM penilaian p
		JOIN kriteria k ON p.id_kriteria = k.id_kriteria
		JOIN sub_kriteria s ON p.nilai = s.id_sub_kriteria
		WHERE p.id_alternatif = '$id_alternatif' 
		AND p.tahun = '$tahun'
		AND p.semester = '$semester'
	");

	$hasil = [];
	while($row = mysqli_fetch_assoc($query)) {
		$hasil[] = "{$row['kriteria']}: {$row['sub']}";
	}
	return implode("<br>", $hasil);
}
?>

			<table class="table table-bordered" width="100%" cellspacing="0">
				<thead class="bg-dark text-white">
					<tr align="center">
						<th width="5%">No</th>
						<th>Nama Alternatif</th>
						<th>Nilai</th>
						<th width="20%">Keterangan</th>
						<th width="20%">Kyu sebelumnya</th>
						<th width="10%">Hasil Kyu</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$no=0;
					$query = mysqli_query($koneksi,"
						SELECT hasil.*, alternatif.nama, alternatif.kyu 
						FROM hasil 
						JOIN alternatif ON hasil.id_alternatif = alternatif.id_alternatif 
						WHERE hasil.id_alternatif IN (
							SELECT DISTINCT id_alternatif FROM penilaian 
							WHERE tahun = '$tahun' AND semester = '$semester'
						)
						ORDER BY hasil.nilai DESC
					");
					while($data = mysqli_fetch_array($query)){
						$no++;
						$kyu = $data['kyu'];
					?>
					<tr align="center">
						<td><?= $no ?></td>
						<td align="left"><?= $data['nama'] ?></td>
						<td><?= $data['nilai'] ?></td>
						<td align="left"><b>
							<?= getKeteranganLengkap($data['id_alternatif'], $koneksi, $tahun, $semester); ?><br>
						</b>
						<b>
						<?php 
						if($data['nilai'] <= 0.5){ 
							echo "<span style='color:red'>Tidak Layak</span>"; 
						}else{
							echo "<span style='color:green'>Layak Untuk Naik Tingkat</span>"; 
						}
						?></b></td>
						<td><?= $data['kyu'] ?></td>
						<td>
    						<?php
    						$kyu_now = floatval($data['kyu']);
    						if ($data['nilai'] > 0.5) {
    							$kyu_new = max($kyu_now - 0.5, 1);
    						} else {
    							$kyu_new = $kyu_now;
    						}
    						echo $kyu_new;
    						?>
						</td>
					</tr>
					<?php
					}
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php
require_once('template/footer.php');
}
else {
	header('Location: login.php');
}
?>
