<?php include('header.php'); ?>

<h2>Data Barang</h2>

<a href="<?=base_url()?>add">Tambah Barang</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Stok</th>
        <th><center>Aksi</center></th>
    </tr>

    <?php foreach($barang as $m): ?>
    <tr>
        <td><?= $m['kode_brg']; ?></td>
        <td><?= $m['nama_brg']; ?></td>
        <td><?= $m['stok']; ?></td>
        <td>
            <center><a href="<?=base_url()?>edit/<?= $m['id']; ?>">Edit</a>   
            <a href="<?=base_url()?>delete/<?= $m['id']; ?>" onclick="return confirm('Hapus Barang?')">Hapus</a></center>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include('footer.php'); ?>
