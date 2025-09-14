<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\LogoutController;

Route::get('/', function () {
    return view('index');   // หน้าแรก
})->name('home');

Route::get('/admission', function () {
    return view('admission');   // หน้าสมัครเรียน (if this is a separate form)
});

Route::get('/system', function () {
    return view('system');   // กรองข้อมูลลงทะเบียน
});

Route::get('/login', function () {
    return view('login');   // เข้าสู่ระบบ
});

Route::get('/forgot', function () {
    return view('forgot');   // ลืมรหัสผ่าน
});

Route::get('/web', function () {
    return view('web');   // หน้า Web (ไม่ทราบว่าใช้ทำอะไรเลยยังคงไว้)
});

// // Route for handling the registration form submission
// Route::post('/register', [ApplicantController::class, 'store'])->name('register.store');

// // --- MODIFIED ROUTE ---
// // Route to display the success page and the generated password
// // Route สำหรับการแสดงหน้า Admission หลังจากลงทะเบียนสำเร็จ
// Route::get('/admission/success', function () {
//     // ดึงรหัสผ่านที่ส่งมาจาก ApplicantController
//     $password = session('password');
//     // แสดงหน้า admission.blade.php พร้อมส่งตัวแปร password ไปด้วย
//     return view('admission', ['password' => $password]);
// })->name('admission.success');

// Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
// Route::resource('posts', PostController::class);