<?php
$title = "Register Vehicle";
include 'studLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php
    include 'stud.css'; 
    ?>
    #regiVehi {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Register Vehicle</p>
            <p id="greenNotif">Vehicle registration uploaded!</p>
            <p id="redNotif">Vehicle registration failed! The file already exists / too big / not an image.</p>
            <form action="uploadRegistration.php" method="post" enctype="multipart/form-data">
                <table class="vehRegiTable" width="70%">
                    <tr>
                        <th>
                            <label for="plate">Plate number</label>
                        </th>
                        <td><input type="text" name="vehPlate" id="plate" placeholder="MJS8008" required></td>
                    </tr>
                    <tr>
                        <th>
                            <label>Type</label>
                        </th>
                        <td>
                            <input type="radio" name="vehType" value="Car" id="car" required>
                            <label for="car">Car</label>
                            <input type="radio" name="vehType" value="Motorcycle" id="motorcycle" required>
                            <label for="motorcycle">Motorcycle</label>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <label for="model">Model</label>
                        </th>
                        <td><input type="text" name="vehModel" id="model" placeholder="Bugatti Chiron" required></td>
                    </tr>
                    <tr>
                        <th>
                            <label for="grant">Vehicle grant</label>
                        </th>
                        <td><input type="file" name="vehGrant" id="grant" accept="image/*" required><p style="font-size:10px;">*Rename your file to the following format: CA12345_ABC1234</p></td>
                    </tr>
                    <tr>
                        <th colspan="2" style="text-align: end;">
                            <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                            <button class="btn-secondary" type="button" onclick="window.location.href='studVehRegiHistory.php'">View registration history</button>
                            <input class="btn-secondary" type="submit" name="submitButton">
                            <button class="btn-secondary-inverse" type="reset">Reset</button>
                        </th>
                </tr>
                </table>
            </form>
            <?php
            if (isset($_SESSION["register"])){
                if ($_SESSION["register"] === true) {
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
                unset($_SESSION["register"]);
            }
            ?>
        </main>
    </div>
</body>
</html>