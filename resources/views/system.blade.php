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
        <div class="bg-white p-8 rounded-lg shadow-lg max-w-lg w-full">
            <h2 class="text-2xl font-bold text-center text-blue-800 mb-6">ลงทะเบียน/กรอกใบสมัครใหม่</h2>
            <div class="space-y-4">
                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <!-- ข้อมูลส่วนตัว -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-blue-600 border-b pb-2 mb-4">ข้อมูลส่วนตัว</h3>

                        <!-- สัญชาติ -->
                        <div>
                            <label for="nationality" class="block text-sm font-medium text-gray-700">สัญชาติ</label>
                            <input type="text" id="nationality" name="nationality" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @error('nationality')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- เลขบัตรประจำตัวประชาชน -->
                        <div>
                            <label for="id_number" class="block text-sm font-medium text-gray-700">เลขบัตรประจำตัวประชาชน</label>
                            <input type="text" id="id_number" name="id_number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @error('id_number')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- คำนำหน้าชื่อ, ชื่อ, นามสกุล -->
                        <div class="flex space-x-4">
                            <div class="flex-1">
                                <label for="title" class="block text-sm font-medium text-gray-700">คำนำหน้าชื่อ</label>
                                <select id="title" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">เลือก</option>
                                    <option value="นาย">นาย</option>
                                    <option value="นาง">นาง</option>
                                    <option value="นางสาว">นางสาว</option>
                                </select>
                                @error('title')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="flex-1">
                                <label for="first_name" class="block text-sm font-medium text-gray-700">ชื่อ</label>
                                <input type="text" id="first_name" name="first_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                @error('first_name')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="flex-1">
                                <label for="last_name" class="block text-sm font-medium text-gray-700">นามสกุล</label>
                                <input type="text" id="last_name" name="last_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                @error('last_name')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- ชื่อ-นามสกุล (ภาษาอังกฤษ) -->
                        <div class="flex space-x-4">
                            <div class="flex-1">
                                <label for="first_name_en" class="block text-sm font-medium text-gray-700">ชื่อ (ภาษาอังกฤษ)</label>
                                <input type="text" id="first_name_en" name="first_name_en" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('first_name_en')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="flex-1">
                                <label for="last_name_en" class="block text-sm font-medium text-gray-700">นามสกุล (ภาษาอังกฤษ)</label>
                                <input type="text" id="last_name_en" name="last_name_en" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('last_name_en')
                                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- วัน เดือน ปีเกิด -->
                        <div class="flex space-x-2 items-end">
                            <!-- วัน -->
                            <select name="birth_day" required class="flex-1 border border-gray-300 rounded px-2 py-1">
                                <option value="">วัน</option>
                                @for ($d = 1; $d <= 31; $d++)
                                    <option value="{{ $d }}">{{ $d }}</option>
                                @endfor
                            </select>
                            <!-- เดือน -->
                            <select name="birth_month" required class="flex-1 border border-gray-300 rounded px-2 py-1">
                                <option value="">เดือน</option>
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}">{{ $m }}</option>
                                @endfor
                            </select>
                            <!-- ปี -->
                            <select name="birth_year" required class="flex-1 border border-gray-300 rounded px-2 py-1">
                                <option value="">ปี</option>
                                @for ($y = date('Y'); $y >= 1950; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                            @error('birth_day')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                            @error('birth_month')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                            @error('birth_year')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- ปุ่ม -->
                    <div class="text-center pt-4">
                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold px-6 py-2 rounded">
                            ลงทะเบียน
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>