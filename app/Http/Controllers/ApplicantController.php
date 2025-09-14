<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApplicantController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. ตรวจสอบข้อมูล (Validation)
        $request->validate([
            'nationality' => 'required|string|max:50',
            'id_number' => 'required|string|max:20|unique:applicants',
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'first_name_en' => 'nullable|string|max:100',
            'last_name_en' => 'nullable|string|max:100',
            'birth_day' => 'required',
            'birth_month' => 'required',
            'birth_year' => 'required'
        ]);

        // 2. รวมข้อมูลวันเดือนปีเกิดและสร้างรหัสผ่าน
        $birthDate = "{$request->birth_year}-{$request->birth_month}-{$request->birth_day}";
        $password = Str::random(8);
        $hashedPassword = Hash::make($password);

        // 3. บันทึกข้อมูลลงในฐานข้อมูล
        Applicant::create([
            'nationality' => $request->nationality,
            'id_number' => $request->id_number,
            'title' => $request->title,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'first_name_en' => $request->first_name_en,
            'last_name_en' => $request->last_name_en,
            'birth_date' => $birthDate,
            'password' => $hashedPassword,
        ]);
        
        // 4. บันทึกรหัสผ่านลงในเซสชันและเปลี่ยนเส้นทางไปยังหน้า success
        return redirect()->route('admission.success')->with('password', $password);
    }
}
