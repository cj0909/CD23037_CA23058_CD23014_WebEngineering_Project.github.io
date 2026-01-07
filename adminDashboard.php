<?php
$title = "Admin Dashboard";
include 'adminLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'admin.css';
    include 'smu.css'; ?>#Dashboard {
        color: white;
        background-color: #1e88e5;
    }
</style>
<main class="main">
    <p class="mainTitle">Dashboard</p>
    <?php
    include 'FKParkConnection.php';
    $sql_available = 'SELECT COUNT(*) as total FROM parking_areas WHERE `availability`=1';
    $stmt = $conn->query($sql_available);
    $available = $stmt->fetch_assoc();

    $sql_empty = 'SELECT COUNT(*) as total FROM parking_spaces WHERE spaceStatus = "Empty"';
    $stmt = $conn->query($sql_empty);
    $empty = $stmt->fetch_assoc();

    $sql_totalArea = 'SELECT COUNT(*) as total FROM parking_areas';
    $stmt = $conn->query($sql_totalArea);
    $totalArea = $stmt->fetch_assoc();

    $sql_totalSpace = 'SELECT COUNT(*) as total FROM parking_spaces';
    $stmt = $conn->query($sql_totalSpace);
    $totalSpace = $stmt->fetch_assoc();

    $sql_totalBooking = 'SELECT COUNT(*) as total FROM booking';
    $stmt = $conn->query($sql_totalBooking);
    $totalBooking = $stmt->fetch_assoc();
    ?>

    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js">
    </script>

    <?php
    include 'FKParkConnection.php';
    $sql_accordingMonth = "SELECT MONTHNAME(startDate) as month, COUNT(*) as total FROM parking_area_status WHERE areaStatus ='Upcoming' GROUP BY MONTH(startDate)";
    $result = $conn->query($sql_accordingMonth);
    $month = [];
    $totalBar = [];
    while ($row = $result->fetch_assoc()) {
        array_push($month, $row["month"]);
        array_push($totalBar, $row["total"]);
    }
    // echo json_encode($month);
    // echo json_encode($totalBar);

    $sql_accordingDur = "SELECT '< 30 mins' as label, COUNT(*) as total FROM parking_spaces WHERE parkDuration < 30
    UNION ALL
    SELECT '30-60 mins', COUNT(*) FROM parking_spaces WHERE parkDuration >= 30 AND parkDuration < 60
    UNION ALL
    SELECT '60-120 mins', COUNT(*) FROM parking_spaces WHERE parkDuration >= 60 AND parkDuration < 120
    UNION ALL
    SELECT '> 120 mins', COUNT(*) FROM parking_spaces WHERE parkDuration >= 120";
    $result = $conn->query($sql_accordingDur);
    $labels = [];
    $totalPie = [];
    while ($row = $result->fetch_assoc()) {
        array_push($labels, $row["label"]);
        array_push($totalPie, $row["total"]);
    }
    // echo json_encode($program);
    // echo json_encode($totalPie);

    $sql_booking = "SELECT MONTHNAME(date) as month, COUNT(*) as total FROM booking GROUP BY MONTH(date) ORDER BY date ASC";
    $result_booking = $conn->query($sql_booking);
    $monthBooking = [];
    $totalBarBooking = [];
    while ($row = $result_booking->fetch_assoc()) {
        array_push($monthBooking, $row["month"]);
        array_push($totalBarBooking, $row["total"]);
    }
    ?>

    <div class="dashboard-container">
        <div id="con1" class="number-container">
            <p class="desc">Total Available Parking Area</p>
            <p class="number"><?= $available['total']?></p>
        </div>
        <div id="con2" class="number-container">
            <p class="desc">Total Empty Parking Space</p>
            <p class="number"><?= $empty['total']?></p>
        </div>
    </div>
    <div class="dashboard-container">
        <div class="number-container">
            <p class="desc">Total Parking Area</p>
            <p class="number"><?= $totalArea['total']?></p>
        </div>
        <div class="number-container">
            <p class="desc">Total Parking Space</p>
            <p class="number"><?= $totalSpace['total']?></p>
        </div>
    </div>
    <div class="dashboard-container" style="margin-bottom: 50px;">
        <div class="number-container">
            <p class="desc">Monthly Reserved Parking Area</p>
            <canvas id="barChart"></canvas>
        </div>
        <div class="number-container">
            <p class="desc">Frequency For Types Of Parking Duration</p>
            <canvas id="pieChart"></canvas>
        </div>
    </div>
    <div class="dashboard-container" style="margin-bottom: 50px;">
        <div class="number-container">
            <p class="desc">Total Booking</p>
            <p class="number"><?= $totalBooking['total']?></p>
        </div>
        <div class="number-container">
            <p class="desc">Total Booking For This Month</p>
            <canvas id="barChart2"></canvas>
        </div>
    </div>

    <script>
        new Chart("barChart", {
            type: "bar",
            data: {
                labels: <?php echo json_encode($month); ?>,
                datasets: [{
                    label: 'Reserved Parking Area',
                    backgroundColor: '#1e88e5',
                    data: <?php echo json_encode($totalBar); ?>
                }]
            },
            options: {
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            precision: 0
                        }
                    }]
                }
            }
        });

        var barColors = ["#b91d47", "#00aba9", "#2b5797", "#e8c3b9", "#1e7145"];
        new Chart("pieChart", {
            type: "pie",
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    backgroundColor: barColors,
                    data: <?php echo json_encode($totalPie); ?>
                }]
            }
        });

        new Chart("barChart2", {
            type: "bar",
            data: {
                labels: <?php echo json_encode($monthBooking); ?>,
                datasets: [{
                    label: 'Reserved Parking Area',
                    backgroundColor: '#1e88e5',
                    data: <?php echo json_encode($totalBarBooking); ?>
                }]
            },
            options: {
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            precision: 0
                        }
                    }]
                }
            }
        });
    </script>
</main>
</div>
</body>

</html>