<?php 
require_once "helper/helper.php";


session_start();

$page = isset($_GET['page']) ? $_GET['page'] : false;
if ($_SESSION['id_role'] == null){
  header("location: " . base_url );
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>halaman dashbord</title>
    <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid ">
    <p class="navbar-brand">Selamat datang di aplikasi todolist</p>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav ms-auto mb-0 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="proses/proses_logout.php">logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

  <div class="content">
    <div class="container">
      <div class="sub-content mt-4">
        <?php 
        $filename = "page/$page.php";

        if (file_exists($filename)) {
            include_once($filename);
        } else {
            echo "404";
        }
        ?>
      </div>
    </div>
  </div>
</body>
</html>
<script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>