<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$status = "";

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if(mysqli_query($conn, "DELETE FROM students WHERE id=$id")) {
        $status = "deleted";
    }
}


if (isset($_POST['add_student'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $class_id = $_POST['class_id'];
    
    $check = mysqli_query($conn, "SELECT * FROM students WHERE full_name='$name' OR email='$email'");
    
    if (mysqli_num_rows($check) > 0) {
        $status = "exists";
    } else {
        $image_name = $_FILES['student_image']['name'];
        $target = "uploads/" . time() . "_" . basename($image_name);
        
        if (move_uploaded_file($_FILES['student_image']['tmp_name'], $target)) {
            $query = "INSERT INTO students (full_name, email, class_id, image) VALUES ('$name', '$email', '$class_id', '$target')";
            if(mysqli_query($conn, $query)) {
                $status = "success";
            }
        }
    }
}

$students = mysqli_query($conn, "SELECT students.*, classes.class_name FROM students LEFT JOIN classes ON students.class_id = classes.id");
$classes = mysqli_query($conn, "SELECT * FROM classes");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة الطلاب - نظام المدرسة</title>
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
        color: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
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

    .main-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .student-img {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #764ba2;
    }

    .btn-purple {
        background: #764ba2;
        color: white;
        border-radius: 10px;
        transition: 0.3s;
    }

    .btn-purple:hover {
        background: #5a378d;
        color: white;
        transform: translateY(-2px);
    }

    .modal-header {
        background: #764ba2;
        color: white;
        border-radius: 15px 15px 0 0;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
    }

    .form-control:focus {
        border-color: #764ba2;
        box-shadow: 0 0 0 0.25rem rgba(118, 75, 162, 0.1);
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-school"></i> نظام الإدارة المدرسية</a>
            <span class="text-white">إدارة الطلاب</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0">
                <div class="sidebar">
                    <div class="menu-top">
                        <a href="dashboard.php"><i class="fas fa-home"></i> الرئيسية</a>
                        <a href="manage_students.php" class="active"><i class="fas fa-user-graduate"></i> إدارة
                            الطلاب</a>
                        <a href="manage_teachers.php"><i class="fas fa-chalkboard-teacher"></i> المعلمين</a>
                        <a href="manage_subjects.php"><i class="fas fa-book"></i> المواد الدراسية</a>
                        <a href="manage_grades.php"><i class="fas fa-star"></i> الدرجات</a>
                    </div>
                    <div class="menu-bottom">
                        <hr>
                        <a href="admin_settings.php" class="active"><i class="fas fa-user-cog"></i> إعدادات المدير</a>
                        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
                    </div>
                </div>
            </div>

            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 style="color: #333;">قائمة الطلاب المسجلين</h4>
                    <button class="btn btn-purple px-4" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus-circle me-1"></i> إضافة طالب جديد
                    </button>
                </div>

                <div class="main-card">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>الصورة</th>
                                <th>الاسم الكامل</th>
                                <th>البريد الإلكتروني</th>
                                <th>الصف الدراسي</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($students)): ?>
                            <tr>
                                <td><img src="<?php echo $row['image'] ? $row['image'] : 'https://via.placeholder.com/50'; ?>"
                                        class="student-img"></td>
                                <td class="fw-bold"><?php echo $row['full_name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><span class="badge bg-light text-dark p-2"><?php echo $row['class_name']; ?></span>
                                </td>
                                <td>

                                    <button onclick="confirmDelete(<?php echo $row['id']; ?>)"
                                        class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-school"></i> نظام الإدارة المدرسية</a>
            <span class="text-white">إدارة الطلاب</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0">
                <div class="sidebar">
                    <div class="menu-top">
                        <a href="dashboard.php"><i class="fas fa-home"></i> الرئيسية</a>
                        <a href="manage_students.php" class="active"><i class="fas fa-user-graduate"></i> إدارة
                            الطلاب</a>
                        <a href="manage_teachers.php"><i class="fas fa-chalkboard-teacher"></i> المعلمين</a>
                        <a href="manage_subjects.php"><i class="fas fa-book"></i> المواد الدراسية</a>
                        <a href="manage_grades.php"><i class="fas fa-star"></i> الدرجات</a>
                    </div>
                    <div class="menu-bottom">
                        <hr>
                        <a href="admin_settings.php" class="active"><i class="fas fa-user-cog"></i> إعدادات المدير</a>
                        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
                    </div>
                </div>
            </div>

            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 style="color: #333;">قائمة الطلاب المسجلين</h4>
                    <button class="btn btn-purple px-4" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus-circle me-1"></i> إضافة طالب جديد
                    </button>
                </div>

                <div class="main-card">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>الصورة</th>
                                <th>الاسم الكامل</th>
                                <th>البريد الإلكتروني</th>
                                <th>الصف الدراسي</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($students)): ?>
                            <tr>
                                <td><img src="<?php echo $row['image'] ? $row['image'] : 'https://via.placeholder.com/50'; ?>"
                                        class="student-img"></td>
                                <td class="fw-bold"><?php echo $row['full_name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><span class="badge bg-light text-dark p-2"><?php echo $row['class_name']; ?></span>
                                </td>
                                <td>

                                    <button onclick="confirmDelete(<?php echo $row['id']; ?>)"
                                        class="btn btn-outline-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    