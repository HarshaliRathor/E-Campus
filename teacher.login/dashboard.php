<?php
session_start();  // Start session
error_reporting(E_ALL);  // Show errors for debugging
ini_set('display_errors', 1);

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Simple check (replace with real logic)
    if ($username === "admin" && $password === "password") {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");  // Redirect to dashboard
        exit();
    } else {
        // On failure, redirect back with error
        header("Location: login.php?error=invalid");
        exit();
    }
}

// If not logged in, redirect to login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// If logged in, show dashboard
//echo "<h1>डैशबोर्ड में आपका स्वागत है, " . htmlspecialchars($_SESSION['username']) . "!</h1>";
//echo "<p>यहाँ आपकी स्कूल की जानकारी है।</p>";
// Add more content here, e.g., links to other pages
//echo "<a href='logout.php'>लॉगआउट</a>";  // Optional logout link
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>project</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=settings" />
      <link rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" /> 
      
          <?php include ('../inc/link.html');?>
      <style>
           *{
    margin: 0;
    padding: 0;
    font-family: "poppins ,sans-serif";
}
.main_box{
    /* background: url("cool\ photo2.jpg");  */
    /* background-color: pink; */
    background-color: rgba(114, 164, 22, 0.4);
      height: 100vh;  
    /* background-size: cover; */
}
 .btn_one {
color:black;
 font-size: 30px;
font-weight: 700px; 
 position: absolute;
left: 16px;
line-height: 80px; 
 cursor: pointer;
transition: all 0.3s linear;   
  }
  .sidebar_menu{
    position: fixed;
     left: -350px ;   
      height: 100%;
     width: 200px; 
    background-color: rgba(45, 133, 67, 0.35);
    box-shadow: 0 0 10px rgba(47, 64, 160, 0.9);
    transition: all 0.3s linear; 
       
 }
 .sidebar_menu .logo {
    position: absolute;
     width:100px; 
     height:300px; 
     line-height: 50px;  
     box-shadow: 0px 2px 10px rgba(206, 11, 11, 0.35); 
     height: 60px;
 }
  .sidebar_menu .Logo a{
     position: absolute;
    left: 45px;
    color:black;  
     text-decoration:none;
    font-size: 20px;
    font-weight: 900px; 
     top : 20px;
    
  }  
 .sidebar_menu .btn_two i{
    color: grey;
    font-size: 25px;
    line-height: 60px;
    position: absolute;
    left: 170px; 
     opacity: 1;
   cursor: pointer;
   transition: all 0.3s linear;
   top : 20px
} 
 
 .sidebar_menu .menu{
    position: absolute;
    width: 100%;
    top: 80px;
      background-color: rgba(39, 159, 61, 0.35);
} 
 .sidebar_menu .menu li{
    margin-top: 6px;
    padding: 14px 30px;
 }

.sidebar_menu .menu i,a{
color: black;
text-decoration: none;
font-size: 20px; 
font-weight: 900px;

}
.sidebar_menu .menu i{
    /* padding-right:2px ; */

}
.sidebar_menu .Social_media {
    position: absolute;
    bottom: 20px; 
    left: 20px;

}
.sidebar_menu .Social_media i {
    color:white;
      opacity: 0.5;    /* haver kerne per dark hoker dikhe */
    padding: 5px; 
}
     #check{
         display: none; 
    }
    .sidebar_menu .menu li:hover{
    box-shadow: 0 0 10px rgba(8, 27, 194, 0.35);

   }
   .btn_one i:hover{
    font-size: 40px;

   }
   .btn_two i:hover{
    font-size:40px;
   }  
    .sidebar_menu .Social_media i:hover{
    opacity: 1;
    transform: scale(1.2);  /* haver kerne per bade dikhe */

   }
   #check:checked ~ .sidebar_menu{   
      left: 0;
   }
   #check:checked ~ .btn_one i{
    opacity: 0;
   } 
  
   #check:checked ~ .sidebar_menu .btn_two i{
    opacity: 1;
   }
      </style>
</head>
<body> 
        <?php include ('../inc/header.html');?>
 <div class="main_box">
        <input type="checkbox" id="check"/>
         <div class="btn_one"> <!-- three line btn -->
        <label for="check" style="color:black">
            <i class="fa-solid fa-bars"></i>
        </label>
    </div>
    <div class="sidebar_menu">
        <div class="Logo">
        <a href="#">Teacher Details</a>
    </div>

     <div class="btn_two">   <!-- cross btn -->
        <label for="check">
            <i class="fa-solid fa-xmark"></i>
        </label>
    </div>

     <div class="menu">
<ul>
     <li>  
        <!-- <i class="fa-solid fa-image"></i> -->
        <a href="teacher_detail.php">Teacher Detail  </a>
    </li>
    <li>  
        <!-- <i class="fa-solid fa-image"></i> -->
        <a href="#">Teacher Profile  </a>
    </li>
    <li> 
    <!-- <i class="fa-solid fa-arrow-up-right-from-square"></i> -->
    <a href="#">Attendance </a>
    </li>
    <li>
    <!-- <i class="fa-solid fa-image"></i> -->
      <a href="#">Apload Result </a>
    </li>
    <li>
        <!-- <i class="fa-solid fa-store"></i> -->
        <a href="#">Apload Homework </a>
    </li>
    <li>
        <!-- <i class="fa-solid fa-phone"></i> -->
        <a href="#">Apload study Materials</a>
    </li>
    <li>
        <!-- <i class="fa-regular fa-comments"></i> -->
        <a href="#"> Time Table</a>
    </li>
     <li>
        <!-- <i class="fa-regular fa-comments"></i> -->
        <a href="#"> Notices</a>
    </li>
  </ul>
 </div>
     <!-- <div class="Social_media">
        <ul>
            <a href="#"><i class="fa-brands fa-facebook"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-twitter"></i></a>
            <a href="#"><i class="fa-brands fa-youtube"></i></a> 
         </ul> 
       </div> -->
      </div>
    </div>
</body>
</html>