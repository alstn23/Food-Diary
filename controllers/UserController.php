<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $username = $_POST['username'];

            $userModel = new User();
            if ($userModel->register($email, $password, $username)) {
                echo "회원가입 완료!";
            } else {
                echo "회원가입 실패";
            }
            exit;
        }
        require_once __DIR__ . '/../views/register.php';
    }
}