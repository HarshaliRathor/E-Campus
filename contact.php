
<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Hamara School</title>
      <?php include 'inc/link.html';?>
    <style>
        /* CSS: Design ke liye */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ac0d25;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 8px;
            
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 40px;
        }

        /* Do column wali layout */
        .contact-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
        }

        .contact-info, .contact-form {
            flex: 1;
            min-width: 300px;
        }

        /* Contact Info Styling */
        .contact-info h3 {
            color: #0056b3;
            margin-bottom: 15px;
        }

        .info-item {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .info-item span {
            font-weight: bold;
            margin-right: 10px;
            color: #0056b3;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Ensures padding doesn't increase width */
            font-size: 16px;
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        button {
            background-color: #0056b3;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
           
        }

        button:hover {
            background-color: #004494;
        }

        /* Mobile ke liye adjustment */
        @media (max-width: 768px) {
            .contact-wrapper {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
  <?php include 'inc/header.html';?>
    <div class="container">
        <h1>Contact Us</h1>
        
        <div class="contact-wrapper">
            <!-- Left Side: School Information -->
            <div class="contact-info">
                <h3>School Contact Details</h3>
                <p>Hamein contact karein agar aapke koi sawaal hain.</p>
                
                <div class="info-item">
                    <span>📍 Address:</span>
                    <p>123, School Road, City Name, State - 123456</p>
                </div>
                
                <div class="info-item">
                    <span>📞 Phone:</span>
                    <p>+91 98765 43210</p>
                </div>
                
                <div class="info-item">
                    <span>✉️ Email:</span>
                    <p>info@hamaraschool.com</p>
                </div>
            </div>

            <!-- Right Side: Contact Form -->
            <div class="contact-form">
                <h3>Send us a Message</h3>
                
                <!-- Note: Is form ko work karne ke liye aapko backend chahiye. 
                     Agar aap chahte hain bas frontend dikhe, toh yeh code use karein. 
                     Email bhejne ke liye niche method check karein. -->
                
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="name">Name (Naam):</label>
                        <input type="text" id="name" name="name" placeholder="Apna naam likhein" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" placeholder="apna@email.com" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number:</label>
                        <input type="tel" id="phone" name="phone" placeholder="+91 ..." required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message (Paanch):</label>
                        <textarea id="message" name="message" placeholder="Yeh likhein aapko kya help chahiye..." required></textarea>
                    </div>

                    <button type="submit">Send Message (Bhejin)</button>
                </form>
            </div>
        </div>
    </div>
  <?php include 'inc/footer.html';?>
</body>
</html>