<!DOCTYPE html>
<html>
<head>
    <title>Form Data Barang</title>
</head>
<body>
    <h2>Form Input Data Barang</h2>

        <form action="/barang/store" method="post">
        @csrf
        Nama Barang: <br>
        <input type="text" name="nama_barang"><br><br>

        Harga: <br>
        <input type="number" name="harga"><br><br>

        Stok: <br>
        <input type="number" name="stok"><br><br>

        <button type="submit">Simpan</button>
    </form>
    <br>
    <a href="/barang">Lihat Tabel</a>

</body>
</html>
