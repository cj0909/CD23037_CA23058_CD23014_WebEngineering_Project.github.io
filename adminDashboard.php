<?php
$title = "Admin Dashboard";
include 'adminLayout.php';
?>
<!-- include your additional css file here, delete if you no need -->
<style>
    <?php include 'admin.css'; 
    include 'adminDashboard.css';?>
    #Dashboard {
        color: white;
        background-color: #1e88e5;
    }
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
    <div class="dashboard-container">
        <div class="number-container">
            <p class="desc">Total users created</p>
            <p class="number">Number here</p>
        </div>
        <div class="number-container">
            <p class="desc">Users waiting for registration</p>
            <p class="number">Number here</p>
        </div>
    </div>
    <div class="dashboard-container">
        <div class="number-container">
            <p class="desc">Monthly available parking spaces</p>
        </div>
        <div class="number-container">
            <p class="desc">Users according to programme</p>
        </div>
    </div>
</main>
</div>
</body>

</html>