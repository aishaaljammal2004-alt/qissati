<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<header>
  <nav class="container nav" aria-label="Main">
    <a class="brand" href="home.php" aria-label="Qissati">
      <img src="../imgs/qissati.png" alt="Qissati Logo" />
    </a>

    <ul class="menu">
      <li class="<?php echo ($currentPage == 'home.php') ? 'active' : ''; ?>">
        <a href="home.php" data-ar="الرئيسية" data-en="Home">الرئيسية</a>
      </li>

      <li class="<?php echo (in_array($currentPage, ['Martyrs.php', 'addMartyr.php'])) ? 'active' : ''; ?>">
        <img src="../imgs/arrow-down-sign-to-navigate.png" alt="arrow">
        <a href="#" class="has-caret toggle-dd" data-dd="martyrs" data-ar="الشهداء" data-en="Martyrs">الشهداء</a>
        <ul class="dropdown">
          <li><a href="Martyrs.php#top" data-ar="عرض الشهداء" data-en="Show Martyrs" class="<?php echo ($currentPage == 'Martyrs.php') ? 'active' : ''; ?>">عرض الشهداء</a></li>
          <li><a href="addMartyr.php" data-ar="إضافة شهيد" data-en="Add Martyr" class="<?php echo ($currentPage == 'addMartyr.php') ? 'active' : ''; ?>">إضافة شهيد</a></li>
        </ul>
      </li>

      <li class="<?php echo (in_array($currentPage, ['stories.php', 'addStory.php'])) ? 'active' : ''; ?>">
        <img src="../imgs/arrow-down-sign-to-navigate.png" alt="arrow">
        <a href="#" class="has-caret toggle-dd" data-dd="stories" data-ar="القصص" data-en="Stories">القصص</a>
        <div class="dropdown" id="dd-stories">
          <a href="stories.php#top" data-ar="عرض القصص" data-en="Show Stories" class="<?php echo ($currentPage == 'stories.php') ? 'active' : ''; ?>">عرض القصة</a>
          <a href="addStory.php" data-ar="إضافة قصة" data-en="Add Story" class="<?php echo ($currentPage == 'addStory.php') ? 'active' : ''; ?>">إضافة قصة</a>
        </div>
      </li>

      <li class="<?php echo (in_array($currentPage, ['category-women.php', 'category-children.php', 'category-men.php', 'category-elderly.php', 'category-other.php'])) ? 'active' : ''; ?>">
        <img src="../imgs/arrow-down-sign-to-navigate.png" alt="arrow">
        <a href="#" class="has-caret toggle-dd" data-dd="cats" data-ar="التصنيفات" data-en="Categories">التصنيفات</a>
        <div class="dropdown" id="dd-cats">
          <a href="category-women.php#top" data-ar="نساء" data-en="Women" class="<?php echo ($currentPage == 'category-women.php') ? 'active' : ''; ?>">نساء</a>
          <a href="category-children.php#top" data-ar="أطفال" data-en="Children" class="<?php echo ($currentPage == 'category-children.php') ? 'active' : ''; ?>">أطفال</a>
          <a href="category-men.php#top" data-ar="رجال" data-en="Men" class="<?php echo ($currentPage == 'category-men.php') ? 'active' : ''; ?>">رجال</a>
          <a href="category-elderly.php#top" data-ar="كبار السن" data-en="Elderly" class="<?php echo ($currentPage == 'category-elderly.php') ? 'active' : ''; ?>">كبار السن</a>
          <a href="category-other.php#top" data-ar="أخرى" data-en="Other" class="<?php echo ($currentPage == 'category-other.php') ? 'active' : ''; ?>">أخرى</a>
        </div>
      </li>

      <li class="<?php echo ($currentPage == 'account.php') ? 'active' : ''; ?>">
        <img src="../imgs/arrow-down-sign-to-navigate.png" alt="arrow">
        <a href="account.php" data-ar="الحساب" data-en="Account">الحساب</a>

        <ul class="dropdown">
          <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="logout.php" data-ar="تسجيل الخروج" data-en="Logout">تسجيل الخروج</a></li>
          <?php else: ?>
            <li><a href="account.php" data-ar="تسجيل الدخول" data-en="Login">تسجيل الدخول</a></li>
            <li><a href="register.php" data-ar="إنشاء حساب" data-en="Register">إنشاء حساب</a></li>
          <?php endif; ?>
        </ul>
      </li>

      <li>
        <img src="../imgs/arrow-down-sign-to-navigate.png" alt="arrow">
        <a href="#" class="has-caret toggle-dd" data-dd="lang" data-ar="اللغة" data-en="Language">اللغة</a>
        <div class="dropdown" id="dd-lang">
          <a href="#" data-lang="ar" data-ar="عربية" data-en="Arabic">عربية</a>
          <a href="#" data-lang="en" data-ar="إنجليزي" data-en="English">إنجليزي</a>
        </div>
      </li>
    </ul>
  </nav>
</header>
