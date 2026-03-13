<?php
include '../config/koneksi.php';
include 'layout/header.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM dana_keluar WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $ket = $_POST['keterangan'];

    mysqli_query($conn, "UPDATE dana_keluar SET
jumlah_dana='$jumlah',
tanggal_keluar='$tanggal',
keterangan='$ket'
WHERE id='$id'");

    header("Location: dana_keluar.php");
}
?>

<h1 class="judul">Edit Dana Keluar</h1>

<a href="dana_keluar.php" class="btn-back1">Kembali</a>

<div class="form-card">

    <form method="POST">

        <label>Jumlah Dana</label>
        <input type="number" name="jumlah" value="<?= $d['jumlah_dana'] ?>">

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $d['tanggal_keluar'] ?>">

        <label>Keterangan</label>
        <input type="text" name="keterangan" value="<?= $d['keterangan'] ?>">

        <button name="update" class="btn-primary1">
            Update Data
        </button>

    </form>

</div>

<?php include 'layout/footer.php'; ?>