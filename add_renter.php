<?php
require_once "db.php";
if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ header("Location: index.php"); exit; }

$msg = "";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $renter_name = trim($_POST['renter_name'] ?? '');
  $guardian_name = trim($_POST['guardian_name'] ?? '');
  $family_members_count = (int)($_POST['family_members_count'] ?? 0);
  $phone_number = trim($_POST['phone_number'] ?? '');
  $native_address = trim($_POST['native_address'] ?? '');
  $rent_amount = $_POST['rent_amount'] !== '' ? (float)$_POST['rent_amount'] : null;
  $rent_status = $_POST['rent_status'] ?? 'Due';
  $rent_paid_date = $_POST['rent_paid_date'] ?? null;
  $admission_date = $_POST['admission_date'] ?? null;
  $vacate_date = $_POST['vacate_date'] ?? null;
  $current_bill_amount = $_POST['current_bill_amount'] !== '' ? (float)$_POST['current_bill_amount'] : null;
  $current_bill_paid_date = $_POST['current_bill_paid_date'] ?? null;
  $bore_bill_amount = $_POST['bore_bill_amount'] !== '' ? (float)$_POST['bore_bill_amount'] : null;
  $bore_bill_paid_date = $_POST['bore_bill_paid_date'] ?? null;
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');

  $photoPath = null;
  if(!empty($_FILES['photo']['name'])){
    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $fname = 'uploads/'.time().'_'.preg_replace('/[^a-zA-Z0-9]/','', $renter_name).'.'.$ext;
    if(!is_dir('uploads')){ mkdir('uploads',0777,true); }
    if(move_uploaded_file($_FILES['photo']['tmp_name'], $fname)){
      $photoPath = $fname;
    }
  }

  $stmt = $conn->prepare("INSERT INTO renters 
    (renter_name, guardian_name, family_members_count, phone_number, photo, native_address, rent_amount, rent_paid_date, rent_status, admission_date, vacate_date, current_bill_amount, current_bill_paid_date, bore_bill_amount, bore_bill_paid_date)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
  $stmt->bind_param("ssisssdsdsssdsd",
    $renter_name, $guardian_name, $family_members_count, $phone_number, $photoPath, $native_address, $rent_amount, $rent_paid_date, $rent_status, $admission_date, $vacate_date, $current_bill_amount, $current_bill_paid_date, $bore_bill_amount, $bore_bill_paid_date
  );
  if($stmt->execute()){
    $renter_id = $stmt->insert_id;
    if($username!=='' && $password!==''){
      $check = $conn->prepare("SELECT id FROM users WHERE userId=? LIMIT 1");
      $check->bind_param("s", $username);
      $check->execute();
      $exists = $check->get_result()->fetch_assoc();
      if($exists){
        $msg = "Username already exists. Renter saved without login. Choose a different username in Reset Password page to set later.";
      }else{
        $ins = $conn->prepare("INSERT INTO users (userId, password, role, renter_id) VALUES (?,?, 'renter', ?)");
        $ins->bind_param("ssi", $username, $password, $renter_id);
        if($ins->execute()){ $msg = "Renter & login created successfully."; }
        else { $msg = "Renter saved. Failed to create login."; }
        $ins->close();
      }
      $check->close();
    }else{
      $msg = "Renter saved successfully (no login created).";
    }
  }else{
    $msg = "Failed to save renter.";
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Add Renter</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-page">
<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">Back to Dashboard</a>
  </div>
</nav>
<div class="container mt-3">
  <?php if(!empty($msg)): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <div class="card shadow-sm">
    <div class="card-header"><strong>Add Renter</strong></div>
    <div class="card-body">
      <form class="row g-3" method="post" enctype="multipart/form-data">
        <div class="col-md-6"><label class="form-label">Renter Name *</label><input type="text" name="renter_name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Guardian Name</label><input type="text" name="guardian_name" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Family Members Count</label><input type="number" name="family_members_count" class="form-control" min="0"></div>
        <div class="col-md-4"><label class="form-label">Phone Number</label><input type="text" name="phone_number" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control" accept="image/*"></div>
        <div class="col-12"><label class="form-label">Native Address</label><textarea name="native_address" class="form-control" rows="2"></textarea></div>
        <div class="col-md-4"><label class="form-label">Rent Amount (₹)</label><input type="number" step="0.01" name="rent_amount" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Rent Status</label><select name="rent_status" class="form-select"><option value="Paid">Paid</option><option value="Due">Due</option></select></div>
        <div class="col-md-4"><label class="form-label">Rent Paid Date</label><input type="date" name="rent_paid_date" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Admission Date</label><input type="date" name="admission_date" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Vacate Date</label><input type="date" name="vacate_date" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Current Bill Amount (₹)</label><input type="number" step="0.01" name="current_bill_amount" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Current Bill Paid Date</label><input type="date" name="current_bill_paid_date" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Bore Bill Amount (₹)</label><input type="number" step="0.01" name="bore_bill_amount" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Bore Bill Paid Date</label><input type="date" name="bore_bill_paid_date" class="form-control"></div>
        <hr>
        <div class="col-md-6"><label class="form-label">Renter Username (optional)</label><input type="text" name="username" class="form-control" placeholder="Create login for renter"></div>
        <div class="col-md-6"><label class="form-label">Renter Password (optional)</label><input type="text" name="password" class="form-control" placeholder="Plain text as requested"></div>
        <div class="col-12"><button class="btn btn-primary">Save Renter</button> <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a></div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
