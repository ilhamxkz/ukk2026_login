<?php

$server = "localhost";
$username = "root";
$password = "";
$DB = "login";

$koneksi = mysqli_connect($server, $username , $password, $DB) or die("koneksi gagal");