<?php  
require_once "helper/koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>halaman login</title>
    <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">

</head>
<body>
    <div class="container text-center mt-5 d-flex justify-content-center">
        <div class="card-login">
            <div class~~="card">
                <div class="card-header">form login</div>
                <div class="card-body justify-content-center">
                    <form method="post" action="proses/proses_login.php" class="p-3">
                        <label class="form-label">username</label>
                        <input type="text" class="form-control" name="username">
                        <label class="form-label">password</label>
                        <input type="password" class="form-control mb-3" name="password">
                        <button type="submit" class="btn px-5 btn-dark">login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>

<script src="assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>