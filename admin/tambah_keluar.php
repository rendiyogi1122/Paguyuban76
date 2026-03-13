<?php
include '../config/koneksi.php';
include 'layout/header.php';

if (isset($_POST['simpan'])) {

    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];
    $ket = $_POST['keterangan'];

    mysqli_query($conn, "INSERT INTO dana_keluar VALUES(NULL,'$jumlah','$tanggal','$ket')");

    header("Location: dana_keluar.php");
}
?>

<h1 class="judul">Tambah Dana Keluar</h1>

<a href="dana_keluar.php" class="btn-back1">Kembali</a>

<div class="form-card">

    <form method="POST">

        <label>Jumlah Dana</label>
        <input type="number" name="jumlah" required>

        <label>Tanggal Keluar</label>
        <input type="date" name="tanggal" required>

        <label>Keterangan</label>
        <input type="text" name="keterangan" required>

        <button name="simpan" class="btn-primary1">
            Simpan Data
        </button>

    </form>

</div>

<?php include 'layout/footer.php'; ?>