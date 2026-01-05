<?php
$title = "Reservation List";
include 'adminLayout.php';
include 'setup.php';

$sql = "SELECT * FROM parking_area_status";
$result = mysqli_query($link, $sql);
?>

<style>
    <?php include 'parkarea.css'; ?>
</style>

<main class="main">
    <p class="title">Reservation List</p>
    <?php if (mysqli_num_rows($result) > 0) { ?>
        <div class="list-container">
            <table class="table-container">
                <tr class="first-list" colspan="3">
                    <td><b>Area ID</b></td>
                    <td><b>Start Booking Period</b></td>
                    <td><b>End Booking Period</b></td>
                    <td><b>Status</b></td>
                    <td><b>Event ID</b></td>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr class="member-list" onclick="window.location.href='modify_reservation.php?id=<?= $row['reservationID'] ?>'">
                        <td><?php echo $row['areaID'] ?></td>
                        <td><?php echo $row['startDate'] ?></td>
                        <td><?php echo $row['endDate'] ?></td>
                        <td><?php echo $row['areaStatus'] ?></td>
                        <td><?php echo $row['eventID'] ?></td>
                    </tr>
                <?php } ?>
            </table>
            <div class="button-container">
                <button class="major-button" onclick="window.location.href='reg_reservation.php'">Add</button>
            </div>
        </div>
    <?php } else { ?>
        <div class="list-container">
            <p>No existing reservation found... Please add a new reservation here</p>
            <div class="button-container">
                <button class="major-button" onclick="window.location.href='reg_reservation.php'">Add</button>
            </div>
        </div>
    <?php } ?>
</main>
</body>
<? mysqli_close($link); ?>

</html>