<?php
$display_date = $_GET['date'] ?? date('Y-m-d');
$is_today = ($display_date === date('Y-m-d'));

$recorded_dates = $recorded_dates ?? []; 

$meal_type_kr = [
    'breakfast' => '아침',
    'lunch' => '점심',
    'dinner' => '저녁',
    'snack' => '간식'
];
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calorie Lens - 메인</title>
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
<body class="bg-gray-50 text-gray-800 pb-20">
    <nav class="bg-white shadow-sm sticky top-0 z-20">
        <div class="p-4 flex justify-between items-center relative">
            <div class="flex items-center cursor-pointer" onclick="document.getElementById('calendar-modal').classList.toggle('hidden');">
                <h1 class="text-xl font-bold text-gray-800"><?= date('n월 j일', strtotime($display_date)) ?></h1>
                <svg class="w-5 h-5 ml-1 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
            
            <?php if ($is_today): ?>
            <button onclick="location.href='/record'" class="text-emerald-500 hover:text-emerald-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </button>
            <?php endif; ?>
        </div>
        
        <div id="calendar-modal" class="hidden absolute top-14 left-4 bg-white shadow-xl rounded-2xl p-4 z-50 w-64 border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <button onclick="changeMonth(-1)" class="text-gray-400 font-bold p-1 px-2 hover:bg-gray-50 rounded">&lt;</button>
                <span id="cal-title" class="font-bold text-gray-700"></span>
                <button onclick="changeMonth(1)" class="text-gray-400 font-bold p-1 px-2 hover:bg-gray-50 rounded">&gt;</button>
            </div>
            <div class="grid grid-cols-7 gap-2 text-center text-xs text-gray-400 mb-2">
                <span>일</span><span>월</span><span>화</span><span>수</span><span>목</span><span>금</span><span>토</span>
            </div>
            <div id="cal-grid" class="grid grid-cols-7 gap-2 text-center text-sm">
            </div>
        </div>
        
        <div class="px-4 py-3 flex justify-between items-center max-w-md mx-auto border-t border-gray-50">
            <?php
            $display_day_index = date('w', strtotime($display_date));
            $days_kr = ['일', '월', '화', '수', '목', '금', '토'];
            for ($i = 0; $i < 7; $i++) {
                $date_time = strtotime($display_date . " -" . ($display_day_index - $i) . " days");
                $day_num = date('j', $date_time);
                $loop_date = date('Y-m-d', $date_time);
                
                $is_selected = ($loop_date === $display_date);
                $has_record = in_array($loop_date, $recorded_dates);
                
                $text_class = $is_selected ? "text-emerald-600 font-bold" : "text-gray-400";
                $bg_class = $is_selected ? "bg-emerald-500 text-white shadow-md" : "bg-transparent text-gray-600";
                
                echo '<div class="flex flex-col items-center">';
                echo '<span class="text-[10px] mb-1 ' . $text_class . '">' . $days_kr[$i] . '</span>';
                
                if ($has_record || $loop_date === date('Y-m-d')) {
                    echo '<a href="?date='.$loop_date.'" class="relative w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium ' . $bg_class . '">';
                    echo $day_num;
                    if (!$is_selected && $has_record) {
                        echo '<div class="absolute -bottom-1 -right-1 bg-emerald-500 text-white rounded-full p-[2px] border border-white flex items-center justify-center">';
                        echo '<svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>';
                        echo '</div>';
                    }
                    echo '</a>';
                } else {
                    echo '<span class="relative w-8 h-8 rounded-full flex items-center justify-center text-sm text-gray-300 cursor-not-allowed">';
                    echo $day_num;
                    echo '</span>';
                }
                echo '</div>';
            }
            ?>
        </div>
    </nav>

    <main class="max-w-md mx-auto p-4 space-y-6 mt-4">
        <section class="space-y-4">
            <h3 class="font-bold text-lg text-gray-800 ml-1">오늘의 식단</h3>
            <?php if (empty($meals)): ?>
                <div class="text-center py-10 bg-white rounded-2xl border border-gray-100">
                    <p class="text-gray-400 text-sm">기록된 식단이 없습니다.</p>
                </div>
            <?php else: ?>
                <?php foreach ($meals as $meal): ?>
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                    <?php if ($meal['image_path']): ?>
                        <img src="<?= htmlspecialchars($meal['image_path']) ?>" class="w-full h-48 object-cover">
                    <?php endif; ?>
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-bold text-emerald-600 text-lg"><?= isset($meal['meal_type']) ? $meal_type_kr[$meal['meal_type']] : '기록' ?></h4>
                                <p class="text-xs text-gray-400 mt-1"><?= date('H:i', strtotime($meal['created_at'])) ?></p>
                            </div>
                            <div class="flex items-center">
                                <form action="/delete-meal" method="POST" onsubmit="return confirm('이 식단을 삭제하시겠습니까?');">
                                    <input type="hidden" name="meal_id" value="<?= $meal['id'] ?>">
                                    <input type="hidden" name="return_date" value="<?= $display_date ?>">
                                    <button type="submit" class="text-gray-300 hover:text-red-500 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50">
        <div class="max-w-md mx-auto flex justify-around items-center h-16">
            <a href="/" class="flex flex-col items-center text-emerald-600">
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

    <script>
        const recordedDates = <?= json_encode($recorded_dates) ?>;
        const selectedDate = "<?= $display_date ?>";
        const serverToday = "<?= date('Y-m-d') ?>";
        
        let calCurrentDate = new Date("<?= date('Y-m-01', strtotime($display_date)) ?>");

        function renderCalendar() {
            const year = calCurrentDate.getFullYear();
            const month = calCurrentDate.getMonth();
            
            document.getElementById('cal-title').innerText = `${year}년 ${month + 1}월`;
            
            const firstDay = new Date(year, month, 1).getDay();
            const lastDate = new Date(year, month + 1, 0).getDate();
            
            const grid = document.getElementById('cal-grid');
            grid.innerHTML = '';
            
            for(let i = 0; i < firstDay; i++) {
                grid.innerHTML += '<span></span>';
            }
            
            for(let day = 1; day <= lastDate; day++) {
                const mStr = String(month + 1).padStart(2, '0');
                const dStr = String(day).padStart(2, '0');
                const dateStr = `${year}-${mStr}-${dStr}`;
                
                const hasRecord = recordedDates.includes(dateStr);
                const isToday = (dateStr === serverToday);
                const isSelected = (dateStr === selectedDate);
                
                if (hasRecord || isToday) {
                    if (isSelected) {
                        grid.innerHTML += `<a href="?date=${dateStr}" class="bg-emerald-500 text-white rounded-full w-7 h-7 flex items-center justify-center mx-auto shadow-sm">${day}</a>`;
                    } else {
                        grid.innerHTML += `<a href="?date=${dateStr}" class="text-gray-800 font-medium hover:bg-emerald-50 rounded-full w-7 h-7 flex items-center justify-center mx-auto">${day}</a>`;
                    }
                } else {
                    grid.innerHTML += `<span class="text-gray-300 w-7 h-7 flex items-center justify-center mx-auto cursor-not-allowed">${day}</span>`;
                }
            }
        }

        function changeMonth(delta) {
            calCurrentDate.setMonth(calCurrentDate.getMonth() + delta);
            renderCalendar();
        }

        document.addEventListener('DOMContentLoaded', renderCalendar);
    </script>
</body>
</html>