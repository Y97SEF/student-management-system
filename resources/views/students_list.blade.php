<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام إدارة الطلاب العالمي</title>
    <style>
        /* تنسيق الخلفية والخطوط */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f8f9fa; margin: 0; padding: 20px; color: #333; }
        .main-container { max-width: 1100px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        
        h2 { text-align: center; color: #2c3e50; margin-bottom: 40px; border-bottom: 2px solid #3498db; display: inline-block; width: 100%; padding-bottom: 10px; }

        /* تنسيق شريط البحث والأزرار العلوية */
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; gap: 20px; flex-wrap: wrap; }
        
        .search-area { display: flex; gap: 10px; flex: 1; }
        .search-input { padding: 12px 20px; border: 2px solid #ddd; border-radius: 8px; width: 100%; max-width: 400px; font-size: 16px; outline: none; transition: 0.3s; }
        .search-input:focus { border-color: #3498db; }

        /* الأزرار */
        .btn { padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: bold; text-decoration: none; transition: 0.3s; display: inline-flex; align-items: center; justify-content: center; }
        .btn-search { background-color: #34495e; color: white; }
        .btn-add { background-color: #27ae60; color: white; white-space: nowrap; }
        .btn-edit { background-color: #f39c12; color: white; padding: 5px 15px; font-size: 14px; }
        .btn-delete { background-color: #e74c3c; color: white; padding: 5px 15px; font-size: 14px; }
        .btn:hover { opacity: 0.8; transform: translateY(-2px); }

        /* تنسيق الجدول */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #3498db; color: white; padding: 15px; text-align: center; }
        td { padding: 15px; text-align: center; border-bottom: 1px solid #eee; }
        tr:hover { background-color: #f1f7fd; }

        .action-buttons { display: flex; gap: 10px; justify-content: center; }
    </style>
</head>
<body>

<div class="main-container">
    <h2>نظام إدارة الطلاب العالمي</h2>
<p style="text-align: center; color: #7f8c8d;">
   إجمالي الطلاب المسجلين: <strong>{{ $students->count() }}</strong> طلاب
</p>
    <div class="top-bar">
        <form action="/view-students" method="GET" class="search-area">
            <input type="text" name="search" class="search-input" placeholder="ابحث عن اسم أو بريد..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-search">بحث سريع</button>
            @if(request('search'))
                <a href="/view-students" style="color: #e74c3c; text-decoration: none; align-self: center; margin-right: 10px;">إلغاء</a>
            @endif
        </form>

        <a href="/add-student" class="btn btn-add">+ إضافة طالب جديد</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="/edit-student/{{ $student->id }}" class="btn btn-edit">تعديل</a>
                            
                            <form action="/delete-student/{{ $student->id }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>