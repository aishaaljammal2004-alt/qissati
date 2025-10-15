<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include "db.php";
$activePage = 'addMartyr';
include 'header.php';

if (!isset($_SESSION['username'])) {
    echo "<div style='text-align:center; margin:40px auto; font-family:Tajawal, sans-serif;'>
            <p style='color:#b20000; font-size:20px;'>
              من فضلك <a href='account.php' style='color:#b20000; font-weight:bold;'>سجّل دخولك</a> لإضافة شهيد.
            </p>
          </div>";
} else {
    $username = htmlspecialchars($_SESSION['username']);
    echo "
    <div class='welcome-box' style=\"background:#fff; padding:15px 25px; text-align:center;
        border-radius:12px; box-shadow:0 2px 6px rgba(0,0,0,0.1); width:fit-content; margin:30px auto;\">
      <p><strong>مرحبًا $username 🌿</strong><br>يسعدنا وجودك معنا.</p>
    </div>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title data-ar="قصتي | إضافة شهيد" data-en="Qissati | Add a martyr">قصتي | إضافة شهيد</title>

  <script>
    (function(){
      try{
        var lang = localStorage.getItem('q_lang') || 'ar';
        document.documentElement.lang = lang;
        document.documentElement.dir  = (lang==='ar'?'rtl':'ltr');
      }catch(e){}
    })();
  </script>

  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800;900&family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=31"/>

  <style>
  .wrap {
    max-width: 960px;
    margin: 30px auto;
    font-family: 'Tajawal', sans-serif;
  }

  .form-card {
    background: #fff;
    border: none !important;
    border-radius: 8px;
    padding: 24px 30px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08); /* 🔸 ظل ناعم مثل الكروت */
    transition: box-shadow 0.3s ease, transform 0.3s ease;
  }

  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  .form-grid .full {
    grid-column: 1 / -1;
  }

  label {
    font-weight: 800;
    margin-bottom: 6px;
    display: block;
    color: #333;
  }

  input,
  textarea,
  select {
    width: 100%;
    padding: 12px 14px;
    border-radius: 8px;
    border: none;
    background: #f9f9f9;
    font-size: 16px;
    outline: none;
    transition: box-shadow 0.2s ease, background 0.2s ease;
  }

  input:focus,
  textarea:focus,
  select:focus {
    background: #fff;
    box-shadow: 0 0 0 3px #8b0000; /* نفس لون الموقع */
  }
  

  textarea {
    min-height: 140px;
    resize: vertical;
  }

  .select-wrap {
    position: relative;
  }

  .select-wrap select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    padding-inline-end: 34px;
    padding-inline-start: 14px;
  }

  .actions {
    display: flex;
    gap: 12px;
    justify-content: flex-start;
    margin-top: 10px;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    font-weight: 900;
    background: #b20000; /* 🎨 نفس لون أزرار الموقع */
    color: #fff;
    cursor: pointer;
  }

  .btn:hover {
    background-color: #8b0000; /* لون عند المرور */
    transform: scale(1.05);
  }

  .btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    font-weight: 900;
    background: #b20000; /* 🎨 نفس لون أزرار الموقع */
    color: #fff;
    cursor: pointer;
  }

  .btn-cancel:hover {
    background-color: #8b0000; /* لون عند المرور */
    transform: scale(1.05);
  }

  .hint {
    color: #666;
    font-size: 13px;
    margin-top: 8px;
  }

  .ok {
    color: #0a7a0a;
    font-weight: 700;
  }

  .warn {
    color: #a00;
    font-weight: 700;
  }

  .section-title3 {
    text-align: center;
    font-size: 26px;
    font-weight: 900;
    margin-bottom: 20px;
    color: #222;
  }

  .welcome-box {
    background: #fff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    padding: 20px 25px;
    margin: 30px auto;
    width: 80%;
    max-width: 500px;
    text-align: center;
  }

  .welcome-box strong {
    color: #b20000;;
    font-size: 20px;
  }

  .welcome-box p {
    margin: 0;
    font-size: 16px;
    color: #333;
  }
</style>

</head>

<body data-page="addMartyr.php">

<?php
// ✅ السماح بالوصول للنموذج فقط عند تسجيل الدخول
if (isset($_SESSION['username'])):
?>

  <main class="wrap">
    <h2 class="section-title3" data-ar="إضافة شهيد" data-en="Add A Martyr">إضافة شهيد</h2>

    <div class="form-card">
      <form id="martyrForm" class="form-grid" method="POST" action="save_martyr.php" enctype="multipart/form-data" novalidate>

        <div class="full">
          <label for="m_name" data-ar="اسم الشهيد" data-en="Martyr name">اسم الشهيد</label>
          <input id="m_name" type="text" name="name" placeholder="أدخل اسم الشهيد" required>
        </div>

        <div>
          <label for="m_date" data-ar="تاريخ الاستشهاد" data-en="Date of martyrdom">تاريخ الاستشهاد</label>
          <input id="m_date" name="martyrdom_date" type="date" required>
        </div>

        <div>
          <label for="m_age" data-ar="العمر" data-en="Age">العمر</label>
          <input id="m_age" name="age" type="number" min="1" placeholder="أدخل عمر الشهيد">
        </div>

        <div class="select-wrap">
          <label for="m_cat" data-ar="التصنيف" data-en="Category">التصنيف</label>
          <select name="category_id" id="m_cat" required>
            <option value="1">نساء</option>
            <option value="2">أطفال</option>
            <option value="3">رجال</option>
            <option value="4">كبار السن</option>
            <option value="5">أخرى</option>
          </select>
        </div>

        <div class="full">
          <label for="m_story" data-ar="سيرة الشهيد" data-en="Martyr’s Biography">سيرة الشهيد</label>
          <textarea id="m_story" name="bio" placeholder="أدخل سيرة للشهيد أو نبذة عن حياته..." required></textarea>
        </div>

        <div class="full">
          <label for="m_img" data-ar="صورة الشهيد" data-en="Martyr’s Photo">صورة الشهيد</label>
          <input id="m_img" type="file" name="imgF" accept="image/*" required>
        </div>

        <div class="full actions">
          <button type="submit" class="btn" id="saveBtn" data-ar="حفظ وإضافة" data-en="Save & add">حفظ وإضافة</button>
          <button type="button" class="btn-cancel" onclick="history.back()">إلغاء</button>
          <span id="saveMsg" class="hint"></span>
        </div>

      </form>
    </div>
  </main>

<?php endif; ?>

<script src="translator.js?v=6"></script>
<script>
  function applyUILang(){
    const lang = localStorage.getItem('q_lang') || 'ar';
    document.querySelectorAll('[data-ar]').forEach(el=>{
      el.textContent = (lang==='ar') ? el.getAttribute('data-ar') : el.getAttribute('data-en');
    });
    document.querySelectorAll('[data-ph-ar]').forEach(el=>{
      el.setAttribute('placeholder', (lang==='ar') ? el.getAttribute('data-ph-ar') : el.getAttribute('data-ph-en'));
    });
    const t = document.querySelector('title');
    if(t && t.hasAttribute('data-ar')){
      t.textContent = (lang==='ar') ? t.getAttribute('data-ar') : t.getAttribute('data-en');
    }
  }
  document.addEventListener('DOMContentLoaded', applyUILang);
</script>

</body>
</html>
<?php
if (!isset($_SESSION['username'])) {
    exit();
}
?>
<?php include 'footer.php'; ?>
