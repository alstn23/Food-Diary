<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calorie Lens - 로그인</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-10 rounded-xl shadow-lg text-center max-w-sm w-full">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Calorie Lens</h1>
        <p class="text-gray-500 mb-8">당신의 식단을 스마트하게 기록하세요</p>
        <a href="https://kauth.kakao.com/oauth/authorize?client_id=<?= htmlspecialchars(KAKAO_CLIENT_ID) ?>&redirect_uri=<?= urlencode(KAKAO_REDIRECT_URI) ?>&response_type=code" 
           class="flex items-center justify-center w-full bg-[#FEE500] hover:bg-[#F4DC00] text-black font-semibold py-3 px-4 rounded-lg transition duration-200">
            카카오로 시작하기
        </a>
    </div>
</body>
</html>