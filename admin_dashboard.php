<?php
require_once "db.php";
if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){ header("Location: index.php"); exit; }

$renters = $conn->query("SELECT r.*, u.userId AS username FROM renters r 
                         LEFT JOIN users u ON u.renter_id = r.id AND u.role='renter'
                         ORDER BY r.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Kandikonda Hari House Rent Records Dashboard</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
<style>.table-responsive{max-height:65vh;overflow:auto;}</style>
</head>
<body class="bg-page">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Kandikonda Hari House Rent</a>
    <div class="d-flex">
      <a class="btn btn-light btn-sm me-2" href="add_renter.php">Add Renter</a>
      <a class="btn btn-warning btn-sm me-2" href="reset_password.php">Reset Password</a>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-3">
  <div class="card shadow-sm">
    <div class="card-header bg-white">
      <h5 class="mb-0 text-primary">All Renters</h5>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead class="table-light sticky-top">
            <tr>
              <th>ID</th>
              <th>Photo</th>
              <th>Name</th>
              <th>Username</th>
              <th>Guardian</th>
              <th>Phone</th>
              <th>Rent (₹)</th>
              <th>Admission</th>
              <th>Vacate</th>
              <th>Rent Status</th>
              <th>Rent Paid Date</th>
              <th>Current Bill</th>
              <th>Bill Paid Date</th>
              <th>Bore Bill</th>
            </tr>
          </thead>
          <tbody>
          <?php while($r=$renters->fetch_assoc()): ?>
            <tr>
              <td><?php echo $r['id']; ?></td>
              <td><?php if($r['photo']): ?><img src="<?php echo htmlspecialchars($r['photo']); ?>" class="rounded" style="height:40px;width:40px;object-fit:cover;"><?php endif; ?></td>
              <td><?php echo htmlspecialchars($r['renter_name']); ?></td>
              <td><?php echo htmlspecialchars($r['username'] ?? ''); ?></td>
              <td><?php echo htmlspecialchars($r['guardian_name']); ?></td>
              <td><?php echo htmlspecialchars($r['phone_number']); ?></td>
              <td><?php echo htmlspecialchars($r['rent_amount']); ?></td>
              <td><?php echo htmlspecialchars($r['admission_date']); ?></td>
              <td><?php echo htmlspecialchars($r['vacate_date']); ?></td>
              <td><span class="badge <?php echo ($r['rent_status']==='Paid'?'bg-success':'bg-danger'); ?>"><?php echo htmlspecialchars($r['rent_status']); ?></span></td>
              <td><?php echo htmlspecialchars($r['rent_paid_date']); ?></td>
              <td><?php echo htmlspecialchars($r['current_bill_amount']); ?></td>
              <td><?php echo htmlspecialchars($r['current_bill_paid_date']); ?></td>
              <td><?php echo htmlspecialchars($r['bore_bill_amount']); ?></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
