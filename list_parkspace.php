<?php
$title = "Parking Space List";
include 'adminLayout.php';
include 'FKParkConnection.php';
include 'create_parkspace.php';

$stmt = $link->query("SELECT * FROM parking_spaces ORDER BY CAST(SUBSTRING(spaceID, 2) AS UNSIGNED) ASC");

?>

<style>
    <?php include 'parkarea.css'; ?>
</style>

<script src="popup.js"></script>

<main class="main">
    <p class="title">Parking Space List</p>
    <?php if ($stmt->num_rows > 0) { ?>
        <div class="list-container">
            <table class="table-container">
                <tr class="first-list">
                    <td><b>Space ID</b></td>
                    <td><b>Parking Space Status</b></td>
                    <td><b>Parking Duration</b></td>
                    <td><b>Parking QR</b></td>
                </tr>
                <?php while ($row = $stmt->fetch_assoc()) { ?>
                    <tr class="member-list" onclick="window.location.href='modify_parkspace.php?id=<?= $row['spaceID'] ?>'">
                        <td><?php echo $row['spaceID'] ?></td>
                        <td><?php echo $row['spaceStatus'] ?></td>
                        <td><?php echo $row['parkDuration'] ?></td>
                        <td><button class="minor-button" onclick="event.stopPropagation(); showQR_popup('<?= $row['parkQR'] ?>')">View</button></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } else { ?>
        <div class="list-container">
            <p>No existing parking space found... Please register parking area before viewing parking space</p>
            <div class="button-container">
                <button class="major-button" onclick="window.location.href='reg_parkarea.php'">Add</button>
            </div>
        </div>
    <?php } ?>
</main>
<div id="QR-popup" class="popup">
    <div class="popup-content">
        <img id="popup-img" src="" alt="parkQR" style="display: block; margin: 20px auto;">
        <button onclick="closeQR_popup()" class="danger-button"><img class="close-img" src="imageLib/close.png" alt="close"></button>
    </div>
</div>
</body>
<? mysqli_close($link); ?>

</html>