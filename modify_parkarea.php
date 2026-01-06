<?php
$title = "Modify Parking Area";
include 'adminLayout.php';
include 'FKParkConnection.php';

$id_to_edit = mysqli_real_escape_string($link, $_GET['id'] ?? '');

$sql = "SELECT * FROM parking_areas WHERE areaID='$id_to_edit'";
$rs = mysqli_query($link, $sql);
$data = mysqli_fetch_assoc($rs);

if (!$data) {
    header("Location: list_parkarea.php");
    exit();
}
?>
<style>
    <?php include 'parkarea.css'; ?>
</style>

<script src="popup.js"></script>

<main class="main">
    <p class="title">Modify Parking Area</p>
    <form action="update_process.php" method="post" class="form-container">
        <input type="hidden" name="source_page" value="modify_parkarea">
        <table>
            <tr>
                <td><b><label for="a" class="label">New Area ID</label></b></td>
                <td><input class="input-container" type="text" name="areaID" id="a" value="<?= htmlspecialchars($data['areaID']) ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="b" class="label">Number of Parking Spaces</label></b></td>
                <td><input class="input-container" type="text" name="areaNum" id="b" value="<?= htmlspecialchars($data['spaceNum']) ?>" required></td>
            </tr>
            <tr>
                <td><b><label for="c" class="label">Availability (1 for available, 0 for not available)</label></b></td>
                <td><input class="input-container" type="text" name="availability" id="c" value="<?= htmlspecialchars($data['availability']) ?>" required></td>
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
    <input type="hidden" name="areaID" value="<?= $data['areaID'] ?>">
    <input type="hidden" name="source_page" value="modify_parkarea">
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