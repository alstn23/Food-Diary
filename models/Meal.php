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
        return $stmt->execute([
            'user_id' => $user_id,
            'image_path' => $image_path,
            'meal_type' => $meal_type
        ]);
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

    public function getAllMeals() {
        $stmt = $this->conn->prepare("
            SELECT meals.*, users.username 
            FROM meals 
            JOIN users ON meals.user_id = users.id 
            ORDER BY meals.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    public function getTodayTotalCalories($user_id) {
        $stmt = $this->conn->prepare("
            SELECT SUM(calories) as total 
            FROM meals 
            WHERE user_id = :user_id AND DATE(created_at) = CURDATE()
        ");
        $stmt->execute(['user_id' => $user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ? $result['total'] : 0;
    }

    public function getSummaryByDate($user_id, $date) {
        $stmt = $this->conn->prepare("
            SELECT 
                SUM(calories) as total_cal, 
                SUM(carbs) as total_carbs, 
                SUM(protein) as total_protein, 
                SUM(fat) as total_fat 
            FROM meals 
            WHERE user_id = :user_id AND DATE(created_at) = :date
        ");
        $stmt->execute(['user_id' => $user_id, 'date' => $date]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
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

    public function getFriendMeals($user_id) {
        $stmt = $this->conn->prepare("
            SELECT meals.*, users.username 
            FROM meals 
            JOIN users ON meals.user_id = users.id 
            JOIN friends ON meals.user_id = friends.friend_id
            WHERE friends.user_id = :user_id
            ORDER BY meals.created_at DESC
        ");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}