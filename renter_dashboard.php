<?php
require_once "db.php";
if(!isset($_SESSION['role']) || $_SESSION['role']!=='renter'){ header("Location: index.php"); exit; }
$renter_id = (int)($_SESSION['renter_id'] ?? 0);
if($renter_id<=0){ header("Location: index.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM renters WHERE id=? LIMIT 1");
$stmt->bind_param("i", $renter_id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>My Rent Details</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-page">
<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand">My Rent Details</span>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container mt-3">
  <div class="card shadow-sm">
    <div class="card-header"><strong><?php echo htmlspecialchars($r['renter_name']); ?></strong></div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <table class="table table-sm">
            <tr><th>Guardian</th><td><?php echo htmlspecialchars($r['guardian_name']); ?></td></tr>
            <tr><th>Phone</th><td><?php echo htmlspecialchars($r['phone_number']); ?></td></tr>
            <tr><th>Rent Amount</th><td>₹ <?php echo htmlspecialchars($r['rent_amount']); ?></td></tr>
            <tr><th>Rent Status</th><td><span class="badge <?php echo ($r['rent_status']==='Paid'?'bg-success':'bg-danger'); ?>"><?php echo htmlspecialchars($r['rent_status']); ?></span></td></tr>
            <tr><th>Rent Paid Date</th><td><?php echo htmlspecialchars($r['rent_paid_date']); ?></td></tr>
            <tr><th>Admission Date</th><td><?php echo htmlspecialchars($r['admission_date']); ?></td></tr>
            <tr><th>Vacate Date</th><td><?php echo htmlspecialchars($r['vacate_date']); ?></td></tr>
          </table>
        </div>
        <div class="col-md-6">
          <table class="table table-sm">
            <tr><th>Current Bill Amount</th><td>₹ <?php echo htmlspecialchars($r['current_bill_amount']); ?></td></tr>
            <tr><th>Current Bill Paid Date</th><td><?php echo htmlspecialchars($r['current_bill_paid_date']); ?></td></tr>
            <tr><th>Bore Bill Amount</th><td>₹ <?php echo htmlspecialchars($r['bore_bill_amount']); ?></td></tr>
            <tr><th>Bore Bill Paid Date</th><td><?php echo htmlspecialchars($r['bore_bill_paid_date']); ?></td></tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
