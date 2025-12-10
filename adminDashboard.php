<?php
$title = "Admin Dashboard";
include 'adminLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'adminDashboard.css'; ?>
</style>
<main class="main">
    <p class="dashboard">Dashboard</p>
    <div class="dashboard-container">
        <div id="con1" class="number-container">
            <p class="desc">Today's parking area availability</p>
            <p class="number">Number here</p>
        </div>
        <div id="con2" class="number-container">
            <p class="desc">Today's percentage of empty parking spaces</p>
            <p class="number">Percentage here</p>
        </div>
    </div>
</main>
</div>
</body>

</html>