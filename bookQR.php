<?php
$title = "Booking QR";
$current_page = basename($_SERVER['PHP_SELF']);
include 'studLayout.php';
include 'FKParkConnection.php';
    if (isset($_GET['id'])) {
        $bookingID = $_GET['id'];

        $sql = "SELECT b.*, v.vehPlate, v.vehType FROM booking b JOIN vehicle v ON b.vehID = v.vehID WHERE b.bookingID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $bookingID);
        $stmt->execute();
        $res = $stmt->get_result();
        $booking = $res->fetch_assoc();

        if (!$booking) {
            echo "<script>alert('Booking not found.'); window.location.href='bookingList.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('No booking ID provided.'); window.location.href='bookingList.php';</script>";
        exit();
    }
?>

<style>
    <?php include 'snippetFromBootstrapModal.css';
    include 'stud.css'; 
    
    ?>
    #filter {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Booking Information</p>
            <div style="margin-bottom: 20px;">
                <a href="bookingFilter.php" class="tabButton 
                    <?php 
                        if ($current_page == 'bookingFilter.php') {
                            echo 'btn-active';
                        }
                    ?>">Filter
                </a>
                <a href="bookingList.php" class="tabButton">List</a>
            </div>
            <div style="text-align: center; padding: 20px; border-radius: 5px; max-width: 400px;">
                <h1>Booking ID: <?php echo $booking['bookingID']; ?></h3>
                <h4>Space ID</h4> <p><?php echo $booking['spaceID']; ?></p>
                <h4>Date</h4> <p><?php echo $booking['date']; ?></p>
                <h4>Start Time</h4> <p><?php echo $booking['startingTime']; ?></p>
                <h4>Duration</h4> <p><?php echo (int)substr($booking['duration'], 0, 2); ?> hours</p>
                <h4>End Time</h4> 
                <p><?php 
                    $endTime = date('H:i:s', strtotime("+".(int)substr($booking['duration'], 0, 2)." hours", strtotime($booking['startingTime'])));
                    echo $endTime; 
                ?></p>
                <h4>Vehicle Plate</h4> <p><?php echo $booking['vehPlate']; ?></p>
                <h4>Vehicle Type</h4> <p><?php echo $booking['vehType']; ?></p>
            </div>
        </main>
    </div>
</body>
</html>