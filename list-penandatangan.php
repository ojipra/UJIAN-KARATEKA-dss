<?php
require_once('includes/init.php');

$user_role = get_role();
if ($user_role != 'admin') {
    header('Location: index.php');
    exit;
}

$page = "Penandatangan";
require_once('template/header.php');

// Ambil data penandatangan
$q = mysqli_query($koneksi, "SELECT * FROM penandatangan LIMIT 1");
$d = mysqli_fetch_assoc($q);

// Proses simpan
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $dan = mysqli_real_escape_string($koneksi, $_POST['dan']);

    if ($d) {
        mysqli_query($koneksi, "UPDATE penandatangan SET nama = '$nama', dan = '$dan' WHERE id = {$d['id']}");
    } else {
        mysqli_query($koneksi, "INSERT INTO penandatangan (nama, dan) VALUES ('$nama', '$dan')");
    }

    echo "<meta http-equiv='refresh' content='0'>";
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Pengaturan Penandatangan</h1>

    <div class="row">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header">
                    <strong>Edit Nama Penandatangan</strong>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control" value="<?= htmlspecialchars($d['nama'] ?? '') ?>" required>
                            <small class="text-muted">Contoh: Drs. EFRIADI, MM</small>
                        </div>

                        <div class="form-group">
                            <label for="dan">Tingkat DAN</label>
                            <input type="text" name="dan" id="dan" class="form-control" value="<?= htmlspecialchars($d['dan'] ?? '') ?>" required>
                            <small class="text-muted">Contoh: DAN V</small>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php require_once('template/footer.php'); ?>
