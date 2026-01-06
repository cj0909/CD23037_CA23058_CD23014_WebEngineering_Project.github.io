<?php
$title = "Parking Space";
include 'adminLayout.php';
include 'FKParkConnection.php';

if (empty($_GET['id'])) {
    header("Location: list_parkspace.php");
    exit();
}

$id_to_edit = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM parking_spaces WHERE spaceID = ?");
$stmt->bind_param("s", $id_to_edit);
$stmt->execute();
$data = $stmt -> get_result() -> fetch_assoc();

if (!$data) {
    header("Location: list_parkspace.php");
    exit();
}

?>
<style>
    <?php include 'parkarea.css'; ?>
</style>

<script src="popup.js"></script>
<main class="main">
    <p class="title">Parking Space</p>
    <?php if(empty($data['userID']) && $data['spaceStatus'] === "Empty"){ ?>
    <form action="change_parking.php" method="post" class="form-container">
        <input type="hidden" name="source_page" value="start_parking">
        <input type="hidden" name="userID" value="<?php $_SESSION['userID'] ?>">
        <table>
            <tr>
                <td><b><label for="a" class="label">Space ID</label></b></td>
                <td><input class="input-container" type="text" name="spaceID" id="a" value="<?= htmlspecialchars($data['spaceID']) ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="b" class="label">Parking Space Status</label></b></td>
                <td><input class="input-container" type="text" name="spaceStatus" id="b" value="<?= htmlspecialchars($data['spaceStatus']) ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="c" class="label">Parking Duration (minutes)</label></b></td>
                <td><input class="input-container" type="number" name="parkDuration" id="c" value="<?= htmlspecialchars($data['parkDuration']) ?>" required></td>
            </tr>
            <tr>
                <td><b><label for="d" class="label">Parking QR Code</label></b></td>
                <td><img id= "d" src="<?= $data['parkQR'] ?>" alt="parkQR"></td>
            </tr>
        </table>
        <div class="button-container">
            <button class="major-button" type="submit">Start Parking</button>
            <button class="minor-button" onclick="history.back()" type="button">Cancel</button>
        </div>
    </form>
    <?php } else if (empty($data['userID']) && $data['spaceStatus'] === "occupied"){ ?>
        <form action="change_parking.php" method="post" class="form-container">
        <input type="hidden" name="source_page" value="start_parking">
        <input type="hidden" name="userID" value="<?php $_SESSION['userID'] ?>">
        <table>
            <tr>
                <td><b><label for="a" class="label">Space ID</label></b></td>
                <td><input class="input-container" type="text" name="spaceID" id="a" value="<?= htmlspecialchars($data['spaceID']) ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="b" class="label">Parking Space Status</label></b></td>
                <td><input class="input-container" type="text" name="spaceStatus" id="b" value="<?= htmlspecialchars($data['spaceStatus']) ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="c" class="label">Parking Duration (minutes)</label></b></td>
                <td><input class="input-container" type="number" name="parkDuration" id="c" value="<?= htmlspecialchars($data['parkDuration']) ?>" required></td>
            </tr>
            <tr>
                <td><b><label for="d" class="label">Parking QR Code</label></b></td>
                <td><img id= "d" src="<?= $data['parkQR'] ?>" alt="parkQR"></td>
            </tr>
        </table>
        <div class="button-container">
            <button class="major-button" type="submit" disabled>Start Parking</button>
            <button class="minor-button" onclick="history.back()" type="button">Cancel</button>
        </div>
    </form>
    <?php } else { ?>
        <form action="change_parking.php" method="post" class="form-container">
        <input type="hidden" name="source_page" value="end_parking">
        <input type="hidden" name="userID" value="<?php $_SESSION['userID'] ?>">
        <table>
            <tr>
                <td><b><label for="a" class="label">Space ID</label></b></td>
                <td><input class="input-container" type="text" name="spaceID" id="a" value="<?= htmlspecialchars($data['spaceID']) ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="b" class="label">Parking Space Status</label></b></td>
                <td><input class="input-container" type="text" name="spaceStatus" id="b" value="<?= htmlspecialchars($data['spaceStatus']) ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="c" class="label">Parking Duration (minutes)</label></b></td>
                <td><input class="input-container" type="number" name="parkDuration" id="c" value="<?= htmlspecialchars($data['parkDuration']) ?>" readonly></td>
            </tr>
            <tr>
                <td><b><label for="d" class="label">Parking QR Code</label></b></td>
                <td><img id= "d" src="<?= $data['parkQR'] ?>" alt="parkQR"></td>
            </tr>
        </table>
        <div class="button-container">
            <button class="major-button" type="submit">Cancel Parking</button>
            <button class="minor-button" onclick="history.back()" type="button">Cancel</button>
        </div>
    </form>
    <?php } ?>
</main>
</body>
<? mysqli_close($conn); ?>

</html>