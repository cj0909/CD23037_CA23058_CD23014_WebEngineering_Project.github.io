<?php
$title = "Vehicle List";
include 'studLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    ?>
    #ViewVeh {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Vehicle List</p>
            <?php
            include 'FKParkConnection.php';
            $sql = "SELECT * FROM vehicle WHERE userID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $_SESSION['userID']);
            $stmt->execute();
            $result = $stmt->get_result();
            echo"
                <table class='vehRegHisTable' width='70%'>
                <tr>
                    <th>Plate Number</th>
                    <th>Type</th>
                    <th>Model</th>
                    <th>Vehicle Grant</th>
                    <th>Status</th>
                </tr>
            ";
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row['vehPlate'] . "</td>";
                echo "<td>". $row["vehType"] ."</td>";
                echo "<td>". $row["vehModel"] ."</td>";
                echo "<td>". $row["vehGrant"] ."</td>";

                $sql = "SELECT status FROM vehicle_approval WHERE vehApprovalID = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $row['vehApprovalID']);
                $stmt->execute();
                $result2 = $stmt->get_result();
                $row2 = $result2->fetch_assoc();

                echo "<td>". $row2["status"] ."</td></tr>";
            }
            echo "<tr><td colspan='5' style='text-align: end;'><button class='btn-secondary' onclick='window.location.href=\"studRegisterVehicle.php\"'>Back</button></td></tr>";
            echo "</table>";
            ?>
        </main>
    </div>
</body>
</html>