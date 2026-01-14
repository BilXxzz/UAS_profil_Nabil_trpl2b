<?php
session_start();
include 'koneksi.php';

$aksi = $_POST['aksi'];

if ($aksi == "regis") {

    mysqli_query($conn, "INSERT INTO profil VALUES (
        '$_POST[nim]',
        '$_POST[nama]',
        '$_POST[no_hp]',
        '$_POST[email]',
        '$_POST[sandi]',
        '$_POST[tgl_lahir]',
        '$_POST[alamat]',
        '$_POST[prodi]'
    )");

    header("Location: index.php");
}

if ($aksi == "login") {
    $q = mysqli_query($conn, "SELECT * FROM profil 
        WHERE nim='$_POST[nim]' AND sandi='$_POST[sandi]'");

    $data = mysqli_fetch_assoc($q);

    if ($data) {
        $_SESSION['nim'] = $data['nim'];
        header("Location: profil.php");
    } else {
        echo "Login gagal";
    }
}
