<?php
require_once __DIR__ . '/../models/Room.php';

class FriendController {
    public function index() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }
        
        $roomModel = new Room();
        $rooms = $roomModel->getUserRooms($_SESSION['user_id']);
        
        require_once __DIR__ . '/../views/friends.php';
    }

    public function createRoom() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['room_name'] ?? '새로운 공유방';
            $room_nickname = $_POST['room_nickname'] ?? null;
            $user_id = $_SESSION['user_id'];

            $roomModel = new Room();
            $roomModel->createRoom($name, $user_id, $room_nickname);
            
            header("Location: /friends");
            exit;
        }
    }

    public function joinRoom() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header("Location: /login");
            exit;
        }

        $invite_code = $_GET['code'] ?? ($_POST['code'] ?? '');
        if (!$invite_code) {
            header("Location: /friends");
            exit;
        }

        require_once __DIR__ . '/../models/Room.php';
        $roomModel = new Room();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $room_nickname = trim($_POST['room_nickname'] ?? '');
            
            $result = $roomModel->joinRoom($invite_code, $_SESSION['user_id'], $room_nickname);
            
            if ($result !== true) {
                echo "<script>alert('$result'); window.location.href='/friends';</script>";
                exit;
            }
            
            header("Location: /friends");
            exit;
        }

        $room_info = $roomModel->getRoomByInviteCode($invite_code);
        
        if (!$room_info) {
            echo "<script>alert('존재하지 않는 초대 링크입니다.'); window.location.href='/friends';</script>";
            exit;
        }

        require_once __DIR__ . '/../views/join.php';
    }
    public function viewRoom() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $room_id = $_GET['id'] ?? null;
        if (!$room_id) {
            header("Location: /friends");
            exit;
        }

        $roomModel = new Room();
        $room = $roomModel->getRoomById($room_id);
        
        if (!$room) {
            echo "<script>alert('존재하지 않는 방입니다.'); window.location.href='/friends';</script>";
            exit;
        }

        $date = $_GET['date'] ?? date('Y-m-d');
        $members = $roomModel->getRoomFeed($room_id, $date);

        // 나와 친구들을 분리
        $is_member = false;
        $my_info = null;
        $friends_info = [];

        foreach ($members as $member) {
            if ($member['user_id'] == $_SESSION['user_id']) {
                $is_member = true;
                $my_info = $member;
            } else {
                $friends_info[] = $member;
            }
        }

        if (!$is_member) {
            echo "<script>alert('참여하지 않은 방입니다.'); window.location.href='/friends';</script>";
            exit;
        }

        require_once __DIR__ . '/../views/room.php';
    }
}