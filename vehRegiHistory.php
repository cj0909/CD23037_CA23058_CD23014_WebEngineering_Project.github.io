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
                    <th>Approved Date</th>
                    <th>Status</th>
                    <th>Approved by</th>
                </tr>
            ";
            while ($row = $result->fetch_assoc()) {
                $sql = "SELECT * FROM vehicle_approval WHERE vehApprovalID = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $row['vehApprovalID']);
                $stmt->execute();
                $result2 = $stmt->get_result();
                while ($row2 = $result2->fetch_assoc()) {
                    echo "<tr><td>" . $row2['vehApprovalID'] . "</td>";
                    echo "<td>". $row["vehPlate"] ."</td>";
                    echo "<td>". $row2["submissionDate"] ."</td>";
                    echo "<td>". $row2["approvedDate"] ."</td>";
                    echo "<td>". $row2["status"] ."</td>";
                    echo "<td>". $row2["approvedBy"] ."</td></tr>";
                }
            }
            echo "<tr><td colspan='6' style='text-align: end;'><button class='btn-secondary' onclick='window.location.href=\"studRegisterVehicle.php\"'>Back</button></td></tr>";
            echo "</table>";
            ?>
        </main>
    </div>
</body>
</html>