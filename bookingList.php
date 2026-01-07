<?php
$title = "Booking List";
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
            <div style="margin-bottom: 20px;">
                <a href="bookingFilter.php" class="tabButton">Filter</a>
                <a href="bookingList.php" class="tabButton 
                    <?php 
                        if ($current_page == 'bookingList.php') {
                            echo 'btn-active';
                        }
                    ?>">List
                </a>
                <input type="text" id="plateSearch" onkeyup="search()" placeholder="Search for plate numbers" style="width: 300px; padding: 5px; margin-bottom: 20px;">
            </div>

            <table class="vehRegHisTable">
                <tr style="background-color: #b3e5fc;"> 
                    <th>No</th>
                    <th>Area</th>
                    <th>Space</th>
                    <th>Plate Number</th>
                    <th>Duration</th>
                    <th>Action</th>
                </tr>
                <?php
                    include 'FKParkConnection.php';
                    $sql = "SELECT b.*, s.areaID, v.vehPlate, q.qrImagePath FROM booking b JOIN parking_spaces s ON b.spaceID = s.spaceID JOIN vehicle v ON b.vehID = v.vehID LEFT JOIN bookqr q ON b.bookingID = q.bookingID WHERE b.userID = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $_SESSION['userID']);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    $no = 1;
                while ($row = $result->fetch_assoc()) {
                    $sql = "SELECT * FROM vehicle WHERE vehID = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $row['vehID']);
                    $stmt->execute();
                    $result2 = $stmt->get_result();
                    $row2 = $result2->fetch_assoc();

                    $id = $row['bookingID'];
                    $viewid = "viewModal" . $id;
                    $editID = "editModal" . $id;

                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . $row['areaID'] . "</td>";
                    echo "<td>" . $row['spaceID'] . "</td>";
                    echo "<td>" . ($row2['vehPlate'] ?? 'No Plate Found') . "</td>";
                    echo "<td>" . (int)substr($row['duration'], 0, 2) . " hours</td>";
                    echo "<td><button type='button' class='btn-action' data-bs-toggle='modal' data-bs-target='#$viewid'>View</button> 
                              <button type='button' class='btn-action' style='background:#FFC107; color:black;' data-bs-toggle='modal' data-bs-target='#$editID'>Edit</button>
                              <button type='button' class='btn-action' style='background:#F44336; color:white;' onclick='if(confirm(\"Are you sure you want to delete this booking?\")) { window.location.href=\"bookDelete.php?id=" . $row['bookingID'] . "\"; }'>Delete</button>
                          </td>";   
                    echo "</tr>";
                ?>
                <!-- View Modal -->
                <div class="modal fade" id="<?php echo $viewid; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5">Booking QR - <?php echo $id; ?></h1>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="text-align: center; padding: 30px;" width="100%">    
                                <div style="background: white; border: 1px solid white; display: inline-block; padding: 10px; margin-bottom: 20px;">
                                    <img src="<?php echo $row['qrImagePath']; ?>" alt="QR Code">
                                </div>
                                <p>Scan this QR code to view your booking details.</p>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- edit modal -->
                    <div class="modal fade" id="<?php echo $editID; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Booking Info</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="bookUpdateEdit.php" method="post">
                                        <h4>Booking ID</h4>
                                        <input type='text' name='bookingID' value='<?php echo $id; ?>' readonly class="inputStyle">
                                        <h4>Area</h4>
                                        <input type="text" name="area" value="A1" readonly class="inputStyle">
                                        <h4>Space ID</h4>
                                        <input type="text" name="spaceID" value="<?php echo $row['spaceID']; ?>" readonly class="inputStyle">                          
                                        <h4>Duration (hours)</h4>
                                        <?php $dDuration = (int)substr($row['duration'], 0, 2); ?>
                                        <select name="duration" id="duration" class="inputStyle">
                                            <option value="1" <?php echo ($dDuration == 1) ? 'selected' : ''; ?>>1 hour</option>
                                            <option value="2" <?php echo ($dDuration == 2) ? 'selected' : ''; ?>>2 hours</option>
                                            <option value="3" <?php echo ($dDuration == 3) ? 'selected' : ''; ?>>3 hours</option>
                                            <option value="4" <?php echo ($dDuration == 4) ? 'selected' : ''; ?>>4 hours</option>
                                            <option value="5" <?php echo ($dDuration == 5) ? 'selected' : ''; ?>>5 hours</option>
                                        </select>
                                        <h4>Starting Time (HHMM)</h4>
                                        <?php $dTime = date("H:i", strtotime($row['startingTime'])); ?>
                                        <input type="text" name="time" value="<?php echo $dTime; ?>" required class="inputStyle">
                                        <h4>Date (DDMMYYYY)</h4>
                                        <input type="text" name="day" value="<?php echo substr($row['date'], 8, 2); ?>" required class="inputShortStyle">
                                        <input type="text" name="month" value="<?php echo substr($row['date'], 5, 2); ?>" required class="inputShortStyle">
                                        <input type="text" name="year" value="<?php echo substr($row['date'], 0, 4); ?>" required class="inputMediumStyle">
                                        <h4>Vehicle Plate</h4>
                                        <select name="vehID" id="vehIDDisplay" disabled class="inputStyle">
                                            <option value="">-- Choose your vehicle --</option>
                                            <?php
                                            $sql_v = "SELECT vehID, vehPlate FROM vehicle WHERE userID = ?";
                                            $stmt_v = $conn->prepare($sql_v);
                                            $stmt_v->bind_param("s", $_SESSION['userID']);
                                            $stmt_v->execute();
                                            $res_v = $stmt_v->get_result();

                                            while ($v = $res_v->fetch_assoc()) {
                                                $selected = ($v['vehID'] == $row['vehID']) ? "selected" : "";
                                                echo "<option value='".$v['vehID']."' $selected>".$v['vehPlate']."</option>";
                                            }
                                            ?>
                                        </select>
                                        <input type="hidden" name="vehID" value="<?php echo $row['vehID']; ?>">
                                        
                                        <div style='text-align:end'>
                                            <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> 
                                    <?php echo"
                                            <input class='btn-secondary' type='submit' name='submitButton'>
                                            <input class='btn-secondary-inverse' type='reset' name='resetButton'>
                                        </div>";
                                    ?>
                                    
                                    </form>
                                    
                                </div>
                                <div class="modal-footer">                                        
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                ?>                                          
            </table> 
            <script>
            function search() {
                let input = document.getElementById("plateSearch");
                let filter = input.value.toUpperCase();
                let table = document.getElementsByClassName("vehRegHisTable")[0];
                let tr = table.getElementsByTagName("tr");

                for (let i = 1; i < tr.length; i++) {
                    let tdPlateNumber = tr[i].getElementsByTagName("td")[3];   // Plate Number column
                    
                    if (tdPlateNumber) {
                        let txtValuePlateNumber = tdPlateNumber.textContent || tdPlateNumber.innerText;

                        if (txtValuePlateNumber.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = "";
                        } else {
                            tr[i].style.display = "none";
                        }
                    }
                }
            }
            </script>                  
        </main>
    </div>               
</body>
</html>