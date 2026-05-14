<?php
require_once('includes/init.php');
cek_login($role = array(1));

$page = "Alternatif";
require_once('template/header.php');

$errors = array();
$sukses = false;

$tahun = $_SESSION['tahun_aktif'] ?? '';
$semester = $_SESSION['semester_aktif'] ?? '';

if(isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $kyu = $_POST['kyu'];

    if(!$nama || !$jenis_kelamin || !$tempat_lahir || !$tanggal_lahir || !$kyu || !$tahun || !$semester) {
        $errors[] = 'Semua kolom wajib diisi dan pastikan tahun & semester aktif sudah dipilih.';
    }

    if(empty($errors)) {
        $query = mysqli_query($koneksi, "
            INSERT INTO alternatif (id_alternatif, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, kyu, tahun, semester)
            VALUES ('', '$nama', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$kyu', '$tahun', '$semester')
        ");
        if($query){
            $sukses = true;
        } else {
            $errors[] = 'Gagal menyimpan data ke database.';
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-plus"></i> Tambah Data Peserta</h1>
</div>

<?php if(!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach($errors as $error): ?>
            <div><?php echo $error; ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if($sukses): ?>
    <div class="alert alert-success">Data berhasil disimpan untuk periode <b><?= $semester ?> <?= $tahun ?></b>. <a href="list-alternatif.php">Kembali</a></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark"><i class="fa fa-edit"></i> Form Tambah Peserta</h6>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="form-group">
                <label class="font-weight-bold">Nama Peserta</label>
                <input type="text" name="nama" class="form-control" required />
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" required />
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" required />
            </div>

            <div class="form-group">
    <label class="font-weight-bold">Kyu</label>
    <select name="kyu" class="form-control" required>
        <option value="">-- Pilih Kyu --</option>
        <optgroup label="Sabuk Putih">
            <option value="10">Kyu 10</option>
            <option value="9">Kyu 9</option>
        </optgroup>
        <optgroup label="Sabuk Kuning">
            <option value="8.5">Kyu 8.5</option>
            <option value="8">Kyu 8</option>
            <option value="7.5">Kyu 7.5</option>
            <option value="7">Kyu 7</option>
        </optgroup>
        <optgroup label="Sabuk Hijau">
            <option value="6.5">Kyu 6.5</option>
            <option value="6">Kyu 6</option>
        </optgroup>
        <optgroup label="Sabuk Biru">
            <option value="5.5">Kyu 5.5</option>
            <option value="5">Kyu 5</option>
            <option value="4.5">Kyu 4.5</option>
            <option value="4">Kyu 4</option>
        </optgroup>
        <optgroup label="Sabuk Cokelat">
            <option value="3.5">Kyu 3.5</option>
            <option value="3">Kyu 3</option>
            <option value="2.5">Kyu 2.5</option>
            <option value="2">Kyu 2</option>
            <option value="1.5">Kyu 1.5</option>
            <option value="1">Kyu 1</option>
            <option value="0">Kyu 0</option>
        </optgroup>
        <optgroup label="Sabuk Hitam (DAN)">
            <option value="-1">DAN 1</option>
            <option value="-2">DAN 2</option>
            <option value="-3">DAN 3</option>
        </optgroup>
    </select>
</div>


            <div class="form-group">
                <label class="font-weight-bold">Periode Aktif</label>
                <input type="text" class="form-control" value="<?= $semester . ' ' . $tahun ?>" disabled>
                <small class="text-danger">Periode ini diambil otomatis dari filter tahun & semester aktif</small>
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
                <a href="list-alternatif.php" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php
require_once('template/footer.php');
?>
