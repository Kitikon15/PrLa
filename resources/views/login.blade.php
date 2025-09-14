<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบงานรับสมัคร</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .text-outline {
            color: white;
            text-shadow:
                -1px -1px 0 #808080,
                1px -1px 0 #808080,
                -1px 1px 0 #808080,
                1px 1px 0 #808080;
        }
        .key-icon {
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
            color: #d1d5db; /* Gray shade */
            transform: scaleX(-1);
            width: 200px;
            height: 200px;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-teal-400 to-teal-500">
    <header class="bg-cover bg-center shadow-sm" style="background-image: url('https://png.pngtree.com/thumb_back/fh260/background/20231019/pngtree-vibrant-corrugated-paper-texture-in-shades-of-red-and-yellow-image_13690479.png');">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="https://www.npru.ac.th/assets/npru_logo_b.png" alt="NPRU Logo" class="h-10">
                <a href="{{ url('/') }}" class="text-2xl font-bold text-outline">NPRU Software Engineering</a>
            </div>
            <nav class="hidden md:flex items-center space-x-4">
                <a href="{{ url('/') }}" class="text-sm font-semibold text-outline hover:text-gray-200">หน้าหลัก</a>
                <a href="{{ url('/admission') }}" class="text-sm font-semibold text-outline hover:text-gray-200">ขั้นตอนการสมัคร</a>
                <a href="{{ url('/system') }}" class="text-sm font-semibold text-outline hover:text-gray-200">ลงทะเบียน/สมัคร</a>
                <a href="{{ url('/login') }}" class="text-sm font-semibold text-white px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700">เข้าสู่ระบบ</a>
            </nav>
        </div>
    </header>
    <main class="container mx-auto p-4 flex-grow flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-lg max-w-sm w-full">
            <div class="text-center mb-6">
                <img src="https://www.npru.ac.th/assets/npru_logo_b.png" alt="NPRU Logo" class="h-12 w-12 mx-auto mb-4">
                <h2 class="text-xl font-bold text-blue-800">เข้าสู่ระบบ</h2>
            </div>
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('login.authenticate') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700">ชื่อผู้ใช้ (เลขบัตรประชาชน)</label>
                    <input type="text" id="username" name="username" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">รหัสผ่าน</label>
                    <input type="password" id="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        เข้าระบบ
                    </button>
                </div>
            </form>

            <div class="mt-4 text-center text-sm space-y-2">
                <a href="{{ url('/system') }}" class="text-blue-600 hover:text-blue-500 block">ลงทะเบียน/สมัคร</a>
                <a href="{{ url('/forgot')}}" class="text-blue-600 hover:text-blue-500 block">ลืมรหัสผ่าน/ขอรหัสผ่านใหม่</a>
            </div>
        </div>
    </main>
    </div>
</body>
</html>
