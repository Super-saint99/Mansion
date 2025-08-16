<?php
require_once "db.php";

$userId = trim($_POST['userId'] ?? '');
$pass   = trim($_POST['password'] ?? '');

if($userId==='' || $pass===''){
  header("Location: index.php?err=Please+enter+User+ID+and+Password");
  exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE userId=? LIMIT 1");
$stmt->bind_param("s", $userId);
$stmt->execute();
$res = $stmt->get_result();
if($row = $res->fetch_assoc()){
  if($row['password'] === $pass){
    $_SESSION['uid'] = (int)$row['id'];
    $_SESSION['userId'] = $row['userId'];
    $_SESSION['role'] = $row['role'];
    $_SESSION['renter_id'] = $row['renter_id'];
    if($row['role']==='admin'){ header("Location: admin_dashboard.php"); exit; }
    if($row['role']==='renter'){ header("Location: renter_dashboard.php"); exit; }
  }
}

header("Location: index.php?err=Invalid+credentials");
exit;
?>