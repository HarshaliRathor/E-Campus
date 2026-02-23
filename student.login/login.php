
<?php
ob_start();  // आउटपुट बफरिंग ताकि हेडर रीडायरेक्ट हमेशा काम करे
session_start();

// कैप्चा जनरेट करने का फंक्शन
function generateCaptcha() {
    return substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 6);
}

// AJAX के लिए कैप्चा अपडेट करें (रिफ्रेश बटन पर)
if (isset($_GET['ajax']) && $_GET['ajax'] == 'captcha') {
    $_SESSION['captcha'] = generateCaptcha();
    echo $_SESSION['captcha'];
    exit;
}

// पेज लोड पर कैप्चा जनरेट करें (अगर पहले से नहीं है)
if (!isset($_SESSION['captcha'])) {
    $_SESSION['captcha'] = generateCaptcha();
}

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $captcha = $_POST['captcha'] ?? '';

    // क्रेडेंशियल्स चेक करें (हार्डकोडेड; रियल में डेटाबेस इस्तेमाल करें)
    // कैप्चा को केस-इन्सेंसिटिव बनाया
    if ($username == 'admin' && $password == 'password' && strtolower($captcha) == strtolower($_SESSION['captcha'])) {
        $_SESSION['loggedin'] = true;
        header('Location: dashboard.php');  // रीडायरेक्ट
        exit;
    } else {
        $error = 'Invalid Username, Password, or Captcha';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .login-form {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="login-form">
        <h2 class="text-center">Login Form</h2>
        <?php if (isset($error)) { echo "<p class='text-danger'>$error</p>"; } ?>  <!-- एरर डिस्प्ले करें -->
        <form method="post" action="dashboard.php">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="form-group">
                <label for="captcha">Captcha:</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="captcha" name="captcha" placeholder="Enter captcha" required>
                    <div class="input-group-append">
                        <span class="input-group-text" id="captcha-code"><?php echo $_SESSION['captcha']; ?></span>
                        <button class="btn btn-secondary" type="button" onclick="generateCaptcha()">Refresh</button>
                    </div>
                </div>
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
        </form>
    </div>

    <script>
        function generateCaptcha() {
            // AJAX से कैप्चा रिफ्रेश (बिना पेज रीलोड के)
            var xhr = new XMLHttpRequest();
            xhr.open('GET', '?ajax=captcha', true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById('captcha-code').innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
    </script>
</body>
</html>

