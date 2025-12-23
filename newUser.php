<?php
session_start();
include "FKParkConnection.php";

if (isset($_POST['submitButton'])) {
    $userName = $_POST['userName'];
    $userID = $_POST['userID'];
    $userPassword = $userID;
    $hashedPassword = MD5($userPassword);
    $gender = $_POST['gender'];
    $faculty = $_POST['faculty'];
    $program = $_POST['program'];
    $role = "Student";

    $sql = "SELECT userID FROM user WHERE userID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userID);
    $stmt->execute();
    $result = $stmt->get_result();

    //found
    if ($result->num_rows > 0) {
        $_SESSION["success"] = false;
    }else{
        $sql = "INSERT INTO user (userID, userName, userPassword, gender, userRole) VALUES (?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $userID, $userName, $hashedPassword, $gender, $role);
        $stmt->execute();

        $sql = "INSERT INTO student (userID, faculty, program, createdBy) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $userID, $faculty,$program,$_SESSION["userID"]);
        $stmt->execute();

        $_SESSION["success"] = true;
    }

    $redirect = $_POST['redirect'] ?? 'login.php';
    header("Location: $redirect");
    exit();
}
?>