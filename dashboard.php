<?php
include 'db.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// جلب الإحصائيات
$count_students = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM students"));
$count_teachers = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM teachers"));
$count_classes  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM classes"));
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - نظام المدرسة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
    body {
        background-color: #f4f7f6;
        font-family: 'Segoe UI', sans-serif;
        height: 100vh;
        margin: 0;
    }

    .navbar {
        background: #764ba2 !important;
        color: white;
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

    .logout-link {
        color: #d9534f !important;
    }

    .logout-link:hover {
        background: #fff2f2 !important;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        border-bottom: 4px solid #764ba2;
    }

    .stat-card i {
        font-size: 40px;
        color: #764ba2;
        margin-bottom: 15px;
    }

    .welcome-msg {
        background: white;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 30px;
        border-right: 5px solid #764ba2;
    }


    .custom-alert {
        background-color: #f0ebf7;
        color: #764ba2;
        border: none;
        border-right: 5px solid #764ba2;
        border-radius: 12px;
    }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-school"></i> نظام الإدارة المدرسية</a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- القائمة الجانبية -->
            <div class="col-md-2 p-0">
                <div class="sidebar">
                    <div class="menu-top">
                        <a href="dashboard.php" class="active"><i class="fas fa-home"></i> الرئيسية</a>
                        <a href="manage_students.php"><i class="fas fa-user-graduate"></i> إدارة الطلاب</a>
                        <a href="manage_teachers.php"><i class="fas fa-chalkboard-teacher"></i> المعلمين</a>
                        <a href="manage_subjects.php"><i class="fas fa-book"></i> المواد الدراسية</a>
                        <a href="manage_grades.php"><i class="fas fa-star"></i> الدرجات</a>
                    </div>

                    <div class="menu-bottom">
                        <hr>

                        <a href="admin_settings.php"><i class="fas fa-user-cog"></i> إعدادات المدير</a>
                        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
                    </div>
                </div>
            </div>
            <!-- المحتوى الرئيسي -->
            <div class="col-md-10 p-4">
                <div class="welcome-msg">
                    <h4>مرحباً بك في لوحة التحكم، <?php echo $_SESSION['username']; ?>!</h4>

                </div>

                <div class="row text-center">
                    <div class="col-md-4 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-user-graduate"></i>
                            <h3><?php echo $count_students; ?></h3>
                            <p class="text-muted">الطلاب المسجلين</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <h3><?php echo $count_teachers; ?></h3>
                            <p class="text-muted">المعلمين</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="stat-card">
                            <i class="fas fa-door-open"></i>
                            <h3><?php echo $count_classes; ?></h3>
                            <p class="text-muted">الفصول الدراسية</p>
                        </div>
                    </div>
                </div>

                <!-- الشريط الملون مع إضافة معلومة الكوكيز -->
                <div class="alert custom-alert shadow-sm mt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-star me-2"></i>
                            <strong>رؤية المدرسة:</strong> التميز في بناء جيلٍ مبدع، رائد في علمه، وقادر على صناعة
                            المستقبل.
                        </div>
                        <div class="text-end small border-start ps-3 border-secondary">
                            <i class="fas fa-history me-1"></i>
                            <?php 
                                if(isset($_COOKIE['last_login'])) {
                                    echo "آخر دخول لك: " . $_COOKIE['last_login'];
                                } else {
                                    echo "أهلاً بك في دخولك الأول اليوم!";
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
