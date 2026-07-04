<?php
include 'db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$status = "";


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if(mysqli_query($conn, "DELETE FROM grades WHERE id=$id")) {
        $status = "deleted";
    }
}


if (isset($_POST['add_grade'])) {
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $score = $_POST['score'];
    
  
    $check = mysqli_query($conn, "SELECT * FROM grades WHERE student_id='$student_id' AND subject_id='$subject_id'");
    
    if (mysqli_num_rows($check) > 0) {
        $status = "exists";
    } else {
        $query = "INSERT INTO grades (student_id, subject_id, score) VALUES ('$student_id', '$subject_id', '$score')";
        if(mysqli_query($conn, $query)) {
            $status = "success";
        }
    }
}


$grades = mysqli_query($conn, "SELECT grades.*, students.full_name, subjects.subject_name 
FROM grades 
JOIN students ON grades.student_id = students.id 
JOIN subjects ON grades.subject_id = subjects.id");


$students_list = mysqli_query($conn, "SELECT id, full_name FROM students");
$subjects_list = mysqli_query($conn, "SELECT id, subject_name FROM subjects");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إدارة الدرجات - نظام المدرسة</title>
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
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-school"></i> نظام الإدارة المدرسية</a>
            <span class="text-white">إدارة درجات الطلاب</span>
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
                        <a href="manage_grades.php" class="active"><i class="fas fa-star"></i> الدرجات</a>
                    </div>
                    <div class="menu-bottom">
                        <hr>
                        <a href="admin_settings.php" class="active"><i class="fas fa-user-cog"></i> إعدادات المدير</a>
                        <a href="logout.php" style="color:#d9534f;"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
                    </div>
                </div>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 style="color: #333;">كشف درجات الطلاب</h4>
                    <button class="btn btn-purple px-4" data-bs-toggle="modal" data-bs-target="#gradeModal">
                        <i class="fas fa-plus-circle me-1"></i> رصد درجة جديدة
                    </button>
                </div>

                <div class="main-card">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>اسم الطالب</th>
                                <th>المادة</th>
                                <th>الدرجة</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <?php while($row = mysqli_fetch_assoc($grades)): ?>
                            <tr>
                                <td class="fw-bold"><?php echo $row['full_name']; ?></td>
                                <td><span class="badge bg-info text-dark p-2"><?php echo $row['subject_name']; ?></span>
                                </td>
                                <td class="fw-bold fs-5 text-purple" style="color: #764ba2;">
                                    <?php echo $row['score']; ?>%</td>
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
    <!-- مودل إضافة درجة -->
    <div class="modal fade" id="gradeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-pen-alt me-2"></i> رصد درجة طالب</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label">اختر الطالب</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- اختر من القائمة --</option>
                                <?php while($s = mysqli_fetch_assoc($students_list)): ?>
                                <option value="<?php echo $s['id']; ?>"><?php echo $s['full_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">اختر المادة</label>
                            <select name="subject_id" class="form-select" required>
                                <option value="">-- اختر من القائمة --</option>
                                <?php while($sub = mysqli_fetch_assoc($subjects_list)): ?>
                                <option value="<?php echo $sub['id']; ?>"><?php echo $sub['subject_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الدرجة (من 100)</label>
                            <input type="number" name="score" class="form-control" min="0" max="100" placeholder="00"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" name="add_grade" class="btn btn-purple px-4">حفظ الدرجة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'حذف الدرجة؟',
            text: "هل أنت متأكد من حذف هذه العلامة؟",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#764ba2',
            confirmButtonText: 'نعم، حذف',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'manage_grades.php?delete=' + id;
            }
        })
    }

    <?php if($status == "success"): ?>
    Swal.fire({
        icon: 'success',
        title: 'تم الرصد!',
        text: 'تم تسجيل درجة الطالب بنجاح.',
        confirmButtonColor: '#764ba2'
    });
    <?php elseif($status == "exists"): ?>
    Swal.fire({
        icon: 'error',
        title: 'درجة مكررة!',
        text: 'هذا الطالب لديه درجة مسجلة مسبقاً في هذه المادة.',
        confirmButtonColor: '#764ba2'
    });
    <?php elseif($status == "deleted"): ?>
    Swal.fire({
        icon: 'success',
        title: 'تم الحذف!',
        text: 'تمت إزالة الدرجة بنجاح.',
        confirmButtonColor: '#764ba2'
    });
    <?php endif; ?>
    </script>

</body>
