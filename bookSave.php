<?php
session_start();
include 'FKParkConnection.php';

if (isset($_POST['selectedSlot']) && isset($_SESSION['temp_booking'])) {
    $temp = $_SESSION['temp_booking'];
    
    // Format data for SQL
    $bookingDate = $temp['year'] . "-" . $temp['month'] . "-" . $temp['day'];
    $startingTime = $temp['time'] . "00:00";
    $duration = $temp['duration'] . ":00:00";
    $spaceID = $_POST['selectedSlot'];
    $userID = $_SESSION['userID'];
    $vehID = $temp['vehID'];

    // Generate Booking ID
    $sql_latest = "SELECT bookingID FROM booking ORDER BY bookingID DESC LIMIT 1";
    $result = $conn->query($sql_latest);
    $newID = ($result->num_rows > 0) ? "BK" . str_pad((int)substr($result->fetch_assoc()['bookingID'], 2) + 1, 3, "0", STR_PAD_LEFT) : "BK001";

    // Insert into 'booking' table
    $sql = "INSERT INTO booking (bookingID, duration, date, startingTime, spaceID, userID, vehID) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $newID, $duration, $bookingDate, $startingTime, $spaceID, $userID, $vehID);

    if ($stmt->execute()) {
        unset($_SESSION['temp_booking']);
        header("Location: bookingList.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>