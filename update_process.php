<?php
include 'setup.php';

//check if the form is actually submited
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $source = $_POST['source_page'] ?? '';

    if ($source === 'modify_parkarea') {
        $id = mysqli_real_escape_string($link, $_POST['areaID']);
        $num = mysqli_real_escape_string($link, $_POST['areaNum']);
        $availability = mysqli_real_escape_string($link, $_POST['availability']);

        $sql = "UPDATE parking_areas SET
    spaceNum = '$num',
    `availability` = '$availability'
    WHERE areaID = '$id'";

        if (mysqli_query($link, $sql)) {
            echo "<h3>Data update successfully</h3>";
            echo "<p>returning back to list page...</p>";
            echo "<script>setTimeout(function() {
            window.location.href = 'list_parkarea.php';
        }, 3000);</script>";
        } else {
            echo "<h3>Error updating data</h3>";
            echo "<p>please try again later...</p>";
            echo "<script>setTimeout(function() {
            window.history.back();
        }, 3000);</script>";
        }
    }
} else {
    header("Location: adminDashboard.php");
    exit();
}
mysqli_close($link);
