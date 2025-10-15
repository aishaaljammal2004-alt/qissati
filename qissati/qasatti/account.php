<?php
include "db.php";
$activePage = 'account';
session_start();

// اللغة بناءً على الجلسة (ar افتراضي)
$lang = $_SESSION['lang'] ?? 'ar'; 

// لو المستخدم حاول يزور صفحة معينة بدون تسجيل دخول
if (isset($_GET['redirect'])) {
    $_SESSION['redirect_to'] = $_GET['redirect'];
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $message = ($lang === 'ar') ? "يرجى إدخال البريد الإلكتروني وكلمة المرور." : "Please enter email and password.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];

                if (isset($_SESSION['redirect_to'])) {
                    $redirectPage = $_SESSION['redirect_to'];
                    unset($_SESSION['redirect_to']);
                    header("Location: $redirectPage");
                    exit;
                } else {
                    header("Location: home.php");
                    exit;
                }
            } else {
                $message = ($lang === 'ar') ? "كلمة المرور غير صحيحة." : "Incorrect password.";
            }
        } else {
            $message = ($lang === 'ar') ? "البريد الإلكتروني غير مسجل." : "Email not registered.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= ($lang === 'ar') ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title data-ar="قصتي | تسجيل الدخول" data-en="Qissati | Login"></title>

  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800;900&family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=20" />

  <style>
    body { font-family: 'Tajawal', sans-serif; background: #fdf9e6; margin:0; padding:0; display:flex; justify-content:center; align-items:center; min-height:100vh;}
    .login-card { background:#fff; width:100%; max-width:480px; padding:40px 36px 32px; border-radius:8px; box-shadow:0 10px 25px rgba(0,0,0,0.12); text-align:center;}
    .login-card h1 { font-size:26px; font-weight:900; color:#000; margin-bottom:24px;}
    label { display:block; font-weight:700; color:#000; text-align:right; margin-bottom:6px; font-size:15px;}
    .q-input { width:100%; padding:12px 14px; border-radius:8px; border:none; background:#f9f9f9; font-size:16px; outline:none; transition: box-shadow 0.25s ease, background 0.25s ease;}
    .q-input:focus { box-shadow:0 0 0 3px #b20000; background:#fff;}
    .form-group { margin-bottom:18px; text-align:right;}
    .form-actions { display:flex; justify-content:center; align-items:center; gap:10px; margin-top:16px;}
    .btn-primary { background:#b20000; color:#fff; border:none; border-radius:8px; padding:10px 28px; font-weight:900; font-size:16px; cursor:pointer; transition: background 0.3s ease, transform 0.2s ease;}
    .btn-primary:hover { background:#8b0000; transform:scale(1.05);}
    .btn-secondary { background:#fff; color:#b20000; border:2px solid #b20000; border-radius:8px; padding:10px 28px; font-weight:900; font-size:16px; cursor:pointer; transition: background 0.3s ease, color 0.3s ease; text-decoration:none;}
    .btn-secondary:hover { background:#b20000; color:#fff;}
    .alert { margin-top:18px; background:#fff5f5; border-radius:8px; padding:10px 14px; font-weight:700; text-align:center; color:#b20000; box-shadow:0 4px 10px rgba(0,0,0,0.08); border:1px solid #ffcccc;}
  </style>
</head>
<body>
  <div class="login-card">
    <h1 data-ar="تسجيل الدخول" data-en="Login"></h1>

    <form method="POST" action="">
      <div class="form-group">
        <label for="email" data-ar="البريد الإلكتروني" data-en="Email"></label>
        <input class="q-input" type="email" id="email" name="email" 
               placeholder="" data-ar="name@example.com" data-en="name@example.com" required/>
      </div>

      <div class="form-group">
        <label for="password" data-ar="كلمة المرور" data-en="Password"></label>
        <input class="q-input" type="password" id="password" name="password" 
               placeholder="" data-ar="••••••••" data-en="••••••••" required/>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary" data-ar="تسجيل دخول" data-en="Login"></button>
        <a href="register.php" class="btn-secondary" data-ar="إنشاء حساب جديد" data-en="Register Now"></a>
      </div>
    </form>

    <?php if (!empty($message)) : ?>
      <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
  </div>

  <script>

    document.addEventListener("DOMContentLoaded", () => {
      const lang = "<?= $lang ?>";
      document.querySelectorAll('[data-ar][data-en]').forEach(el => {
          if(el.tagName === "INPUT") {
              el.placeholder = el.dataset[lang];
          } else {
              el.textContent = el.dataset[lang];
          }
      });
      const titleEl = document.querySelector('title');
      if(titleEl && titleEl.dataset) titleEl.textContent = titleEl.dataset[lang];
    });
  </script>
</body>
</html>
