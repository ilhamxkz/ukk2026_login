<?php 
require_once "helper/helper.php";


if ($_SESSION['id_role'] !== "1"){
  header("location: " . base_url . 'dashboard.php?page=user' );
  exit();
}

?>
<div class="">halaman admin</div>