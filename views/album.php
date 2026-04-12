<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calorie Lens - 앨범</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        ::-webkit-scrollbar { display: none; }
        html, body { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 pb-20 min-h-screen">
    <nav class="bg-white shadow-sm sticky top-0 z-20">
        <div class="p-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">앨범</h1>
        </div>
        <div class="flex px-4 py-2 space-x-2 overflow-x-auto border-t border-gray-50">
            <a href="/album?filter=all" class="<?= $filter === 'all' ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-600' ?> px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap transition">전체</a>
            <a href="/album?filter=breakfast" class="<?= $filter === 'breakfast' ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-600' ?> px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap transition">아침</a>
            <a href="/album?filter=lunch" class="<?= $filter === 'lunch' ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-600' ?> px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap transition">점심</a>
            <a href="/album?filter=dinner" class="<?= $filter === 'dinner' ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-600' ?> px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap transition">저녁</a>
            <a href="/album?filter=snack" class="<?= $filter === 'snack' ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-600' ?> px-4 py-1.5 rounded-full text-sm font-bold whitespace-nowrap transition">간식</a>
        </div>
    </nav>

    <main class="max-w-md mx-auto p-4 space-y-8 mt-2">
        <?php if (empty($grouped_meals)): ?>
            <div class="text-center py-16">
                <p class="text-gray-400 font-medium">기록된 식단이 없습니다.</p>
            </div>
        <?php else: ?>
            <?php foreach ($grouped_meals as $date => $day_meals): ?>
                <section>
                    <h3 class="font-bold text-lg text-gray-800 mb-3 ml-1"><?= date('n월 j일', strtotime($date)) ?></h3>
                    <div class="grid grid-cols-2 gap-3">
                        <?php foreach ($day_meals as $meal): ?>
                            <div class="relative bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 aspect-square">
                                <?php if ($meal['image_path']): ?>
                                    <img src="<?= htmlspecialchars($meal['image_path']) ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                                        <svg class="w-8 h-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                <?php endif; ?>
                                <div class="absolute bottom-2 right-2">
                                    <span class="text-[10px] bg-black/60 backdrop-blur-sm text-white px-2 py-1 rounded-lg font-bold">
                                        <?= $meal_type_kr[$meal['meal_type']] ?? '기록' ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-40">
        <div class="max-w-md mx-auto flex justify-around items-center h-16">
            <a href="/" class="flex flex-col items-center text-gray-400 hover:text-emerald-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="text-[10px] mt-1 font-medium">홈</span>
            </a>
            <a href="/album" class="flex flex-col items-center text-emerald-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                <span class="text-[10px] mt-1 font-medium">앨범</span>
            </a>
            <a href="/feed" class="flex flex-col items-center text-gray-400 hover:text-emerald-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span class="text-[10px] mt-1 font-medium">피드</span>
            </a>
            <a href="/friends" class="flex flex-col items-center text-gray-400 hover:text-emerald-500">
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