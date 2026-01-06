<?php
session_start();
include "FKParkConnection.php";

if (isset($_GET['id'])){
    $bookingID = $_GET['id'];
    $userID = $_SESSION['userID'];

    $sql_space = "SELECT spaceID, areaID FROM booking WHERE bookingID = ? AND userID = ?";
    $stmt1 = $conn->prepare($sql_space);
    $stmt1->bind_param("ss", $bookingID, $userID);
    $stmt1->execute();
    $result = $stmt1->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $spaceID = $row['spaceID'];
        $areaID = $row['areaID'];

        $sql_qr = "DELETE FROM bookqr WHERE bookingID = ?";
        $stmt_qr = $conn->prepare($sql_qr);
        $stmt_qr->bind_param("s", $bookingID);
        $stmt_qr->execute();

        $sql_delete = "DELETE FROM booking WHERE bookingID = ?";
        $stmt2 = $conn->prepare($sql_delete);
        $stmt2->bind_param("s", $bookingID);

        if ($stmt2->execute()) {
            $sql_update = "UPDATE parking_spaces SET spaceStatus = 'Empty' WHERE spaceID = ? AND areaID = ?";
            $stmt3 = $conn->prepare($sql_update);
            $stmt3->bind_param("ss", $spaceID, $areaID);
            $stmt3->execute();

            echo "<script>alert('Booking is successfully deleted'); window.location.href='bookingList.php';</script>";
        } else {
            echo "<script>alert('Error deleting booking: " . $conn->error . "'); window.location.href='bookingList.php';</script>";
        }
    }
    
    $conn->close();
    exit();
}
?>