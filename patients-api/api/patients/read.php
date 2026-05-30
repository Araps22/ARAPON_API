<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Patient.php";

$database = new Database();
$db       = $database->getConnection();
$patient  = new Patient($db);

$stmt = $patient->readAll();
$num  = $stmt->rowCount();

if ($num > 0) {
    $arr = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arr[] = [
            "id"         => $row["id"],
            "name"       => $row["name"],
            "age"        => $row["age"],
            "gender"     => $row["gender"],
            "blood_type" => $row["blood_type"],
            "diagnosis"  => $row["diagnosis"],
            "doctor"     => $row["doctor"],
            "status"     => $row["status"],
            "created_at" => $row["created_at"]
        ];
    }
    http_response_code(200);
    echo json_encode(["status" => "success", "total" => $num, "data" => $arr]);
} else {
    http_response_code(200);
    echo json_encode(["status" => "success", "total" => 0, "data" => [], "message" => "No patients found."]);
}
?>
