<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    mysqli_query($koneksi, "insert into tb_users set 
    username = '$_POST[username]',
    email = '$_POST[email]',
    password = '$_POST[password]'"
    );

    header("location: beranda.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
        <h3>silahkan mendaftar</h3>
        <form method="post">
            <label for="">NAMA:</label>
            <input type="text" name="username" id=""><br><br>
            <label for="">EMAL:</label>
            <input type="text" name="email" id=""><br><br>
            <label for="">PASSWORD:</label>
            <input type="text" name="password" id=""><br><br>
            <input type="submit" value="kirim" name="simpan">
        </form>
    </center>
</body>
</html>