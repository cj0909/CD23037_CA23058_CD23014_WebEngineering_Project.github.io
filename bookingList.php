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
                    $sql = "SELECT b.*, v.vehPlate 
                            FROM booking b 
                            LEFT JOIN vehicle v ON b.vehID = v.vehID 
                            WHERE b.userID = ? 
                            ORDER BY b.date DESC";

                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $_SESSION['userID']);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    $no = 1;
                while ($row = $result->fetch_assoc()) {
                    $id = $row['bookingID'];
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>A1</td>";
                    echo "<td>" . $row['spaceID'] . "</td>";
                    echo "<td>" . ($row['vehPlate'] ?? 'No Plate Found') . "</td>";
                    echo "<td>" . (int)$row['duration'] . " hours</td>";
                    echo "<td><button type='button' class='btn-action' data-bs-toggle='modal' data-bs-target='#qrModal$id'>View</button> 
                              <a href='bookEdit.php?id=$id' class='btn-action' style='background:#FFC107; color:black;'>Edit</a> 
                              <a href='bookDelete.php?id=$id' class='btn-action' style='background:#F44336; color:white;' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                          </td>";
                    echo "</tr>";

                    ?>
                    <div class="modal fade" id="qrModal<?php echo $id; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
                                <div class="modal-header" style="background: #1e88e5; color: white;">
                                    <h1 class="modal-title fs-5">Booking QR - <?php echo $id; ?></h1>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" style="text-align: center; padding: 30px;">
                                    <?php
                                        // $plate = $row['vehPlate'] ?? 'N/A';
                                        // $qrData = "Booking: $id | Plate: $plate | Space: " . $row['spaceID'] . " | Date: " . $row['date'];
                                        // $qrURL = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($qrData);
                                    ?>
                                    <div style="background: white; border: 1px solid #ddd; display: inline-block; padding: 10px; margin-bottom: 20px;">
                                        <img src="<?php echo $qrURL; ?>" alt="QR Code">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </table>
        </main>
    </div>
</body>
</html>