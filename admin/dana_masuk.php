<?php
include '../config/koneksi.php';
include 'layout/header.php';

$data = mysqli_query($conn, "SELECT * FROM dana_jimpitan");
?>

<h1 class="judul">Dana Masuk</h1>

<div class="admin-action">

    <a href="dashboard.php" class="btn-back">Kembali</a>

    <a href="tambah_masuk.php" class="btn-primary">
        Tambah Dana
    </a>

</div>

<div class="table-responsive">

    <table class="admin-table">

        <tr>
            <th>No</th>
            <th>Jumlah Dana</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1;
        while ($d = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>Rp <?= number_format($d['jumlahDana']) ?></td>
                <td><?= $d['tanggalMasuk'] ?></td>
                <td>
                    <a href="edit_masuk.php?id=<?= $d['id'] ?>" class="btn-edit">Edit</a>
                    <a href="hapus_masuk.php?id=<?= $d['id'] ?>" class="btn-delete">Hapus</a>
                </td>
            </tr>
        <?php } ?>

    </table>

</div>

<?php include 'layout/footer.php'; ?>