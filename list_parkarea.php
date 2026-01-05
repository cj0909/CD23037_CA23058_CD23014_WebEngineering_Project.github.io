<?php
$title = "Parking Area List";
include 'adminLayout.php';
include 'setup.php';

$sql = "SELECT * FROM parking_areas";
$result = mysqli_query($link, $sql);
?>

<style>
    <?php include 'parkarea.css'; ?>
</style>

<main class="main">
    <p class="title">Parking Area List</p>
    <?php if (mysqli_num_rows($result) > 0) { ?>
        <div class="list-container">
            <table class="table-container">
                <tr class="first-list" colspan="3">
                    <td><b>Area ID</b></td>
                    <td><b>Parking Space Number</b></td>
                    <td><b>Availability</b></td>
                </tr>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr class="member-list" onclick="window.location.href='modify_parkarea.php?id=<?= $row['areaID'] ?>'">
                    <td><?php echo $row['areaID'] ?></td>
                    <td><?php echo $row['spaceNum'] ?></td>
                    <td><?php echo $row['availability'] ?></td>
                </tr>
                <?php } ?>
            </table>
            <div class="button-container">
                <button class="major-button" onclick="window.location.href='reg_parkarea.php'">Add</button>
            </div>
        </div>
    <?php } else { ?>
        <div class="list-container">
            <p>No existing parking area found... Please register a new one in Register Parking Area page</p>
            <div class="button-container">
                <button class="major-button" onclick="window.location.href='reg_parkarea.php'">Add</button>
            </div>
        </div>
    <?php } ?>
</main>
</body>
<? mysqli_close($link); ?>

</html>