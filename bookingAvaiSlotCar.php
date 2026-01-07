<?php
$title = "Car Slot Selection";
$current_page = "bookingFilter.php";
include 'studLayout.php';
?>

<style>
    <?php 
    include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    include 'availableSlot.css';
    ?>
    #filter {
        color: white;
        background-color: #1e88e5;
    }
</style>

<main>
    <p class="mainTitle">Booking Parking Space</p>
    <div style="margin-bottom: 20px;">
        <a href="bookingFilter.php" class="tabButton 
            <?php 
                if ($current_page == 'bookingFilter.php') {
                    echo 'btn-active';
                }
            ?>">Filter
        </a>
        <a href="bookingList.php" class="tabButton">List</a>
    </div>
    <div style="display: flex; justify-content: space-around; align-items: center;">
        <form action="bookSave.php" method="post">
            <div class="slotOutsideBorder">
                <div class="slotGrid">
                    <?php 
                    include 'FKParkConnection.php';
                    $selectedSlot = isset($_GET['areaID']) ? $_GET['areaID'] : 'A1';

                    $sql = "SELECT spaceID, spaceStatus FROM parking_spaces WHERE areaID = ? ORDER BY CAST(SUBSTRING(spaceID, 2) AS UNSIGNED) ASC LIMIT 999 OFFSET 10";
                    $stmt = $conn->prepare($sql);
                    
                    $stmt->bind_param("s", $selectedSlot);
                    $stmt->execute();
                    $res = $stmt->get_result();

                    while ($row = $res->fetch_assoc()) {
                        $slotID = $row['spaceID'];
                        $slotStatus = strtolower($row['spaceStatus']);

                        if(strcasecmp($slotStatus, 'empty') == 0) {
                            $status = 'available';
                            $disabledSlot = "";
                        } else {
                            $status = 'unavailable';
                            $disabledSlot = "disabled";
                        }

                        echo "<label class='slot $status'>";
                        echo "<input type='radio' name='selectedSlot' value='$slotID' $disabledSlot required>";
                        echo "<span>$slotID</span>";
                        echo "</label>";
                    }
                    ?>
                </div>
            </div>
            <div style="text-align: end;">
                <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                <input class="btn-secondary" type="submit" name="submitButton">
                <input class="btn-secondary" type="reset" name="resetButton">
            </div>
        </form>
        <img src="imageLib/parkingSlot.png" alt="Slot" width="150px">
    </div>
</main>