<?php
class AuthController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($patientId, $fullName, $email, $password, $phone) {
        $check = $this->conn->prepare("SELECT patient_id FROM patients WHERE email = :email OR patient_id = :id");
        $check->execute([':email' => $email, ':id' => $patientId]);
        if ($check->rowCount() > 0) {
            return "Patient ID or Email already exists.";
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO patients (patient_id, full_name, email, password_hash, phone)
                VALUES (:id, :name, :email, :hash, :phone)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id' => $patientId,
            ':name' => $fullName,
            ':email' => $email,
            ':hash' => $hash,
            ':phone' => $phone
        ]);
        return true;
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM patients WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return false;
    }
}
