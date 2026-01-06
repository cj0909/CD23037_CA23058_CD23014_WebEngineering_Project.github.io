<?php
include 'FKParkConnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $source = $_POST['source_page'];
    if ($source === "start_parking") {
        $spaceID = $_POST['spaceID'];
        $parkDuration = (int)$_POST['parkDuration'];
        $expiryTime = date("Y-m-d H:i:s", strtotime("+$parkDuration minutes"));
        $spaceStatus = "Occupied";
        $userID = $_POST['userID'];

        $stmt = $conn->prepare("UPDATE parking_spaces SET spaceStatus = ?, parkDuration = ?, expiryTime = ?, userID = ? WHERE spaceID = ?");
        $stmt->bind_param("sisss", $spaceStatus, $parkDuration, $expiryTime, $userID, $spaceID);

        if ($stmt->execute()) {
            echo "<h3>Parking start successfully</h3>";
            echo "<p>returning back to list page...</p>";
            echo "<script>setTimeout(function() {
            window.location.href = 'list_parkspace.php';
        }, 3000);</script>";
        } else {
            echo "<h3>Error updating parking space</h3>";
            echo "<p>please try again later...</p>";
            echo "Error: " . $stmt->error;
            echo "<script>setTimeout(function() {
            window.history.back();
        }, 3000);</script>";
        }
        $stmt->close();
    } else if ($source === "end_parking") {
        $spaceID = $_POST['spaceID'];
        $parkDuration = null;
        $expiryTime = null;
        $spaceStatus = "Empty";
        $userID = null;

        $stmt = $conn->prepare("UPDATE parking_spaces SET spaceStatus = ?, parkDuration = ?, expiryTime = ?, userID = ? WHERE spaceID = ?");
        $stmt->bind_param("sisss", $spaceStatus, $parkDuration, $expiryTime, $userID, $spaceID);

        if ($stmt->execute()) {
            echo "<h3>Parking cancel successfully</h3>";
            echo "<p>returning back to list page...</p>";
            echo "<script>setTimeout(function() {
            window.location.href = 'list_parkspace.php';
        }, 3000);</script>";
        } else {
            echo "<h3>Error updating parking space</h3>";
            echo "<p>please try again later...</p>";
            echo "Error: " . $stmt->error;
            echo "<script>setTimeout(function() {
            window.history.back();
        }, 3000);</script>";
        }
    } else {
        header("Location: list_parkspace.php");
        exit();
    }
} else {
    header("Location: list_parkspace.php");
    exit();
}
