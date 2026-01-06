<?php
include 'FKParkConnection.php';

//check if the form is actually submited
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $source = $_POST['source_page'] ?? '';

    if ($source === 'modify_parkarea') {
        $id = $_POST['areaID'];
        $num = $_POST['areaNum'];
        $availability = $_POST['availability'];

        $stmt = $link->prepare("UPDATE parking_areas SET spaceNum = ?, `availability` = ? WHERE areaID = ?");

        $stmt->bind_param("iis", $num, $availability, $id);

        if ($stmt->execute()) {
            echo "<h3>Data update successfully</h3>";
            echo "<p>returning back to list page...</p>";
            echo "<script>setTimeout(function() {
            window.location.href = 'list_parkarea.php';
        }, 3000);</script>";
        } else {
            echo "<h3>Error updating data</h3>";
            echo "<p>please try again later...</p>";
            echo "Error: " . $stmt->error;
            echo "<script>setTimeout(function() {
            window.history.back();
        }, 3000);</script>";
        }
        $stmt -> close();

    } else if($source === "modify_reservation") {
        $id = $_POST['reservationID'];
        $areaID = $_POST['areaID'];
        $startDate = $_POST['startDate'];
        $endDate = $_POST['endDate'];
        $eventID = !empty($_POST['eventID']) ? $_POST['eventID'] : null;

        $stmt = $link -> prepare("UPDATE parking_area_status SET areaID = ?, startDate = ?, endDate = ?, eventID = ? WHERE reservationID = ?");

        $stmt -> bind_param("sssss", $areaID, $startDate, $endDate, $eventID, $id);
        if ($stmt -> execute()){
            echo "<h3>Data update successfully</h3>";
            echo "<p>returning back to list page...</p>";
            echo "<script>setTimeout(function() {
            window.location.href = 'list_reservation.php';
        }, 3000);</script>";
        } else {
            echo "<h3>Error updating data</h3>";
            echo "<p>please try again later...</p>";
            echo "Error: " . $stmt->error;
            echo "<script>setTimeout(function() {
            window.history.back();
        }, 3000);</script>";
        }
        $stmt -> close();

    }
} else {
    header("Location: adminDashboard.php");
    exit();
}
mysqli_close($link);
