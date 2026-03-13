<?php
include '../config/koneksi.php';
include 'layout/header.php';

$data = mysqli_query($conn, "SELECT * FROM dana_keluar");
?>

<h1 class="judul">Dana Keluar</h1>

<div class="admin-action">

    <a href="dashboard.php" class="btn-back">Kembali</a>

    <a href="tambah_keluar.php" class="btn-primary">Tambah Pengeluaran</a>

</div>

<div class="table-responsive">
    <table class="admin-table">

        <tr>
            <th>No</th>
            <th>Jumlah Dana</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1;
        while ($d = mysqli_fetch_assoc($data)) { ?>

            <tr>

                <td><?= $no++ ?></td>

                <td>Rp <?= number_format($d['jumlah_dana']) ?></td>

                <td><?= $d['tanggal_keluar'] ?></td>

                <td><?= $d['keterangan'] ?></td>

                <td>

                    <a href="edit_keluar.php?id=<?= $d['id'] ?>" class="btn-edit">Edit</a>

                    <a href="hapus_keluar.php?id=<?= $d['id'] ?>" class="btn-delete">Hapus</a>

                </td>

            </tr>

        <?php } ?>

    </table>
</div>

<?php include 'layout/footer.php'; ?>