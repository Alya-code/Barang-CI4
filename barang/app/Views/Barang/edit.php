<?php include('header.php'); ?>

<h2>Edit Barang</h2>

<form action="<?=base_url()?>update/<?= $brg['id']; ?>" method="post">
    <p>Kode</p>
    <input type="text" name="kode_brg" value="<?= $brg['kode_brg']; ?>">

    <p>Nama</p>
    <input type="text" name="nama_brg" value="<?= $brg['nama_brg']; ?>">

    <p>Stok</p>
    <input type="number" name="stok" min="0" value="<?= $brg['stok']; ?>">

    <br><br>
    <button type="submit">Update</button>
</form>
<br>
<a href="<?=base_url()?>">Kembali</a>

<?php include('footer.php'); ?>
