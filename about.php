<?php
session_start();
// If login check is needed, keep this; otherwise remove
// if (!isset($_SESSION['loggedin'])) {
//     header('Location: about.php');
// //     exit;
// }
// ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - [Your School Name]</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">  <!-- For icons -->
      <?php include 'inc/link.html';?>

    <style>
         body {
            font-family: 'Arial', sans-serif;
            background-color: #e4e8ef;
            } 
            .hero {
                background: linear-gradient(to right, #007bff, #28a745);
                color: white;
                padding: 100px 0;
                text-align: center;
            } 
            .hero h1 {
                font-size: 3rem;
                font-weight: bold;
            }
            .section {
                padding: 30px 0;
                font-size: 25px;
        
            }
            .card {
                 border: none;
                box-shadow: 0 8px 8px rgba(0,0,0,0.1);
                transition: transform 0.3s;
                font-size: 20px;
            }
            .card:hover {
                transform: translateY(-8px);
            }
            .carousel-item img {
                height: 400px;
                object-fit: cover;
            }
            .gallery img {
                width: 100%;
                height: 200px;
                object-fit: cover;
                margin-bottom: 15px;
        } 
    </style>
</head>
<body>

      <?php include 'inc/header.html';?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>About Our School</h1>
            <p class="lead">Building the future with knowledge, ethics, and innovation</p>
        </div>
    </section> 

    <!-- School History -->
     <section class="section bg-light">
        <div class="container">
            <h2 class="text-center mb-2">Our History</h2>
            <div class="row">
                <div class="col-md-6">
                    <p>Our school, was established in 1990.
                         Since then, we have educated thousands of students and prepared them for life.
                          Our founder [Name] envisioned that education should not be limited to books but include practical skills and moral values.
                         Today, we are a leading institution setting the standard for education in [Your City/Region].
                        Our mission is simple yet profound: to provide holistic education that balances academics, sports, arts,
                         and ethics. We believe in every child's potential, and our dedicated faculty works tirelessly to inspire and
                         
                           .</p>            
                </div>
                <div class="col-md-6">
                    <img src="images/photo1.jpeg" alt="School History" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section> 

    <!-- Mission and Vision -->
    <section class="section">
        <div class="container">
            <h2 class="text-center mb-3 text dark ">Our Mission and Vision</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="card p-4">
                        <h4><i class="fas fa-bullseye"></i> Mission</h4>
                        <p>To provide high-quality education to our students, foster their creativity, and make them responsible citizens of society.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-4">
                        <h4><i class="fas fa-eye"></i> Vision</h4>
                        <p>To create a school where every student realizes their full potential and becomes a leader who changes the world.</p>
                    </div>
                </div>
            </div>
        </div>
    </section> 

    <!-- Faculty -->
    <section class="section bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Our Faculty</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card text-center">
                        <!-- <img src="https://via.placeholder.com/200x200?text=Principal" alt="Principal" class="card-img-top"> -->
                        <div class="card-body">
                            <h5>Principal [Name]</h5>
                            <p>20 years of experience. Master's in Education.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <!-- <img src="https://via.placeholder.com/200x200?text=Teacher+1" alt="Teacher" class="card-img-top"> -->
                        <div class="card-body">
                            <h5>Teacher [Name]</h5>
                            <p>Expert in Mathematics. 15 years of experience.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <!-- <img src="https://via.placeholder.com/200x200?text=Teacher+2" alt="Teacher" class="card-img-top"> -->
                        <div class="card-body ">
                            <h5>Teacher [Name]</h5>
                            <p>Expert in Science. 12 years of experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
   <section class="section bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Our Gallery</h2>
            <div class="row gallery text-center">
                <div class="col-md-4">
                    <img src="images/new1.jpg" alt="librely">
                      <p >librely</p>
                </div>
                <div class="col-md-4">
                    <img src="images/new2.jpg" alt="Classroom">
                    <p >Classroom</p>
                </div>
                <div class="col-md-4">
                    <img src="images/school3.jpg" alt="Students Activity">
                      <p >Students Activity</p>
                </div>
                <div class="col-md-4">
                    <img src="images/new4.jpg" alt="Annual Function">
                      <p >Annual Function</p>
                </div>
                <div class="col-md-4">
                    <img src="images/new5.jpg" alt="Lab Session">
                      <p >Lab Session</p>
                </div>
                <div class="col-md-4">
                    <img src="images/new7.jpg" alt="Sports Day">
                      <p >Sports Day</p>
                </div>
            </div>
        </div>
    </section> 

    <!-- Contact -->
      <section class="section">
        <div class="container">
            <h2 class="text-center mb-4">Contact Us</h2>
            <div class="row">
                <div class="col-md-6">
                    <h5>Address:</h5>
                    <p>[School Address, e.g., 123 School Road, Delhi, India]</p>
                    <h5>Phone:</h5>
                    <p>+91-9876543210</p>
                    <h5>Email:</h5>
                    <p>info@school.com</p>
                </div>
                <div class="col-md-6">
                    <form>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" rows="3" placeholder="Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </section> 

  <?php include 'inc/footer.html';?>
    <!-- Scripts -->
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script> -->
</body>
</html>