<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Applicant;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Handle an authentication attempt.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // ค้นหาผู้สมัครจากหมายเลขประจำตัวประชาชน
        $applicant = Applicant::where('id_number', $credentials['username'])->first();

        // ตรวจสอบว่าพบผู้สมัครและรหัสผ่านถูกต้องหรือไม่
        if ($applicant && Hash::check($credentials['password'], $applicant->password)) {
            // เข้าสู่ระบบผู้สมัคร
            Auth::login($applicant);
            $request->session()->regenerate();
            
            return redirect()->intended('/dashboard'); // เปลี่ยนเส้นทางไปยังหน้า Dashboard
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }
}
