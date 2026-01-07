<?php
session_start();
include 'FKParkConnection.php';

if (isset($_POST['selectedSlot']) && isset($_SESSION['temp_booking'])) {
    $temp = $_SESSION['temp_booking'];
    $bookingDate = $temp['year'] . "-" . $temp['month'] . "-" . $temp['day'];
    $startingTime = $temp['time'] . ":00:00";
    $duration = $temp['duration'] . ":00:00";
    $spaceID = $_POST['selectedSlot'];
    $areaID = $_SESSION['temp_booking']['areaID'];
    $userID = $_SESSION['userID'];
    $vehID = $temp['vehID'];

    $sql_check = "SELECT * FROM booking WHERE spaceID = ? AND date = ? AND startingTime = ? AND areaID = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ssss", $spaceID, $bookingDate, $startingTime, $areaID);
    $stmt_check->execute();

    if ($stmt_check->get_result()->num_rows > 0) {
        echo "<script>alert('This slot is already booked for this time!'); window.history.back();</script>";
        exit();
    }

    $sql_latest = "SELECT bookingID FROM booking ORDER BY bookingID DESC LIMIT 1";
    $result = $conn->query($sql_latest);
    $newID = ($result->num_rows > 0) ? "BK" . str_pad((int)substr($result->fetch_assoc()['bookingID'], 2) + 1, 3, "0", STR_PAD_LEFT) : "BK001";

    $sql_latestqr = "SELECT bookQRID FROM bookqr ORDER BY bookQRID DESC LIMIT 1";
    $res_qr = $conn->query($sql_latestqr);
    $newQRID = ($res_qr->num_rows > 0) ? "QR" . str_pad((int)substr($res_qr->fetch_assoc()['bookQRID'], 2) + 1, 3, "0", STR_PAD_LEFT) : "QR001";

    // $destinationURL = "https://375814-webengineering-project.gt.tc/bookQR.php?id=" . $newID;
    $destinationURL = "http://localhost/Project/WebEngineering/bookQR.php?id=" . $newID;
    $qrURL = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($destinationURL);
    $dateGenerated = date("Y-m-d");

    $sql = "INSERT INTO booking (bookingID, duration, date, startingTime, spaceID, userID, vehID, areaID) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $newID, $duration, $bookingDate, $startingTime, $spaceID, $userID, $vehID, $areaID);

    if ($stmt->execute()) {
        $sql_qr = "INSERT INTO bookqr (bookQRID, qrImagePath, dateGenerated, bookingID) VALUES (?, ?, ?, ?)";
        $stmt_qr = $conn->prepare($sql_qr);
        $stmt_qr->bind_param("ssss", $newQRID, $qrURL, $dateGenerated, $newID);
        $stmt_qr->execute();

        $sql_update = "UPDATE parking_spaces SET spaceStatus = 'Occupied' WHERE spaceID = ? AND areaID = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ss", $spaceID, $areaID);
        $stmt_update->execute();

        unset($_SESSION['temp_booking']);
        header("Location: bookingList.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>