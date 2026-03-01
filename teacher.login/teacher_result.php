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
            margin-left: 240px;
            flex: 1;
            padding: 20px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .page-header h1 {
            color: #2c3e50;
            font-size: 28px;
        }
       /* <!-- form container --> */
        body{
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            text-align: center;
        }
        .container{
            margin-top:30px;
            margin-right:120px;
            width: 600px;   /* Width Increased */
            margin: 60px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            
             
        }
        input{
            width: 95%;
            padding: 8px;
            margin: 6px 0;
        }
        button{
            padding: 10px 18px;
            margin: 8px;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }
        .generate{
            background: #28a745;
        }
        .print{
            background: #007bff;
        }
        table{
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        table, th, td{
            border: 1px solid #333;
        }
        th{
            background: #007bff;
            color: white;
        }
        th, td{
            padding: 10px;
            text-align: center;
        }
        .result-box{
            margin-top: 25px;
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
            <h1> <i class="fas fa-user-check"></i>Student result</h1>
     </div>
   </div>
<!-- form container -->
     <div class="container">

    <h3>Student Details</h3>
    <input type="text" id="name" placeholder="Student Name">
    <input type="text" id="roll" placeholder="Roll No">
    <input type="text" id="class" placeholder="Class">

    <h3>Enter Subject Marks</h3>
    <input type="number" id="sub1" placeholder="Math">
    <input type="number" id="sub2" placeholder="Science">
    <input type="number" id="sub3" placeholder="English">
    <input type="number" id="sub4" placeholder="Hindi">
    <input type="number" id="sub5" placeholder="Computer">

    <button class="generate" onclick="generateResult()">Generate Result</button>
    <button class="print" onclick="window.print()">Print / Save PDF</button>

    <div class="result-box" id="result"></div>

   </div>

  
        
<script>
function generateResult(){

    var name = document.getElementById("name").value;
    var roll = document.getElementById("roll").value;
    var studentClass = document.getElementById("class").value;

    var m1 = parseInt(document.getElementById("sub1").value) || 0;
    var m2 = parseInt(document.getElementById("sub2").value) || 0;
    var m3 = parseInt(document.getElementById("sub3").value) || 0;
    var m4 = parseInt(document.getElementById("sub4").value) || 0;
    var m5 = parseInt(document.getElementById("sub5").value) || 0;

    var total = m1 + m2 + m3 + m4 + m5;
    var percentage = total / 5;

    var grade = "";

    if(percentage >= 90){
        grade = "A+";
    }
    else if(percentage >= 75){
        grade = "A";
    }
    else if(percentage >= 60){
        grade = "B";
    }
    else if(percentage >= 50){
        grade = "C";
    }
    else{
        grade = "Fail";
    }

    document.getElementById("result").innerHTML = `
        <h3>Student Result</h3>

        <table>
            <tr>
                <th colspan="2">Student Information</th>
            </tr>
            <tr>
                <td><strong>Name</strong></td>
                <td>${name}</td>
            </tr>
            <tr>
                <td><strong>Roll No</strong></td>
                <td>${roll}</td>
            </tr>
            <tr>
                <td><strong>Class</strong></td>
                <td>${studentClass}</td>
            </tr>
        </table>

        <br>

        <table>
            <tr>
                <th>Subject</th>
                <th>Marks</th>
            </tr>
            <tr><td>Math</td><td>${m1}</td></tr>
            <tr><td>Science</td><td>${m2}</td></tr>
            <tr><td>English</td><td>${m3}</td></tr>
            <tr><td>Hindi</td><td>${m4}</td></tr>
            <tr><td>Computer</td><td>${m5}</td></tr>
            <tr>
                <th>Total</th>
                <th>${total}</th>
            </tr>
            <tr>
                <th>Percentage</th>
                <th>${percentage.toFixed(2)}%</th>
            </tr>
            <tr>
                <th>Grade</th>
                <th>${grade}</th>
            </tr>
        </table>
    `;
}
</script>

        
              
</body> 
</html>





















