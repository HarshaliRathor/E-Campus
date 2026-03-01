<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academics - E-Campus</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/2239/2239979.png">
      <?php include './inc/link.html';?>
    <style>
        /* Hero Section */
        .academics-hero {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            padding: 80px 0;
            color: white;
        }

        /* Level Cards */
        .level-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .level-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .level-header {
            padding: 30px 20px;
            color: white;
            text-align: center;
        }

        .level-header.nursery {
            background: linear-gradient(135deg, #FF6B6B 0%, #EE5A5A 100%);
        }

        .level-header.primary {
            background: linear-gradient(135deg, #4ECDC4 0%, #2AB7A9 100%);
        }

        .level-header.secondary {
            background: linear-gradient(135deg, #45B7D1 0%, #2E86AB 100%);
        }

        .level-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .level-body {
            padding: 30px;
            background: #fff;
        }

        /* Feature List */
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
        }

        .feature-list li:last-child {
            border-bottom: none;
        }

        .feature-list li i {
            color: #0d6efd;
            margin-right: 12px;
            width: 20px;
        }

        /* Age Badge */
        .age-badge {
            background-color: #f8f9fa;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            display: inline-block;
            margin-bottom: 15px;
        }

        /* Curriculum Section */
        .curriculum-section {
            background-color: #f8f9fa;
            padding: 80px 0;
        }

        .curriculum-item {
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .curriculum-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.15);
        }

        .curriculum-icon {
            font-size: 50px;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        /* Why Choose Us */
        .why-choose-section {
            padding: 80px 0;
        }

        .choose-card {
            text-align: center;
            padding: 35px 25px;
            border-radius: 15px;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            height: 100%;
        }

        .choose-card:hover {
            transform: translateY(-8px);
        }

        .choose-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }

        .choose-icon i {
            font-size: 35px;
            color: white;
        }

        /* Activities Section */
        .activities-section {
            background-color: #f8f9fa;
            padding: 80px 0;
        }

        .activity-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            transition: transform 0.3s;
        }

        .activity-card:hover {
            transform: translateX(10px);
        }

        .activity-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .activity-icon i {
            font-size: 28px;
            color: white;
        }

        /* Gallery Section */
        .gallery-section {
            padding: 80px 0;
        }

        .gallery-img {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .gallery-img:hover {
            transform: scale(1.03);
        }

        .gallery-img img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        /* Footer */
        footer {
            background-color: #1a1a1a;
            color: white;
            padding: 60px 0 25px;
        }

        footer a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        footer a:hover {
            color: #0d6efd;
        }

        .footer-brand {
            font-size: 24px;
            font-weight: bold;
            color: white;
            margin-bottom: 15px;
            display: block;
        }

        .footer-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: #0d6efd;
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 25px;
            text-align: center;
            color: #888;
        }

        /* Section Padding */
        .py-5 {
            padding: 80px 0;
        }
    </style>
