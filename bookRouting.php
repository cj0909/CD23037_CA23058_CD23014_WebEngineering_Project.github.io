<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['temp_booking'] = $_POST;

    if ($_POST['vehType'] == 'Car') {
        header('Location: bookingAvaiSlotCar.php');
    } else {
        header('Location: bookingAvaiSlotMotor.php');
    }
    exit();
}