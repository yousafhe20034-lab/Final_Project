> afnan marwan:
<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$status = "";


if (isset($_POST['update_admin'])) {
    $new_user = mysqli_real_escape_string($conn, $_POST['username']);
    $new_pass = $_POST['password'];
    

    if (!empty($_FILES['admin_image']['name'])) {
        $image_name = time() . "_" . $_FILES['admin_image']['name'];
        $target = "uploads/" . $image_name;
        move_uploaded_file($_FILES['admin_image']['tmp_name'], $target);
        
       
        $update_query = "UPDATE users SET username='$new_user', password='$new_pass', image='$target' WHERE id='$admin_id'";
    } else {
       
        $update_query = "UPDATE users SET username='$new_user', password='$new_pass' WHERE id='$admin_id'";
    }

    if (mysqli_query($conn, $update_query)) {
        $_SESSION['username'] = $new_user; 
        $status = "updated";
    }
}


$admin_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$admin_id'"));
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إعدادات المدير - نظام المدرسة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    body {
        background-color: #f4f7f6;
        font-family: 'Segoe UI', sans-serif;
        height: 100vh;
        margin: 0;
    }

    .navbar {
        background: #764ba2 !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand,
    .navbar-brand i {
        color: white !important;
        font-weight: bold;
    }

    .sidebar {
        height: calc(100vh - 56px);
        background: white;
        padding: 20px;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .sidebar a {
        display: block;
        padding: 12px;
        color: #555;
        text-decoration: none;
        border-radius: 10px;
        margin-bottom: 5px;
        transition: 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #f0ebf7;
        color: #764ba2;
        font-weight: bold;
    }

    .sidebar i {
        margin-left: 10px;
        width: 20px;
        text-align: center;
    }

    .main-card {
        background: white;
        border-radius: 15px;
        padding: 35px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        max-width: 700px;
        margin: auto;
    }

    .admin-profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #f0ebf7;
        margin-bottom: 20px;
    }

    .btn-purple {
        background: #764ba2;
        color: white;
        border-radius: 10px;
        padding: 12px;
        transition: 0.3s;
        border: none;
    }

    .btn-purple:hover {
        background: #5a378d;
        color: white;
        transform: translateY(-2px);
    }

    .form-control {
        border-radius: 10px;
        padding: 12px;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-school"></i> نظام الإدارة المدرسية</a>
            <span class="text-white">إعدادات الحساب</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- القائمة الجانبية الموحدة -->
            <div class="col-md-2 p-0">
                <div class="sidebar">
                    <div class="menu-top">
                        <a href="dashboard.php"><i class="fas fa-home"></i> الرئيسية</a>
                        <a href="manage_students.php"><i class="fas fa-user-graduate"></i> إدارة الطلاب</a>
                        <a href="manage_teachers.php"><i class="fas fa-chalkboard-teacher"></i> المعلمين</a>
                        <a href="manage_subjects.php"><i class="fas fa-book"></i> المواد الدراسية</a>
                        <a href="manage_grades.php"><i class="fas fa-star"></i> الدرجات</a>
                    </div>
                    <div class="menu-bottom">
                        <hr>
                        <a href="admin_settings.php" class="active"><i class="fas fa-user-cog"></i> إعدادات المدير</a>
                        <a href="logout.php" style="color:#d9534f;"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
                    </div>
                </div>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="col-md-10 p-5">
                <div class="main-card text-center">
                    <img src="<?php echo $admin_data['image'] ? $admin_data['image'] : 'https://via.placeholder.com/120'; ?>"
                        class="admin-profile-img">
                    <h4 class="mb-4">تعديل ملف المسؤول</h4>

                    <form action="" method="POST" enctype="multipart/form-data" class="text-end">
                        <div class="mb-3">
                            <label class="form-label">اسم المستخدم الجديد</label>
                            <input type="text" name="username" class="form-control"
                                value="<?php echo $admin_data['username']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">كلمة المرور الجديدة</label>
                            <input type="password" name="password" class="form-control"
                                value="<?php echo $admin_data['password']; ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">تغيير الصورة الشخصية</label>
                            <input type="file" name="admin_image" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" name="update_admin" class="btn btn-purple w-100">
                            <i class="fas fa-save me-2"></i> حفظ التغييرات
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    <?php if($status == "updated"): ?>
    Swal.fire({
        icon: 'success',
        title: 'تم التحديث!',
        text: 'تم تعديل بيانات المسؤول بنجاح.',
        confirmButtonColor: '#764ba2'
    });
    <?php endif; ?>
    </script>

</body>

</html>
