<?php
$title = "Register Reservation";
include 'adminLayout.php';
include 'FKParkConnection.php';
?>
<style>
    <?php include 'parkarea.css'; ?>
</style>

<main class="main">
    <p class="title">New Reservation</p>
    <form action="insert_process.php" method="post" class="form-container">
        <input type="hidden" name="source_page" value="register_reservation">
        <input type="hidden" name="userID" value="<?= $_SESSION['userID'] ?>">
        <input type="hidden" name="areaStatus" value="Upcoming">
        
        <table>
            <tr>
                <td><b><label for="a" class="label">Area ID</label></b></td>
                <td><input class="input-container" type="text" name="areaID" id="a" placeholder="A1" required></td>
            </tr>
            <tr>
                <td><b><label for="b" class="label">Start Booking Period</label></b></td>
                <td><input class="input-container" type="date" name="startDate" id="b" required></td>
            </tr>
            <tr>
                <td><b><label for="c" class="label">End Booking Period</label></b></td>
                <td><input class="input-container" type="date" name="endDate" id="c" required></td>
            </tr>
            <tr>
                <td><b><label for="d" class="label">Event ID (Optional)</label></b></td>
                <td><input class="input-container" type="text" name="eventID" id="d"></td>
            </tr>
        </table>
        <div class="button-container">
            <button class="major-button" type="submit">Save</button>
            <button class="minor-button" onclick="history.back()">Cancel</button>
        </div>
    </form>
</main>
</body>
<? mysqli_close($conn); ?>

</html>