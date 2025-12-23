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
                    for($i=1; $i<=24; $i++) {
                        // Logic for special IDs and statuses like your image
                        $slotID = sprintf("S%02d", $i);
                        $status = "available";
                        if(in_array($i, [5, 13, 14, 20])) $status = "unavailable";
                        if(in_array($i, [10, 11, 12])) $status = "closed";

                        $disabled = "";
                        if ($status != 'available') {
                            $disabled = "disabled";
                        }

                        echo "<label class='slot $status'>";
                        echo "<input type='radio' name='selectedSlot' value='$slotID' $disabled required>";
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