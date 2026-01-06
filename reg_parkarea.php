<?php
$title = "Register Parking Area";
include 'adminLayout.php';
include 'FKParkConnection.php';
?>
<style>
    <?php include 'parkarea.css'; ?>
</style>

<main class="main">
    <p class="title">Register Parking Area</p>
    <form action="insert_process.php" method="post" class="form-container">
        <input type="hidden" name="source_page" value="register_parkarea">
        <?php 
        $sql = "SELECT * FROM parking_areas ORDER BY CAST(SUBSTRING(areaID, 2) AS UNSIGNED) DESC LIMIT 1";
        $rs = mysqli_query($link, $sql);
        $row = mysqli_fetch_assoc($rs);

        if ($row === NULL){
            $id = "A1";
        }else {
            $lastID = $row['areaID'];
            $lastNumber = (int)substr($lastID, 1);
            $newNumber = $lastNumber+1;
            $id = "A" . $newNumber;
        }
        ?>
        <table>
            <tr>
                <td><b><label for="a" class="label">New Area ID</label></b></td>
                <td><input class="input-container" type="text" name="areaID" id="a" value="<?php echo $id; ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="b" class="label">Number of Parking Spaces</label></b></td>
                <td><input class="input-container" type="text" name="areaNum" id="b" placeholder="27" required></td>
            </tr>
            <tr>
                <td><b><label for="c" class="label">Availability (1 for available, 0 for not available)</label></b></td>
                <td><input class="input-container" type="text" name="availability" id="c" placeholder="1" required></td>
            </tr>
        </table>
        <div class="button-container">
            <button class="major-button" type="submit">Save</button>
            <button class="minor-button" onclick="history.back()">Cancel</button>
        </div>
    </form>
</main>
</body>
<? mysqli_close($link); ?>

</html>