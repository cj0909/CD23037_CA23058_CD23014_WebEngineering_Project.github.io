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
                    <td><a href="smuProfile.php" id="topRightName"><?php echo $_SESSION["userName"];?></a></td>
                    <th rowspan="2"><a href="logout.php"><img src="imageLib/log-out.png" width="20px"></a></th>
                </tr>
                <tr>
                    <td class="roleDis">Safety Management Unit staff</td>
                </tr>
            </table>
        </div>
    </header>
    <div class="flexCont">
        <div class="sideMenu">
            <a href="smuDashboard.php" id="dash" class="menu">Dashboard</a>
            <a href="smuProfile.php" id="Profile" class="menu">Profile</a>
            <a href="smuVehReg.php" id="smuVehReg" class="menu">Vehicle registration</a>
            <a class="menu expand">Traffic violation  <img src="imageLib/down.png" width="10px"></a>
            <div class="submenuGrp">
                <a class="submenu">Make summon</a>
                <a class="submenu">Summon list</a>
            </div>
            <a class="menu expand">Parking Area  <img src="imageLib/down.png" width="10px"></a>
            <div class="submenuGrp">
                <a class="submenu">View Parking Area</a>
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