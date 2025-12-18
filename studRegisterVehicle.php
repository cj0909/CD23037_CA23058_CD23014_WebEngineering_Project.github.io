<?php
$title = "Register Vehicle";
include 'studLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    ?>
    #regiVehi {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Register Vehicle</p>
            <form action="uploadRegistration.php" method="post">
                <table class="vehRegiTable">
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
                        <td><input type="file" name="vehGrant" id="grant" accept="image/*" required></td>
                    </tr>
                    <tr>
                    <th colspan="2" style="text-align: end;">
                        <input type="hidden" name="redirect" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
                        <input class="btn-secondary" type="submit" name="submitButton">
                    </th>
                </tr>
                </table>
            </form>
        </main>
    </div>
</body>
</html>