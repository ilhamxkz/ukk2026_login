<?php

require_once "../helper/koneksi.php";
require_once "../helper/helper.php";


session_start();

unset( $_SESSION['id_user'] );
unset( $_SESSION['id_role'] );

header("location: " . base_url );