<?php
$title = "Modify Reservation";
include 'adminLayout.php';
include 'setup.php';

if (empty($_GET['id'])) {
    header("Location: list_reservation.php");
    exit();
}

$id_to_edit = $_GET['id'];

$stmt = $link->prepare("SELECT * FROM parking_area_status WHERE reservationID = ?");
$stmt->bind_param("s", $id_to_edit);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: list_reservation.php");
    exit();
}

?>
<style>
    <?php include 'parkarea.css'; ?>
</style>

<script src="popup.js"></script>

<main class="main">
    <p class="title">Modify Reservation</p>
    <form action="update_process.php" method="post" class="form-container">
        <input type="hidden" name="source_page" value="modify_reservation">
        <input type="hidden" name="reservationID" value="<?= htmlspecialchars($data['reservationID']) ?>">
        <table>
            <tr>
                <td><b><label for="a" class="label">New Area ID</label></b></td>
                <td><input class="input-container" type="text" name="areaID" id="a" value="<?= htmlspecialchars($data['areaID']) ?>" required></td>
            </tr>
            <tr>
                <td><b><label for="b" class="label">New Start Booking Period</label></b></td>
                <td><input class="input-container" type="date" name="startDate" id="b" value="<?= htmlspecialchars($data['startDate']) ?>" required></td>
            </tr>
            <tr>
                <td><b><label for="c" class="label">New End Booking Period</label></b></td>
                <td><input class="input-container" type="date" name="endDate" id="c" value="<?= htmlspecialchars($data['endDate']) ?>" required></td>
            </tr>
            <tr>
                <td><b><label for="d" class="label">New EventID (Optional)</label></b></td>
                <td><input class="input-container" type="text" name="eventID" id="d" value="<?= htmlspecialchars($data['eventID']) ?>"></td>
            </tr>
        </table>
        <div class="button-container">
            <button class="danger-button" onclick="showPopup()" type="button">Delete</button>
            <button class="major-button" type="submit">Save</button>
            <button class="minor-button" onclick="history.back()" type="button">Cancel</button>
        </div>
    </form>
</main>
<form action="delete_process.php" method="post" id="delete-form">
    <input type="hidden" name="reservationID" value="<?= $data['reservationID'] ?>">
    <input type="hidden" name="source_page" value="modify_reservation">
</form>
<div id="delete-popup" class="popup">
    <div class="popup-content">
        <p>Do you want to delete this data?</p>
        <button class="danger-button" onclick="document.getElementById('delete-form').submit();">Yes</button>
        <button class="major-button" onclick="closePopup()">No</button>
    </div>
</div>
</body>
<? mysqli_close($link); ?>

</html>