<?php
require_once __DIR__ . '/Database.php';

class User {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function register($email, $password, $username) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (email, password, username) VALUES (:email, :password, :username)");
        return $stmt->execute([
            'email' => $email,
            'password' => $hashed_password,
            'username' => $username
        ]);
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
    public function addFriend($user_id, $friend_id) {
        $stmt = $this->conn->prepare("INSERT INTO friends (user_id, friend_id) VALUES (:user_id, :friend_id)");
        return $stmt->execute([
            'user_id' => $user_id,
            'friend_id' => $friend_id
        ]);
    }

    public function getFriends($user_id) {
        $stmt = $this->conn->prepare("
            SELECT u.id, u.username 
            FROM users u
            JOIN friends f ON u.id = f.friend_id
            WHERE f.user_id = :user_id
        ");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}