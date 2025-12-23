<?php
session_start();
include "FKParkConnection.php";

if (isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = 'SELECT vehGrant FROM vehicle WHERE vehID = (SELECT vehID FROM vehicle_approval where vehApprovalID = ?)';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        $path="uploads/".$row["vehGrant"];

        if(file_exists($path)){
            unlink($path);
        }
    }

    $sql = 'DELETE FROM vehicle WHERE vehID = (SELECT vehID FROM vehicle_approval where vehApprovalID = ?)';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();

    $_SESSION["delete"] = true;
    header('Location: studVehRegiHistory.php');
    exit();
}
?>