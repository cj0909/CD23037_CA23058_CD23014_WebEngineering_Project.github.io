<?php
session_start();
include 'FKParkConnection.php';

if (isset($_POST['submitButton'])){ //check whether is clicked
    $role = $_POST ['userRole'];
    $matric = $_POST ['matricNo'];
    $password = $_POST ['userPassword'];

    if ($role == 'student'){
        $sql = "SELECT * FROM student WHERE matricNo = ? AND userPassword = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $matric, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check result
        if ($result->num_rows > 0) {
            $_SESSION["Login"] = "YES";
            header("Location: studHome.php");
            exit();
        } else {
            $_SESSION["Login"] = "NO";
            header("Location: login.php");
            exit();
        }
    } else if ($role == 'administrator'){
        $sql = "SELECT * FROM administrator WHERE adminNo = ? AND userPassword = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $matric, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check result
        if ($result->num_rows > 0) {
            $_SESSION["Login"] = "YES";
            header("Location: adminDashboard.php");
            exit();
        } else {
            $_SESSION["Login"] = "NO";
            header("Location: login.php");
            exit();
        }
    } else if ($role == "smu"){
        $sql = "SELECT * FROM smu WHERE staffNo = ? AND userPassword = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $matric, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check result
        if ($result->num_rows > 0) {
            $_SESSION["Login"] = "YES";
            header("Location: smuDashboard.php");
            exit();
        } else {
            $_SESSION["Login"] = "NO";
            header("Location: login.php");
            exit();
        }
    }
}

?>