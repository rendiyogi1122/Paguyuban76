<?php
include '../config/koneksi.php';
include 'layout/header.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM dana_jimpitan WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    mysqli_query($conn, "UPDATE dana_jimpitan SET
jumlahDana='$jumlah',
tanggalMasuk='$tanggal'
WHERE id='$id'");

    header("Location: dana_masuk.php");
}
?>

<h1 class="judul">Edit Dana Masuk</h1>

<a href="dana_masuk.php" class="btn-back1">Kembali</a>

<div class="form-card">

    <form method="POST">

        <label>Jumlah Dana</label>
        <input type="number" name="jumlah" value="<?= $d['jumlahDana'] ?>">

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $d['tanggalMasuk'] ?>">

        <button name="update" class="btn-primary1">
            Update Data
        </button>

    </form>

</div>

<?php include 'layout/footer.php'; ?>