<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    
    public function settings() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $userModel = new User();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 프로필 이미지 변경 처리만 남김
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = __DIR__ . '/../uploads/profiles/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $file_ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
                $new_file_name = $user_id . '_' . uniqid() . '.' . $file_ext;
                $target_file = $upload_dir . $new_file_name;

                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                    $image_path = '/uploads/profiles/' . $new_file_name;
                    $userModel->updateProfileImage($user_id, $image_path);
                }
            }
            
            echo "<script>alert('프로필 이미지가 저장되었습니다.'); window.location.href='/settings';</script>";
            exit;
        }

        $user = $userModel->getUserById($user_id);
        require_once __DIR__ . '/../views/settings.php';
    }
}