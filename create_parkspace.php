<?php

//get all parking areas
$resAreas = $conn->query("SELECT areaID, spaceNum FROM parking_areas");

while ($area = $resAreas->fetch_assoc()) {
    $currentArea = $area['areaID'];
    $capacity = $area['spaceNum'];

    //get parking space count according to areaID
    $stmtCount = $conn->prepare("SELECT COUNT(*) as currentCount FROM parking_spaces WHERE areaID = ?");
    $stmtCount->bind_param("s", $currentArea);
    $stmtCount->execute();
    $currentCount = $stmtCount->get_result()->fetch_assoc()['currentCount'];
    $stmtCount -> close();

    //check if parking space generated tally with respective area's spaceNum
    if ($currentCount < $capacity) {
        $needed = $capacity - $currentCount;

        //generate spaceID
        //in MySQL, first index start with 1 not 0, hence why SUBSTRING(SpaceID, 2)
        $resLast = $conn->query("SELECT spaceID FROM parking_spaces ORDER BY CAST(SUBSTRING(spaceID, 2) AS UNSIGNED) DESC LIMIT 1");
        $lastRow = $resLast->fetch_assoc();

        $nextNum = (!$lastRow) ? 1 : (int)substr($lastRow['spaceID'], 1) + 1;

        $stmtInsert = $conn->prepare("INSERT INTO parking_spaces (spaceID, spaceStatus, parkDuration, expiryTime, parkQR, userID, areaID) VALUES (?, ?, ?, ?, ?, ?, ?)");

        for ($i = 0; $i < $needed; $i++) {
            //generate spaceID
            $spaceID = "S" . $nextNum;

            //generate spaceStatus
            $spaceStatus = "Empty";

            //generate parkDuration
            $parkDuration = null;

            //generate expiryTime
            $expiryTime = null;

            //generate parkQR
            $baseURL = "http://10.219.20.73/Project/WebEngineering/modify_parkspace.php";
            $qrData = $baseURL . "?id=" . $spaceID;
            $parkQR = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($qrData);

            //generate userID
            $userID = null;

            //INSERT the generated data
            $stmtInsert->bind_param("ssissss", $spaceID, $spaceStatus, $parkDuration, $expiryTime, $parkQR, $userID, $currentArea);
            $stmtInsert->execute();

            $nextNum++;
        }
    }
}
