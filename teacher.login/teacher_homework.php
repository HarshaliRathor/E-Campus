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
                     <li><a href="teacher_detail.php">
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
            <h1> <i class="fas fa-book"></i>Home-Work</h1>
        </div>
        
              
</body> 
</html>

<?php
session_start();

if (!isset($_SESSION['homework'])) {
    $_SESSION['zz'] = [];
}

// Add Note
if (isset($_POST['add_homework'])) {
    $_SESSION['homework'][] = [
        'date' => $_POST['date'],
        'subject' => $_POST['subject'],
        'homework' => $_POST['homework']
    ];
}

// Delete homework (SAFE METHOD)
if (isset($_POST['delete_homework'])) {
    $index = $_POST['delete_index'];

    if (isset($_SESSION['homework'][$index])) {
        unset($_SESSION['homework'][$index]);
        $_SESSION['homework'] = array_values($_SESSION['homework']); // reindex
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Add homework</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
<style>
body{ background:#f4f6f9;}
.container-box{ max-width:900px; margin:40px auto;}
</style>
</head>
<body>

<div class="container container-box">
<h3 class="text-center mb-4">📝 Add Student Home-Work</h3>

<!-- Add Form -->
<form method="post" class="mb-4">
<div class="form-row">
<div class="form-group col-md-3">
<input type="date" name="date" class="form-control" required>
</div>
<div class="form-group col-md-3">
<input type="text" name="subject" class="form-control" placeholder="Subject" required>
</div>
<div class="form-group col-md-4">
<input type="text" name="homework" class="form-control" placeholder="Enter homework" required>
</div>
<div class="form-group col-md-2">
<button type="submit" name="add_homework" class="btn btn-primary btn-block">Add</button>
</div>
</div>
</form>

<h4>📘 All Home-Work</h4>

<?php if(!empty($_SESSION['homework'])): ?>
<table class="table table-bordered text-center">
<tr class="thead-dark">
<th>Date</th>
<th>Subject</th>
<th>Home-Work</th>
<th>Action</th>
</tr>

<?php foreach($_SESSION['homework'] as $index => $n): ?>
<tr>
<td><?= htmlspecialchars($n['date']) ?></td>
<td><?= htmlspecialchars($n['subject']) ?></td>
<td><?= htmlspecialchars($n['homework']) ?></td>
<td>
    <!-- DELETE FORM -->
    <form method="post" style="display:inline;">
        <input type="hidden" name="delete_index" value="<?= $index ?>">
        <button type="submit" name="delete_homework" 
            class="btn btn-danger btn-sm"
            onclick="return confirm('Delete this homework?')">
            Delete
        </button>
    </form>
</td>
</tr>
<?php endforeach; ?>

</table>
<?php else: ?>
<p class="text-center text-muted">No Home-Work added yet.</p>
<?php endif; ?>

</div>
</body>
</html>

