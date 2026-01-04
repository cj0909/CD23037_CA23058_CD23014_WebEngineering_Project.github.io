<?php
session_start();
include 'FKParkConnection.php';

if (isset($_POST['submitButton'])) {
    $bookingID = $_POST['bookingID'];
    $vehID = $_POST['vehID'];
    $duration = (int)$_POST['duration'];
    $sDuration = str_pad($duration, 2, "0", STR_PAD_LEFT) . ":00:00";

    $rawTime = $_POST['time'];
    if(strpos($rawTime, ":") !== false){
        $sTime = $rawTime . ":00";
    } else {
        $hour = substr($rawTime, 0, 2);
        $minute = substr($rawTime, 2, 2);
        $sTime = $hour . ":" . $minute . ":00";
    }
    
    $day = $_POST['day'];
    $month = $_POST['month'];
    $year = $_POST['year'];
    $sDate = "$year-$month-$day";

    $sql = "UPDATE booking SET vehID = ?, duration = ?, startingTime = ?, date = ? WHERE bookingID = ?";   
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $vehID, $sDuration, $sTime, $sDate, $bookingID);

    if ($stmt->execute()) {
        echo "<script>alert('Booking updated successfully!'); window.location.href='bookingList.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $stmt->close();
    $conn->close();
} else {
    header("Location: bookingList.php");
    exit();
}
?>