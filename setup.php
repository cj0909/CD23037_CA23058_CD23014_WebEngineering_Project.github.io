<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "project";

    $link = mysqli_connect($servername, $username, $password);

    if (!$link){
        die("Could not connect: ". mysqli_connect_error());
    }

    $sql = "CREATE DATABASE IF NOT EXISTS $dbname";

    if (mysqli_query($link, $sql)){
       echo "<script>console.log('Database created successfully or already existed')</script>";
    }else {
        $errorMsg = addslashes(mysqli_error($link));
        echo "<script>console.error('SQL Error: " . $errorMsg . "');</script>";
    }

    mysqli_select_db($link, $dbname) or die("Could not connect database". mysqli_connect_error());
?>