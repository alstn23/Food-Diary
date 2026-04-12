<?php
require_once __DIR__ . '/../models/Meal.php';

class AlbumController {
    public function index() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $filter = $_GET['filter'] ?? 'all';
        
        $mealModel = new Meal();
        $meals = $mealModel->getUserMeals($user_id, $filter);
        
        $grouped_meals = [];
        foreach ($meals as $meal) {
            $date = date('Y-m-d', strtotime($meal['created_at']));
            if (!isset($grouped_meals[$date])) {
                $grouped_meals[$date] = [];
            }
            $grouped_meals[$date][] = $meal;
        }

        $meal_type_kr = [
            'breakfast' => '아침',
            'lunch' => '점심',
            'dinner' => '저녁',
            'snack' => '간식'
        ];

        require_once __DIR__ . '/../views/album.php';
    }
}