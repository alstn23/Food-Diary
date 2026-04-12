<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calorie Lens - 식단 공유방</title>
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
<body class="bg-gray-50 text-gray-800 pb-20 min-h-screen">
    <nav class="bg-white shadow-sm sticky top-0 z-20">
        <div class="p-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">식단 공유방</h1>
            <button onclick="document.getElementById('create-room-modal').classList.remove('hidden')" class="text-emerald-500 hover:text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg text-sm font-bold transition">
                + 방 만들기
            </button>
        </div>
    </nav>

    <main class="max-w-md mx-auto p-4 mt-2">
        <?php if (empty($rooms)): ?>
            <div class="flex flex-col items-center justify-center py-16 bg-white rounded-2xl border border-gray-100 shadow-sm mt-4">
                <div class="bg-gray-50 p-4 rounded-full mb-4 text-gray-400">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <p class="text-gray-500 font-medium mb-1">참여 중인 공유방이 없습니다.</p>
                <p class="text-gray-400 text-sm mb-6 text-center px-4">새로운 방을 만들고 초대 링크를 통해<br>최대 8명의 친구와 식단을 공유해보세요.</p>
                <button onclick="document.getElementById('create-room-modal').classList.remove('hidden')" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2.5 px-6 rounded-xl shadow-md shadow-emerald-200 transition">
                    새 공유방 만들기
                </button>
            </div>
        <?php else: ?>
            <div class="space-y-4 mt-4">
                <?php foreach($rooms as $room): ?>
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex flex-col cursor-pointer hover:border-emerald-200 transition" onclick="location.href='/room?id=<?= $room['id'] ?>'">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($room['name']) ?></h4>
                        <span class="bg-emerald-50 text-emerald-600 text-xs font-bold px-2 py-1 rounded-lg">
                            <?= $room['member_count'] ?> / 8명
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between border-t border-gray-50 pt-3 mt-1" onclick="event.stopPropagation();">
                        <span class="text-xs text-gray-400 truncate mr-2">
                            초대: <?= $_SERVER['HTTP_HOST'] ?>/join?code=<?= $room['invite_code'] ?>
                        </span>
                        <button onclick="copyInviteLink('http://<?= $_SERVER['HTTP_HOST'] ?>/join?code=<?= $room['invite_code'] ?>')" class="text-emerald-500 hover:text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg text-xs font-bold shrink-0 transition">
                            링크 복사
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <script>
            function copyInviteLink(link) {
                navigator.clipboard.writeText(link).then(() => {
                    alert('초대 링크가 복사되었습니다! 친구에게 공유해보세요.');
                });
            }
            </script>
        <?php endif; ?>
    </main>

    <div id="create-room-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-sm overflow-hidden shadow-xl">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800">새 공유방 만들기</h3>
                <button onclick="document.getElementById('create-room-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form action="/create-room" method="POST" class="p-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">공유방 이름</label>
                    <input type="text" name="room_name" placeholder="예: 바디프로필 D-30 팸" required class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">방에서 사용할 닉네임 (필수)</label>
                    <input type="text" name="room_nickname" required placeholder="방 안에서 보여질 이름을 입력하세요" class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                </div>
                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-4 rounded-xl transition mt-2">
                    생성 및 초대 링크 발급
                </button>
            </form>
        </div>
    </div>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-40">
        <div class="max-w-md mx-auto flex justify-around items-center h-16">
            <a href="/" class="flex flex-col items-center text-gray-400 hover:text-emerald-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="text-[10px] mt-1 font-medium">홈</span>
            </a>
            <a href="/album" class="flex flex-col items-center text-gray-400 hover:text-emerald-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                <span class="text-[10px] mt-1 font-medium">앨범</span>
            </a>
            <a href="/feed" class="flex flex-col items-center text-gray-400 hover:text-emerald-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span class="text-[10px] mt-1 font-medium">피드</span>
            </a>
            <a href="/friends" class="flex flex-col items-center text-emerald-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="text-[10px] mt-1 font-medium">친구</span>
            </a>
            <a href="/settings" class="flex flex-col items-center text-gray-400 hover:text-emerald-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="text-[10px] mt-1 font-medium">설정</span>
            </a>
        </div>
    </nav>
</body>
</html>