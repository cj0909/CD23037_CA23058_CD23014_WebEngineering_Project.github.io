<?php
$title = "SMU Profile";
include 'smuLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'smu.css'; ?>
    #Profile {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Profile</p>
            <table class="profileTable">
                <tr>
                    <th>Name</th>
                    <td><?php echo $_SESSION["userName"]; ?></td>
                    <th>Gender</th>
                    <td><?php echo $_SESSION["gender"]; ?></td>
                </tr>
                <tr>
                    <th>Admin No</th>
                    <td><?php echo $_SESSION["userID"]; ?></td>
                    <th>Department</th>
                    <td><?php echo $_SESSION["department"]; ?></td>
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
                <button type="button" class="btn-secondary" onclick="window.location.href='smuEditProfile.php'">Edit Profile</button>
                <button type="button" class="btn-secondary-inverse" onclick="window.location.href='smuChangePassword.php'">Change Password</button>
            </div>
        </main>
    </div>
</body>
</html>