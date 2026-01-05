<?php
include 'setup.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $source = $_POST['source_page'] ?? '';

    if ($source === 'register_parkarea') {
        //to prevent SQL injection
        $id           = mysqli_real_escape_string($link, $_POST['areaID']);
        $num          = mysqli_real_escape_string($link, $_POST['areaNum']);
        $availability = mysqli_real_escape_string($link, $_POST['availability']);

        $sql = "INSERT INTO parking_areas (areaID, `availability`, spaceNum)
        VALUES ('$id', '$availability', '$num')";

        if (mysqli_query($link, $sql)) {
            echo "<h3>Data insert successfully</h3>";
            echo "<p>going to list page...</p>";
            echo "<script>setTimeout(function() {
                window.location.href = 'list_parkarea.php';
            }, 3000);</script>";
        } else {
            echo "<h3>Error inserting data</h3>";
            echo "<p>please try again later...</p>";
            echo "<script>setTimeout(function() {
                window.history.back();
            }, 3000);</script>";
        }
    }else if ($source === 'register_reservation') {
        $areaID = $_POST['areaID'];
        $userID = $_POST['userID'];
        $startDate = $_POST['startDate'];
        $endDate = $_POST['endDate'];
        $areaStatus = $_POST['areaStatus'];
        $eventID = !empty($_POST['eventID']) ? $_POST['eventID'] : null;

        
    }
}else {
    header("Location: adminDashboard.php");
    exit();
}
mysqli_close($link);
