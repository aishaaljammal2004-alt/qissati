<?php
include "db.php";

// ===== تحديد اللغة واتجاه الصفحة =====
// نفضل لغة الجلسة إذا موجودة
$lang = $_SESSION['lang'] ?? 'ar';

// إذا الرابط يحتوي lang ونختلف عن لغة الجلسة، نحدثها
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar','en'])) {
    $lang = $_GET['lang'];
    $_SESSION['lang'] = $lang;
} else {
    // وإلا نستخدم لغة الجلسة إذا موجودة، أو الافتراضية
    $lang = $_SESSION['lang'] ?? 'ar';
}

$dir  = ($lang === 'ar') ? 'rtl' : 'ltr';

// ===== ترجمة النصوص =====
$texts = [
    'ar' => [
        'no_martyr' => "❌ معرّف الشهيد غير موجود.",
        'no_story' => "⚠️ لا توجد قصة لهذا الشهيد بعد.",
        'comments' => "التعليقات",
        'no_comments' => "لا توجد تعليقات بعد.",
        'add_comment' => "اكتب تعليقك هنا...",
        'post' => "نشر التعليق",
        'cancel' => "إلغاء"
    ],
    'en' => [
        'no_martyr' => "❌ Martyr ID is missing.",
        'no_story' => "⚠️ No story found for this martyr.",
        'comments' => "Comments",
        'no_comments' => "No comments yet.",
        'add_comment' => "Write your comment here...",
        'post' => "Post Comment",
        'cancel' => "Cancel"
    ]
];


if (!isset($_GET['martyr_id'])) {
    die($texts[$lang]['no_martyr']);
}

$martyr_id = intval($_GET['martyr_id']);

$stmt = $conn->prepare("SELECT * FROM stories WHERE martyr_id = ?");
$stmt->bind_param("i", $martyr_id);
$stmt->execute();
$story = $stmt->get_result()->fetch_assoc();

if (!$story) {
    die($texts[$lang]['no_story']);
}

$story_id = $story['story_id'];

$title = ($lang === 'en') ? $story['title_en'] : $story['title_ar'];
$content = ($lang === 'en') ? $story['content_en'] : $story['content_ar'];

?>

<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title) ?> | قصتي</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body { font-family: 'Tajawal', sans-serif; margin:0; padding:0; }
    .story-container {
      max-width: 800px;
      margin: 40px auto;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 25px 35px;
      line-height: 1.9;
    }
    .story-container h1 {
      margin-bottom: 15px;
      color: #b20000;
      font-size: 26px;
    }
    .story-container p {
      font-size: 18px;
      color: #222;
      white-space: pre-line;
    }
    .comments-section { margin-top: 40px; }
    .comments-section h2 { font-size: 22px; margin-bottom: 15px; }
    .comment-box {
      background: #f9f9f9;
      border-radius: 8px;
      padding: 10px 15px;
      margin-bottom: 10px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .comment-form {
      margin-top: 25px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .comment-form textarea {
      resize: none;
      height: 80px;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .comment-form button {
      background-color: #b20000;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s ease;
      width: fit-content;
      align-self: flex-end;
    }
    .comment-form button:hover { background-color: #8b0000; transform: scale(1.05); }
  </style>
</head>
<body>

<div class="story-container">
  <h1><?= htmlspecialchars($title) ?></h1>
  <p><?= nl2br(htmlspecialchars($content)) ?></p>

  <div class="comments-section">
    <h2><?= $texts[$lang]['comments'] ?></h2>

    <?php
    $res = $conn->query("SELECT * FROM comments WHERE story_id = $story_id ORDER BY created_at DESC");
    if ($res->num_rows > 0) {
      while ($row = $res->fetch_assoc()) {
        echo "<div class='comment-box comment-content'>" . htmlspecialchars($row['comment_text']) . "</div>";
      }
    } else {
      echo "<p class='no-comments'>" . $texts[$lang]['no_comments'] . "</p>";
    }
    ?>

    <form action="add_comment.php" method="POST" class="comment-form">
      <input type="hidden" name="story_id" value="<?= $story_id ?>">
      <textarea name="comment_text" placeholder="<?= $texts[$lang]['add_comment'] ?>" required></textarea>
      <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:10px;">
        <button type="submit"><?= $texts[$lang]['post'] ?></button>
        <button type="button" onclick="window.location.href='home.php';"><?= $texts[$lang]['cancel'] ?></button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
