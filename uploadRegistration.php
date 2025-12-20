<?php
session_start();
include 'FKParkConnection.php';

//$target_dir = "uploads/" - specifies the directory where the file is going to be placed
$target_dir = "uploads/";
//$target_file specifies the path of the file to be uploaded
$target_file = $target_dir . basename($_FILES["vehGrant"]["name"]);
$uploadOk = 1;
//$imageFileType holds the file extension of the file (in lower case)
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
// Check if image file is a actual image or fake image
if(isset($_POST["submitButton"])) {
    $check = getimagesize($_FILES["vehGrant"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $uploadOk = 0;
    }
}

// Check if file already exists
if (file_exists($target_file)) {
    // echo "Sorry, file already exists.";
    $uploadOk = 0;
}

// Check file size - 5000kb max
if ($_FILES["vehGrant"]["size"] > 5000000) {
    // echo "Sorry, your file is too large.";
    $uploadOk = 0;
}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
    // echo "Sorry, only JPG, JPEG, & PNG files are allowed.";
    $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    // echo "Sorry, your file was not uploaded.";
    $_SESSION["register"] = false;
    $redirect = $_POST['redirect'] ?? 'login.php';
    header("Location: $redirect");
    exit();
// if everything is ok, try to upload file
} else {
    if (move_uploaded_file($_FILES["vehGrant"]["tmp_name"], $target_file)) {
        echo "The file ". htmlspecialchars( basename( $_FILES["vehGrant"]["name"])). " has been uploaded.";
        $sql_latest = "SELECT vehApprovalID from vehicle_approval ORDER BY vehApprovalID DESC LIMIT 1";
        $result = $conn->query($sql_latest);

        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lastID = $row['vehApprovalID'];
            $num = substr($lastID, 2);
            $num_incre = (int)$num + 1;
            $newID = "VA" . str_pad($num_incre, 3,"0", STR_PAD_LEFT);
        } else {
            $newID = "VA001";
        }

        $sql_latest = "SELECT vehID from vehicle ORDER BY vehID DESC LIMIT 1";
        $result = $conn->query($sql_latest);

        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lastID = $row['vehID'];
            $num = substr($lastID, 2);
            $num_incre = (int)$num + 1;
            $newVehID = "VH" . str_pad($num_incre, 3,"0", STR_PAD_LEFT);
        } else {
            $newVehID = "VH001";
        }

        $submissionDate = date ("Y-m-d");
        $status = "Pending";
        
        $fileName = basename($_FILES["vehGrant"]["name"]);
        $plate = strtoupper($_POST['vehPlate']);
        $type = $_POST['vehType'];
        $model = $_POST['vehModel'];
        $userID = $_SESSION['userID'];

        $insert_veh_sql = "INSERT INTO vehicle (vehID, vehPlate, vehType, vehModel, vehGrant, userID) VALUES (?,?,?,?,?,?)";
        $stmt = $conn->prepare($insert_veh_sql);
        $stmt->bind_param("ssssss", $newVehID, $plate, $type, $model, $fileName, $userID);
        $stmt->execute();
        
        $insert_appr_sql = "INSERT INTO vehicle_approval (vehApprovalID, submissionDate, status, vehID) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($insert_appr_sql);
        $stmt->bind_param("ssss", $newID, $submissionDate, $status, $newVehID);
        $stmt->execute();

        

        $_SESSION["register"] = true;
        $redirect = $_POST['redirect'] ?? 'login.php';
        header("Location: $redirect");
        exit();
    } else {
        $_SESSION["register"] = false;
        $redirect = $_POST['redirect'] ?? 'login.php';
        header("Location: $redirect");
        exit();
    }
}
?>