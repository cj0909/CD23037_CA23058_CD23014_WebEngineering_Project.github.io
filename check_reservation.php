<?php
include 'FKParkConnection.php';

// Change this to DATE only (YYYY-MM-DD)
$today = date("Y-m-d");

// 1. Find areas that SHOULD be occupied 
// We check if today is between or equal to start and end dates
$occupiedAreas = $conn->query("SELECT areaID FROM parking_area_status WHERE '$today' >= startDate AND '$today' <= endDate");

while ($res = $occupiedAreas->fetch_assoc()) {
    $areaID = $res['areaID'];

    // Set all spaces in this area to Occupied
    $conn->query("UPDATE parking_areas SET `availability` = 0 WHERE areaID = '$areaID' AND `availability` != 0");
    $conn->query("UPDATE parking_area_status SET areaStatus = 'Ongoing' WHERE areaID = '$areaID' AND areaStatus != 'Ongoing'");
    $conn->query("UPDATE parking_spaces SET spaceStatus = 'Occupied' WHERE areaID = '$areaID' AND spaceStatus != 'Occupied'");
}

// 2. Find areas that SHOULD be released (Today is strictly after the end date)
$expiredReservations = $conn->query("SELECT areaID FROM parking_area_status WHERE '$today' > endDate");

while ($res = $expiredReservations->fetch_assoc()) {
    $areaID = $res['areaID'];

    // Set spaces back to Empty
    $conn->query("UPDATE parking_areas SET `availability` = 1 WHERE areaID = '$areaID' AND `availability` != 1");
    $conn->query("UPDATE parking_area_status SET areaStatus = 'Completed' WHERE areaID = '$areaID' AND areaStatus != 'Completed'");
    $conn->query("UPDATE parking_spaces SET spaceStatus = 'Empty' WHERE areaID = '$areaID' AND spaceStatus = 'Occupied'");
}
?>