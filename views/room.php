<?php
$n = count($members);
$gridClass = '';
$mySpanClass = '';

if ($n == 1) { 
    $gridClass = 'grid-cols-1 grid-rows-1'; $mySpanClass = 'col-span-1 row-span-1'; 
} elseif ($n == 2) { 
    $gridClass = 'grid-cols-1 grid-rows-2'; $mySpanClass = 'col-span-1 row-span-1'; 
} elseif ($n == 3) { 
    $gridClass = 'grid-cols-1 grid-rows-3'; $mySpanClass = 'col-span-1 row-span-1'; 
} elseif ($n == 4) { 
    $gridClass = 'grid-cols-1 grid-rows-4'; $mySpanClass = 'col-span-1 row-span-1'; 
} elseif ($n == 5) { 
    $gridClass = 'grid-cols-2 grid-rows-3'; $mySpanClass = 'col-span-2 row-span-1';
} elseif ($n == 6) { 
    $gridClass = 'grid-cols-2 grid-rows-3'; $mySpanClass = 'col-span-1 row-span-1'; 
} elseif ($n == 7) { 
    $gridClass = 'grid-cols-2 grid-rows-4'; $mySpanClass = 'col-span-2 row-span-1';
} elseif ($n >= 8) { 
    $gridClass = 'grid-cols-2 grid-rows-4'; $mySpanClass = 'col-span-1 row-span-1'; 
}

$meal_type_kr = ['breakfast' => '아침', 'lunch' => '점심', 'dinner' => '저녁', 'snack' => '간식'];
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($room['name']) ?> - Calorie Lens</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        ::-webkit-scrollbar { display: none; }
        html, body { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-50 flex flex-col h-screen overflow-hidden text-gray-800">
    <nav class="p-4 flex items-center justify-between shrink-0 bg-white shadow-sm border-b border-gray-200 relative z-10">
        <div class="flex items-center">
            <a href="/friends" class="text-gray-500 hover:text-emerald-500 mr-3 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <h1 class="text-lg font-bold leading-tight text-gray-800"><?= htmlspecialchars($room['name']) ?></h1>
                <p class="text-xs text-gray-500">오늘의 식단 현황 • 참여 <?= $n ?>명</p>
            </div>
        </div>
        <button onclick="location.href='/record'" class="text-emerald-500 hover:text-emerald-600 transition">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </nav>

    <main class="flex-1 p-2">
        <div class="grid <?= $gridClass ?> gap-2 w-full h-full">
            
            <div class="<?= $mySpanClass ?> relative rounded-xl overflow-hidden bg-white border-2 border-emerald-400 shadow-sm">
                <?php if ($my_info['latest_meal_image']): ?>
                    <img src="<?= htmlspecialchars($my_info['latest_meal_image']) ?>" class="w-full h-full object-contain bg-gray-100 absolute inset-0">
                <?php else: ?>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                        <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-xs font-medium">아직 안 먹었어요</span>
                    </div>
                <?php endif; ?>
                
                <div class="absolute bottom-0 left-0 right-0 bg-white/90 backdrop-blur-sm p-3 border-t border-gray-100 flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        <img src="<?= htmlspecialchars($my_info['profile_image_path'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($my_info['username']) . '&background=10B981&color=fff') ?>" class="w-6 h-6 rounded-full object-cover">
                        <span class="text-gray-800 font-bold text-sm"><?= htmlspecialchars($my_info['username']) ?> <span class="text-emerald-500 text-xs font-normal">(나)</span></span>
                    </div>
                    <?php if($my_info['meal_type']): ?>
                        <span class="text-[10px] bg-emerald-500 text-white px-2 py-0.5 rounded font-bold shadow-sm"><?= $meal_type_kr[$my_info['meal_type']] ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <?php foreach($friends_info as $friend): ?>
            <div class="relative rounded-xl overflow-hidden bg-white border border-gray-200 shadow-sm">
                <?php if ($friend['latest_meal_image']): ?>
                    <img src="<?= htmlspecialchars($friend['latest_meal_image']) ?>" class="w-full h-full object-contain bg-gray-100 absolute inset-0">
                <?php else: ?>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                        <svg class="w-6 h-6 mb-1 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-[10px] font-medium">공복 상태</span>
                    </div>
                <?php endif; ?>

                <div class="absolute bottom-0 left-0 right-0 bg-white/90 backdrop-blur-sm p-2 border-t border-gray-100 flex justify-between items-center">
                    <div class="flex items-center space-x-1.5 truncate max-w-[70%]">
                        <img src="<?= htmlspecialchars($friend['profile_image_path'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($friend['username']) . '&background=CBD5E1&color=fff') ?>" class="w-5 h-5 rounded-full object-cover">
                        <span class="text-gray-700 font-medium text-xs truncate"><?= htmlspecialchars($friend['username']) ?></span>
                    </div>
                    <?php if($friend['meal_type']): ?>
                        <span class="text-[10px] bg-gray-100 border border-gray-200 text-gray-600 px-1.5 py-0.5 rounded font-bold"><?= $meal_type_kr[$friend['meal_type']] ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </main>
</body>
</html>