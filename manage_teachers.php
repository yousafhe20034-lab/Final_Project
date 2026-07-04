<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$status = "";


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if(mysqli_query($conn, "DELETE FROM teachers WHERE id=$id")) {
        $status = "deleted";
    }
}

if (isset($_POST['add_teacher'])) {
    $name = mysqli_real_escape_string($conn, $_POST['teacher_name']);
    $spec = mysqli_real_escape_string($conn, $_POST['specialization']);
    $salary = $_POST['salary'];
    

    $check = mysqli_query($conn, "SELECT * FROM teachers WHERE teacher_name='$name'");
    
    if (mysqli_num_rows($check) > 0) {
        $status = "exists";
    } else {
        $query = "INSERT INTO teachers (teacher_name, specialization, salary) VALUES ('$name', '$spec', '$salary')";
        if(mysqli_query($conn, $query)) {
            $status = "success";
        }
    }
}

$teachers = mysqli_query($conn, "SELECT * FROM teachers");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة المعلمين - نظام المدرسة</title>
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
            <span class="text-white">إدارة المعلمين</span>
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
                        <a href="manage_teachers.php" class="active"><i class="fas fa-chalkboard-teacher"></i>
                            المعلمين</a>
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

            <!-- المحتوى الرئيسي -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 style="color: #333;">قائمة معلمين المدرسة</h4>
                    <button class="btn btn-purple px-4" data-bs-toggle="modal" data-bs-target="#teacherModal">
                        <i class="fas fa-plus-circle me-1"></i> إضافة معلم جديد
                    </button>
                </div>

                <div class="main-card">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>اسم المعلم</th>
                                <th>التخصص</th>
                                <th>الراتب</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($teachers)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td class="fw-bold"><?php echo $row['teacher_name']; ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo $row['specialization']; ?></span>
                                </td>
                                <td><?php echo $row['salary']; ?> د.أ</td>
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
    <!-- مودل إضافة معلم -->
    <div class="modal fade" id="teacherModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-user-tie me-2"></i> إضافة بيانات معلم</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label">اسم المعلم الكامل</label>
                            <input type="text" name="teacher_name" class="form-control" placeholder="أدخل اسم المعلم"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">التخصص</label>
                            <input type="text" name="specialization" class="form-control"
                                placeholder="مثال: رياضيات، لغة عربية" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الراتب الشهري</label>
                            <input type="number" name="salary" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">إغلاق</button>
                        <button type="submit" name="add_teacher" class="btn btn-purple px-4">حفظ البيانات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "سيتم حذف بيانات المعلم نهائياً من النظام!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#764ba2',
            confirmButtonText: 'نعم، حذف',
            cancelButtonText: 'تراجع'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'manage_teachers.php?delete=' + id;
            }
        })
    }


    <?php if($status == "success"): ?>
    Swal.fire({
        icon: 'success',
        title: 'تمت الإضافة!',
        text: 'تم تسجيل المعلم الجديد بنجاح.',
        confirmButtonColor: '#764ba2'
    });
    <?php elseif($status == "exists"): ?>
    Swal.fire({
        icon: 'error',
        title: 'تنبيه!',
        text: 'هذا المعلم مسجل مسبقاً في النظام.',
        confirmButtonColor: '#764ba2'
    });
    <?php elseif($status == "deleted"): ?>
    Swal.fire({
        icon: 'success',
        title: 'تم الحذف!',
        text: 'تمت إزالة المعلم بنجاح.',
        confirmButtonColor: '#764ba2'
    });
    <?php endif; ?>
    </script>

</body>

</html>
