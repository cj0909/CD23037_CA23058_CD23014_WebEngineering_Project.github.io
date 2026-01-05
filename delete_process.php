<?php
include 'setup.php';

$id_to_delete = mysqli_real_escape_string($link, $_GET['id'] ?? '');

if ($id_to_delete !== '') {
    $sql = "DELETE FROM parking_areas WHERE areaID='$id_to_delete'";

    if (mysqli_query($link, $sql)) {
        echo "<h3>Data delete successfully</h3>";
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
} else {
    header("Location = 'adminDashboard.php");
    exit();
}
mysqli_close($link);