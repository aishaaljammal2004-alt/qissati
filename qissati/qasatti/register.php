<?php
include "db.php";
$activePage = 'register';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST["username"]);
  $email = trim($_POST["email"]);
  $password = $_POST["password"];
  $confirm = $_POST["confirm"];

  if ($password !== $confirm) {
    echo "<script>alert('كلمتا المرور غير متطابقتين!');</script>";
  } else {
    // تحقق إذا الإيميل مستخدم مسبقًا
    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
      echo "<script>alert('هذا البريد مستخدم بالفعل، استخدم بريدًا آخر.');</script>";
    } else {
      // تشفير كلمة المرور
      $password_hash = password_hash($password, PASSWORD_BCRYPT);

      // إضافة المستخدم الجديد
      $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, role, created_at) VALUES (?, ?, ?, 'user', NOW())");
      $stmt->bind_param("sss", $username, $email, $password_hash);

      if ($stmt->execute()) {
        session_start();
        $_SESSION["user_id"] = $stmt->insert_id;
        $_SESSION["username"] = $username;

        echo "<script>alert('تم إنشاء الحساب بنجاح!'); window.location.href='home.php';</script>";
        exit;
      } else {
        echo "<script>alert('حدث خطأ أثناء إنشاء الحساب. حاول مرة أخرى.');</script>";
      }

      $stmt->close();
    }

    $check->close();
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>قصتي | إنشاء حساب</title>

  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800;900&family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=20" />

  <style>
    body {
      font-family: 'Tajawal', sans-serif;
      background: #fdf9e6; /* خلفية بيج ناعمة */
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .register-card {
      background: #fff;
      width: 100%;
      max-width: 500px;
      padding: 36px 32px 30px;
      border-radius: 8px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
      text-align: center;
    }

    .register-card h1 {
      font-size: 26px;
      font-weight: 900;
      color: #000;
      margin-bottom: 24px;
    }

    label {
      display: block;
      font-weight: 700;
      color: #000;
      text-align: right;
      margin-bottom: 6px;
      font-size: 15px;
    }

    .q-input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 8px;
      border: none;
      background: #f9f9f9;
      font-size: 16px;
      outline: none;
      transition: box-shadow 0.25s ease, background 0.25s ease;
    }

    .q-input:focus {
      box-shadow: 0 0 0 3px #b20000;
      background: #fff;
    }

    .form-group {
      margin-bottom: 18px;
      text-align: right;
    }

    .form-actions {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-top: 18px;
    }

    .btn-primary {
      background: #b20000;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 10px 28px;
      font-weight: 900;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn-primary:hover {
      background: #8b0000;
      transform: scale(1.05);
    }

    .btn-secondary {
      background: #fff;
      color: #b20000;
      border: 2px solid #b20000;
      border-radius: 8px;
      padding: 10px 28px;
      font-weight: 900;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease, color 0.3s ease;
      text-decoration: none;
    }

    .btn-secondary:hover {
      background: #b20000;
      color: #fff;
    }

    .switch-form {
      margin-top: 18px;
      font-weight: 600;
      text-align: center;
    }

    .switch-form a {
      color: #b20000;
      text-decoration: underline;
      font-weight: 800;
    }
  </style>
</head>

<body>
  <div class="register-card">
    <h1 data-ar="إنشاء حساب جديد" data-en="Create a new account"></h1>

    <form method="POST" action="register.php">
      <div class="form-group">
        <label for="username" data-ar="اسم المستخدم" data-en="Username"></label>
        <input type="text" id="username" name="username" class="q-input" 
              placeholder="" 
              data-ar="اكتب اسمك الكامل" 
              data-en="Enter your full name" required>
      </div>

      <div class="form-group">
        <label for="email" data-ar="البريد الإلكتروني" data-en="Email"></label>
        <input type="email" id="email" name="email" class="q-input" 
              placeholder="example@email.com" 
              data-ar="example@email.com" 
              data-en="example@email.com" required>
      </div>

      <div class="form-group">
        <label for="password" data-ar="كلمة المرور" data-en="Password"></label>
        <input type="password" id="password" name="password" class="q-input" 
              placeholder="••••••••" 
              data-ar="••••••••" 
              data-en="••••••••" required>
      </div>

      <div class="form-group">
        <label for="confirm" data-ar="تأكيد كلمة المرور" data-en="Confirm Password"></label>
        <input type="password" id="confirm" name="confirm" class="q-input" 
              data-ar="أعد كتابة كلمة المرور" 
              data-en="Re-enter password"
              placeholder="••••••••" required>
      </div>

      <div class="form-actions">
        <a href="home.php" class="btn-secondary" data-ar="إلغاء" data-en="Cancel"></a>
        <button type="submit" class="btn-primary" data-ar="إنشاء حساب" data-en="Register"></button>
      </div>

      <p class="switch-form" data-ar="هل لديك حساب؟" data-en="Already have an account?">
        <a href="account.php" data-ar="سجّل الدخول" data-en="Login"></a>
      </p>
    </form>

  </div>

  <script src="translator.js?v=3"></script>
  <script src="script.js?v=14" defer></script>
</body>
</html>
