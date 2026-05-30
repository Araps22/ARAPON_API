<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Patient.php";

$database = new Database();
$db       = $database->getConnection();
$patient  = new Patient($db);

$patient->id = isset($_GET["id"]) ? $_GET["id"] : null;

if (!$patient->id) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing patient ID."]);
    exit();
}

if ($patient->readOne()) {
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "data"   => [
            "id"         => $patient->id,
            "name"       => $patient->name,
            "age"        => $patient->age,
            "gender"     => $patient->gender,
            "blood_type" => $patient->blood_type,
            "diagnosis"  => $patient->diagnosis,
            "doctor"     => $patient->doctor,
            "status"     => $patient->status,
            "created_at" => $patient->created_at
        ]
    ]);
} else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Patient not found."]);
}
?>
