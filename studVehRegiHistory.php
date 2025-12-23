<?php
$title = "Vehicle Registration History";
include 'studLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    ?>
    #regiVehi {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Vehicle Registration History</p>
            <p id="redNotif">Registration deleted successfully!</p> 
            <?php
            include 'FKParkConnection.php';
            $sql = "SELECT * FROM vehicle WHERE userID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $_SESSION['userID']);
            $stmt->execute();
            $result = $stmt->get_result();
            echo"
                <table class='vehRegHisTable'>
                <tr>
                    <th>Approval ID</th>
                    <th>Vehicle Plate Number</th>
                    <th>Submission Date</th>
                    <th>Approval Date</th>
                    <th>Status</th>
                    <th>By</th>
                    <td></td>
                </tr>
            ";
            while ($row = $result->fetch_assoc()) {
                $sql = "SELECT * FROM vehicle_approval WHERE vehID = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $row['vehID']);
                $stmt->execute();
                $result2 = $stmt->get_result();
                while ($row2 = $result2->fetch_assoc()) {
                    echo "<tr><td>" . $row2['vehApprovalID'] . "</td>";
                    echo "<td>". $row["vehPlate"] ."</td>";
                    echo "<td>". $row2["submissionDate"] ."</td>";
                    echo "<td>". $row2["approvedDate"] ."</td>";
                    echo "<td>". $row2["status"] ."</td>";
                    echo "<td>". $row2["approvedBy"] ."</td>";
                    echo "
                    <td>
                        <button id='red_{$row2['vehApprovalID']}' class='btn-red' type=\"button\" onclick=\"if(confirm('Are you sure you want to delete this registration? (This action cannot be undone!)')){window.location.href='deleteVehGrant.php?id=".$row2['vehApprovalID']."'}\">Delete</button>
                    </td></tr>
                    ";
                    if($row2["status"] != "Pending"){
                        echo"
                        <script>
                            document.getElementById('red_{$row2['vehApprovalID']}').disabled = true;
                        </script>
                        ";
                    }
                }
            }
            echo "<tr><td colspan='7' style='text-align: end;'><button class='btn-secondary' onclick='window.location.href=\"studRegisterVehicle.php\"'>Back</button></td></tr>";
            echo "</table>";

            if (isset($_SESSION["delete"]) && $_SESSION["delete"] === true) {
                echo '<script>
                    document.getElementById("redNotif").style.display = "block";
                    setTimeout(function() {
                        document.getElementById("redNotif").style.display = "none";
                    }, 3000);
                </script>';
                unset($_SESSION["delete"]);
            }
            ?>
        </main>
    </div>
</body>
</html>