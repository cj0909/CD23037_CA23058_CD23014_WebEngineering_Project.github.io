<?php
include 'FKParkConnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $source = $_POST['source_page'] ?? '';

    if ($source === 'register_parkarea') {
        //to prevent SQL injection
        $id           = $_POST['areaID'];
        $num          = $_POST['areaNum'];
        $availability = $_POST['availability'];

        $stmt = $conn -> prepare("INSERT INTO parking_areas (areaID, `availability`, spaceNum) VALUES (?, ?, ?)");

        $stmt -> bind_param("sii", $id, $availability, $num);

        if ($stmt -> execute()) {
            echo "<h3>Data insert successfully</h3>";
            echo "<p>going to list page...</p>";
            echo "<script>setTimeout(function() {
                window.location.href = 'list_parkarea.php';
            }, 3000);</script>";
        } else {
            echo "<h3>Error inserting data</h3>";
            echo "<p>please try again later...</p>";
            echo "Error: " . $stmt->error;
            echo "<script>setTimeout(function() {
                window.history.back();
            }, 3000);</script>";
        }
        $stmt -> close();

    }else if ($source === 'register_reservation') {
        $areaID = $_POST['areaID'];
        $userID = $_POST['userID'];
        $startDate = $_POST['startDate'];
        $endDate = $_POST['endDate'];
        $areaStatus = $_POST['areaStatus'];
        $eventID = !empty($_POST['eventID']) ? $_POST['eventID'] : null;

        $stmt = $conn -> prepare("INSERT INTO parking_area_status (areaID, userID, startDate, endDate, areaStatus, eventID) VALUES (?, ?, ?, ?, ?, ?)");

        $stmt -> bind_param("ssssss", $areaID, $userID, $startDate, $endDate, $areaStatus, $eventID);

        if ($stmt -> execute()) {
            echo "<h3>Data insert successfully</h3>";
            echo "<p>going to list page...</p>";
            echo "<script>setTimeout(function() {
                window.location.href = 'list_reservation.php';
            }, 3000);</script>";
        } else {
            echo "<h3>Error inserting data</h3>";
            echo "<p>please try again later...</p>";
            echo "Error: " . $stmt->error;
            echo "<script>setTimeout(function() {
                window.history.back();
            }, 3000);</script>";
        }
        $stmt -> close();
        
    }
}else {
    header("Location: adminDashboard.php");
    exit();
}
mysqli_close($conn);
