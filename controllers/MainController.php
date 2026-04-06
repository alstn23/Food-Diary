<?php
require_once __DIR__ . '/../models/Meal.php';

class MainController {
    public function index() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $display_date = $_GET['date'] ?? date('Y-m-d');
        
        $mealModel = new Meal();
        $meals = $mealModel->getMealsByDate($_SESSION['user_id'], $display_date);
        
        $recorded_dates_raw = $mealModel->getRecordedDates($_SESSION['user_id']);
        $recorded_dates = array_column($recorded_dates_raw, 'record_date');

        require_once __DIR__ . '/../views/main.php';
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: /login");
        exit;
    }
}