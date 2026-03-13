<?php
include 'config/koneksi.php';
include 'layout/header.php';

$pemasukan = mysqli_query($conn, "SELECT * FROM dana_jimpitan ORDER BY id DESC");
$pengeluaran = mysqli_query($conn, "SELECT * FROM dana_keluar ORDER BY id DESC");
?>

<section class="container dana-page">

    <h1>Kas Paguyuban 76</h1>

    <h2>Pemasukan Dana</h2>
 
    <table class="table-dana">

        <tr>
            <th>No</th>
            <th>Jumlah Dana</th>
            <th>Tanggal Masuk</th>
        </tr>

        <?php $no = 1;
        while ($d = mysqli_fetch_assoc($pemasukan)) { ?>

            <tr>
                <td><?= $no++ ?></td>
                <td>Rp <?= number_format($d['jumlahDana']) ?></td>
                <td><?= $d['tanggalMasuk'] ?></td>
            </tr>

        <?php } ?>

    </table>

    <h2 class="title-keluar">Pengeluaran Dana</h2>

    <table class="table-dana">

        <tr>
            <th>No</th>
            <th>Jumlah Dana</th>
            <th>Tanggal Keluar</th>
            <th>Keterangan</th>
        </tr>

        <?php $no = 1;
        while ($d = mysqli_fetch_assoc($pengeluaran)) { ?>

            <tr>
                <td><?= $no++ ?></td>
                <td>Rp <?= number_format($d['jumlah_dana']) ?></td>
                <td><?= $d['tanggal_keluar'] ?></td>
                <td><?= $d['keterangan'] ?></td>
            </tr>

        <?php } ?>

    </table>

</section>

<?php include 'layout/footer.php'; ?>