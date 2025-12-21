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
            <p id="greenNotif">Profile updated successfully!</p>
            <p id="redNotif">Profile deleted successfully!</p>          
            <div style="text-align: right; margin-right: 150px;">
                <input type="text" id="userSearch" onkeyup="search()" placeholder="Search for names or IDs..." style="width: 300px; padding: 5px; margin-bottom: 20px;">
            </div>
            <?php
            include 'FKParkConnection.php';
            $sql = "SELECT * FROM user ORDER BY userRole DESC, userID ASC";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
            echo"
                <table class='allUserTable' width='100%' style='margin-bottom:50px'>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Programme</th>
                    <th>Role</th>
                    <td></td>
                </tr>
            ";
            while ($row = $result->fetch_assoc()) {
                $modalID = "Modal_".$row["userID"];
                $editID = "Edit_".$row["userID"];
                echo "<tr><td>" . $row['userID'] . "</td>";
                echo "<td>". $row["userName"] ."</td>";
                if ($row["userRole"] == "Student") {
                    $sql = "SELECT * FROM student WHERE userID=?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $row['userID']);
                    $stmt->execute();
                    $result2 = $stmt->get_result();
                    $row2 = $result2->fetch_assoc();
                    echo "<td>". $row2["program"] ."</td>";
                }else{
                    echo "<td>--</td>";
                }
                echo "<td>". $row["userRole"] ."</td>";
                echo "
                <td>
                    <button class='btn-blue' type=\"button\" data-bs-toggle=\"modal\" data-bs-target=\"#$modalID\">View</button>
                </td>
                <td>
                    <button class='btn-green' type=\"button\" data-bs-toggle=\"modal\" data-bs-target=\"#$editID\">Edit</button>
                </td>
                <td>
                    <button class='btn-red' type=\"button\" onclick=\"if(confirm('Are you sure you want to delete this user? Their related data will also be deleted. (This action cannot be undone!)')){window.location.href='deleteUser.php?id=".$row['userID']."'}\">Delete</button>
                </td>
                ";
                echo "</tr>";

                echo "
                <!-- view modal -->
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
                            if ($row["userRole"] == "Student") {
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

                echo "
                <!-- edit modal -->
                <div class=\"modal fade\" id=\"$editID\" tabindex=\"-1\" aria-labelledby=\"exampleModalLabel\" aria-hidden=\"true\">
                    <div class=\"modal-dialog\">
                        <div class=\"modal-content\">
                            <div class=\"modal-header\">
                                <h1 class=\"modal-title fs-5\" id=\"exampleModalLabel\">User info</h1>
                                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
                            </div>
                            <div class=\"modal-body\">
                                <form action=\"adminEditAllUser.php\" method=\"post\">
                                    <h4>User ID</h4>
                                    <input type='text' name='userID' placeholder='".$row["userID"]."' value='".$row["userID"]."' readonly>
                                    <h4>Name</h4>
                                    <input type='text' name='userName' placeholder='".$row["userName"]."' value='".$row["userName"]."' required>
                                    <h4>Gender</h4>
                                    <input type='text' name='gender' placeholder='".$row["gender"]."' value='".$row["gender"]."' readonly>
                                    <h4>Role</h4>
                                    <input type='text' name='userRole' placeholder='".$row["userRole"]."' value='".$row["userRole"]."' readonly>";
                                    if ($row["userRole"] == "Student") {
                                        echo "<h4>Faculty</h4>
                                        <input type='text' name='faculty' placeholder='".$row2["faculty"]."' value='".$row2["faculty"]."' size=32 required>
                                        <h4>Programme</h4>
                                        <input type='text' name='program' placeholder='".$row2["program"]."' value='".$row2["program"]."' size=64 required>
                                        <h4>Current Demerit Point</h4>".$row2['currentDemeritPoint'];
                                    }
                                echo "
                                    <h4>E-mail</h4>
                                    <input type='text' name='userEmail' placeholder='".$row["userEmail"]."' value='".$row["userEmail"]."'>
                                    <h4>Phone</h4>
                                    <input type='text' name='userPhone' placeholder='".$row["userPhone"]."' value='".$row["userPhone"]."'>
                                    <h4>Address</h4>
                                    <input type='text' name='userAddress' placeholder='".$row["userAddress"]."' value='".$row["userAddress"]."' size=64>
                                    <br><br>
                                    <div style='text-align:end'>";?>
                                        <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>"> 
                                <?php echo"
                                        <input class=\"btn-secondary\" type=\"submit\" name=\"submitButton\">
                                        <input class=\"btn-secondary-inverse\" type=\"reset\">
                                    </div>
                                </form>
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

            if (isset($_SESSION["success"]) && $_SESSION["success"] === true) {
                echo '<script>
                    document.getElementById("greenNotif").style.display = "block";
                    setTimeout(function() {
                        document.getElementById("greenNotif").style.display = "none";
                    }, 3000);
                </script>';
                unset($_SESSION["success"]);
            }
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
            <script>
            function search() {
                let input = document.getElementById("userSearch");
                let filter = input.value.toUpperCase();
                let table = document.getElementsByClassName("allUserTable")[0];
                let tr = table.getElementsByTagName("tr");

                for (let i = 1; i < tr.length; i++) {
                    let tdID = tr[i].getElementsByTagName("td")[0];   // User ID column
                    let tdName = tr[i].getElementsByTagName("td")[1]; // Name column
                    
                    if (tdID || tdName) {
                        let txtValueID = tdID.textContent || tdID.innerText;
                        let txtValueName = tdName.textContent || tdName.innerText;
                        
                        if (txtValueID.toUpperCase().indexOf(filter) > -1 || 
                            txtValueName.toUpperCase().indexOf(filter) > -1) {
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