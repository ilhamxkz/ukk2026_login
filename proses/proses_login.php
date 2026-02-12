<?php

require_once "../helper/koneksi.php";
require_once "../helper/helper.php";


// menangkap request user
$username = $_POST['username'];
$password = md5($_POST['password']); 

$query = mysqli_query($koneksi , "select * from user where username = '$username' AND password = '$password'");
// var_dump($query); die();


//mengecek pengguna

if (mysqli_num_rows($query) != 0) {
    $row = mysqli_fetch_assoc($query);

    session_start();
    $_SESSION['id_user'] = $row['id_user'];
    $_SESSION['id_role'] = $row['id_role'];

    if ($row['id_role'] == 1) {
        header("location:" . base_url . 'dashboard.php?page=admin');
    }else if ($row['id_role'] == 2) {
        header("location:" . base_url . 'dashboard.php?page=user');

    }

}else {
    header("location: " . base_url );
}