<?php
$title = "Register New User";
include 'adminLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'admin.css'; ?>
    #regiUser {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">New User Registration</p>
            <p id="greenNotif">User created successfully!</p>
            <p id="redNotif">Failed to create! The user might already exist.!</p>
            <form action="newUser.php" method="post">
                <table class="profileTable">
                    <tr>
                        <th>
                            <label for="username">New username</label>
                        </th>
                        <td><input type="text" name="userName" id="username" placeholder="Jane Doe" required></td>
                    </tr>
                    <tr>
                        <th>
                            <label for="userID">Matric No</label>
                        </th>
                        <td><input type="text" name="userID" id="userID" placeholder="CD25123 *Password is automatically set to the matric number" size="64" required></td>
                    </tr>
                    <tr>
                        <th>
                            <label for="gender">Gender</label>
                        </th>
                        <td>
                            <input type="radio" name="gender" value="Male" id="Male" required>
                            <label for="Male">Male</label>
                            <input type="radio" name="gender" value="Female" id="Female" required>
                            <label for="Female">Female</label>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="faculty">Faculty</label>
                        </th>
                        <td><input type="text" name="faculty" id="faculty" placeholder="Faculty of Computing" size="32" required></td>
                    </tr>
                    <tr>
                        <th>
                            <label for="program">Programme</label>
                        </th>
                        <td><input type="text" name="program" id="program" placeholder="Bachelor of Computer Science (Graphic & Multimedia Technology) with Honours" size="128" required></td>
                    </tr>
                    <tr>
                    <th colspan="2" style="text-align: end;">
                        <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                        <input class="btn-secondary" type="submit" name="submitButton">
                        <button class="btn-secondary-inverse" type="reset">Reset</button>
                    </th>
                </tr>
                </table>
            </form>
            <?php
            if (isset($_SESSION["success"])){
                if ($_SESSION["success"]){
                    echo '<script>
                        document.getElementById("greenNotif").style.display = "block";
                        setTimeout(function() {
                            document.getElementById("greenNotif").style.display = "none";
                        }, 3000);
                    </script>';
                }else{
                    echo '<script>
                        document.getElementById("redNotif").style.display = "block";
                        setTimeout(function() {
                            document.getElementById("redNotif").style.display = "none";
                        }, 3000);
                    </script>';
                }
                unset($_SESSION["success"]);
            }
            ?>
        </main>
    </div>
</body>
</html>