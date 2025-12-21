<?php
session_start();
include 'FKParkConnection.php';

$id = $_POST['vehApprovalID'];
$status = $_POST['status'];
$currentDate = date('Y-m-d');
$userID = $_SESSION['userID'];

$sql ='UPDATE vehicle_approval SET `status`=?,approvedDate=?,approvedBy=? WHERE vehApprovalID=?';
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssss', $status, $currentDate,$userID,$id) ;
$stmt->execute() ;

$redirect = $_POST['redirect'] ?? 'login.php';
header("Location: $redirect");
exit();
?>