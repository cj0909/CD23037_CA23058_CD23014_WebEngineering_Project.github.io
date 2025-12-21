<?php
session_start();
include "FKParkConnection.php";

if (isset($_POST["submitButton"])){

    $userID = $_POST["userID"];
    $userName = $_POST["userName"];
    $gender = $_POST["gender"];
    $userEmail = $_POST["userEmail"];
    $userPhone = $_POST["userPhone"];
    $userAddress = $_POST["userAddress"];
    $userRole = $_POST["userRole"];
    if ($userRole == "Student"){
        $faculty = $_POST["faculty"];
        $program = $_POST["program"];
        $sql = "UPDATE student SET faculty=?,program=? WHERE userID=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $faculty, $program, $userID);
        $stmt->execute();
    }
    
    $sql = "UPDATE user SET userName=?,gender=?,userEmail=?,userPhone=?,userAddress=? WHERE userID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $userName, $gender, $userEmail, $userPhone, $userAddress, $userID);
    $stmt->execute();
    
    $_SESSION["success"] = true;
    $redirect = $_POST['redirect'] ?? 'login.php';
    header("Location: $redirect");
    exit();
}
?>