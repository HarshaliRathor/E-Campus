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
                    <li><a href="student_dashboard.php">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a></li>
                    <li><a href="student_homework.php">
                        <i class="fas fa-book"></i>
                        <span>Homework</span>
                    </a></li>
                    <li><a href="student_notes.php">
                        <i class="fas fa-sticky-note"></i>
                        <span>Notes</span>
                    </a></li>
                    <li><a href="student_attendance.php">
                        <i class="fas fa-user-check"></i>
                        <span>Attendance</span>
                    </a></li>
                     <li><a href="student_results.php" ><!--class="active"> -->
                        <i class="fas fa-chart-line"></i>
                        <span>Results</span>
                    </a></li>
                    <li><a href="student_timetable.php">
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
            <h1><i class="fas fa-sticky-note"></i>Notes</h1>
        </div>
        
              
</body> 
</html>



<?php
session_start();

// Example Notes Data (future me database se aa sakta hai)
$notes = [
    [
        'date' => '2026-02-24',
        'subject' => 'Mathematics',
        'teacher' => 'Mr. Verma',
        'note' => 'Complete exercise 5.1 and revise chapter 4.'
    ],
    [
        'date' => '2026-02-24',
        'subject' => 'Science',
        'teacher' => 'Mrs. Sharma',
        'note' => 'Prepare diagram of human heart.'
    ],
    [
        'date' => '2026-02-23',
        'subject' => 'English',
        'teacher' => 'Ms. Kapoor',
        'note' => 'Write an essay on Environmental Pollution.'
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Notes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .notes-container {
            max-width: 900px;
            margin: 40px auto;
        }
        .note-card {
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .note-header {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container notes-container">
    <h2 class="text-center mb-4">📘 Daily Teacher Notes</h2>

    <?php foreach($notes as $item): ?>
        <div class="card note-card">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($item['subject']); ?></h5>
                <p class="note-header">
                    Date: <?= htmlspecialchars($item['date']); ?> | 
                    Teacher: <?= htmlspecialchars($item['teacher']); ?>
                </p>
                <p class="card-text">
                    <?= htmlspecialchars($item['note']); ?>
                </p>
            </div>
        </div>
    <?php endforeach; ?>

</div>

</body>
</html>