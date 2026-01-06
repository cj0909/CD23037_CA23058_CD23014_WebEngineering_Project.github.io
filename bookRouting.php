<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['temp_booking'] = $_POST;
    $area = $_POST['areaID'];

    if ($_POST['vehType'] == 'Car') {
        header("Location: bookingAvaiSlotCar.php?areaID=" . $area);
    } else {
        header("Location: bookingAvaiSlotMotor.php?areaID=" . $area);
    }
    exit();
}
?>