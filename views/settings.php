<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calorie Lens - 설정</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        ::-webkit-scrollbar { display: none; }
        html, body { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('profile-preview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 pb-20 min-h-screen">
    <nav class="bg-white shadow-sm sticky top-0 z-20">
        <div class="p-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">설정</h1>
            <a href="/" class="text-sm font-medium text-gray-500 hover:text-emerald-500">홈으로</a>
        </div>
    </nav>

    <main class="max-w-md mx-auto p-4 mt-2 space-y-6">
        <form action="/settings" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <h2 class="font-bold text-lg mb-6 text-gray-800">프로필 설정</h2>
                
                <div class="flex flex-col items-center mb-2">
                    <img id="profile-preview" src="<?= htmlspecialchars($user['profile_image_path'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($user['username'] ?? 'User') . '&background=10B981&color=fff&size=128') ?>" alt="프로필 이미지" class="w-24 h-24 rounded-full object-cover border-2 border-gray-200 shadow-inner mb-3">
                    <label for="profile_image" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-medium px-4 py-2 rounded-xl transition text-sm cursor-pointer">
                        이미지 변경
                        <input type="file" id="profile_image" name="profile_image" accept="image/*" class="hidden" onchange="previewImage(event)">
                    </label>
                    <p class="text-xs text-gray-400 mt-2">GIF, PNG, JPG (최대 5MB)</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                <h2 class="font-bold text-lg mb-4 text-gray-800">계정 관리</h2>
                <button type="button" onclick="location.href='/logout'" class="w-full text-left text-red-500 font-medium py-2 hover:bg-red-50 rounded-lg px-2 transition">
                    로그아웃
                </button>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full text-white bg-emerald-600 hover:bg-emerald-700 focus:ring-4 focus:outline-none focus:ring-emerald-300 font-bold rounded-xl text-lg px-5 py-3.5 text-center transition duration-200 shadow-lg shadow-emerald-100">
                    프로필 이미지 저장
                </button>
            </div>
        </form>
    </main>
</body>
</html>