</head>
<body>
       <?php include './inc/header.html';?>
    <!-- Hero Section -->
    <section class="academics-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-4 fw-bold mb-4">Academics</h1>
                    <p class="lead mb-4">We provide quality education from Nursery to Secondary level with a focus on overall development of every child.</p>
                    <a href="#levels" class="btn btn-light btn-lg me-2">
                        <i class="fas fa-arrow-down me-2"></i>Explore Programs
                    </a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-phone me-2"></i>Contact Us
                    </a>
                </div>
                <div class="col-lg-5 text-center d-none d-lg-block">
                    <i class="fas fa-graduation-cap" style="font-size: 180px; opacity: 0.25;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Education Levels Section -->
    <section id="levels" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-6">Our Education Levels</h2>
                <p class="text-muted fs-5">Comprehensive education from early childhood to secondary</p>
            </div>
            
            <div class="row g-4">
                <!-- Nursery Section -->
                <div class="col-lg-4 col-md-6">
                    <div class="level-card">
                        <div class="level-header nursery">
                            <i class="fas fa-baby level-icon"></i>
                            <h3 class="fw-bold">Nursery</h3>
                            <p class="mb-0">Early Childhood Education</p>
                        </div>
                        <div class="level-body">
                            <span class="age-badge"><i class="fas fa-child me-1"></i> Age: 2.5 - 4 Years</span>
                            <p class="text-muted mb-4">Building strong foundations through play-based learning and creative activities.</p>
                            
                            <h6 class="fw-bold mb-3"><i class="fas fa-star text-warning me-1"></i> Key Features</h6>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> Play & Learn Methodology</li>
                                <li><i class="fas fa-check-circle"></i> Basic Alphabets & Numbers</li>
                                <li><i class="fas fa-check-circle"></i> Color & Shape Recognition</li>
                                <li><i class="fas fa-check-circle"></i> Motor Skills Development</li>
                                <li><i class="fas fa-check-circle"></i> Art & Craft Activities</li>
                                <li><i class="fas fa-check-circle"></i> Story Telling Sessions</li>
                                <li><i class="fas fa-check-circle"></i> Social Skills Development</li>
                            </ul>
                            
                            <div class="mt-4">
                                <h6 class="fw-bold mb-2"><i class="fas fa-book me-2"></i>Activities</h6>
                                <p class="text-muted small mb-0">Singing, Dancing, Drawing, Puzzles, Clay Modeling, Indoor/Outdoor Games</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Primary Section -->
                <div class="col-lg-4 col-md-6">
                    <div class="level-card">
                        <div class="level-header primary">
                            <i class="fas fa-shapes level-icon"></i>
                            <h3 class="fw-bold">Primary School</h3>
                            <p class="mb-0">Class 1 to 8</p>
                        </div>
                        <div class="level-body">
                            <span class="age-badge"><i class="fas fa-user me-1"></i> Age: 5 - 14 Years</span>
                            <p class="text-muted mb-4">Strong academic foundation with focus on holistic development and moral values.</p>
                            
                            <h6 class="fw-bold mb-3"><i class="fas fa-star text-warning me-1"></i> Key Features</h6>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> CBSE/State Syllabus</li>
                                <li><i class="fas fa-check-circle"></i> English, Hindi, Mathematics, Science</li>
                                <li><i class="fas fa-check-circle"></i> Social Studies & Moral Science</li>
                                <li><i class="fas fa-check-circle"></i> Computer Education</li>
                                <li><i class="fas fa-check-circle"></i> Sports & Physical Education</li>
                                <li><i class="fas fa-check-circle"></i> Art & Music Classes</li>
                                <li><i class="fas fa-check-circle"></i> Value Education</li>
                            </ul>
                            
                            <div class="mt-4">
                                <h6 class="fw-bold mb-2"><i class="fas fa-star me-2"></i>Highlights</h6>
                                <p class="text-muted small mb-0">Smart Classes, Library, Lab Facilities, Annual Sports, Cultural Events</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Secondary Section -->
                <div class="col-lg-4 col-md-6">
                    <div class="level-card">
                        <div class="level-header secondary">
                            <i class="fas fa-user-graduate level-icon"></i>
                            <h3 class="fw-bold">Secondary School</h3>
                            <p class="mb-0">Class 9 to 12</p>
                        </div>
                        <div class="level-body">
                            <span class="age-badge"><i class="fas fa-users me-1"></i> Age: 14 - 18 Years</span>
                            <p class="text-muted mb-4">Advanced learning with career guidance and preparation for competitive exams.</p>
                            
                            <h6 class="fw-bold mb-3"><i class="fas fa-star text-warning me-1"></i> Key Features</h6>
                            <ul class="feature-list">
                                <li><i class="fas fa-check-circle"></i> CBSE Curriculum</li>
                                <li><i class="fas fa-check-circle"></i> Science Stream (PCM/PCB)</li>
                                <li><i class="fas fa-check-circle"></i> Commerce & Arts Streams</li>
                                <li><i class="fas fa-check-circle"></i> JEE/NEET Preparation</li>
                                <li><i class="fas fa-check-circle"></i> Career Counseling</li>
                                <li><i class="fas fa-check-circle"></i> Competitive Exam Coaching</li>
                                <li><i class="fas fa-check-circle"></i> Personality Development</li>
                            </ul>
                            
                            <div class="mt-4">
                                <h6 class="fw-bold mb-2"><i class="fas fa-trophy me-2"></i>Achievements</h6>
                                <p class="text-muted small mb-0">Top Board Results, College Admissions, Olympiads, Sports Championships</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Curriculum Section -->
    <section class="curriculum-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-6">Our Curriculum</h2>
                <p class="text-muted fs-5">Well-structured curriculum designed for overall development</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="curriculum-item">
                        <i class="fas fa-laptop curriculum-icon"></i>
                        <h5>Smart Learning</h5>
                        <p class="text-muted mb-0">Digital classrooms with interactive smart boards and e-learning modules</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="curriculum-item">
                        <i class="fas fa-flask curriculum-icon"></i>
                        <h5>Practical Lab</h5>
                        <p class="text-muted mb-0">Well-equipped Science, Computer, and Math labs for hands-on learning</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="curriculum-item">
                        <i class="fas fa-book-open curriculum-icon"></i>
                        <h5>Library</h5>
                        <p class="text-muted mb-0">Extensive library with thousands of books, journals, and digital resources</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="curriculum-item">
                        <i class="fas fa-palette curriculum-icon"></i>
                        <h5>Art & Craft</h5>
                        <p class="text-muted mb-0">Creative art programs to nurture imagination and artistic skills</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="curriculum-item">
                        <i class="fas fa-music curriculum-icon"></i>
                        <h5>Music & Dance</h5>
                        <p class="text-muted mb-0">Professional training in music, dance, and performing arts</p>
                    </div>
                </div>

            </div> 
         </div>
   </section> 
     <?php include './inc/footer.html';?>         
</body> 
</html>