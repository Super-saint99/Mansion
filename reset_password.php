<?php
require_once "db.php";
if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ header("Location: index.php"); exit; }

$info = "";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $target = $_POST['target'] ?? '';
  $newpass = trim($_POST['newpass'] ?? '');
  if($target==='' || $newpass===''){
    $info = "Please choose a user and enter a new password.";
  } else {
    if($target==='admin'){
      $stmt = $conn->prepare("UPDATE users SET password=? WHERE role='admin' LIMIT 1");
      $stmt->bind_param("s", $newpass);
    } else {
      $stmt = $conn->prepare("UPDATE users SET password=? WHERE userId=? LIMIT 1");
      $stmt->bind_param("ss", $newpass, $target);
    }
    if($stmt->execute()){ $info = "Password updated successfully."; } else { $info = "Failed to update password."; }
    $stmt->close();
  }
}

$users = $conn->query("SELECT userId FROM users WHERE role='renter' ORDER BY userId");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Reset Password</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-page">
<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">Back</a>
  </div>
</nav>
<div class="container mt-3">
  <?php if(!empty($info)): ?><div class="alert alert-info"><?php echo htmlspecialchars($info); ?></div><?php endif; ?>
  <div class="card shadow-sm">
    <div class="card-header"><strong>Reset Password</strong></div>
    <div class="card-body">
      <form method="post" class="row g-3" onsubmit="return confirm('Are you sure you want to reset the password?');">
        <div class="col-md-6">
          <label class="form-label">Select User</label>
          <select name="target" class="form-select" required>
            <option value="admin">Admin (admin)</option>
            <?php while($u=$users->fetch_assoc()): ?>
              <option value="<?php echo htmlspecialchars($u['userId']); ?>"><?php echo htmlspecialchars($u['userId']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">New Password</label>
          <input type="text" name="newpass" class="form-control" required>
        </div>
        <div class="col-12">
          <button class="btn btn-warning">Reset Password</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
