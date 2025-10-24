<?php
require_once __DIR__ . '/../core/Model.php';

class User extends Model {
    public function create(array $data) : bool {
        $sql = "INSERT INTO users (first_name, last_name, email, mobile_phone, password) 
                VALUES (:first_name, :last_name, :email, :mobile_phone, :password)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function findByEmail(string $email) : ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}
