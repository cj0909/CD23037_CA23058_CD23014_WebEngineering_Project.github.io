<?php
$title = "Profile";
include 'studLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    ?>
    #Profile {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Profile</p>
            <table class="profileTable bigScreenTable">
                <tr>
                    <th>Name</th>
                    <td><?php echo $_SESSION["userName"]; ?></td>
                    <th>Gender</th>
                    <td><?php echo $_SESSION["gender"]; ?></td>
                </tr>
                <tr>
                    <th>Matric No</th>
                    <td><?php echo $_SESSION["userID"]; ?></td>
                    <th>Current demerit point</th>
                    <td><?php echo $_SESSION["currentDemeritPoint"]; ?></td>
                </tr>
                <tr>
                    <th>Faculty</th>
                    <td colspan="3"><?php echo $_SESSION["faculty"]; ?></td>
                </tr>
                <tr>
                    <th>Programme</th>
                    <td colspan="3"><?php echo $_SESSION["program"]; ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td colspan="3"><?php echo $_SESSION["userEmail"]; ?></td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td colspan="3"><?php echo $_SESSION["userPhone"]; ?></td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td colspan="3"><?php echo $_SESSION["userAddress"]; ?></td>
                </tr>
            </table>
            <div class="profileButton">
                <button type="button" class="btn-secondary" onclick="window.location.href='studEditProfile.php'">Edit Profile</button>
                <button type="button" class="btn-secondary" onclick="window.location.href='studChangePassword.php'">Change Password</button>
            </div>
        </main>
    </div>
</body>
</html>