<?php
include '../config/koneksi.php';
include 'layout/header.php';

if (isset($_POST['simpan'])) {

    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    mysqli_query($conn, "INSERT INTO dana_jimpitan VALUES(NULL,'$jumlah','$tanggal')");

    header("Location: dana_masuk.php");
}
?>

<h1 class="judul">Tambah Dana Masuk</h1>

<a href="dana_masuk.php" class="btn-back1">Kembali</a>

<div class="form-card">

    <form method="POST">

        <label>Jumlah Dana</label>
        <input type="number" name="jumlah" required>

        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal" required>

        <button name="simpan" class="btn-primary1">
            Simpan Data
        </button>

    </form>

</div>

<?php include 'layout/footer.php'; ?>