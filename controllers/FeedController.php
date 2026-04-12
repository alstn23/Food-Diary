<?php
require_once __DIR__ . '/../models/Meal.php';

class FeedController {
    public function index() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        
        $mealModel = new Meal();
        $feed_meals = $mealModel->getFeedMeals($user_id);
        
        $meal_type_kr = [
            'breakfast' => '아침',
            'lunch' => '점심',
            'dinner' => '저녁',
            'snack' => '간식'
        ];

        require_once __DIR__ . '/../views/feed.php';
    }
}