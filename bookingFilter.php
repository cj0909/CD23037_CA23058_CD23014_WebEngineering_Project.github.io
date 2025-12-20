<?php
$title = "Booking Filter";
$current_page = basename($_SERVER['PHP_SELF']);
include 'studLayout.php';
?>

<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    ?>
    #filter {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Booking Parking Space</p>
            <div class="tabs" style="margin-bottom: 20px;">
                <a href="bookingFilter.php" class="tabButton 
                    <?php 
                        if ($current_page == 'bookingFilter.php') {
                            echo 'btn-active';
                        }
                    ?>">Filter
                </a>
                <a href="bookingList.php" class="tabButton 
                    <?php 
                        if ($current_page == 'bookingList.php') {
                            echo 'btn-active';
                        }
                    ?>">List
                </a>
            </div>
                <table class="filterTable">
                    <tr>
                        <th>
                            <label for="area">Area</label>
                        </th>
                        <td><input type="text" name="area" id="area" placeholder="A1" required class="inputStyle"></td>
                    </tr>
                    <tr>
                        <th>
                            <label for="date">Date</label>
                        </th>
                        <td>
                            <input type="text" name="day" id="date" placeholder="DD" required class="inputShortStyle">
                            <input type="text" name="month" id="date" placeholder="MM" required class="inputShortStyle">
                            <input type="text" name="year" id="date" placeholder="YYYY" required class="inputMediumStyle">
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="time">Time</label>
                        </th>
                        <td><input type="text" name="time" id="time" placeholder="0800" required class="inputShortStyle"></td>
                    </tr>
                    <tr>
                        <th>
                            <label for="duration">Duration</label>
                        </th>
                        <td><select name="duration" id="duration" class="inputStyle">
                            <option value="1">1 hour</option>
                            <option value="2" selected>2 hours</option>
                            <option value="3">3 hours</option>
                            <option value="4">4 hours</option>
                            <option value="5">5 hours</option>
                        </select></td>
                    </tr>
                    <tr>
                        <th>
                            <label for="plate">Plate number</label>
                        </th>
                        <td><input type="text" name="vehPlate" id="plate" placeholder="MJS8008" required class="inputStyle"></td>
                    </tr>
                    <tr>
                        <th>
                            <label>Type</label>
                        </th>
                        <td>
                            <input type="radio" name="vehType" value="Car" id="car" required>
                            <label for="car">Car</label>
                            <input type="radio" name="vehType" value="Motorcycle" id="motorcycle" required>
                            <label for="motorcycle">Motorcycle</label>
                        </td>
                    </tr>
                    <tr>
                        <th colspan="2" style="text-align: end;">
                            <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                            <input class="btn-secondary" type="submit" name="submitButton">
                            <input class="buttonReset" type="reset" name="resetButton">
                        </th>
                    </tr>
                </table>
            </form>
        </main>
    </div>
</body>
</html>