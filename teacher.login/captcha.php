
<?php
session_start();

// Captcha generate karne ke liye function
function generateCaptcha() {
  $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
  $captchaCode = '';
  for ($i = 0; $i < 6; $i++) {
    $captchaCode .= $characters[rand(0, strlen($characters) - 1)];
  }
  $_SESSION['captcha'] = $captchaCode;
  return $captchaCode;
}
