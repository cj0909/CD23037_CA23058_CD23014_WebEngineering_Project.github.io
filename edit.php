<?php
session_start();
include 'FKParkConnection.php';

if (isset($_POST['submitButton'])) {
    $email = $_POST['userEmail'];
    $phone = $_POST['userPhone'];
    $address = $_POST['userAddress'];

    $sql = "UPDATE user SET userEmail=?, userPhone=?, userAddress=? WHERE userID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $email, $phone, $address, $_SESSION["userID"]);
    $stmt->execute();

    $_SESSION["userEmail"] = $email;
    $_SESSION["userPhone"] = $phone;
    $_SESSION["userAddress"] = $address;
    $_SESSION["success"] = true;

    $redirect = $_POST['redirect'] ?? 'login.php';
    header("Location: $redirect");
    exit();
}
?>