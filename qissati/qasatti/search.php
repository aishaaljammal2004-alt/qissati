<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include "db.php";

// اللغة الحالية
$lang = $_SESSION['lang'] ?? 'ar'; // 'ar' أو 'en'

// نصوص البحث حسب اللغة
$searchTexts = [
    'ar' => [
        'placeholder' => 'قم بالبحث باسم الشهيد',
        'button' => 'بحث',
        'no_results' => '⚠️ لم يتم العثور على أي شهيد مطابق.'
    ],
    'en' => [
        'placeholder' => 'Search by martyr name',
        'button' => 'Search',
        'no_results' => '⚠️ No matching martyr found.'
    ]
];

// التأكد من تسجيل الدخول (اختياري)
$username = $_SESSION['username'] ?? null;

// جلب نص البحث إذا تم الإرسال
$searchQuery = trim($_GET['q'] ?? '');

// جلب النتائج من قاعدة البيانات
$results = [];
if ($searchQuery) {
    $stmt = $conn->prepare("SELECT martyr_id, name FROM martyrs WHERE name LIKE ? ORDER BY martyrdom_date DESC");
    $likeQuery = "%$searchQuery%";
    $stmt->bind_param("s", $likeQuery);
    $stmt->execute();
    $res = $stmt->get_result();
    $results = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// تحديد اتجاه الصفحة حسب اللغة
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo ($lang === 'ar') ? 'بحث الشهداء' : 'Martyrs Search'; ?></title>
<link rel="stylesheet" href="style.css">
<style>
body {
    font-family: 'Tajawal', sans-serif;
    background-color: #fafafa;
    margin: 0;
    padding: 0;
}

/* شريط البحث */
.search-strip {
    max-width: 900px;
    margin: 40px auto 0 auto;
    padding: 0 10px;
    position: relative;
    z-index: 1000;
}

.search-form {
    display: flex;
    gap: 10px;
    margin-bottom: 45px;
}

.search-form input[type="search"] {
    flex: 1;
    padding: 12px 16px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    transition: box-shadow 0.2s ease;
}

.search-form input[type="search"]:focus {
    outline: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.18);
}

.search-form button {
    padding: 12px 18px;
    border: none;
    border-radius: 8px;
    background: #b20000;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.search-form button:hover {
    background: #8a0000;
}

/* ===== الكرت الكبير كـ Overlay تحت شريط البحث مباشرة ===== */
.results-wrapper {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 8px;
    box-shadow: 0 6px 24px rgba(0,0,0,0.15);
    padding: 20px;
    z-index: 999;
    display: none;
    animation: fadeIn 0.3s ease;
    overflow-y: auto;
    max-height: 70vh;
}

/* الكروت الصغيرة داخل الكرت الكبير */
.result-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.result-item {
    display: block;
    padding: 14px 18px;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    text-decoration: none;
    color: #b20000;
    font-weight: bold;
    font-size: 17px;
    transition: background 0.25s ease, box-shadow 0.25s ease;
}

.result-item:hover {
    background: #f9f0f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

/* لا توجد نتائج */
.no-results {
    text-align: center;
    border-radius: 12px;
    background: #fff8f8;
    color: #b20000;
    font-weight: bold;
    padding: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

/* حركة ظهور ناعمة */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<!-- شريط البحث -->
<section class="search-strip">
    <form method="GET" action="" class="search-form">
    <input type="search" name="q" 
            data-ph-ar="قم بالبحث باسم الشهيد" 
            data-ph-en="Search by martyr name"
            placeholder="قم بالبحث باسم الشهيد" 
            value="<?php echo htmlspecialchars($searchQuery); ?>" 
            required>
    <button type="submit" 
            data-ar="بحث" 
            data-en="Search"></button>
    </form>
  <!-- عرض النتائج (مباشرة تحت الشريط) -->
  <div class="results-wrapper" style="<?php echo $searchQuery ? 'display:block;' : ''; ?>">
    <div class="result-list">
      <?php if ($searchQuery): ?>
          <?php if ($results): ?>
              <?php foreach ($results as $r): ?>
                  <a href="story.php?martyr_id=<?php echo $r['martyr_id']; ?>" class="result-item">
                      <?php echo htmlspecialchars($r['name']); ?>
                  </a>
              <?php endforeach; ?>
          <?php else: ?>
              <div class="no-results"><?php echo $searchTexts[$lang]['no_results']; ?></div>
          <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
// خفي النتائج لما تضغط في أي مكان براها
document.addEventListener('click', function(e) {
    const resultsWrapper = document.querySelector('.results-wrapper');
    const searchStrip = document.querySelector('.search-strip');
    if (!searchStrip.contains(e.target)) {
        resultsWrapper.style.display = 'none';
    }
});

// إظهار النتائج عند التركيز على input (لو فيه نص)
const searchInput = document.querySelector('.search-form input[type="search"]');
searchInput.addEventListener('focus', function() {
    const resultsWrapper = document.querySelector('.results-wrapper');
    if (searchInput.value.trim() !== '') {
        resultsWrapper.style.display = 'block';
    }
});

// اختفاء الكرت عند الضغط على Escape أو Backspace إذا كان الحقل فارغ
searchInput.addEventListener('keydown', function(e) {
    const resultsWrapper = document.querySelector('.results-wrapper');
    if ((e.key === 'Escape') || (e.key === 'Backspace' && searchInput.value.trim() === '')) {
        resultsWrapper.style.display = 'none';
    }
});
</script>

</body>
</html>
