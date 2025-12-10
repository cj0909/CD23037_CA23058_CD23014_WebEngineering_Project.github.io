<?php
$title = "Admin Profile";
include 'adminLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'admin.css'; ?>
    #Profile {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Profile</p>
            <div class="profileButton">
                <button type="button" class="btn-secondary" onclick="window.location.href='adminEditProfile.php'">Edit Profile</button>
                <button type="button" class="btn-secondary" onclick="window.location.href='adminChangePassword.php'">Change Password</button>
            </div>
        </main>
    </div>
</body>
</html>