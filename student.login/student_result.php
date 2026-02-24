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
        
        /* Message Styles */
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Form Card */
        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .form-card h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        .form-group input, 
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .form-group input:focus, 
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
        }
        
        /* Table */
        .table-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .table-card h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th,
        .data-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .data-table th {
            background: #667eea;
            color: white;
            font-weight: 600;
        }
        
        .data-table tr:hover {
            background: #f8f9fa;
        }
        
        .grade-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .grade-A+ { background: #28a745; color: white; }
        .grade-A { background: #20c997; color: white; }
        .grade-B { background: #17a2b8; color: white; }
        .grade-C { background: #ffc107; color: #333; }
        .grade-D { background: #fd7e14; color: white; }
        .grade-F { background: #dc3545; color: white; }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .search-box {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            width: 300px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar-header h2, .sidebar-header p,
            .menu-section-title, .sidebar-menu a span {
                display: none;
            }
            .sidebar-menu a {
                justify-content: center;
            }
            .main-content {
                margin-left: 70px;
            }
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
                    <li><a href="student_profile.php">
                        <i class="fas fa-home"></i>
                        <span>Student-Profile</span>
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
                    <li><a href="student_result.php" > <!--class="active"> -->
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
            <h1><i class="fas fa-chart-line"></i> Student Results Management</h1>
        </div>
        
        <?php if($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Add Result Form -->
        <div class="form-card">
            <h2><i class="fas fa-plus-circle"></i> Add New Result</h2>
            
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Select Student</label>
                        <select name="student_id" id="studentSelect" required onchange="updateStudentName()">
                            <option value="">-- Select Student --</option>
                            <?php foreach($students as $student): ?>
                                <option value="<?php echo $student['id']; ?>" 
                                        data-name="<?php echo $student['name']; ?>"
                                        data-roll="<?php echo $student['student_rollno']; ?>"
                                        data-class="<?php echo $student['class']; ?>">
                                    <?php echo $student['name']; ?> 
                                    (<?php echo $student['student_rollno']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tag"></i> Student Name</label>
                        <input type="text" name="student_name" id="studentName" readonly required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-clipboard-list"></i> Exam Name</label>
                        <select name="exam_name" required>
                            <option value="">-- Select Exam --</option>
                            <option value="Unit Test 1">Unit Test 1</option>
                            <option value="Unit Test 2">Unit Test 2</option>
                            <option value="Mid Term">Mid Term</option>
                            <option value="Final Exam">Final Exam</option>
                            <option value="Quiz 1">Quiz 1</option>
                            <option value="Quiz 2">Quiz 2</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-book"></i> Subject</label>
                        <select name="subject" required>
                            <option value="">-- Select Subject --</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="Physics">Physics</option>
                            <option value="Chemistry">Chemistry</option>
                            <option value="Biology">Biology</option>
                            <option value="English">English</option>
                            <option value="Hindi">Hindi</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Social Science">Social Science</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-star"></i> Marks Obtained</label>
                        <input type="number" name="marks" id="marks" min="0" placeholder="Enter marks" required oninput="calculateGrade()">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-star-half-alt"></i> Total Marks</label>
                        <input type="number" name="total_marks" id="totalMarks" min="1" value="100" required oninput="calculateGrade()">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-graduation-cap"></i> Grade</label>
                        <input type="text" name="grade" id="grade" readonly>
                    </div>
                </div>
                
                <button type="submit" name="add
</body> 
</html>


<?php
$results = [
    ['subject' => 'Mathematics', 'marks' => 85],
    ['subject' => 'Science', 'marks' => 78],
    ['subject' => 'English', 'marks' => 88],
    ['subject' => 'History', 'marks' => 74],
    ['subject' => 'Computer', 'marks' => 92],
];

$total = 0;
foreach($results as $r){
    $total += $r['marks'];
}
$percentage = $total / count($results);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Result</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
<style>
body { background:#f4f6f9; }
.result-card { max-width:800px; margin:40px auto; padding:30px; background:#fff; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.1);}
</style>
</head>
<body>

<div class="result-card">
<h3 class="text-center mb-4">📊 Exam Result</h3>

<table class="table table-bordered text-center">
<tr class="thead-dark">
<th>Subject</th>
<th>Marks</th>
</tr>

<?php foreach($results as $r): ?>
<tr>
<td><?= $r['subject'] ?></td>
<td><?= $r['marks'] ?></td>
</tr>
<?php endforeach; ?>

</table>

<h5 class="text-right">Total: <?= $total ?></h5>
<h5 class="text-right">Percentage: <?= number_format($percentage,2) ?>%</h5>

<div class="text-center mt-3">
<span class="badge badge-success p-2">Result: <?= $percentage >= 40 ? "PASS" : "FAIL" ?></span>
</div>

</div>
</body>
</html>