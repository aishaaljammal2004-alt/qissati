<?php
  $lang = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'ar');
  $_SESSION['lang'] = $lang;
  include "db.php";
  $activePage = 'home';
  include 'header.php';
  include 'search.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>قصتي | Qissati – الرئيسية</title>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800;900&family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=14" />
  <script>
    (function(){
      var lang = localStorage.getItem('q_lang') || 'ar';
      document.documentElement.lang = lang;
      document.documentElement.dir  = (lang==='ar'?'rtl':'ltr');
    })();
  </script>
</head>
<body data-page="home.php">

<section class="hero-section">
  <div class="hero-wrapper">
    <div class="hero-text">
      <p class="tagline big"
         data-ar="وراء كل اسم... حكاية لا تُنسى"
         data-en="Behind every name lies an unforgettable story">
         وراء كل اسم... حكاية لا تُنسى
      </p>

      <p class="tagline"
         data-ar="اقرأ، استمع، شارك... خلّد ذكراهم — من رحم الألم تُولد الحكاية"
         data-en="Read, listen, share… Keep their memory alive — from pain, stories are born">
         اقرأ، استمع، شارك... خلّد ذكراهم — من رحم الألم تُولد الحكاية
      </p>
    </div>

    <div class="hero-image">
      <img src="../imgs/children.webp" alt="أطفال من غزة">
    </div>
  </div>
</section>




<h3 class="section-title2" data-ar="أحدث الشهداء" data-en="The latest martyrs"></h3>

<section class="the-latest-martyrs" id="the-latest-martyrs">

  <div class="martyr-card" id="iman"
       data-name-ar="إيمان محمد الحصري"
       data-name-en="Iman Mohammed Al-Hossari">
    <img src="../imgs/iman.jpeg" alt="Iman Mohammed Al-Hossari">
    <div>
      <h3 class="martyr-name" data-ar="إيمان محمد الحصري" data-en="Iman Mohammed Al-Hossari"></h3>
      <p class="martyr-age" data-ar="العمر: ۲۲" data-en="age: 22"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/۹/۹" data-en="Date of martyrdom: 9/9/2025"></p>
      <?php $lang = $_SESSION['lang'] ?? 'ar'; ?>
      <a href="story.php?martyr_id=1&lang=<?= $lang ?>" class="view-story-btn" data-ar="عرض القصة" data-en="View Story"><?= $lang === 'ar' ? 'عرض القصة' : 'View Story' ?></a>
    </div>
  </div>

  <div class="martyr-card" id="ghaith"
       data-name-ar="غيث صهيب القريناوي"
       data-name-en="Ghaith Suhaib Al-Qreinawi">
    <img src="../imgs/ghaith.jpeg" alt="Ghaith Suhaib Al-Qreinawi">
    <div>
      <h3 class="martyr-name" data-ar="غيث صهيب القريناوي" data-en="Ghaith Suhaib Al-Qreinawi"></h3>
      <p class="martyr-age" data-ar="العمر: ۲" data-en="age: 2"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/٧/۱۲" data-en="Date of martyrdom: 12/7/2025"></p>
      <a href="story.php?martyr_id=15" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="ruwad"
       data-name-ar="رواد صهيب القريناوي"
       data-name-en="Ruwad Suhaib Al-Qreinawi">
    <img src="../imgs/ruwad.jpeg" alt="Ruwad Suhaib Al-Qreinawi">
    <div>
      <h3 class="martyr-name" data-ar="رواد صهيب القريناوي" data-en="Ruwad Suhaib Al-Qreinawi"></h3>
      <p class="martyr-age" data-ar="العمر: ٧" data-en="age: 7"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/٧/۱۲" data-en="Date of martyrdom: 12/7/2025"></p>
      <a href="story.php?martyr_id=14" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="mohammed_q"
       data-name-ar="محمد محمد قريقع"
       data-name-en="Mohammed Mohammed Qreiqea">
    <img src="../imgs/mohammed.jpeg" alt="Mohammed Mohammed Qreiqea">
    <div>
      <h3 class="martyr-name" data-ar="محمد محمد قريقع" data-en="Mohammed Mohammed Qreiqea"></h3>
      <p class="martyr-age" data-ar="العمر: ۳۳" data-en="age: 33"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/۸/۱۰" data-en="Date of martyrdom: 10/8/2025"></p>
      <a href="story.php?martyr_id=4" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="bilal"
       data-name-ar="بلال محمد الحصري"
       data-name-en="Bilal Mohammed Al-Hossari">
    <img src="../imgs/belal.jpeg" alt="Bilal Mohammed Al-Hossari">
    <div>
      <h3 class="martyr-name" data-ar="بلال محمد الحصري" data-en="Bilal Mohammed Al-Hossari"></h3>
      <p class="martyr-age" data-ar="العمر: ۱٧" data-en="age: 17"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/۹/۹" data-en="Date of martyrdom: 9/9/2025"></p>
      <a href="story.php?martyr_id=5" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="fouad"
       data-name-ar="فؤاد محمد الحصري"
       data-name-en="Fouad Mohammed Al-Hossari">
    <img src="../imgs/fouad.jpeg" alt="Fouad Mohammed Al-Hossari">
    <div>
      <h3 class="martyr-name" data-ar="فؤاد محمد الحصري" data-en="Fouad Mohammed Al-Hossari"></h3>
      <p class="martyr-age" data-ar="العمر: ۲۳" data-en="age: 23"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/۹/۹" data-en="Date of martyrdom: 9/9/2025"></p>
      <a href="story.php?martyr_id=6" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="osama"
       data-name-ar="أسامة محمد الحصري"
       data-name-en="Osama Mohammed Al-Hossari">
    <img src="../imgs/osama.jpeg" alt="Osama Mohammed Al-Hossari">
    <div>
      <h3 class="martyr-name" data-ar="أسامة محمد الحصري" data-en="Osama Mohammed Al-Hossari"></h3>
      <p class="martyr-age" data-ar="العمر: ۱٦" data-en="age: 16"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/۹/۹" data-en="Date of martyrdom: 9/9/2025"></p>
      <a href="story.php?martyr_id=8" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="yara"
       data-name-ar="يارا نادر الحصري"
       data-name-en="Yara Nader Al-Hossari">
    <img src="../imgs/yara.jpeg" alt="Yara Nader Al-Hossari">
    <div>
      <h3 class="martyr-name" data-ar="يارا نادر الحصري" data-en="Yara Nader Al-Hossari"></h3>
      <p class="martyr-age" data-ar="العمر: ۲۳" data-en="age: 23"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/۹/۹" data-en="Date of martyrdom: 9/9/2025"></p>
      <a href="story.php?martyr_id=16" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="lana-azzam"
       data-name-ar="لانا حسام عزام"
       data-name-en="Lana Hossam Azzam">
    <img src="../imgs/lana.jpeg" alt="Lana Hossam Azzam">
    <div>
      <h3 class="martyr-name" data-ar="لانا حسام عزام" data-en="Lana Hossam Azzam"></h3>
      <p class="martyr-age" data-ar="العمر: ۱٥" data-en="age: 15"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/٧/۱٥" data-en="Date of martyrdom: 15/7/2025"></p>
      <a href="story.php?martyr_id=19" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="safaa-abdelhadi"
       data-name-ar="صفاء سميح عبد الهادي"
       data-name-en="Safaa Sameeh Abdelhadi">
    <img src="../imgs/safaa.jpeg" alt="Safaa Sameeh Abdelhadi">
    <div>
      <h3 class="martyr-name" data-ar="صفاء سميح عبد الهادي" data-en="Safaa Sameeh Abdelhadi"></h3>
      <p class="martyr-age" data-ar="العمر: ۳۱" data-en="age: 31"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/٦/۳۰" data-en="Date of martyrdom: 30/6/2025"></p>
      <a href="story.php?martyr_id=20" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="amaal-abdellatif"
       data-name-ar="آمال عبد اللطيف (الشيخ خليل)"
       data-name-en="Amaal Abd Al-Latif (Al-Sheikh Khalil)">
    <img src="../imgs/amaal.jpeg" alt="Amaal Abd Al-Latif (Al-Sheikh Khalil)">
    <div>
      <h3 class="martyr-name" data-ar="آمال عبد اللطيف (الشيخ خليل)" data-en="Amaal Abd Al-Latif (Al-Sheikh Khalil)"></h3>
      <p class="martyr-age" data-ar="العمر: ۱۸" data-en="age: 18"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/٦/۲٦" data-en="Date of martyrdom: 26/6/2025"></p>
      <a href="story.php?martyr_id=21" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>

  <div class="martyr-card" id="bilalB"
       data-name-ar="بلال محمد بركة"
       data-name-en="Bilal Mohammed Baraka">
    <img src="../imgs/belalB.jpeg" alt="Bilal Mohammed Baraka">
    <div>
      <h3 class="martyr-name" data-ar="بلال محمد بركة" data-en="Bilal Mohammed Baraka"></h3>
      <p class="martyr-age" data-ar="العمر: ٤۳" data-en="age: 43"></p>
      <p class="martyr-martyrdom-date" data-ar="تاريخ الاستشهاد: ۲۰۲٥/۸/۲۱" data-en="Date of martyrdom: 21/8/2025"></p>
      <a href="story.php?martyr_id=23" class="view-story-btn" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
    </div>
  </div>
