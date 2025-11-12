<!DOCTYPE html>
<html>
<head>
    <title>Tabel Data Barang</title>
</head>
<body>

    <h2>Data Barang</h2>

    <a href="/barang/form">+ Tambah Data</a><br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        @foreach($data as $b)
        <tr>
            <td>{{ $b->nama_barang }}</td>
            <td>{{ $b->harga }}</td>
            <td>{{ $b->stok }}</td>
        </tr>
        @endforeach
    </table>


</body>
</html>
