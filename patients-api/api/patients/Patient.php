<?php
class Patient {
    private $conn;
    private $table = "patients";

    public $id;
    public $name;
    public $age;
    public $gender;
    public $blood_type;
    public $diagnosis;
    public $doctor;
    public $status;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt  = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt  = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->name       = $row["name"];
            $this->age        = $row["age"];
            $this->gender     = $row["gender"];
            $this->blood_type = $row["blood_type"];
            $this->diagnosis  = $row["diagnosis"];
            $this->doctor     = $row["doctor"];
            $this->status     = $row["status"];
            $this->created_at = $row["created_at"];
            return true;
        }
        return false;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . "
                  (name, age, gender, blood_type, diagnosis, doctor, status)
                  VALUES (:name, :age, :gender, :blood_type, :diagnosis, :doctor, :status)";
        $stmt = $this->conn->prepare($query);

        $this->name       = htmlspecialchars(strip_tags($this->name));
        $this->age        = htmlspecialchars(strip_tags($this->age));
        $this->gender     = htmlspecialchars(strip_tags($this->gender));
        $this->blood_type = htmlspecialchars(strip_tags($this->blood_type));
        $this->diagnosis  = htmlspecialchars(strip_tags($this->diagnosis));
        $this->doctor     = htmlspecialchars(strip_tags($this->doctor));
        $this->status     = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":name",       $this->name);
        $stmt->bindParam(":age",        $this->age);
        $stmt->bindParam(":gender",     $this->gender);
        $stmt->bindParam(":blood_type", $this->blood_type);
        $stmt->bindParam(":diagnosis",  $this->diagnosis);
        $stmt->bindParam(":doctor",     $this->doctor);
        $stmt->bindParam(":status",     $this->status);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET name=:name, age=:age, gender=:gender, blood_type=:blood_type,
                      diagnosis=:diagnosis, doctor=:doctor, status=:status
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $this->name       = htmlspecialchars(strip_tags($this->name));
        $this->age        = htmlspecialchars(strip_tags($this->age));
        $this->gender     = htmlspecialchars(strip_tags($this->gender));
        $this->blood_type = htmlspecialchars(strip_tags($this->blood_type));
        $this->diagnosis  = htmlspecialchars(strip_tags($this->diagnosis));
        $this->doctor     = htmlspecialchars(strip_tags($this->doctor));
        $this->status     = htmlspecialchars(strip_tags($this->status));
        $this->id         = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":name",       $this->name);
        $stmt->bindParam(":age",        $this->age);
        $stmt->bindParam(":gender",     $this->gender);
        $stmt->bindParam(":blood_type", $this->blood_type);
        $stmt->bindParam(":diagnosis",  $this->diagnosis);
        $stmt->bindParam(":doctor",     $this->doctor);
        $stmt->bindParam(":status",     $this->status);
        $stmt->bindParam(":id",         $this->id);

        if ($stmt->execute()) return true;
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt  = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        if ($stmt->execute()) return true;
        return false;
    }
}
?>
