<?php
require_once __DIR__ . '/../models/Meal.php';

class RecordController {
    public function index() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $mealModel = new Meal();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $meal_type = $_POST['meal_type'] ?? '';
            $image_path = null;

            if (in_array($meal_type, ['breakfast', 'lunch', 'dinner'])) {
                if ($mealModel->hasMealTypeToday($user_id, $meal_type)) {
                    echo "<script>alert('이미 해당 끼니를 기록했습니다.'); history.back();</script>";
                    exit;
                }
            }

            if (isset($_FILES['meal_image']) && $_FILES['meal_image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = __DIR__ . '/../uploads/';
                $file_ext = strtolower(pathinfo($_FILES['meal_image']['name'], PATHINFO_EXTENSION));
                $new_file_name = uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $new_file_name;

                if (move_uploaded_file($_FILES['meal_image']['tmp_name'], $target_file)) {
                    $image_path = '/uploads/' . $new_file_name;
                }
            }

            $meal_id = $mealModel->saveMeal($user_id, $image_path, $meal_type);

            require_once __DIR__ . '/../models/Room.php';
            $roomModel = new Room();
            $rooms = $roomModel->getUserRooms($user_id);

            if (count($rooms) > 0) {
                header("Location: /share?meal_id=" . $meal_id);
            } else {
                header("Location: /");
            }
            exit;
        }

        $today_meals = $mealModel->getMealsByDate($user_id, date('Y-m-d'));
        $recorded_types = array_column($today_meals, 'meal_type');

        require_once __DIR__ . '/../views/record.php';
    }

    public function share() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $meal_id = $_GET['meal_id'] ?? null;

        if (!$meal_id) {
            header("Location: /");
            exit;
        }

        require_once __DIR__ . '/../models/Room.php';
        $roomModel = new Room();
        $rooms = $roomModel->getUserRooms($user_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $room_id = $_POST['room_id'] ?? null;
            
            if ($room_id && $room_id !== 'none') {
                require_once __DIR__ . '/../models/Meal.php';
                $mealModel = new Meal();
                $mealModel->shareMealToRoom($meal_id, $room_id);
            }
            
            header("Location: /");
            exit;
        }

        require_once __DIR__ . '/../views/share.php';
    }

    public function delete() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['meal_id'])) {
            $meal_id = $_POST['meal_id'];
            $user_id = $_SESSION['user_id'];
            
            $mealModel = new Meal();
            $mealModel->deleteMeal($user_id, $meal_id);
        }

        $return_date = $_POST['return_date'] ?? date('Y-m-d');
        header("Location: /?date=" . $return_date);
        exit;
    }
}