<!DOCTYPE html>
<html>
<head>
    <title>Form Penghuni Kost</title>
</head>
<body>
    <h2>Input Data Diri Penghuni</h2>
    <form action="/prosesRegistrasi" method="post">
        @csrf
        <label>Nama:</label>
        <input type="text" name="nama"><br><br>

        <label>Jenis Kelamin:</label>
        <input type="text" name="nama"><br><br>


        <label>Umur:</label>
        <input type="number" name="umur"><br><br>

        <label>Alamat Asal:</label>
        <textarea name="alamat"></textarea><br><br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>