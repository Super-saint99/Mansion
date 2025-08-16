<?php
require_once "db.php";
if(isset($_SESSION['role'])){
  if($_SESSION['role']==='admin'){ header("Location: admin_dashboard.php"); exit; }
  if($_SESSION['role']==='renter'){ header("Location: renter_dashboard.php"); exit; }
}
$err = $_GET['err'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login | Hari House Rent</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-login d-flex align-items-center" style="min-height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-8 col-md-6 col-lg-4">
        <div class="card shadow border-0">
          <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Hari House Rent Login</h4>
          </div>
          <div class="card-body">
            <?php if($err): ?><div class="alert alert-danger py-2"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
            <form method="post" action="login.php" autocomplete="off">
              <div class="mb-3">
                <label class="form-label">User ID</label>
                <input type="text" name="userId" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100">Login</button>
            </form>
          </div>
          <div class="card-footer text-center small text-muted">
            &copy; <?php echo date('Y'); ?> Hari House Rent
          </div>
        </div>
      </div>
    </div>
  </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
