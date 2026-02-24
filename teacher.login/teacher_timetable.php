<?php
//require_once 'db.php';

// Check if teacher is logged in
//if (!isLoggedIn() || $_SESSION['role'] != 'teacher') {
//    redirect('login.php');
//}

// $user_id = $_SESSION['user_id'];
// $message = '';
// $error = '';

// Get all students for dropdown
// $stmt = $conn->prepare("SELECT u.id, u.name, sp.student_rollno, sp.class, sp.section 
//                         FROM users u 
//                         JOIN student_profiles sp ON u.id = sp.user_id 
//                         WHERE u.role = 'student' 
//                         ORDER BY u.name ASC");
// $stmt->execute();
// $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get existing results
// $stmt = $conn->prepare("SELECT r.*, u.name as teacher_name 
//                         FROM results r 
//                         JOIN users u ON r.created_by = u.id 
//                         ORDER BY r.created_at DESC");
// $stmt->execute();
// $all_results = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Add new result
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_result'])) {
    $student_id = $_POST['student_id'];
    $student_name = $_POST['student_name'];
    $exam_name = $_POST['exam_name'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $total_marks = $_POST['total_marks'];
    
    // Calculate grade
    $percentage = ($marks / $total_marks) * 100;
    if ($percentage >= 90) $grade = 'A+';
    elseif ($percentage >= 80) $grade = 'A';
    elseif ($percentage >= 70) $grade = 'B';
    elseif ($percentage >= 60) $grade = 'C';
    elseif ($percentage >= 50) $grade = 'D';
    else $grade = 'F';
    
    $stmt = $conn->prepare("INSERT INTO results (student_id, student_name, exam_name, subject, marks, total_marks, grade, created_by) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$student_id, $student_name, $exam_name, $subject, $marks, $total_marks, $grade, $user_id])) {
        $message = "Result added successfully!";
    } else {
        $error = "Error adding result!";
    }
}

