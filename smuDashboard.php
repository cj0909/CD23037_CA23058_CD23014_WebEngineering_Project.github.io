<?php
$title = "SMU Dashboard";
include 'smuLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'smu.css'; ?>
    #dash {
        color: white;
        background-color: #1e88e5;
    }
</style>
        <main>
            <p class="mainTitle">Dashboard</p>
            <?php
            include 'FKParkConnection.php';
            $sql_totalApproved = 'SELECT COUNT(*) as total FROM vehicle_approval WHERE `status`="Approved"';
            $stmt = $conn->prepare($sql_totalApproved);
            $stmt->execute();
            $totalApproved = $stmt->get_result();
            $totalApproved = $totalApproved->fetch_assoc();

            $sql_totalRejected = 'SELECT COUNT(*) as total FROM vehicle_approval WHERE `status`="Rejected"';
            $stmt = $conn->prepare($sql_totalRejected);
            $stmt->execute();
            $totalRejected = $stmt->get_result();
            $totalRejected = $totalRejected->fetch_assoc();

            $sql_totalThisMonth = 'SELECT COUNT(*) as total FROM vehicle_approval WHERE `status`="Approved" AND MONTH(approvedDate) = MONTH(CURRENT_DATE()) AND YEAR(approvedDate) = YEAR(CURRENT_DATE())';
            $stmt = $conn->prepare($sql_totalThisMonth);
            $stmt->execute();
            $totalThisMonth = $stmt->get_result();
            $totalThisMonth = $totalThisMonth->fetch_assoc();

            $sql_totalPending = 'SELECT COUNT(*) as total FROM vehicle_approval WHERE `status`="Pending"';
            $stmt = $conn->prepare($sql_totalPending);
            $stmt->execute();
            $totalPending = $stmt->get_result();
            $totalPending = $totalPending->fetch_assoc();
            ?>

            <script
                src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js">
            </script>

            <?php
            include 'FKParkConnection.php';
            $sql_accordingMonth = "SELECT MONTHNAME(approvedDate) as month, COUNT(*) as total FROM vehicle_approval WHERE `status`='Approved' GROUP BY MONTH(approvedDate)";
            $stmt = $conn->prepare($sql_accordingMonth);
            $stmt->execute();
            $result = $stmt->get_result();
            $month = [];
            $totalBar = [];
            while ($row = $result->fetch_assoc()) {
                array_push($month, $row["month"]);
                array_push($totalBar, $row["total"]);
            }
            // echo json_encode($month);
            // echo json_encode($totalBar);

            $sql_accordingPro = "SELECT program, COUNT(*) as total FROM vehicle_approval INNER JOIN vehicle ON vehicle_approval.vehID = vehicle.vehID INNER JOIN student ON vehicle.userID = student.userID WHERE `status`='Approved' GROUP BY program";
            $stmt = $conn->prepare($sql_accordingPro);
            $stmt->execute();
            $result = $stmt->get_result();
            $program = [];
            $totalPie = [];
            while ($row = $result->fetch_assoc()) {
                array_push($program, $row["program"]);
                array_push($totalPie, $row["total"]);
            }
            // echo json_encode($program);
            // echo json_encode($totalPie);
            ?>

            <div class="dashboard-container">
                <div id="con1" class="number-container">
                    <p class="desc">Total vehicle approved</p>
                    <p class="number"><?php echo $totalApproved['total']?></p>
                </div>
                <div id="con2" class="number-container">
                    <p class="desc">Total vehicle rejected</p>
                    <p class="number"><?php echo $totalRejected['total']?></p>
                </div>
            </div>
            <div class="dashboard-container">
                <div class="number-container">
                    <p class="desc">Total vehicle approved this month</p>
                    <p class="number"><?php echo $totalThisMonth['total']?></p>
                </div>
                <div class="number-container">
                    <p class="desc">Vehicles waiting for approval</p>
                    <p class="number"><?php echo $totalPending['total']?></p>
                </div>
            </div>
            <div class="dashboard-container" style="margin-bottom: 50px;">
                <div class="number-container">
                    <p class="desc">Monthly approved vehicle growth</p>
                    <canvas id="barChart"></canvas>
                </div>
                <div class="number-container">
                    <p class="desc">Vehicle owners according to programme</p>
                    <canvas id="pieChart"></canvas>
                </div>
            </div>

            <script>
                new Chart("barChart", {
                type: "bar",
                data: {
                    labels: <?php echo json_encode($month);?>,
                    datasets: [{
                        label: 'Approved Vehicles',
                        backgroundColor: '#1e88e5',
                        data: <?php echo json_encode($totalBar);?>
                    }]
                },
                options: {
                    legend: {display: false},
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

                var barColors = ["#b91d47","#00aba9","#2b5797","#e8c3b9","#1e7145"];
                new Chart("pieChart", {
                    type: "pie",
                    data: {
                        labels: <?php echo json_encode($program);?>,
                        datasets: [{
                        backgroundColor: barColors,
                        data: <?php echo json_encode($totalPie);?>
                        }]
                    }
                });
            </script>
        </main>
    </div>
</body>
</html>