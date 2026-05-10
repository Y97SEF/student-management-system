<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request; // تأكد أن هذا السطر موجود

class StudentController extends Controller
{
    // دالة العرض مع ميزة البحث الذكي
    public function index(Request $request)
    {
        $search = $request->query('search');

        $students = Student::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
        })->get();

        return view('students_list', compact('students'));
    }

    // عرض صفحة إضافة طالب
    public function create()
    {
        return view('add_student');
    }

    // حفظ طالب جديد مع نظام التحقق
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'name_email' => 'required|email|unique:students,email',
        ]);

        Student::create([
            'name' => $request->name,
            'email' => $request->name_email,
            'phone' => $request->phone,
        ]);

        return redirect('/view-students');
    }

    // عرض صفحة التعديل
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('edit_student', compact('student'));
    }

    // تحديث بيانات الطالب
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:students,email,' . $id,
        ]);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect('/view-students');
    }

    // حذف طالب
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect('/view-students');
    }
}