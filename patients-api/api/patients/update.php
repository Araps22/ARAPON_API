<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "Patient.php";

$database = new Database();
$db       = $database->getConnection();
$patient  = new Patient($db);

$data = json_decode(file_get_contents("php://input"));

if (empty($data->id) || empty($data->name) || empty($data->age) || empty($data->gender) ||
    empty($data->blood_type) || empty($data->diagnosis) || empty($data->doctor) || empty($data->status)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "All fields are required."]);
    exit();
}

$patient->id         = $data->id;
$patient->name       = $data->name;
$patient->age        = $data->age;
$patient->gender     = $data->gender;
$patient->blood_type = $data->blood_type;
$patient->diagnosis  = $data->diagnosis;
$patient->doctor     = $data->doctor;
$patient->status     = $data->status;

if ($patient->update()) {
    http_response_code(200);
    echo json_encode([
        "status"  => "success",
        "message" => "Patient updated successfully.",
        "data"    => [
            "id"         => $patient->id,
            "name"       => $patient->name,
            "age"        => $patient->age,
            "gender"     => $patient->gender,
            "blood_type" => $patient->blood_type,
            "diagnosis"  => $patient->diagnosis,
            "doctor"     => $patient->doctor,
            "status"     => $patient->status
        ]
    ]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Failed to update patient."]);
}
?>
