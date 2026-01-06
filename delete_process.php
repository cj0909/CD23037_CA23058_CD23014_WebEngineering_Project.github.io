<?php
include 'setup.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $source = $_POST['source_page'];

    if ($source === "modify_parkarea") {
        if (empty($_POST['areaID'])) {
            echo "<script>window.alert('The data doesn't exist!')</script>";
        } else {
            $areaID = $_POST['areaID'];

            $stmt = $link->prepare("DELETE FROM parking_areas WHERE areaID = ?");
            $stmt->bind_param("s", $areaID);

            if ($stmt->execute()) {
                //Logic Check: Did we actually delete a row?
                if ($stmt->affected_rows > 0) {
                    echo "<h3>Data deleted successfully</h3>";
                } else {
                    // This happens if the areaID doesn't exist in the database
                    echo "<h3>No record found with that ID</h3>";
                }
                echo "<p>returning back to list...</p>";
                echo "<script>setTimeout(function() {
        window.location.href = 'list_parkarea.php';
        }, 3000);</script>";
            } else {
                echo "<h3>Error deleteing data</h3>";
                echo "<p>please try again later...</p>";
                echo "<script>setTimeout(function() {
        window.history.back();
}, 3000);</script>";
            }
            $stmt->close();
        }
    } else if ($source === "modify_reservation") {
        if (empty($_POST['reservationID'])) {
            echo "<script>window.alert('The data doesn't exist!')</script>";
        } else {
            $reservationID = $_POST['reservationID'];

            $stmt = $link->prepare("DELETE FROM parking_area_status WHERE reservationID = ?");
            $stmt->bind_param("s", $reservationID);

            if ($stmt->execute()) {
                //Logic Check: Did we actually delete a row?
                if ($stmt->affected_rows > 0) {
                    echo "<h3>Data deleted successfully</h3>";
                } else {
                    // This happens if the areaID doesn't exist in the database
                    echo "<h3>No record found with that ID</h3>";
                }
                echo "<p>returning back to list...</p>";
                echo "<script>setTimeout(function() {
        window.location.href = 'list_reservation.php';
        }, 3000);</script>";
            } else {
                echo "<h3>Error deleteing data</h3>";
                echo "<p>please try again later...</p>";
                echo "<script>setTimeout(function() {
        window.history.back();
}, 3000);</script>";
            }
            $stmt->close();
        }
    }
} else {
    header("Location = 'adminDashboard.php");
    exit();
}
mysqli_close($link);
