<?php
$title = "Manage User Profile";
include 'adminLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php 
    include 'snippetFromBootstrapModal.css';
    include 'admin.css'; 
    ?>
    #allUser {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">User</p>
            <?php
            include 'FKParkConnection.php';
            $sql = "SELECT * FROM user ORDER BY userRole DESC";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            echo"
                <table class='allUserTable' width='90%'>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Faculty</th>
                    <th>Role</th>
                    <td></td>
                </tr>
            ";
            while ($row = $result->fetch_assoc()) {
                $modalID = "Modal_".$row["userID"];
                echo "<tr><td>" . $row['userID'] . "</td>";
                echo "<td>". $row["userName"] ."</td>";
                if ($row["userRole"] == "student") {
                    $sql = "SELECT * FROM student WHERE userID=?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $row['userID']);
                    $stmt->execute();
                    $result2 = $stmt->get_result();
                    $row2 = $result2->fetch_assoc();
                    echo "<td>". $row2["faculty"] ."</td>";
                }else{
                    echo "<td>--</td>";
                }
                echo "<td>". $row["userRole"] ."</td>";
                echo "
                <td>
                    <button type=\"button\" data-bs-toggle=\"modal\" data-bs-target=\"#$modalID\">View</button>
                </td>
                ";
                echo "</tr>";
                echo "
                <!-- modal -->
                <div class=\"modal fade\" id=\"$modalID\" tabindex=\"-1\" aria-labelledby=\"exampleModalLabel\" aria-hidden=\"true\">
                    <div class=\"modal-dialog\">
                        <div class=\"modal-content\">
                        <div class=\"modal-header\">
                            <h1 class=\"modal-title fs-5\" id=\"exampleModalLabel\">User info</h1>
                            <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
                        </div>
                        <div class=\"modal-body\">
                            <h4>User ID</h4>".$row['userID']."
                            <h4>Name</h4>".$row['userName']."
                            <h4>Gender</h4>".$row['gender']."
                            <h4>Role</h4>".$row['userRole'];
                            if ($row["userRole"] == "student") {
                                echo "<h4>Faculty</h4>".$row2['faculty']."
                                <h4>Programme</h4>".$row2['program']."
                                <h4>Current Demerit Point</h4>".$row2['currentDemeritPoint'];
                            }
                        echo "
                            <h4>E-mail</h4>".$row['userEmail']."
                            <h4>Phone</h4>".$row['userPhone']."
                            <h4>Address</h4>".$row['userAddress']."
                        </div>
                        <div class=\"modal-footer\">
                            <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Close</button>
                        </div>
                        </div>
                    </div>
                </div>
                ";
            }
            echo "</table>";
            ?>
            <!-- modal -->
             <div class="modal fade" id="Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Roadblock on the road from the library to the Faculty of Computing</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>A temporary roadblock has been set up on the route from the Library to the Faculty of Computing. Commuters and students are advised to take alternative paths or allow extra travel time while the obstruction is in place. Please exercise caution and follow posted signs.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>