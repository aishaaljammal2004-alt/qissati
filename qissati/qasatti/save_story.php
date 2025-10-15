<?php
include "db.php";
session_start();

// تأكد إن المستخدم مسجل دخول
if (!isset($_SESSION['user_id'])) {
  header("Location: account.php");
  exit;
}

echo "<pre>";
print_r($_POST);
echo "</pre>";
exit;

// معالجة البيانات القادمة من الفورم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = mysqli_real_escape_string($conn, $_POST['title']);
  $content = mysqli_real_escape_string($conn, $_POST['content']);
  $martyr_id = isset($_POST['martyr_id']) && $_POST['martyr_id'] !== '' ? (int)$_POST['martyr_id'] : 'NULL';
  $user_id = $_SESSION['user_id'];

  // استعلام الإدخال
  $sql = "INSERT INTO stories (martyr_id, user_id, title, content, created_at)
          VALUES ($martyr_id, $user_id, '$title', '$content', NOW())";

  if (mysqli_query($conn, $sql)) {
    // تم الحفظ بنجاح → تحويل لصفحة القصص
    header("Location: stories.php?added=1");
    exit;
  } else {
    // في حالة الخطأ
    echo "<script>alert('حدث خطأ أثناء حفظ القصة: " . mysqli_error($conn) . "'); window.history.back();</script>";
  }
}
?>
