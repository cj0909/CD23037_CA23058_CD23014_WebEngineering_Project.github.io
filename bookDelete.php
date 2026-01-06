<?php
session_start();
include "FKParkConnection.php";

if (isset($_GET['id'])){
    $bookingID = $_GET['id'];
    $userID = $_SESSION['userID'];

    $sql_space = "SELECT spaceID FROM booking WHERE bookingID = ? AND userID = ?";
    $stmt1 = $conn->prepare($sql_space);
    $stmt1->bind_param("ss", $bookingID, $userID);
    $stmt1->execute();
    $result = $stmt1->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $spaceID = $row['spaceID'];

        $sql_delete = "DELETE FROM booking WHERE bookingID = ?";
        $stmt2 = $conn->prepare($sql_delete);
        $stmt2->bind_param("s", $bookingID);

        if ($stmt2->execute()) {
            $updateSql = "UPDATE parking_spaces SET spaceStatus = 'Empty' WHERE spaceID = ?";
            $stmt3 = $conn->prepare($updateSql);
            $stmt3->bind_param("s", $spaceID);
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