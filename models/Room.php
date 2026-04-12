<?php
require_once __DIR__ . '/Database.php';

class Room {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function createRoom($name, $user_id, $room_nickname = null) {
        $invite_code = bin2hex(random_bytes(8));
        
        try {
            $this->conn->beginTransaction();
            
            $stmt = $this->conn->prepare("INSERT INTO rooms (name, invite_code, created_by) VALUES (:name, :invite_code, :created_by)");
            $stmt->execute(['name' => $name, 'invite_code' => $invite_code, 'created_by' => $user_id]);
            $room_id = $this->conn->lastInsertId();
            
            $stmt = $this->conn->prepare("INSERT INTO room_members (room_id, user_id, room_nickname) VALUES (:room_id, :user_id, :room_nickname)");
            $stmt->execute(['room_id' => $room_id, 'user_id' => $user_id, 'room_nickname' => $room_nickname]);
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getUserRooms($user_id) {
        $stmt = $this->conn->prepare("
            SELECT r.*, 
                   (SELECT COUNT(*) FROM room_members WHERE room_id = r.id) as member_count
            FROM rooms r
            JOIN room_members rm ON r.id = rm.room_id
            WHERE rm.user_id = :user_id
            ORDER BY r.created_at DESC
        ");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function joinRoom($invite_code, $user_id, $room_nickname = null) {
        $stmt = $this->conn->prepare("SELECT id FROM rooms WHERE invite_code = :invite_code");
        $stmt->execute(['invite_code' => $invite_code]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$room) return "존재하지 않는 초대 링크입니다.";
        
        $room_id = $room['id'];
        
        $stmt = $this->conn->prepare("SELECT * FROM room_members WHERE room_id = :room_id AND user_id = :user_id");
        $stmt->execute(['room_id' => $room_id, 'user_id' => $user_id]);
        if ($stmt->fetch()) return "이미 참여 중인 방입니다.";
        
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM room_members WHERE room_id = :room_id");
        $stmt->execute(['room_id' => $room_id]);
        $count = $stmt->fetchColumn();
        if ($count >= 8) return "방 인원이 꽉 찼습니다 (최대 8명).";
        
        $stmt = $this->conn->prepare("INSERT INTO room_members (room_id, user_id, room_nickname) VALUES (:room_id, :user_id, :room_nickname)");
        if ($stmt->execute(['room_id' => $room_id, 'user_id' => $user_id, 'room_nickname' => $room_nickname])) {
            return true;
        }
        return "참여에 실패했습니다.";
    }

    public function getRoomById($room_id) {
        $stmt = $this->conn->prepare("SELECT * FROM rooms WHERE id = :room_id");
        $stmt->execute(['room_id' => $room_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getRoomFeed($room_id, $date) {
        $stmt = $this->conn->prepare("
            SELECT u.id as user_id, u.profile_image_path, 
                   COALESCE(NULLIF(rm.room_nickname, ''), u.username) as username,
                   (SELECT m.image_path FROM meals m JOIN meal_shares ms ON m.id = ms.meal_id WHERE m.user_id = u.id AND ms.room_id = :room_id AND DATE(m.created_at) = :date ORDER BY m.created_at DESC LIMIT 1) as latest_meal_image,
                   (SELECT m.meal_type FROM meals m JOIN meal_shares ms ON m.id = ms.meal_id WHERE m.user_id = u.id AND ms.room_id = :room_id AND DATE(m.created_at) = :date ORDER BY m.created_at DESC LIMIT 1) as meal_type
            FROM room_members rm
            JOIN users u ON rm.user_id = u.id
            WHERE rm.room_id = :room_id
            ORDER BY rm.joined_at ASC
        ");
        $stmt->execute(['room_id' => $room_id, 'date' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRoomByInviteCode($invite_code) {
        $stmt = $this->conn->prepare("SELECT * FROM rooms WHERE invite_code = :invite_code");
        $stmt->execute(['invite_code' => $invite_code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}