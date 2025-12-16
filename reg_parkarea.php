<?php
$title = "Register Parking Area";
include 'adminLayout.php';
?>
<style>
    <?php include 'reg_parkarea.css'; ?>
</style>

<main class="main">
    <p class="title">Register Parking Area</p>
    <form action="" method="post" class="form-container">
        <table>
            <tr>
                <td><b><label for="a" class="label">New Area ID</label></b></td>
                <td><input class="input-container"="text" name="areaID" id="a" value="A1" readonly></td>
            </tr>
            <tr>
                <td><b><label for="b" class="label">Number of Parking Spaces</label></b></td>
                <td><input class="input-container" type="text" name="areaNum" id="b" placeholder="27"></td>
            </tr>
            <tr>
                <td><b><label for="c" class="label">Availability</label></b></td>
                <td><input class="input-container" type="text" name="availability" id="c" placeholder="Empty"></td>
            </tr>
        </table>
        <div class="button-container">
            <button type="submit">Save</button>
            <button onclick="history.back()">Cancel</button>
        </div>
    </form>
</main>

</body>

</html>