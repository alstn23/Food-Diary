<?php
require_once __DIR__ . '/Database.php';

class Meal {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function saveMeal($user_id, $image_path, $meal_type) {
        $stmt = $this->conn->prepare("INSERT INTO meals (user_id, image_path, meal_type) VALUES (:user_id, :image_path, :meal_type)");
        $stmt->execute([
            'user_id' => $user_id,
            'image_path' => $image_path,
            'meal_type' => $meal_type
        ]);
        return $this->conn->lastInsertId();
    }

    public function shareMealToRoom($meal_id, $room_id) {
        $stmt = $this->conn->prepare("INSERT INTO meal_shares (meal_id, room_id) VALUES (:meal_id, :room_id)");
        return $stmt->execute(['meal_id' => $meal_id, 'room_id' => $room_id]);
    }

    public function hasMealTypeToday($user_id, $meal_type, $date = null) {
        if ($date === null) {
            $date = date('Y-m-d');
        }
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM meals WHERE user_id = :user_id AND meal_type = :meal_type AND DATE(created_at) = :date");
        $stmt->execute([
            'user_id' => $user_id,
            'meal_type' => $meal_type,
            'date' => $date
        ]);
        return $stmt->fetchColumn() > 0;
    }

    public function deleteMeal($user_id, $meal_id) {
        $stmt = $this->conn->prepare("DELETE FROM meals WHERE id = :meal_id AND user_id = :user_id");
        return $stmt->execute([
            'meal_id' => $meal_id,
            'user_id' => $user_id
        ]);
    }


    public function getMealsByDate($user_id, $date) {
        $stmt = $this->conn->prepare("
            SELECT meals.*, users.username 
            FROM meals 
            JOIN users ON meals.user_id = users.id 
            WHERE meals.user_id = :user_id AND DATE(meals.created_at) = :date
            ORDER BY meals.created_at DESC
        ");
        $stmt->execute(['user_id' => $user_id, 'date' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getRecordedDates($user_id) {
        $stmt = $this->conn->prepare("
            SELECT DISTINCT DATE(created_at) as record_date 
            FROM meals 
            WHERE user_id = :user_id
        ");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getFeedMeals($user_id) {
        $stmt = $this->conn->prepare("
            SELECT m.*, u.username, u.profile_image_path, MAX(r.name) as room_name
            FROM meals m
            JOIN users u ON m.user_id = u.id
            JOIN meal_shares ms ON m.id = ms.meal_id
            JOIN room_members rm ON ms.room_id = rm.room_id
            JOIN rooms r ON ms.room_id = r.id
            WHERE rm.user_id = :user_id AND m.user_id != :user_id
            GROUP BY m.id
            ORDER BY m.created_at DESC
        ");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getUserMeals($user_id, $meal_type = null) {
        $sql = "SELECT * FROM meals WHERE user_id = :user_id";
        $params = ['user_id' => $user_id];
        
        if ($meal_type && $meal_type !== 'all') {
            $sql .= " AND meal_type = :meal_type";
            $params['meal_type'] = $meal_type;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}