</section>

  <div class="add-martyr-cta btns-flex">
    <div class="add-martyr-cta">
      <a class="add-btn" href="addMartyr.php" id="addMartyrBtn"
         data-ar="＋ إضافة شهيد" data-en="+ Add a martyr">
        ＋ إضافة شهيد
      </a>
    </div>

    <div class="add-martyr-cta">
      <a class="add-btn" href="martyrs.php" id="viewMoreBtn"
        data-ar="عرض المزيد" data-en="View More">
        عرض المزيد
      </a>
    </div>
  </div>
  
    <section class="stats" id="stats">
      <div class="stats-inner">
        <p class="stats-line">
          <strong data-ar="أكثر من" data-en="More than">أكثر من</strong>
          <strong><span id="martyrsCount" data-target="85000">85,000</span></strong>
          <strong data-ar="شهيد" data-en="martyrs">شهيد</strong>
        </p>
      </div>
    </section>

  <button class="to-top" id="toTop" title="إلى الأعلى" aria-label="إلى الأعلى">↑</button>
  <script src="translator.js?v=3"></script>
  <script src="script.js?v=14" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function(){
      const lang = localStorage.getItem('q_lang') || document.documentElement.lang || 'ar';
      const inp  = document.getElementById('searchInput');
      if(inp){
        inp.placeholder = inp.getAttribute(lang==='ar' ? 'data-ph-ar' : 'data-ph-en');
      }
    });

    document.addEventListener('DOMContentLoaded', function() {
      const currentLang = localStorage.getItem('q_lang') || 'ar';
      document.querySelectorAll('.view-story-btn').forEach(btn => {
          const url = new URL(btn.href, window.location.origin);
          url.searchParams.set('lang', currentLang);
          btn.href = url.toString();

          // تحديث نص الزر أيضاً
          btn.textContent = currentLang === 'ar' ? btn.getAttribute('data-ar') : btn.getAttribute('data-en');
      });
    });
  </script>
</body>
</html>

<?php include 'footer.php'; ?>
