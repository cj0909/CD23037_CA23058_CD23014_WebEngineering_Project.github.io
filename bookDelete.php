<?php
session_start();
include "FKParkConnection.php";

if (isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM booking WHERE bookingID = ? AND userID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $id, $_SESSION['userID']);

    if ($stmt->execute()) {
        echo "<script>alert('Booking deleted successfully!'); window.location.href='bookingList.php';</script>";
    } else {
        echo "<script>alert('Error delete booking: " . $conn->error . "'); window.location.href='bookingList.php';</script>";
    }
    
    $stmt->close();
    $conn->close();
    exit();
}
?>