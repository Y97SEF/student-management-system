<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة طالب جديد</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f9; padding: 50px; }
        .form-container { background: #fff; padding: 20px; max-width: 400px; margin: auto; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>إضافة طالب للمشروع العالمي</h2>
        <form action="/store-student" method="POST">
            @csrf
            <input type="text" name="name" placeholder="اسم الطالب" required>
            <input type="email" name="name_email" placeholder="البريد الإلكتروني" required>
            <input type="text" name="phone" placeholder="رقم الهاتف">
            <button type="submit">حفظ الطالب</button>
        </form>
    </div>
</body>
</html>
@if ($errors->any())
    <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif