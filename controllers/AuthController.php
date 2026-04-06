<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $client_id = 'YOUR_KAKAO_REST_API_KEY';
    private $redirect_uri = 'http://localhost:8000/auth/kakao';

    public function kakaoCallback() {
        $code = $_GET['code'] ?? '';

        if (!$code) {
            echo "Failed Code";
            exit;
        }

        $token_url = "https://kauth.kakao.com/oauth/token";
        $data = [
            'grant_type' => 'authorization_code',
            'client_id' => $this->client_id,
            'redirect_uri' => $this->redirect_uri,
            'code' => $code
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $token_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);

        $token_data = json_decode($response, true);
        $access_token = $token_data['access_token'] ?? '';

        if (!$access_token) {
            echo "Failed Token: " . $response;
            exit;
        }

        $profile_url = "https://kapi.kakao.com/v2/user/me";
        $ch2 = curl_init();
        curl_setopt($ch2, CURLOPT_URL, $profile_url);
        curl_setopt($ch2, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $access_token]);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
        $profile_response = curl_exec($ch2);

        $profile_data = json_decode($profile_response, true);
        
        $kakao_id = $profile_data['id'] ?? '';
        $nickname = $profile_data['kakao_account']['profile']['nickname'] ?? $profile_data['properties']['nickname'] ?? '사용자';

        if ($kakao_id && $nickname) {
            $userModel = new User();
            $user = $userModel->kakaoLogin($kakao_id, $nickname);
            
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            header("Location: /");
            exit;
        } else {
            echo "Failed Info";
            exit;
        }
    }
}