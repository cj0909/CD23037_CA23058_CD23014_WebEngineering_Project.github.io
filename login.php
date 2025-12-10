<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Liew Chun Jeat">
    <title>Login</title>
    <style>
        body {
            background-image: url(imageLib/FK.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        header{
            text-align: end;
            padding-right: 20px;
        }
        main {
            margin-left: auto;
            margin-right: auto;
            padding: 20px;
            background-color: white;
            text-align: center;
            border-radius: 25px;
            box-shadow: 0 0 50px black;
        }
        footer {
            position: fixed;
            bottom: 0;
            padding-bottom: 10px;
        }
        footer a{
            text-decoration: none;
            color: white;
        }
        footer a:hover {
            text-decoration: underline;
        }
        th {
            width: 10%;
            text-align: center;
        }
        td {
            text-align: start;
        }
        th,td {
            padding-bottom: 20px;
        }
        input, select {
            border-radius: 5px;
            border: 1px solid #b8b8b8;
            height: 30px;
        }
        .button {
            color: white;
            background-color: #1e88e5;
            border-color: #1e67e5;
        }
        .button:hover {
            color: #1e88e5;
            background-color: white;
            border-color: #1e67e5;
            cursor: pointer;
        }
        /* for big screen */
        @media screen and (min-width: 900px) and (min-height: 600px) {
            main {
                width :20%;
                min-width: 300px;
            }
            table {
            margin-left: 10%;
        }
            td {
                padding-left: 10%;
            }
            header {
                margin-bottom: 5%;
            }
        }
        /* for small screen */
        @media screen and (max-width: 899px) and (min-height: 599px) {
            main {
                width: 30%;
                min-width: 200px;
            }
            td {
                padding-left: 5px;
            }
            header {
                margin-bottom: 10%;
            }
        }
    </style>
</head>
<body>
    <header>
        <?php
        date_default_timezone_set('Asia/Kuala_Lumpur');
            echo date("l d/m/Y H:i:s A");
        ?>
    </header>
    <main>
        <img src="imageLib/umplogo.png" alt="UMPSA logo" width="50%">
        <h2>FKPark</h2>
        <form action="check.php" method="post">
            <table>
                <tr>
                    <th>
                        <label for="matricInput"><img src="imageLib/person.png" alt="Username" width="100%"></label>
                    </th>
                    <td>
                        <input type="text" id="matricInput" name="matricNo" placeholder="CA12345" required>
                    </td>
                </tr>
                <tr>
                    <th>
                        <label for="passwordInput"><img src="imageLib/padlock.png" alt="Password" width="100%"></label>
                    </th>
                    <td>
                        <input type="password" id="passwordInput" name="userPassword" placeholder="Password" required>
                    </td>
                </tr>
                <tr>
                    <th>
                        <label for="roleSelect"><img src="imageLib/setting.png" alt="Role" width="100%"></label>
                    </th>
                    <td>
                        <select id="roleSelect" name="userRole" style="width: 85%;" required>
                            <option selected disabled hidden value="">Select your role</option>
                            <option value="student">Student</option>
                            <option value="administrator">Administrator</option>
                            <option value="smu">SMU staff</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th colspan="2">
                        <input class="button" type="submit" name="submitButton">
                    </th>
                </tr>
            </table>
        </form>
    </main>
</body>
    <?php 
    if (isset($_SESSION["Login"])) {
        if ($_SESSION["Login"] == "NO")
        {
            // Display the alert box; note the Js tags within echo, it performs the magic
            echo "<script>alert('Login failed! Please try again.');</script>"; 
            unset($_SESSION["Login"]);
        }
    }
    ?> 
<footer>
    <a target="_blank" href="https://www.flaticon.com/free-icons/ui" title="ui icons">Ui icons created by Yudhi Restu - Flaticon</a>
</footer>
</html>