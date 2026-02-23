        <!DOCTYPE html>
        <html lang="en">
        <head>
           <meta charset="UTF-8">
           <meta name="viewport" content="width=device-width, initial-scale=1.0">
           <title>School Webside - home</title>
          <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
          <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> -->
          <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

          <?php include 'inc/link.html';?>

        <style >  
        /* .availibility-form{
          margin-top: -50px;
          z-index: 2;
          position: relative;
        }
        @media screen and (max-width: 575px){
          .availibility-form{
          margin-top: 25px;
          padding: 0 35px;
          }
        } */
      
        </style>
        </head>  
        <body class="big-light">

         <?php include 'inc/header.html';?>

            <!-- carousel swiper-js librely-->

        <div class="container-fluid px-lg-4 mt-4 bg-white rounded shadow">
          <div class="swiper swiper-container">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
              <img src="images/school1.jpg" class="w-100 h-100 d-block img-fluid">
              </div>
              <div class="swiper-slide">
              <img src="images/school2.jpg" class="w-100 h-100 d-block img-fluid">
              </div>
              <div class="swiper-slide">
              <img src="images/school3.jpg" class="w-100 h-100 d-block img-fluid">
              </div>
              <div class="swiper-slide">
              <img src="images/school4.jpg" class="w-100 h-100 d-block img-fluid">
              </div>
              <div class="swiper-slide">
              <img src="images/school5.jpg" class="w-100 h-100 d-block img-fluid">
              </div>
              <div class="swiper-slide">
            <img src="images/school6.jpg" class="w-100 h-100 d-block img-fluid" >
            </div>
              <div class="swiper-slide">
                <img src="images/school7.jpg" class="w-100 h-100 d-block img-fluid">
              </div>
              <div class="swiper-slide">
                <img src="images/new2.jpg" class="w-100 h-100 d-block img-fluid">
              </div>
              <div class="swiper-slide">
                <img src="images/new5.jpg" class="w-100 h-100 d-block img-fluid">
              </div>
            </div>
          </div>
      </div>
                  <!-- card section -->
                    <div class="container my-5 mt-2">
            <div class="text-center mb-4 ">
              <h2 class="fw-bold">Welcome to E-Campus School</h2>
              <p class="text-muted">Smart Learning . Digital Education . Better Future</p>
            </div>

            <div class="row g-4">
              <div class="col-md-3">
                <div class="card h-100 shadow text-center bg-white rounded shadow p-4 border-top border-4">
                  <div class="card-body">
                    <h5 class="card-title">Online Classes</h5>
                    <p class="card-text">Access notes, videos, and assignments anytime.</p>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card h-100 shadow text-center bg-white rounded shadow p-4 border-top border-4">
                  <div class="card-body">
                    <h5 class="card-title">Notice Board</h5>
                    <p class="card-text">Latest school notices and announcements.</p>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card h-100 shadow text-center bg-white rounded shadow p-4 border-top border-4">
                  <div class="card-body">
                    <h5 class="card-title">Attendance</h5>
                    <p class="card-text">Check attendance and academic progress.</p>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="card h-100 shadow text-center bg-white rounded shadow p-4 border-top border-4">
                  <div class="card-body">
                    <h5 class="card-title">Results</h5>
                    <p class="card-text">View exam results and performance reports</p>
                  </div>
                </div>
              </div>
             </div>
          </div>
        <!-- ===== PRINCIPAL MESSAGE SECTION ===== -->
        <!-- <div class="container my-5">
          <div class="row align-items-center">
            
            <div class="col-md-4 text-center mb-3">
              <img src="images/principal.jpg" alt="Principal"
                  class="img-fluid principal-img shadow">
            </div>

            <div class="col-md-8">
              <h3 class="section-title">Message from the Principal</h3>
              <p>
                Our school is committed to providing quality education
                along with discipline, moral values, and overall
                development of every student.
              </p>
              <p><strong>— Principal</strong></p>
            </div>

          </div>
        </div> -->

        <!-- ===== LATEST ANNOUNCEMENTS SECTION ===== -->
        <div class="container my-5">
          <h3 class="section-title">Latest Announcements</h3>

          <ul class="list-group shadow notice-box">
            <li class="list-group-item">📢 Admissions Open for 2026–27</li>
            <li class="list-group-item">🎉 Annual Function on 15 March</li>
            <li class="list-group-item">📚 New Academic Session Starts Soon</li>
             <li class="list-group-item">📚Annual Exam Start from 10 March</li>
          </ul>
        </div>
                 <!-- Reach us  -->

   <h2 class="mt-5 pt-4  mb-4 text-center fw-bold h-font">REACH US</h2>
    <div class="container">
      <div class="row">
        <div class="col-lg-8  col-md-8 p-4 mb-lg-0 mb-3 bg-white-rounded">
          <iframe class="w-100 rounded" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29734.65668108194!2d76.19741480895122!3d21.3176502958872!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd832de63ee1613%3A0xe72164fedc061d8b!2sBurhanpur%2C%20Madhya%20Pradesh%20450331!5e0!3m2!1sen!2sin!4v1747398765058!5m2!1sen!2sin"  loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="col-lg-4 col-md-4">
           <div class="bg-white p-4 rounded mb-4">
            <h5>Call us</h5>
            <a href="tel: +9153666778891" class="d-inline-block mb-2 text-decoration-none text-dark">
               <i class="bi bi-telephone-fill"></i> +915366677889
            </a>
            <br>
            <a href="tel: +9153666778891" class="d-inline-block mb-2 text-decoration-none text-dark">
               <i class="bi bi-telephone-fill"></i> +915366677889
            </a>
           </div>
           <div class="bg-white p-4 rounded mb-4">
            <h5>Follow us</h5>
            <a href="#" class="d-inline-block mb-3 ">
              <span class="badge bg-light text-dark fs-6 p-2">
               <i class="bi bi-twitter me-1"></i> Twitter
              </span>
            </a>
            <br>
            <a href="#" class="d-inline-block mb-3 ">
              <span class="badge bg-light text-dark fs-6 p-2">
               <i class="bi bi-facebook me-1"></i> Facebook
              </span>
            </a>
            <br>
            <a href="#" class="d-inline-block mb-3 ">
              <span class="badge bg-light text-dark fs-6 p-2">
               <i class="bi bi-instagram me-1"></i> Instagram
              </span>
            </a>
            <br>
           
           </div>
        </div>
      </div>
    </div>
     
          <?php include 'inc/footer.html';?>
  
              <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js">  </script>
                
            <script>
              var swiper = new Swiper(".swiper-container", {
              spaceBetween: 30,
              effect:"fade",
              Loop:true,
              autoplay:{
              delay:1000,
              disableOnInteraction: false ,
              }
              });

            //   var swiper = new Swiper(".Swiper-testimonials", {
            //   effect: "coverflow",
            //   grabCursor: true,
            //   centeredSlides: true,
            //   slidesPerView: "auto",
            //   slidesPerView:"3",
            //   Loop: true,
            //   coverflowEffect: {
            //     rotate: 50,
            //     stretch: 0,
            //     depth: 100,
            //     modifier: 1,
            //     slideShadows: true,
            //   },
            //   pagination: {
            //     el: ".swiper-pagination",
            //   },
            //   breakPoints:{
            //     320:{
            //       slidesPerView: 1,
            //     },
            //     640:{
            //       slidesPerView: 1,
            //     },
            //     768:{
            //       slidesPerView: 2,
            //     },
            //     1024:{
            //       slidesPerView: 3,
            //     },
            //   }
            // });
            
          
            </script>
            
    </body>
 </html>
