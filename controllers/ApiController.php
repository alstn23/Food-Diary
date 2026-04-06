<?php
class ApiController {
    public function searchFood() {
        header('Content-Type: application/json; charset=utf-8');
        
        $query = $_GET['query'] ?? '';
        
        if (!$query) {
            echo json_encode(['error' => '검색어를 입력하세요.']);
            exit;
        }

        $api_key = 'YOUR_PUBLIC_DATA_API_KEY';
        $encoded_query = urlencode($query);
        
        $url = "http://apis.data.go.kr/1471000/FoodNtrCpntDbInfo02/getFoodNtrCpntDbInq02?serviceKey={$api_key}&type=json&FOOD_NM_KR={$encoded_query}&pageNo=1&numOfRows=10";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);

        if(curl_errno($ch)){
            echo json_encode(['error' => curl_error($ch)]);
            exit;
        }

        $result = json_decode($response, true);
        
        $items = [];
        
        if (isset($result['body']['items'])) {
            $items = $result['body']['items'];
        } elseif (isset($result['response']['body']['items']['item'])) {
            $items = $result['response']['body']['items']['item'];
            if (is_array($items) && isset($items['FOOD_NM_KR'])) {
                $items = [$items];
            }
        } elseif (isset($result['response']['body']['items'])) {
            $items = $result['response']['body']['items'];
        }

        echo json_encode(['items' => $items]);
        exit;
    }
}
?>