<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

//* require relevant files
require_once __DIR__ . '/../connectDB.php';
require_once __DIR__ . '/../models/c_029.php';

//* create new instance of ConnectDB
$connDB = new ConnectDB();
$c_029 = new C_029($connDB->getConnectDB());

//* work with database by purpose of API
$result = $c_029->getAllTask();

//* validate result
if ($result->rowCount() > 0) {
    //* have data
    $dataInfo = array();

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        $dataArray = array(
            'msgresult' => '1',
            'id' => $row['id'],
            'taskName' => $row['taskName'],
            'taskDetail' => $row['taskDetail'],
            'taskStatus' => $row['taskStatus'],
            'createAt' => $row['createAt']
        );
        array_push($dataInfo, $dataArray);
    }
    echo json_encode($dataInfo);
} else {
    //* not have data
    $dataInfo = array();
    $dataArray = array(
        'msgresult' => '0'
    );
    array_push($dataInfo, $dataArray);
    echo json_encode($dataInfo);
}
