<p class="mainTitle">Edit Profile</p>
<p id="updateConfirm">Profile updated successfully!</p>
<form action="edit.php" method="post">
    <table class="profileTable">
        <tr>
            <th>
                <label for="email">Email</label>
            </th>
            <td><input type="email" name="userEmail" id="email" placeholder="ali@email.com" value="<?php echo $_SESSION['userEmail']; ?>" required></td>
        </tr>
        <tr>
            <th>
                <label for="phone">Phone</label>
            </th>
            <td><input type="tel" name="userPhone" id="phone" placeholder="0123456789 (without '-')" value="<?php echo $_SESSION['userPhone']; ?>" required></td>
        </tr>
        <tr>
            <th>
                <label for="address">Address</label>
            </th>
            <td><input type="text" name="userAddress" id="address" placeholder="Your full address" value="<?php echo $_SESSION['userAddress']; ?>" size="64" required></td>
        </tr>
        <tr>
        <th colspan="2" style="text-align: end;">
            <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
            <input class="btn-secondary" type="submit" name="submitButton">
        </th>
    </tr>
    </table>
</form>
<?php
if (isset($_SESSION["success"]) && $_SESSION["success"] === true) {
    echo '<script>
        document.getElementById("updateConfirm").style.display = "block";
        setTimeout(function() {
            document.getElementById("updateConfirm").style.display = "none";
        }, 3000);
    </script>';
    unset($_SESSION["success"]);
}
?>