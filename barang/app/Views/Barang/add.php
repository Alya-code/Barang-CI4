<?php include('header.php'); ?>

<h2>Tambah Barang</h2>

<form action="<?=base_url()?>store" method="post">
    <p>Kode</p>
    <input type="text" name="kode_brg">

    <p>Nama</p>
    <input type="text" name="nama_brg">

    <p>Stok</p>
    <input type="number" min="0" name="stok">

    <br><br>
    <button type="submit">Simpan</button>
</form>
<br>
<a href="<?=base_url()?>">Kembali</a>

<?php include('footer.php'); ?>