// Delete result
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM results WHERE id = ? AND created_by = ?");
    if ($stmt->execute([$id, $user_id])) {
        $message = "Result deleted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Results - E-Campus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            display: flex;
            min-height: 100vh;
            background: #f4f6f9;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: white;
            min-height: 100vh;
            position: fixed;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h2 {
            font-size: 22px;
            margin-bottom: 5px;
        }
        
        .sidebar-header p {
            font-size: 12px;
            opacity: 0.7;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-section-title {
            padding: 10px 25px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.5;
        }
        
        .sidebar-menu ul {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin: 2px 10px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
        }
        
        .sidebar-menu a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        
        .logout-btn {
            margin: 20px 10px;
            padding: 12px 15px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: calc(100% - 20px);
            text-align: center;
            text-decoration: none;
            display: block;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            color: #2c3e50;
            font-size: 28px;
        }
        
        
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>E-Campus</h2>
            <p>Teacher Panel</p>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-section-title">Main Menu</div>
                <ul>
                      <li><a href="teacher_teacher_detail.php">
                        <i class="fas fa-home"></i>
                        <span>Teacher Detail</span>
                    </a></li>
                    <li><a href="teacher_dashboard.php">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a></li>
                    <li><a href="teacher_homework.php">
                        <i class="fas fa-book"></i>
                        <span>Homework</span>
                    </a></li>
                    <li><a href="teacher_notes.php">
                        <i class="fas fa-sticky-note"></i>
                        <span>Notes</span>
                    </a></li>
                    <li><a href="teacher_attendance.php">
                        <i class="fas fa-user-check"></i>
                        <span>Attendance</span>
                    </a></li>
                     <li><a href="teacher_result.php" ><!--class="active"> -->
                        <i class="fas fa-chart-line"></i>
                        <span>Results</span>
                    </a></li>
                    <li><a href="teacher_timetable.php">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Time Table</span>
                    </a></li>
                </ul>
            </div>
        </div>
        
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-calendar-alt"></i>Time-Table</h1>
        </div>
        
              
</body> 
</html>

<?php
session_start();

if (!isset($_SESSION['timetable'])) {
    $_SESSION['timetable'] = [];
}

// ADD
if (isset($_POST['add_exam'])) {
    $_SESSION['timetable'][] = [
        'day' => $_POST['day'],
        'date' => $_POST['date'],
        'subject' => $_POST['subject'],
        'time' => $_POST['time']
    ];
}

// DELETE
if (isset($_POST['delete_exam'])) {
    $index = $_POST['delete_index'];
    unset($_SESSION['timetable'][$index]);
    $_SESSION['timetable'] = array_values($_SESSION['timetable']);
}

// EDIT
if (isset($_POST['update_exam'])) {
    $index = $_POST['edit_index'];
    $_SESSION['timetable'][$index] = [
        'day' => $_POST['day'],
        'date' => $_POST['date'],
        'subject' => $_POST['subject'],
        'time' => $_POST['time']
    ];
}

$editData = null;
if (isset($_GET['edit'])) {
    $editIndex = $_GET['edit'];
    $editData = $_SESSION['timetable'][$editIndex];
}
?>





<!DOCTYPE html>
<html>
<head>
<title>Exam Time Table</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
<style>
body { background:#f4f6f9; }
.exam-card {
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}
.exam-card:hover {
    transform:translateY(-5px);
}
.no-exam-box {
    padding:40px;
    background:#fff;
    border-radius:12px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<div class="container mt-5">

<h2 class="mb-4 text-center">📅 Exam Schedule</h2>

<!-- Add Form -->
<div class="card p-4 mb-4">
<h5><?= $editData ? "Edit Exam" : "Add New Exam" ?></h5>

<form method="post">
<input type="hidden" name="edit_index" value="<?= $_GET['edit'] ?? '' ?>">

<div class="form-row">
<div class="col-md-3 mb-2">
<input type="text" name="day" class="form-control"
placeholder="Day"
value="<?= $editData['day'] ?? '' ?>" required>
</div>

<div class="col-md-3 mb-2">
<input type="date" name="date" class="form-control"
value="<?= $editData['date'] ?? '' ?>" required>
</div>

<div class="col-md-3 mb-2">
<input type="text" name="subject" class="form-control"
placeholder="Subject"
value="<?= $editData['subject'] ?? '' ?>" required>
</div>

<div class="col-md-3 mb-2">
<input type="text" name="time" class="form-control"
placeholder="Time"
value="<?= $editData['time'] ?? '' ?>" required>
</div>
</div>

<?php if($editData): ?>
<button type="submit" name="update_exam" class="btn btn-warning">Update</button>
<a href="teacher_timetable.php" class="btn btn-secondary">Cancel</a>
<?php else: ?>
<button type="submit" name="add_exam" class="btn btn-primary">Add Exam</button>
<?php endif; ?>

</form>
</div>

<!-- Display Exams -->

<?php if(empty($_SESSION['timetable'])): ?>

<div class="no-exam-box">
<h4>🎉 No Exam Scheduled</h4>
<p class="text-muted">There are currently no exams planned.</p>
</div>

<?php else: ?>

<div class="row">

<?php foreach($_SESSION['timetable'] as $index => $exam): 

$today = date("Y-m-d");

if ($exam['date'] == $today) {
    $status = "Today";
    $badge = "badge-warning";
} elseif ($exam['date'] > $today) {
    $status = "Upcoming";
    $badge = "badge-success";
} else {
    $status = "Completed";
    $badge = "badge-secondary";
}

?>

<div class="col-md-4 mb-4">
<div class="card exam-card p-3">

<h5><?= htmlspecialchars($exam['subject']) ?></h5>
<p><strong>Day:</strong> <?= $exam['day'] ?></p>
<p><strong>Date:</strong> <?= $exam['date'] ?></p>
<p><strong>Time:</strong> <?= $exam['time'] ?></p>

<span class="badge <?= $badge ?>"><?= $status ?></span>

<hr>

<a href="?edit=<?= $index ?>" class="btn btn-sm btn-info">Edit</a>

<form method="post" style="display:inline;">
<input type="hidden" name="delete_index" value="<?= $index ?>">
<button type="submit" name="delete_exam"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this exam?')">
Delete
</button>
</form>

</div>
</div>

<?php endforeach; ?>

</div>

<?php endif; ?>

</div>
</body>
</html>