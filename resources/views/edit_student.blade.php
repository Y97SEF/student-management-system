<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات الطالب</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f9; padding: 50px; }
        .form-container { background: #fff; padding: 20px; max-width: 400px; margin: auto; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #f39c12; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>تعديل بيانات الطالب</h2>
        <form action="/update-student/{{ $student->id }}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="name" value="{{ $student->name }}" required>
            <input type="email" name="email" value="{{ $student->email }}" required>
            <input type="text" name="phone" value="{{ $student->phone }}">
            <button type="submit">تحديث البيانات</button>
        </form>
    </div>
</body>
</html>