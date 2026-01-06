<?php
$title = "Booking Filter";
$current_page = basename($_SERVER['PHP_SELF']);
include 'studLayout.php';
include 'FKParkConnection.php';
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
            <form action="bookRouting.php" method="post">
                <table class="filterTable">
                    <tr>
                        <th>
                            <label for="area">Area</label>
                        </th>
                        <td>
                            <select name="areaID" id="areaID" required class="inputStyle">
                                <option value="">-- Choose area --</option>
                                <?php
                                $sql_a = "SELECT areaID FROM parking_areas WHERE availability = 1";
                                $result_a = $conn->query($sql_a);
                                while ($row_a = $result_a->fetch_assoc()) {
                                    echo "<option value='".$row_a['areaID']."'>".$row_a['areaID']."</option>";
                                }
                                ?>
                            </select>
                        </td>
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
                        <td><input type="text" name="time" id="time" placeholder="08:00" required class="inputShortStyle"></td>
                    </tr>
                    <tr>
                        <th>
                            <label for="duration">Duration</label>
                        </th>
                        <td><select name="duration" id="duration" class="inputStyle">
                            <option value="">-- Choose duration --</option>
                            <option value="1">1 hour</option>
                            <option value="2">2 hours</option>
                            <option value="3">3 hours</option>
                            <option value="4">4 hours</option>
                            <option value="5">5 hours</option>
                        </select></td>
                    </tr>
                    <tr>
                        <th><label for="vehID">Select Vehicle</label></th>
                        <td>
                            <select name="vehID" id="vehID" required class="inputStyle">
                                <option value="">-- Choose your vehicle --</option>
                                <?php
                                $sql_v = "SELECT vehID, vehPlate, vehType FROM vehicle WHERE userID = ?";
                                $stmt_v = $conn->prepare($sql_v);
                                $stmt_v->bind_param("s", $_SESSION['userID']);
                                $stmt_v->execute();
                                $res_v = $stmt_v->get_result();

                                while ($v = $res_v->fetch_assoc()) {
                                    echo "<option value='".$v['vehID']."' type='".$v['vehType']."'>".$v['vehPlate']."</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label>Type</label>
                        </th>
                        <td>
                            <script>
                                document.getElementById('vehID').addEventListener('change', function() {
                                    let selectedOption = this.options[this.selectedIndex];
                                    let vehType = selectedOption.getAttribute('type');
                                    
                                    if (vehType) {
                                        if (vehType === 'Car') {
                                            document.getElementById('car').checked = true;
                                        } else if (vehType === 'Motorcycle') {
                                            document.getElementById('motorcycle').checked = true;
                                        }
                                    } else {
                                        document.getElementById('car').checked = false;
                                        document.getElementById('motorcycle').checked = false;
                                    }
                                });
                            </script>
                            <input type="radio" name="vehType" value="Car" id="car" required onclick="return false;">
                            <label for="car">Car</label>
                            <input type="radio" name="vehType" value="Motorcycle" id="motorcycle" required onclick="return false">
                            <label for="motorcycle">Motorcycle</label>
                        </td>
                    </tr>
                    <tr>
                        <th colspan="2" style="text-align: end;">
                            <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                            <input class="btn-secondary" type="submit" name="submitButton">
                            <input class="btn-secondary" type="reset" name="resetButton">
                        </th>
                    </tr>
                </table>
            </form>
        </main>
    </div>
</body>
</html>