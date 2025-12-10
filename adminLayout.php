<?php 
session_start(); 
if ($_SESSION["Login"] != "YES") {
    header("Location: C:\xampp\htdocs\BCS2243\Project\WebEngineering\login.php");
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
    <header>
        <div id="topLeft">
            <img src="imageLib/umplogo.png" alt="UMPSA logo" id="logo">
            <h1>FKPark</h1>
        </div>
        <div id="topRight">
            <table>
                <tr>
                    <th rowspan="2">avatar</th>
                    <td>username</td>
                    <th rowspan="2"><a href="logout.php"><img src="imageLib/log-out.png" width="20px"></a></th>
                </tr>
                <tr>
                    <td class="roleDis">Admin</td>
                </tr>
            </table>
        </div>
    </header>
    <div class="flexCont">
        <div class="sideMenu">
            <a href="adminDashboard.php" class="menu">Dashboard</a>
            <a class="menu">Profile</a>
            <a class="menu expand">User  <img src="imageLib/down.png" width="10px"></a>
            <div class="submenuGrp">
                <a class="submenu">Manage user profile</a>
                <a class="submenu">New user registration</a>
            </div>
            <a class="menu expand">Parking Area  <img src="imageLib/down.png" width="10px"></a>
            <div class="submenuGrp">
                <a class="submenu">Register Parking Area</a>
                <a class="submenu">View/Modify Parking Area</a>
                <a class="submenu">Reserve Parking Area</a>
                <a class="submenu">View Parking Space</a>
            </div>
            <a class="menu">Event</a>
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