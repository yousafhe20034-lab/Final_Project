<?php
include 'db.php'; 

// التحقق من الجلسة
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); 

    // ملاحظة: تم تعديل role لتصبح ROLE لتطابق قاعدة البيانات
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password' AND ROLE='admin'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // تخزين البيانات في الجلسة مع التأكد من حالة الأحرف الكبيرة للـ ROLE
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['ROLE']; 

        // حفظ الـ Cookies
        setcookie("remember_user", $username, time() + (86400 * 30), "/"); 
        setcookie("last_login", date("Y-m-d H:i:s"), time() + (86400 * 30), "/");

        // التوجيه إلى لوحة التحكم
        header("Location: dashboard.php");
        exit(); // ضروري جداً
    } else {
        $error = "عذراً، اسم المستخدم أو كلمة المرور غير صحيحة، أو أنك لست مسؤولاً!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخول المسؤول - نظام المدرسة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    html,
    body {
        height: 100%;
        margin: 0;
        padding: 0;
    }

    body {
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', sans-serif;
    }

    .login-card {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 550px;
        border: 1px solid #eee;
    }

    .login-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .login-header h2 {
        color: #764ba2;
        font-weight: bold;
        font-size: 30px;
    }

    .btn-custom {
        background: #764ba2;
        color: white;
        border-radius: 12px;
        padding: 12px;
        font-size: 18px;
        transition: 0.3s;
        border: none;
        width: 100%;
    }

    .btn-custom:hover {
        background: #5a378d;
        transform: translateY(-2px);
    }

    .form-control {
        border-radius: 10px;
        padding: 12px;
        border: 1px solid #ddd;
        background-color: #fcfcfc;
    }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <h2>لوحة تحكم المسؤول</h2>
            <p class="text-muted">نظام إدارة المدرسة</p>
        </div>
        <?php if($error): ?>
        <div class="alert alert-danger text-center p-2" style="font-size: 14px;"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">اسم المستخدم</label>
                <input type="text" name="username" class="form-control"
                    value="<?php echo isset($_COOKIE['remember_user']) ? htmlspecialchars($_COOKIE['remember_user']) : ''; ?>"
                    placeholder="ادخل اسم المسؤول" required>
            </div>
            <div class="mb-4">
                <label class="form-label">كلمة المرور</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login" class="btn btn-custom">دخول للنظام</button>
        </form>
    </div>
</body>

</html>

