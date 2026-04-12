<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>채팅방 입장 - Calorie Lens</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 max-w-sm w-full">
        <h1 class="text-2xl font-bold text-gray-800 text-center mb-2"><?= htmlspecialchars($room_info['name']) ?></h1>
        <p class="text-gray-500 text-center text-sm mb-8">초대를 받았습니다. 방에 입장하시겠습니까?</p>
        
        <form action="/join" method="POST" class="space-y-5">
    <input type="hidden" name="code" value="<?= htmlspecialchars($_GET['code']) ?>">
    
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">방에서 사용할 닉네임 (필수)</label>
        <input type="text" name="room_nickname" required placeholder="방 안에서 보여질 이름을 입력하세요" class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
    </div>

    <div class="flex space-x-3 pt-2">
        <button type="button" onclick="location.href='/friends'" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 px-4 rounded-xl transition">
            취소
        </button>
        <button type="submit" class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-4 rounded-xl transition shadow-md shadow-emerald-100">
            입장하기
        </button>
    </div>
</form>
    </div>
</body>
</html>