<?php 
require_once "helper/helper.php";


if ($_SESSION['id_role'] !== "2"){
  header("location: " . base_url . 'dashboard.php?page=admin' );
  exit();
}

?>
<div class="">halaman user</div>