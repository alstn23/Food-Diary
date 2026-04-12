<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calorie Lens - 식단 공유</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<style>
    /* 스크롤바 숨기기 (Chrome, Safari, Opera) */
    ::-webkit-scrollbar {
        display: none;
    }
    /* 스크롤바 숨기기 (IE, Edge, Firefox) */
    html, body {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>
<body class="bg-gray-50 font-sans min-h-screen">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-2xl mx-auto px-4 py-4 flex items-center justify-center relative">
            <h1 class="text-lg font-bold text-gray-800">어디에 공유할까요?</h1>
        </div>
    </nav>

    <main class="max-w-sm mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-gray-500 text-sm text-center mb-6">기록이 완료되었습니다!<br>이 식단을 공유할 방을 선택해주세요.</p>
            
            <form action="/share?meal_id=<?= htmlspecialchars($_GET['meal_id']) ?>" method="POST" class="space-y-4">
                <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition">
                    <input type="radio" name="room_id" value="none" class="w-5 h-5 text-emerald-500 focus:ring-emerald-500 border-gray-300" checked>
                    <span class="ml-3 font-medium text-gray-700">공유하지 않음 (나만 보기)</span>
                </label>

                <?php foreach($rooms as $room): ?>
                <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition">
                    <input type="radio" name="room_id" value="<?= $room['id'] ?>" class="w-5 h-5 text-emerald-500 focus:ring-emerald-500 border-gray-300">
                    <div class="ml-3">
                        <span class="block font-medium text-gray-800"><?= htmlspecialchars($room['name']) ?></span>
                        <span class="block text-xs text-gray-400 mt-0.5">참여 인원: <?= $room['member_count'] ?>명</span>
                    </div>
                </label>
                <?php endforeach; ?>

                <div class="pt-4">
                    <button type="submit" class="w-full text-white bg-emerald-600 hover:bg-emerald-700 focus:ring-4 focus:outline-none focus:ring-emerald-300 font-bold rounded-xl text-lg px-5 py-3.5 text-center transition duration-200 shadow-lg shadow-emerald-100">
                        확인
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>