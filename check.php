<?php
session_start();
include 'FKParkConnection.php';

if (isset($_POST['submitButton'])){ //check whether is clicked
    $role = $_POST ['userRole'];
    $id = strtoupper($_POST ['userID']);
    $password = $_POST ['userPassword'];
    $password = MD5($password);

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
        $_SESSION["userPassword"] = $password;
        $_SESSION["userID"] = strtoupper($id);
        $_SESSION["userEmail"] = $row["userEmail"];
        $_SESSION["userAddress"] = $row["userAddress"];
        $_SESSION["gender"] = $row["gender"];
        $_SESSION["userPhone"] = $row["userPhone"];
        $_SESSION["role"] = $role;
        
        if ($role == "student") {
            $sql = "SELECT * FROM student WHERE userID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            $_SESSION["faculty"] = $row["faculty"];
            $_SESSION["program"] = $row["program"];
            $_SESSION["currentDemeritPoint"] = $row["currentDemeritPoint"];
            header("Location: studHome.php");
            exit();
        }else if ($role == "administrator") {
            $sql = "SELECT * FROM administrator WHERE userID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            $_SESSION["position"] = $row["position"];
            header("Location: adminDashboard.php");
            exit();
        }else if ($role == "smu") {
            $sql = "SELECT * FROM smu_staff WHERE userID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            $_SESSION["department"] = $row["department"];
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