<?php 
session_start(); 
if ($_SESSION["Login"] != "YES") {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Liew Chun Jeat">
    <title><?php echo $title?></title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="Layout.css">
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <header>
        <div id="topLeft">
            <img src="imageLib/umplogo.png" alt="UMPSA logo" id="logo">
            <h1>FKPark</h1>
        </div>
        <div id="topRight">
            <table>
                <tr>
                    <th rowspan="2" class="avatar">
                        <?php
                        echo strtoupper(substr($_SESSION["userName"], 0, 1));
                        ?>
                    </th>
                    <td><a href="studProfile.php" id="topRightName"><?php echo $_SESSION["userName"];?></a></td>
                    <th rowspan="2"><a href="logout.php"><img src="imageLib/log-out.png" width="20px"></a></th>
                </tr>
                <tr>
                    <td class="roleDis">Student</td>
                </tr>
            </table>
        </div>
    </header>
    <div class="flexCont">
        <div class="sideMenu">
            <a href="studHome.php" class="menu" id="Home">Home</a>
            <a href="studProfile.php" class="menu" id="Profile">Profile</a>
            <a class="menu expand">Vehicle  <img src="imageLib/down.png" width="10px"></a>
            <div class="submenuGrp">
                <a href="studRegisterVehicle.php" id="regiVehi" class="submenu">Register vehicle</a>
                <a href="studVehList.php" class="submenu" id="ViewVeh">View vehicles</a>
            </div>
            <a class="menu expand">Parking  <img src="imageLib/down.png" width="10px"></a>
            <div class="submenuGrp">
                <a href="bookingFilter.php" id="filter" class="submenu">Booking</a>
            </div>
            <a class="menu expand">Traffic violation  <img src="imageLib/down.png" width="10px"></a>
            <div class="submenuGrp">
                <a class="submenu">Summon list</a>
                <a class="submenu">Violations & Enforcement details</a>
            </div>
            <script>
                var exp = document.getElementsByClassName("expand");
                var i;

                for (i = 0; i < exp.length; i++) {
                exp[i].addEventListener("click", function() {
                    this.classList.toggle("active");
                    var content = this.nextElementSibling;
                    if (content.style.maxHeight){
                    content.style.maxHeight = null;
                    } else {
                    content.style.maxHeight = content.scrollHeight + "px";
                    } 
                });
                }
            </script>
        </div>
        <!-- <main>
            <h1>Your content here</h1>
        </main>
    </div>
</body>
</html> -->