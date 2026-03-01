<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facilities</title>
   
    <link rel="stylesheet" href="css/common.css">
    
      <?php include 'inc/link.html';?>
</head>
<body>
        <?php include 'inc/header.html';?>

       <!-- card section -->
                    <div class="container my-5">
            <div class="text-center mb-4">
              <h2 class="fw-bold">Why Choose Our School?</h2>
              <p class="text-muted">Building Future with Knowledge & Values</p>
            </div>

            <div class="row g-4">
              <div class="col-md-3">
                <div class="card h-100 shadow text-center">
                  <div class="card-body">
                    <h5 class="card-title">Quilified Teachers</h5>
                    <p class="card-text">Experienced and dedicated teachers for every subject.</p>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card h-100 shadow text-center">
                  <div class="card-body">
                    <h5 class="card-title">Smart Classrooms</h5>
                    <p class="card-text">Digital learning with smart boards & technology</p>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card h-100 shadow text-center">
                  <div class="card-body">
                    <h5 class="card-title">Sports & Activities</h5>
                    <p class="card-text">Focus on physical fitness and extracurricular activities</p>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card h-100 shadow text-center">
                  <div class="card-body">
                    <h5 class="card-title">Safe Campus</h5>
                    <p class="card-text">Secure environment with full student safety</p>
                  </div>
                </div>
              </div>
             </div>
          </div>

          <!-- Facilities (Carousel) -->
  <section class="section">
        <div class="container">
            <h2 class="text-center mb-4">Our Facilities</h2>
            <div id="facilitiesCarousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://via.placeholder.com/800x400?text=Library" alt="Library">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Library</h5>
                            <p>Thousands of books and digital resources.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://via.placeholder.com/800x400?text=Lab" alt="Lab">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Science Lab</h5>
                            <p>Equipped with modern tools and equipment.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://via.placeholder.com/800x400?text=Sports" alt="Sports">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Sports Ground</h5>
                            <p>Football, basketball, and other sports.</p>
                        </div>
                    </div>
                </div>
                <a class="carousel-control-prev" href="#facilitiesCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </a>
                <a class="carousel-control-next" href="#facilitiesCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </a>
            </div>
        </div>
    </section>

          <?php include 'inc/footer.html';?>
</body>
</html>

  <nav class="navbar navbar-expand-lg navbar-light bg--white px-lg-3 py-lg-2 shadow-sm sticky-top">
        <div class="container-fluid">
          <a class="navbar-brand me-5 fw-bold fs-3 h-font" href="index.php">E-Campus
          </a>
          <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>         
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link  me-2" aria-current="page" href="index.php">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link me-2" aria-current="page" href="about.php">About Us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link me-2" aria-current="page" href="facilities.php">Facilities</a>
              </li>
              <li class="nav-item">
                <a class="nav-link me-2" href="#">Academices</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="student.login/login.php">Student Login</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="teacher.login/login.php">Teachers Login</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="contact.php">Contact Us</a>
              </li>
            </ul>
            <div class="d-flex">
              <button type="button" class="btn btn-outline-dark shadow-none me-lg-3 me-3" data-bs-toggle="modal" data-bs-target="#loginModal">
               login
              </button>
              <button type="button" class="btn btn-outline-dark shadow-none " data-bs-toggle="modal" data-bs-target="#RegisterModal">
                Register
              </button>
               <i class="fa-solid fa-bars"></i>
              </div>
            </div>
          </div>
        </div>
      </nav>

      <div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form>
            <div class="modal-header">
              <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-person-circle fs-3 me-2"></i>User Login
              </h5>
              <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              ..  <div class="mb-3">
                <label" class="form-label">Email address</label>
                <input type="email" class="form-control" shadow-none>
              </div>
              <div class="mb-4">
                <label" class="form-label">Password</label>
                <input type="password" class="form-control" shadow-none>
              </div>
              <div class="d-flex align-iterm-center justify-content-between mb-2">
                <button type="submit" class="btn btn-dark shadow-none">LOGIN</button>
                <a href="javascript:void(0)" class="text-secondary text-decoration-none">Forgot Password</a>
              </div>
            </div>
          </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="RegisterModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <form>
            <div class="modal-header">
              <h5 class="modal-title d-flex align-items-center">
                <i class="bi bi-person-lines-fill fs-3 me-2"></i> User Resitration
              </h5>
              <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base">
                Note:your details must match with your ID( Aadhaar card, passport, driving license, etc)
                that will be required during check-in.
              </span>
             <div class="container-fluid">
                  <div class="row">
                   <div class="col-md-6 ps-0 mb-3">
                    <label" class="form-label">Name</label>
                    <input type="text" class="form-control" shadow-none>
                   </div>
                   <div class="col-md-6 p-0 mb-3">
                    <label" class="form-label">Email address</label>
                    <input type="email" class="form-control" shadow-none>
                   </div>
                   <div class="col-md-6 ps-0 mb-3">
                    <label" class="form-label">Phone Number</label>
                    <input type="number" class="form-control" shadow-none>
                   </div>
                   <div class="col-md-6 p-0 mb-3">
                    <label" class="form-label">Picture</label>
                    <input type="file" class="form-control" shadow-none>
                   </div>
                   <div class="col-md-12 p-0 mb-3">
                    <label" class="form-label">Address</label>
                    <textarea class="form-control shadow-none" rows="1"></textarea>
                   </div>
                   <div class="col-md-6 ps-0 mb-3">
                    <label" class="form-label">Pincode</label>
                    <input type="number" class="form-control" shadow-none>
                   </div>
                   <div class="col-md-6 p-0 mb-3">
                    <label" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" shadow-none>
                   </div>
                   <div class="col-md-6 ps-0 mb-3">
                    <label" class="form-label">password</label>
                    <input type="password" class="form-control" shadow-none>
                   </div>
                   <div class="col-md-6 p-0 mb-3">
                    <label" class="form-label">Conform Password</label>
                    <input type="Password" class="form-control" shadow-none>
                   </div>
                 </div>
             </div>
             <div class="text-center my-1">
              <button type="submit" class="btn btn-dark shadow-none">REGISTER</button>
             </div>
            </div>
          </form>
          </div>
        </div>
      </div>

        <style>
           *{
    margin: 0;
    padding: 0;
    font-family: "poppins ,sans-serif";
}
.main_box{
    /* background: url("cool\ photo2.jpg");  */
    /* background-color: pink; */
    /* background-color: rgba(114, 164, 22, 0.4);
      height: 100vh;   */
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