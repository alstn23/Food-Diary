<?php
$recorded_types = $recorded_types ?? [];
$is_breakfast_recorded = in_array('breakfast', $recorded_types);
$is_lunch_recorded = in_array('lunch', $recorded_types);
$is_dinner_recorded = in_array('dinner', $recorded_types);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>식단 기록하기</title>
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
<body class="bg-gray-50 font-sans min-h-screen pb-20">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-2xl mx-auto px-4 py-3 flex items-center">
            <a href="/" class="text-gray-500 hover:text-gray-700 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-lg font-bold text-gray-800">새 식단 기록</h1>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-4 py-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <form action="/record" method="POST" enctype="multipart/form-data" id="recordForm" class="space-y-6">
                
                <div id="uploadContainer" class="flex items-center justify-center w-full">
                    <label for="meal_image" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-emerald-50 transition-colors">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-12 h-12 mb-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <p class="mb-2 text-sm text-gray-500 font-semibold">사진 추가하기</p>
                        </div>
                        <input id="meal_image" name="meal_image" type="file" accept="image/*" class="hidden" required />
                    </label>
                </div>

                <div id="previewContainer" class="hidden relative w-full h-64 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shadow-inner">
                    <img id="imagePreview" src="" alt="미리보기" class="w-full h-full object-cover">
                    <button type="button" id="removeImageBtn" class="absolute top-3 right-3 bg-black/50 text-white p-2 rounded-full hover:bg-black/70 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div id="mealTypeContainer" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-3">식사 분류를 선택해주세요</label>
                    <div class="grid grid-cols-4 gap-2">
                        <?php if ($is_breakfast_recorded): ?>
                        <label class="cursor-not-allowed opacity-60">
                            <input type="radio" disabled class="hidden">
                            <div class="text-center py-3 border border-gray-200 bg-gray-100 rounded-xl text-sm text-gray-400 font-medium">
                                아침(완료)
                            </div>
                        </label>
                        <?php else: ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="meal_type" value="breakfast" class="peer hidden" required>
                            <div class="text-center py-3 border border-gray-200 rounded-xl text-sm text-gray-500 peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-500 peer-checked:font-bold transition-all">
                                아침
                            </div>
                        </label>
                        <?php endif; ?>

                        <?php if ($is_lunch_recorded): ?>
                        <label class="cursor-not-allowed opacity-60">
                            <input type="radio" disabled class="hidden">
                            <div class="text-center py-3 border border-gray-200 bg-gray-100 rounded-xl text-sm text-gray-400 font-medium">
                                점심(완료)
                            </div>
                        </label>
                        <?php else: ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="meal_type" value="lunch" class="peer hidden" required>
                            <div class="text-center py-3 border border-gray-200 rounded-xl text-sm text-gray-500 peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-500 peer-checked:font-bold transition-all">
                                점심
                            </div>
                        </label>
                        <?php endif; ?>

                        <?php if ($is_dinner_recorded): ?>
                        <label class="cursor-not-allowed opacity-60">
                            <input type="radio" disabled class="hidden">
                            <div class="text-center py-3 border border-gray-200 bg-gray-100 rounded-xl text-sm text-gray-400 font-medium">
                                저녁(완료)
                            </div>
                        </label>
                        <?php else: ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="meal_type" value="dinner" class="peer hidden" required>
                            <div class="text-center py-3 border border-gray-200 rounded-xl text-sm text-gray-500 peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-500 peer-checked:font-bold transition-all">
                                저녁
                            </div>
                        </label>
                        <?php endif; ?>

                        <label class="cursor-pointer">
                            <input type="radio" name="meal_type" value="snack" class="peer hidden" required>
                            <div class="text-center py-3 border border-gray-200 rounded-xl text-sm text-gray-500 peer-checked:bg-emerald-500 peer-checked:text-white peer-checked:border-emerald-500 peer-checked:font-bold transition-all">
                                간식
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="hidden w-full text-white bg-emerald-600 hover:bg-emerald-700 focus:ring-4 focus:outline-none focus:ring-emerald-300 font-bold rounded-xl text-lg px-5 py-4 text-center transition duration-200 shadow-lg shadow-emerald-100">
                    기록 저장하기
                </button>
            </form>
        </div>
    </main>

    <script>
        const mealImageInput = document.getElementById('meal_image');
        const uploadContainer = document.getElementById('uploadContainer');
        const previewContainer = document.getElementById('previewContainer');
        const imagePreview = document.getElementById('imagePreview');
        const removeImageBtn = document.getElementById('removeImageBtn');
        const mealTypeContainer = document.getElementById('mealTypeContainer');
        const submitBtn = document.getElementById('submitBtn');
        const mealTypeRadios = document.querySelectorAll('input[name="meal_type"]');

        mealImageInput.addEventListener('change', function(e) {
            if(!this.files[0]) return;
            const file = this.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                uploadContainer.classList.add('hidden');
                previewContainer.classList.remove('hidden');
                mealTypeContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        });

        removeImageBtn.addEventListener('click', function() {
            mealImageInput.value = '';
            imagePreview.src = '';
            uploadContainer.classList.remove('hidden');
            previewContainer.classList.add('hidden');
            mealTypeContainer.classList.add('hidden');
            submitBtn.classList.add('hidden');
            
            mealTypeRadios.forEach(radio => {
                radio.checked = false;
            });
        });

        mealTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    submitBtn.classList.remove('hidden');
                }
            });
        });
    </script>
</body>
</html>