<?php
require_once('includes/init.php');
cek_login($role = array(1));

$page = "Alternatif";
require_once('template/header.php');

$id = isset($_GET['id']) ? $_GET['id'] : '';
$data = array();

$query = mysqli_query($koneksi, "SELECT * FROM alternatif WHERE id_alternatif = '$id'");
if(mysqli_num_rows($query) > 0){
    $data = mysqli_fetch_assoc($query);
} else {
    echo '<div class="alert alert-danger">Data tidak ditemukan.</div>';
    require_once('template/footer.php');
    exit();
}

$errors = array();
$sukses = false;

if(isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $kyu = $_POST['kyu'];

    if(!$nama || !$jenis_kelamin || !$tempat_lahir || !$tanggal_lahir || !$kyu) {
        $errors[] = 'Semua kolom wajib diisi.';
    }

    if(empty($errors)) {
        $query = mysqli_query($koneksi, "
            UPDATE alternatif SET 
            nama = '$nama',
            jenis_kelamin = '$jenis_kelamin',
            tempat_lahir = '$tempat_lahir',
            tanggal_lahir = '$tanggal_lahir',
            kyu = '$kyu'
            WHERE id_alternatif = '$id'
        ");
        if($query){
            $sukses = true;
            // refresh data
            $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM alternatif WHERE id_alternatif = '$id'"));
        } else {
            $errors[] = 'Gagal menyimpan perubahan.';
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-edit"></i> Edit Data Peserta</h1>
</div>

<?php if(!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach($errors as $error): ?>
            <div><?php echo $error; ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if($sukses): ?>
    <div class="alert alert-success">Data berhasil diperbarui. <a href="list-alternatif.php">Kembali</a></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark"><i class="fa fa-user-edit"></i> Form Edit Peserta</h6>
    </div>
    <div class="card-body">
        <form action="" method="post">
            <div class="form-group">
                <label class="font-weight-bold">Nama Peserta</label>
                <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required />
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" <?= ($data['jenis_kelamin'] == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= ($data['jenis_kelamin'] == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir'] ?>" class="form-control" required />
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>" class="form-control" required />
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Kyu</label>
                <select name="kyu" class="form-control" required>
                    <option value="">-- Pilih Kyu --</option>
                    <?php
                    $kyu_list = [
                        "Sabuk Putih" => [10, 9],
                        "Sabuk Kuning" => [8.5, 8, 7.5],
                        "Sabuk Hijau" => [6.5, 6],
                        "Sabuk Biru" => [5.5, 5, 4.5, 4],
                        "Sabuk Cokelat" => [3.5, 3, 2.5, 2, 1.5, 1, 0],
                        "Sabuk Hitam (DAN)" => [-1, -2, -3]
                    ];

                    foreach($kyu_list as $label => $values){
                        echo "<optgroup label=\"$label\">";
                        foreach($values as $v){
                            $selected = ($data['kyu'] == $v) ? 'selected' : '';
                            echo "<option value=\"$v\" $selected>Kyu $v</option>";
                        }
                        echo "</optgroup>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label class="font-weight-bold">Periode (Tahun & Semester)</label>
                <input type="text" value="<?= $data['semester'] . ' ' . $data['tahun'] ?>" class="form-control" disabled>
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
                <a href="list-alternatif.php" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php
require_once('template/footer.php');
?>
