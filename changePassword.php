<p class="mainTitle">Change Password</p>
<p id="redNotif">You entered the wrong password!</p>
<div id="step1">
    <h2>Step 1: Verify Current Password</h2>
    <form id="step1form" action="studChangePassword.php" method="post">
        <table class="profileTable">
            <tr>
                <th>
                    <label for="currentPassword">Current Password</label>
                </th>
                <td><input type="password" name="currentPassword" id="currentPassword" placeholder="Enter your current password" required></td>
            </tr>
            <tr>
                <th colspan="2" style="text-align: end;">
                    <input class="btn-secondary" type="submit" name="submitButton" value="Verify">
                </th>
            </tr>
        </table>
    </form>
</div>
<div id="step2">
    <h2>Step 2: Enter New Password</h2>
    <form id="step2form" action="studChangePassword.php" method="post">
        <table class="profileTable">
            <tr>
                <th>
                    <label for="newPassword">New Password</label>
                </th>
                <td><input type="password" name="newPassword" id="newPassword" placeholder="Enter your new password" required></td>
            </tr>
            <tr>
                <th>
                    <label for="repeatPassword">Repeat New Password</label>
                </th>
                <td><input type="password" name="repeatPassword" id="repeatPassword" placeholder="Repeat your new password" required></td>
            </tr>
            <tr>
                <th colspan="2" style="text-align: end;">
                    <input class="btn-secondary" type="submit" name="changePasswordButton" value="Change Password">
                </th>
            </tr>
        </table>
    </form>
</div>
<?php
if (isset($_POST['currentPassword']))
{
    if ($_POST['currentPassword'] == MD5($_SESSION['userPassword'])) {
        echo '
        <script>
            document.getElementById("step1").style.display = "none";
            document.getElementById("step2").style.display = "block";
        </script>
        ';
    }else{
        echo '<script>
            document.getElementById("redNotif").style.display = "block";
            setTimeout(function() {
                document.getElementById("redNotif").style.display = "none";
            }, 3000);
        </script>';
    }
}
if (isset($_POST['newPassword']) && isset($_POST['repeatPassword'])) {
    if ($_POST['newPassword'] === $_POST['repeatPassword']) {
        include 'FKParkConnection.php';
        $newPassword = MD5($_POST['newPassword']);
        $sql = "UPDATE user SET userPassword=? WHERE userID=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $newPassword, $_SESSION["userID"]);
        $stmt->execute();
        $_SESSION["userPassword"] = $newPassword;
        echo '<script>
            alert("Password changed successfully! Please log in again.");
            window.location.href = "logout.php";
        </script>';
    } else {
        echo '<script>
            alert("New passwords do not match!");
            document.getElementById("step1").style.display = "none";
            document.getElementById("step2").style.display = "block";
        </script>';
    }
}
?>
<script>
    const userRole = "<?php echo $_SESSION["role"]?>";
    const form1=document.getElementById("step1form");
    const form2=document.getElementById("step2form");

    if(userRole=="administrator"){
        form1.action = "adminChangePassword.php";
        form2.action = "adminChangePassword.php";
    }else if(userRole=="smu"){
        form1.action = "smuChangePassword.php";
        form2.action = "smuChangePassword.php";
    }
</script>