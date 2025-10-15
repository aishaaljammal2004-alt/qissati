<?php 
include "db.php"; 
$activePage = 'login';
session_start();

// تحديد اللغة (افتراضية عربي)
$lang = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'ar');
$_SESSION['lang'] = $lang;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST["email"]);
  $password = trim($_POST["password"]);

  if (!empty($email) && !empty($password)) {
    $query = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows === 1) {
      $user = $result->fetch_assoc();

      if (password_verify($password, $user["password_hash"])) {
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        header("Location: home.php");
        exit;
      } else {
        $error = ($lang === 'ar') ? 'كلمة المرور غير صحيحة.' : 'Incorrect password.';
      }
    } else {
      $error = ($lang === 'ar') ? 'البريد الإلكتروني غير مسجل.' : 'Email not registered.';
    }
  } else {
    $error = ($lang === 'ar') ? 'الرجاء إدخال البريد وكلمة المرور.' : 'Please enter email and password.';
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title data-ar="قصتي | تسجيل الدخول" data-en="Qissati | Login"></title>
  <link rel="stylesheet" href="style.css?v=17" />
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800;900&family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Tajawal', sans-serif; background: #f3f3f3; margin:0; padding:0; }
    .account-container { min-height: calc(100vh - 180px); display:flex; justify-content:center; align-items:center; padding-block:24px; }
    .form-card { background:#fff; border:none; border-radius:8px; padding:30px 36px; box-shadow:0 6px 20px rgba(0,0,0,0.08); width:100%; max-width:420px; transition: box-shadow 0.3s ease, transform 0.3s ease; }
    .form-card:hover { box-shadow:0 8px 25px rgba(0,0,0,0.12); transform: translateY(-3px);}
    .form-card h2 { text-align:center; font-size:26px; font-weight:900; margin-bottom:20px; color:#222;}
    label { font-weight:800; margin-bottom:6px; display:block; color:#333; }
    input { width:100%; padding:12px 14px; border-radius:8px; border:none; background:#f9f9f9; font-size:16px; outline:none; transition: box-shadow 0.2s ease, background 0.2s ease;}
    input:focus { background:#fff; box-shadow:0 0 0 3px #b20000; }
    .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 20px; border-radius:8px; border:none; font-weight:900; background:#b20000; color:#fff; cursor:pointer; width:100%; margin-top:10px; font-size:16px; transition: background 0.3s ease, transform 0.3s ease;}
    .btn:hover { background-color:#8b0000; transform:scale(1.05); }
    .switch-form { text-align:center; margin-top:16px; color:#333; font-size:15px; }
    .switch-form a { color:#b20000; text-decoration:none; font-weight:800; }
    .switch-form a:hover { text-decoration:underline; }
    .alert { margin:16px auto 0; max-width:420px; background:#fff; border-radius:8px; padding:10px 14px; font-weight:700; text-align:center; color:#a00; box-shadow:0 4px 10px rgba(0,0,0,0.08);}
  </style>
</head>
<body>

  <h1 data-ar="تسجيل الدخول" data-en="Login"></h1>

  <form class="form-wrap" method="POST" action="login.php">
    <div class="input-field">
      <label for="email" data-ar="البريد الإلكتروني" data-en="Email"></label>
      <input type="email" id="email" name="email" 
             placeholder="" 
             data-ar="example@email.com" 
             data-en="example@email.com"
             class="q-input" required>
    </div>

    <div class="input-field">
      <label for="password" data-ar="كلمة المرور" data-en="Password"></label>
      <input type="password" id="password" name="password" 
             placeholder="" 
             data-ar="••••••••" 
             data-en="••••••••"
             class="q-input" required>
    </div>

    <button type="submit" class="btn" data-ar="دخول" data-en="Login"></button>

    <p class="switch-form" data-ar="ليس لديك حساب؟" data-en="Don't have an account?">
      <a href="register.php" data-ar="أنشئ حساب جديد" data-en="Register Now"></a>
    </p>
  </form>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const lang = "<?= $lang ?>"; // ar أو en
  document.querySelectorAll('[data-ar][data-en]').forEach(el => {
      if(el.tagName === "INPUT") {
          el.placeholder = el.dataset[lang];
      } else {
          el.textContent = el.dataset[lang];
      }
  });
  // تحديث العنوان
  const titleEl = document.querySelector('title');
  if(titleEl && titleEl.dataset) {
    titleEl.textContent = titleEl.dataset[lang];
  }
});
</script>

  <?php if(isset($error)): ?>
    <div class="alert"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>


</body>
</html>
