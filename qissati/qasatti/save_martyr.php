<?php
include "db.php";
session_start();

// ✅ تأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: account.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // التقاط البيانات من الفورم
    $name            = trim($_POST['name'] ?? '');
    $age             = isset($_POST['age']) ? (int)$_POST['age'] : 0;
    $martyrdom_date  = trim($_POST['martyrdom_date'] ?? '');
    $category_id     = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
    $bio             = trim($_POST['bio'] ?? '');
    $user_id         = $_SESSION['user_id'];

    // 🔹 معالجة الصورة
    $image_url = ''; // تعريف المتغير
    if (!empty($_FILES['imgF']['name'])) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $photoName = time() . '_' . basename($_FILES['imgF']['name']);
        $target = $uploadDir . $photoName;

        if (move_uploaded_file($_FILES['imgF']['tmp_name'], $target)) {
            $image_url = $target; // خزّن المسار في المتغير نفسه
        }
    }

    // ✅ تحقق من الحقول المطلوبة
    if (!$name || !$martyrdom_date || !$category_id || !$bio || !$image_url) {
        die("⚠️ الرجاء إدخال جميع الحقول المطلوبة (بما في ذلك الصورة).");
    }

    // 🧩 تحضير الاستعلام
    $stmt = $conn->prepare("
        INSERT INTO martyrs (name, age, martyrdom_date, category_id, user_id, image_url, bio, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    // ✅ تحقق إذا التحضير نجح
    if (!$stmt) {
        die("❌ خطأ في التحضير: " . $conn->error);
    }

    // ربط المتغيرات
    $stmt->bind_param("sisiiss", $name, $age, $martyrdom_date, $category_id, $user_id, $image_url, $bio);

    // تنفيذ الاستعلام
    if ($stmt->execute()) {
        echo "<script>
            alert('✅ تمت الإضافة بنجاح!');
            window.location.href='Martyrs.php#list';
        </script>";
    } else {
        die("❌ خطأ أثناء التنفيذ: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();
}
?>
