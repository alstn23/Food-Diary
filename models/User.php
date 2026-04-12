<?php
require_once __DIR__ . '/Database.php';

class User {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

   
    public function kakaoLogin($kakao_id, $nickname) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE kakao_id = :kakao_id");
        $stmt->execute(['kakao_id' => $kakao_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            return $user;
        } else {
            $stmt = $this->conn->prepare("INSERT INTO users (kakao_id, username) VALUES (:kakao_id, :username)");
            $stmt->execute(['kakao_id' => $kakao_id, 'username' => $nickname]);
            
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE kakao_id = :kakao_id");
            $stmt->execute(['kakao_id' => $kakao_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    public function getUserById($user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateProfileImage($user_id, $image_path) {
        $stmt = $this->conn->prepare("UPDATE users SET profile_image_path = :profile_image_path WHERE id = :user_id");
        return $stmt->execute([
            'profile_image_path' => $image_path,
            'user_id' => $user_id
        ]);
    }
}