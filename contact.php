<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - [School Name]</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        header { background-color: #007bff; color: white; text-align: center; padding: 20px; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .section { margin-bottom: 30px; }
        h2 { color: #333; }
        .contact-info { display: flex; flex-wrap: wrap; }
        .contact-item { flex: 1; min-width: 250px; margin: 10px; }
        .contact-item h3 { color: #007bff; }
        iframe { width: 100%; height: 300px; border: none; }
        form { display: flex; flex-direction: column; }
        input, textarea { margin: 10px 0; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #007bff; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        footer { text-align: center; padding: 10px; background-color: #007bff; color: white; }
    </style>
</head>
<body>
    <header>
        <h1>Contact Us</h1>
        <p>Get in touch with [School Name] for inquiries, admissions, or support.</p>
    </header>

    <div class="container">
        <section class="section">
            <h2>Our Contact Information</h2>
            <div class="contact-info">
                <div class="contact-item">
                    <h3>Address</h3>
                    <p>[School Name]<br>
                    [Street Address, City, State, ZIP Code, Country]<br>
                    Example: 123 Education Lane, Mumbai, Maharashtra, 400001, India</p>
                </div>
                <div class="contact-item">
                    <h3>Phone</h3>
                    <p>Main Office: [Phone Number]<br>
                    Example: +91-22-1234-5678<br>
                    Admissions: +91-22-1234-5679</p>
                </div>
                <div class="contact-item">
                    <h3>Email</h3>
                    <p>General: info@[schoolwebsite].com<br>
                    Example: info@schoolname.edu.in<br>
                    Support: support@[schoolwebsite].com</p>
                </div>
                <div class="contact-item">
                    <h3>Office Hours</h3>
                    <p>Monday - Friday: 8:00 AM - 5:00 PM<br>
                    Saturday: 9:00 AM - 1:00 PM<br>
                    Sunday: Closed</p>
                </div>
            </div>
        </section>

        <section class="section">
            <h2>Find Us on the Map</h2>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3770.123456789012!2d72.877656!3d19.076090!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTnCsDA0JzMzLjkiTiA3MsKwNTInMzkuNSJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin" allowfullscreen="" loading="lazy"></iframe>
            <p>Note: Replace the embed link with your school's actual Google Maps location for accuracy.</p>
        </section>

        <section class="section">
            <h2>Send Us a Message</h2>
            <form action="/submit-form" method="post"> <!-- Replace with your form handler -->
                <input type="text" name="name" placeholder="Your Full Name" required>
                <input type="email" name="email" placeholder="Your Email Address" required>
                <input type="tel" name="phone" placeholder="Your Phone Number" required>
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit">Submit</button>
            </form>
        </section>
    </div>

    <footer>
        <p>&copy; 2023 [School Name]. All rights reserved.</p>
    </footer>
</body>
</html>