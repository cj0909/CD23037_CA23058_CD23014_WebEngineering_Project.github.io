<?php
session_start();
include 'FKParkConnection.php';

if (isset($_POST['submitButton'])){ //check whether is clicked
    $role = $_POST ['userRole'];
    $id = strtolower($_POST ['userID']);
    $password = $_POST ['userPassword'];

    $sql = "SELECT * FROM user WHERE userID = ? AND userPassword = ? AND userRole = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $id, $password, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check result
    if ($result->num_rows > 0) {
        $_SESSION["Login"] = "YES";

        $row = $result->fetch_assoc(); //to store the entire row

        $_SESSION["userName"] = $row["userName"];
        
        if ($role == "student") {
            header("Location: studHome.php");
            exit();
        }else if ($role == "administrator") {
            header("Location: adminDashboard.php");
            exit();
        }else if ($role == "smu") {
            header("Location: smuDashboard.php");
            exit();
        }
    } else {
        $_SESSION["Login"] = "NO";
        header("Location: login.php");
        exit();
    }
}

?>