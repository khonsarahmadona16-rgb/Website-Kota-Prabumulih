
<html>
<head>
    <title>Program Sederhana</title>
</head>
<body>

<h2>Form Sederhana</h2>

<form method="post">
    <label>khonsa:</label><br>
    <input type="text" name="nama" placeholder="khonsa"><br><br>
    <button type="submit">Kirim</button>
</form>

<hr>

<?php
// cek apakah tombol submit sudah ditekan
if(isset($_POST['nama'])){
    $nama = $_POST['nama'];

    if($nama == ""){
        echo "Kamu belum isi nama, coba ulangi ya.";
    } else {
        echo "Halo <b>$nama</b>! Selamat datang di halaman sederhana ini :)";
    }
}
?>

</body>
</html>
