<?php
$title = "SMU Vehicle Approval";
include 'smuLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php
    include 'smu.css';
    include 'snippetFromBootstrapModal.css';
    ?>
    #smuVehReg {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Vehicle Registration</p>
            <?php
            include 'FKParkConnection.php';
            $sql = 'SELECT * FROM vehicle_approval ORDER BY submissionDate ASC';
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();

            echo'
                <table class="allVehRegTable" width="100%" style="margin-bottom:50px">
                <tr>
                    <th>Vehicle Registration ID</th>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Submission Date</th>
                    <th>Status</th>
                    <td></td>
                </tr>
            ';

            while($row = $result->fetch_assoc()){
                $vehRegID = "VehReg_".$row["vehApprovalID"];
                echo '<tr><td>'.$row["vehApprovalID"].'</td>';
                $sql = 'SELECT * FROM user WHERE userID = (SELECT userID FROM vehicle WHERE vehID = (SELECT vehID FROM vehicle_approval WHERE vehApprovalID = ?))';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $row['vehApprovalID']);
                $stmt->execute();
                $result2 = $stmt->get_result();
                $row2 = $result2->fetch_assoc();

                $sql = 'SELECT * FROM vehicle WHERE vehID = (SELECT vehID FROM vehicle_approval WHERE vehApprovalID = ?)';
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $row['vehApprovalID']);
                $stmt->execute();
                $result3 = $stmt->get_result();
                $row3 = $result3->fetch_assoc();

                echo "<td>".$row2["userID"]."</td>";
                echo "<td>".$row2["userName"]."</td>";
                echo "<td>".$row["submissionDate"]."</td>";
                echo "<td>".$row["status"]."</td>";
                echo "
                <td>
                    <form action='vehRegApprove.php' method='post'>
                        <input type=\"hidden\" name=\"redirect\" value='".$_SERVER['REQUEST_URI']."'> 
                        <input type=\"hidden\" name=\"vehApprovalID\" value='".$row['vehApprovalID']."'>
                        <button class='btn-blue' type=\"button\" data-bs-toggle=\"modal\" data-bs-target=\"#$vehRegID\">View</button>
                        <button id='green_{$row['vehApprovalID']}' class='btn-green' type=\"submit\" name='status' value='Approved'>Approve</button>
                        <button id='red_{$row['vehApprovalID']}' class='btn-red' type=\"submit\" name='status' value='Rejected'>Reject</button>
                    </form>
                </td>
                ";
                echo "</tr>";

                if($row["status"] != "Pending"){
                    echo"
                    <script>
                        document.getElementById('green_{$row['vehApprovalID']}').disabled = true;
                        document.getElementById('red_{$row['vehApprovalID']}').disabled = true;
                    </script>
                    ";
                }

                echo "
                <!-- view modal -->
                <div class=\"modal fade\" id=\"$vehRegID\" tabindex=\"-1\" aria-labelledby=\"exampleModalLabel\" aria-hidden=\"true\">
                    <div class=\"modal-dialog\">
                        <div class=\"modal-content\">
                        <div class=\"modal-header\">
                            <h1 class=\"modal-title fs-5\" id=\"exampleModalLabel\">User info</h1>
                            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
                        </div>
                        <div class=\"modal-body\">
                            <h4>Vehicle Registration ID</h4>".$row['vehApprovalID']."
                            <h4>User ID</h4>".$row2['userID']."
                            <h4>Username</h4>".$row2['userName']."
                            <h4>Submission Date</h4>".$row['submissionDate']."
                            <h4>Plate Number</h4>".$row3["vehPlate"]."
                            <h4>Vehicle Grant</h4>
                            <a href='uploads/".$row3["vehGrant"]."' target='_blank'>
                                <img src='uploads/".$row3["vehGrant"]."' alt='Vehicle Grant' style='max-width:100%; border:1px solid #2d2c2c'>
                            </a>
                            <h4>Status</h4>".$row['status'];
                            if ($row['status'] == 'Approved') {
                                echo "<h4>Approved Date</h4>".$row['approvedDate']."
                                <h4>Approved By</h4>".$row['approvedBy'];
                            }else if ($row['status'] == 'Rejected') {
                                echo "<h4>Rejected Date</h4>".$row['approvedDate']."
                                <h4>Rejected By</h4>".$row['approvedBy'];
                            }
                        echo"
                        </div>
                        <div class=\"modal-footer\">
                            <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
                ";
            }
            ?>
        </main>
    </div>
</body>
</html>