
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
                    <li><a href="student_results.php" > <!--class="active"> -->
                        <i class="fas fa-chart-line"></i>
                        <span>Result</span>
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
            <h1><i class="fas fa-chart-line"></i> Student Result</h1>

            <style>
        /* Hero Section */
        .result-hero {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            padding: 60px 0;
            color: white;
        }

        /* Search Box */
        .search-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            max-width: 500px;
            margin: -50px auto 30px;
            position: relative;
            z-index: 10;
        }

        .search-input {
            border: 2px solid #e9ecef;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 16px;
        }

        .search-input:focus {
            border-color: #28a745;
            box-shadow: none;
        }

        .btn-search {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
        }

        /* Result Card */
        .result-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .result-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            padding: 25px;
        }

        .result-body {
            padding: 30px;
        }

        /* Student Info */
        .student-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-box {
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 10px;
            border-left: 4px solid #0d6efd;
        }

        .info-box i {
            color: #0d6efd;
            margin-right: 10px;
        }

        .info-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-value {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-top: 5px;
        }

        /* Marks Table */
        .marks-table {
            margin-bottom: 30px;
        }

        .marks-table th {
            background: #f8f9fa;
            padding: 15px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            border-bottom: 2px solid #dee2e6;
        }

        .marks-table td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #dee2e6;
        }

        .subject-name {
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .subject-name i {
            margin-right: 10px;
            color: #0d6efd;
        }

        /* Status Badges */
        .status-badge {
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
        }

        .status-pass {
            background: #d4edda;
            color: #155724;
        }

        .status-fail {
            background: #f8d7da;
            color: #721c24;
        }

        /* Grade Colors */
        .grade-a { color: #28a745; font-weight: bold; }
        .grade-b { color: #0d6efd; font-weight: bold; }
        .grade-c { color: #ffc107; font-weight: bold; }
        .grade-d { color: #fd7e14; font-weight: bold; }
        .grade-e { color: #dc3545; font-weight: bold; }

        /* Summary Box */
        .summary-box {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-top: 20px;
        }

        .summary-item {
            text-align: center;
            padding: 15px;
            border-right: 1px solid #dee2e6;
        }

        .summary-item:last-child {
            border-right: none;
        }

        .summary-icon {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .summary-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
        }

        /* No Result State */
        .no-result {
            text-align: center;
            padding: 60px 20px;
        }

        .no-result-icon {
            font-size: 80px;
            color: #dee2e6;
            margin-bottom: 20px;
        }

        .no-result h4 {
            color: #6c757d;
            margin-bottom: 10px;
        }

        .no-result p {
            color: #adb5bd;
        }

        /* Footer */
        footer {
            background-color: #1a1a1a;
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }

        .footer-brand {
            font-size: 24px;
            font-weight: bold;
            color: white;
            margin-bottom: 15px;
            display: block;
        }

        .footer-bottom {
            border-top: 1px solid #333;
            margin-top: 30px;
            padding-top: 20px;
            text-align: center;
            color: #888;
        }

        /* Print Button */
        .btn-print {
            background: #0d6efd;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-print:hover {
            background: #0a58ca;
            color: white;
        }

        @media print {
            .no-print { display: none !important; }
            .result-card { box-shadow: none; }
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="result-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="display-5 fw-bold mb-3"><i class="fas fa-chart-line me-2"></i>Student Result</h1>
                    <p class="lead">View your academic performance and marks online</p>
                </div>
                <div class="col-lg-6 text-end d-none d-lg-block">
                    <i class="fas fa-file-alt" style="font-size: 120px; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <div class="container">
        <div class="search-box no-print">
            <h5 class="text-center mb-4"><i class="fas fa-search me-2"></i>Search Your Result</h5>
            <div class="row g-3">
                <div class="col-md-8">
                    <input type="text" class="form-control search-input" id="rollNumber" placeholder="Enter Roll Number / Registration Number">
                </div>
                <div class="col-md-4">
                    <button class="btn btn-search w-100 text-white" onclick="searchResult()">
                        <i class="fas fa-search me-2"></i>Search
                    </button>
                </div>
            </div>
            <p class="text-center text-muted small mt-3 mb-0">
                <i class="fas fa-info-circle me-1"></i>Enter your roll number to view your result
            </p>
        </div>
    </div>

    <!-- Result Section -->
    <div class="container" id="resultSection">
        
        <!-- NO RESULT STATE (Show when no result found) -->
        <div class="result-card" id="noResultCard">
            <div class="no-result">
                <i class="fas fa-folder-open no-result-icon"></i>
                <h4><i class="fas fa-exclamation-circle me-2"></i>No Result Available</h4>
                <p>The result for this roll number has not been uploaded yet.</p>
                <p class="text-muted">Please contact your school administration or check back later.</p>
            </div>
        </div>

        <!-- RESULT FOUND (This will be shown when result is available) -->
        <div class="result-card" id="resultCard" style="display: none;">
            <div class="result-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1"><i class="fas fa-school me-2"></i>E-Campus School</h4>
                        <p class="mb-0 opacity-75">Academic Year 2024-25</p>
                    </div>
                    <button class="btn btn-light btn-print" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print
                    </button>
                </div>
            </div>
            
            <div class="result-body">
                <!-- Student Information -->
                <div class="student-info">
                    <div class="info-box">
                        <div class="info-label"><i class="fas fa-user me-2"></i>Student Name</div>
                        <div class="info-value" id="studentName">Rahul Sharma</div>
                    </div>
                    <div class="info-box">
                        <div class="info-label"><i class="fas fa-id-card me-2"></i>Roll Number</div>
                        <div class="info-value" id="rollNo">EC-2024001</div>
                    </div>
                    <div class="info-box">
                        <div class="info-label"><i class="fas fa-graduation-cap me-2"></i>Class</div>
                        <div class="info-value" id="className">Class 10-A</div>
                    </div>
                    <div class="info-box">
                        <div class="info-label"><i class="fas fa-calendar me-2"></i>Exam Type</div>
                        <div class="info-value">Half Yearly Exam</div>
                    </div>
                </div>

                <!-- Marks Table -->
                <h5 class="fw-bold mb-3"><i class="fas fa-book me-2"></i>Subject-wise Marks</h5>
                <div class="table-responsive marks-table">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Subject</th>
                                <th>Full Marks</th>
                                <th>Obtained</th>
                                <th>Grade</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="marksTableBody">
                            <!-- Marks will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Summary Section -->
                <div class="summary-box">
                    <div class="row">
                        <div class="col-md-3 col-6">
                            <div class="summary-item">
                                <div class="summary-icon text-primary"><i class="fas fa-star"></i></div>
                                <div class="summary-value" id="totalMarks">0</div>
                                <div class="summary-label">Total Marks</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-item">
                                <div class="summary-icon text-success"><i class="fas fa-percentage"></i></div>
                                <div class="summary-value" id="percentage">0%</div>
                                <div class="summary-label">Percentage</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-item">
                                <div class="summary-icon text-warning"><i class="fas fa-filter"></i></div>
                                <div class="summary-value" id="overallGrade">-</div>
                                <div class="summary-label">Overall Grade</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-item">
                                <div class="summary-icon" id="statusIcon"><i class="fas fa-check-circle"></i></div>
                                <div class="summary-value" id="passStatus">PASS</div>
                                <div class="summary-label">Status</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> Minimum passing marks is 33% in each subject.
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="text-muted">
                            <small><i class="fas fa-clock me-1"></i>Result Published: 15 Jan 2025</small><br>
                            <small><i class="fas fa-user me-1"></i>Checked By: Admin</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        
</div>







</body>
</html>