<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

include "db.php"; 
$activePage = 'stories';
include 'header.php';
include 'search.php';

?>



<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>قصتي | Qissati — القصص</title>

  <!-- تثبيت اللغة مبكرًا لمنع القفزة -->
  <script>
    (function(){
      try{
        var lang = localStorage.getItem('q_lang') || 'ar';
        document.documentElement.lang = lang;
        document.documentElement.dir  = (lang === 'ar' ? 'rtl' : 'ltr');
      }catch(e){}
    })();
  </script>

  <!-- خطوط + CSS -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800;900&family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=16" />
</head>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // جميع الكروت الخاصة بالقصص
  const stories = document.querySelectorAll('.story-card');
  const commentsSections = document.querySelectorAll('.comments-section-card');
  const btn = document.getElementById('viewMoreStoriesBtn');

  const initialCount = 2; // عدد القصص المعروضة في البداية
  const increment = 4; // عدد القصص الإضافية التي تظهر عند الضغط على عرض المزيد
  let visibleCount = initialCount;

  // إخفاء جميع القصص بعد الثانية
  stories.forEach((story, i) => {
    if (i >= initialCount) {
      story.style.display = 'none';
      if (commentsSections[i]) commentsSections[i].style.display = 'none';
    }
  });

  // عند الضغط على "عرض المزيد"
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    const hiddenStories = Array.from(stories).filter(story => story.style.display === 'none');
    const hiddenComments = Array.from(commentsSections).filter(c => c.style.display === 'none');

    hiddenStories.slice(0, increment).forEach(story => story.style.display = 'flex');
    hiddenComments.slice(0, increment).forEach(c => c.style.display = 'flex');

    visibleCount += increment;
    if (visibleCount >= stories.length) btn.style.display = 'none';
  });
});
</script>

<body data-page="stories.php">


  <main class="container">
    <!-- فقرة تمهيدية -->
    <section class="hero" id="intro">
      <p class="tagline big"
         data-ar="ما يعيشه أهل غزة أصعب من أن تستوعبه النفس؛ فوق الفقد والدمار، تبقى الحكاية شاهدًا على الإنسان."
         data-en="What Gaza’s families endure is beyond the mind’s grasp; beyond loss and ruins, stories remain to bear witness to our humanity.">
        ما يعيشه أهل غزة أصعب من أن تستوعبه النفس؛ فوق الفقد والدمار، تبقى الحكاية شاهدًا على الإنسان.
      </p>
    </section>

    <h3 class="section-title2" id="list"
        data-ar="قصص من القلب" data-en="Stories from the heart">قصص من القلب</h3>

    <!-- القصص (بطاقات داخل إطار أسود) -->
    <section class="stories" id="stories">

      <article class="story-card" id="khaled-nabhan">
        <div>
          <h3 class="story-title"
            data-ar="خالد نبهان (أبو ضياء)"
            data-en="Khaled Nabhan (Abu Diyaa)"></h3>
          <p class="story-text"
            data-ar="قبل مدّة، قتلت إسرائيل روحَ روحِ الجَدّ الحاج خالد نبهان (أبو ضياء)، فاستشهدت حفيدته الصغيرة في نوفمبر ٢٠٢٣، وكان تأثير المقطع المصوّر لوداعهما مؤثّرًا جدًّا، اليوم، تقتل إسرائيل الجَدّ ليلتحق بحفيدته الشهيدة. الحاج خالد نبهان (أبو ضياء) المعروف بـ (روح الروح)، استُشهد إثر قصف إسرائيلي استهدف مخيم النصيرات وسط قطاع غزّة، ففي نوفمبر/تشرين الثاني ٢٠٢٣، تداول رواد منصات التواصل الاجتماعي مقطع فيديو للجد نبهان وهو يحمل جثمان حفيدته ويلاطفها بكلمات حنونة من قبيل (روح الروح)، ويحتضنها في لحظات الوداع الأخير.. يحضن الجدّ نفسَه بجسده، ويلتحق ليعانق بروحه حفيدته التي يحبّها جدًّا. هكذا يفرّق الاحتلال دائمًا بينَ المحبّ وحبيبه، والأب وابنته، والجدّ وحفيدته، والصديق وصديقته، ليلتقيا لاحقًا بأرواحهما، بعيدًا عن ركام الدنيا ودمارها وعنجهية المحتلّ."
            data-en="Some time ago, Israel took the soul of the grandfather, Hajj Khaled Nabhan (Abu Diyaa), after his young granddaughter was martyred in November 2023. The footage of their farewell was profoundly moving. Today, Israel kills the grandfather, and he joins his martyred granddaughter. Known as (Soul of My Soul), Hajj Khaled Nabhan (Abu Diyaa) was martyred in an Israeli strike targeting Nuseirat Camp in the Gaza Strip. In November 2023, social media users circulated a video of him holding his granddaughter's body and caressing her with tender words like (Soul of my soul), embracing her in their final moments. The grandfather embraces himself with his own body and joins his beloved granddaughter in spirit. This is how the occupation always separates the loved one from their beloved, the father from his daughter, the grandfather from his grandchild, and the friend from their friend—only to reunite them later in their souls, far from the ruins of this world, its destruction, and the arrogance of the occupier.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ٢٠٢٤/١٢/١٦"
            data-en="Martyrdom Date: 16/12/2024">
          </p>
        </div>
        <img src="../imgs/khaled.jpg" alt="Khaled Nabhan (Abu Diyaa)">
      </article>

      <?php
        $sid = 2; // رقم القصة (غَيّريه لكل كرت)
        $comments = $conn->query("SELECT * FROM comments WHERE story_id = $sid ORDER BY created_at DESC");
      ?>

      <div class="comments-section-card">
        <h4 data-ar="التعليقات" data-en="Comments"></h4>

        <div class="comments-scroll">
          <?php if ($comments->num_rows > 0): ?>
            <?php while($c = $comments->fetch_assoc()): ?>
              <div class="comment-box">
                <p><?= htmlspecialchars($c['comment_text']) ?></p>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p data-ar="لا توجد تلعليقات بعد." data-en="No comments yet"></p>
          <?php endif; ?>
        </div>

        <!-- نموذج إضافة تعليق -->
        <form action="add_comment.php" method="POST" class="add-comment">
          <input type="hidden" name="story_id" value="<?= $sid ?>">
          <input type="hidden" name="user_id" value="1"> 

          <div class="comment-form-card">
            <textarea name="comment_text" data-ph-ar="اكتب تعليقك هنا..." data-ph-en="Write your comment here..." placeholder="اكتب تعليقك هنا..." required></textarea>
            <button type="submit" class="btn add-comment-btn" data-ar="إضافة تعليق" data-en="Add comment"></button>
          </div>
        </form>
      </div>

      <article class="story-card" id="mohammed_ay">
        <div>
          <h3 class="story-title" data-ar="محمد أيمن البطش" data-en="Mohammed Ayman Al_Batsh"></h3>
          <p class="story-text"
            data-ar="محمد كان لقبه (أبو مالك)، استشهد ونفسه بشاي نعناع، كان مطيعاً ومرحًا، يحب المزاح مع الجميع ولا يحب أن يعاند أحدًا ، قد نزح من بيته في الحادي عشر من ابريل الماضي دون رجعة إليه، في يوم استشهاده كان يقول إنه يشعر بالنعس، وهو بحاجة إلى الراحة ؛ بعدها بعشر دقائق ، نام نومته الأبدية وقد ارتاح من هذه الدنيا وترك خلفه أحبة يتحسرون عليه كل يوم."
            data-en="Mohammad, known by his nickname (Abu Malik), was martyred while craving a cup of mint tea. He was obedient, cheerful, and loved to joke with everyone, never liking to argue with anyone. He had been displaced from his home on April 11 and never returned. On the day of his martyrdom, he said he felt sleepy and needed some rest; ten minutes later, he fell into his eternal sleep, finally resting from this world and leaving behind loved ones who mourn him every day.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٤/٢٧"
            data-en="Martyrdom Date: 27/4/2025">
          </p>
        </div>
        <img src="../imgs/mohammedAY.jpeg" alt="Mohammed Ayman Al_Batsh">
      </article>

      <?php
        $sid = 3; // رقم القصة (غَيّريه لكل كرت)
        $comments = $conn->query("SELECT * FROM comments WHERE story_id = $sid ORDER BY created_at DESC");
      ?>

      <div class="comments-section-card">
        <h4 data-ar="التعليقات" data-en="Comments"></h4>

        <div class="comments-scroll">
          <?php if ($comments->num_rows > 0): ?>
            <?php while($c = $comments->fetch_assoc()): ?>
              <div class="comment-box">
                <p><?= htmlspecialchars($c['comment_text']) ?></p>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p data-ar="لا توجد تلعليقات بعد." data-en="No comments yet"></p>
          <?php endif; ?>
        </div>

        <!-- نموذج إضافة تعليق -->
        <form action="add_comment.php" method="POST" class="add-comment">
          <input type="hidden" name="story_id" value="<?= $sid ?>">
          <input type="hidden" name="user_id" value="1"> 

          <div class="comment-form-card">
            <textarea name="comment_text" data-ph-ar="اكتب تعليقك هنا..." data-ph-en="Write your comment here..." placeholder="اكتب تعليقك هنا..." required></textarea>
            <button type="submit" class="btn add-comment-btn" data-ar="إضافة تعليق" data-en="Add comment"></button>
          </div>
        </form>
      </div>

      <article class="story-card" id="yousef">
        <div>
          <h3 class="story-title"
            data-ar="يوسف أبو موسى"
            data-en="Yousef Abu Mousa">يوسف أبو موسى</h3>
          <p class="story-text"
            data-ar="الطفل الشهيد يوسف الذي بلغ من العمر سبع سنوات الذي استشهد أول أيام الحرب القاهرة والغاشمة والذي اشتهر بصرخات والدته وهي تبحث عنه بين الشهداء والمصابين (يوسف شعره كيرلي وأبيضاني وحلو). قال والد الطفل يوسف، (الطبيب محمد حميد أبو موسى)، إن لحظات البحث عن طفله يوسف بين غرف الإنعاش والطوارئ وصولاً لثلاجة الموتى، والتي كانت بمثابة صدمة ونهاية رحلة البحث، فوجد ابنه جثة هامدة وكل ما فعله أنه احتضن طفله واحتسبه عند الله شهيدًا ولم يقل سوى كلمة واحدة: (الحمد لله)."
            data-en="The martyred child Yousef, who was seven years old, was killed on the first day of the brutal and devastating war. He became widely known through the heart-wrenching cries of his mother as she searched for him among the martyrs and the wounded (Yousef had curly hair, fair skin, and a sweet face). His father, (Dr. Mohammed Humaid Abu Mousa), said that the moments he spent searching for his son from the emergency rooms and intensive care units to the morgue were filled with shock and grief. When he finally found his son’s lifeless body, he simply held him close, counted him as a martyr before God, and said only one word: (Alhamdulillah).">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ٢٠٢٣/١٠/١٥"
            data-en="Martyrdom Date: 15/10/2023">
          </p>
        </div>
        <img src="../imgs/yousef.jpg" alt="Yousef Abu Mousa">
      </article>

      <?php
        $sid = 4; // رقم القصة (غَيّريه لكل كرت)
        $comments = $conn->query("SELECT * FROM comments WHERE story_id = $sid ORDER BY created_at DESC");
      ?>

      <div class="comments-section-card">
        <h4 data-ar="التعليقات" data-en="Comments"></h4>

        <div class="comments-scroll">
          <?php if ($comments->num_rows > 0): ?>
            <?php while($c = $comments->fetch_assoc()): ?>
              <div class="comment-box">
                <p><?= htmlspecialchars($c['comment_text']) ?></p>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p data-ar="لا توجد تلعليقات بعد." data-en="No comments yet"></p>
          <?php endif; ?>
        </div>

        <!-- نموذج إضافة تعليق -->
        <form action="add_comment.php" method="POST" class="add-comment">
          <input type="hidden" name="story_id" value="<?= $sid ?>">
          <input type="hidden" name="user_id" value="1"> 

          <div class="comment-form-card">
            <textarea name="comment_text" data-ph-ar="اكتب تعليقك هنا..." data-ph-en="Write your comment here..." placeholder="اكتب تعليقك هنا..." required></textarea>
            <button type="submit" class="btn add-comment-btn" data-ar="إضافة تعليق" data-en="Add comment"></button>
          </div>
        </form>
      </div>

      <article class="story-card" id="shahed">
        <div>
          <h3 class="story-title"
            data-ar="شهد هاشم السقا"
            data-en="Shahed Hashem Al_Saqqa">شهد هاشم السقا</h3>
          <p class="story-text"
            data-ar="بلغت من العمر ١٦ عامًا، قمة الأدب والأخلاق والذوق واللسان العسل والكل كان يشهد بأخلاقها وخجلها بالعيلة والمدرسة، استشهدت مع أخواتها عصام وعبد الرحمن في زيارة أمهم الأسبوعية يوم الخميس. بآخر الأشهر كانت ملتزمة بصيام النوافل بشكل مش طبيعي وبختمة القرآن والصدقات المخفية، وكانت دايماً تعاتب نفسها على كل شي تحسه ممكن يكون غلط، كل يوم كنت أصحى بالليل ع صوتها وهي بتصلي قيام الليل وتصحى متنكدة لو تأخرت عليها صلاة الفجر بموعدها، شهد بآخر آيامها كانت مجتهدة في الدراسة الإلكترونية وكل ما احكيلها لا تتعبي نفسك رح تترفعوا كلكم بالحرب ترد عليا وتحكيلي أنا بدرس جهاد في سبيل الله عشان وقتي رح أتحاسب عليه مش عشان علامات الدنيا. حنونة جداً وحساسة جدًا، كانت تخاف حد يزعل منها وتسعى تراضي الكل وتواسي الكل وتحنن عالكل بوازع ديني رهيب!."
            data-en="She was 16 years old, the epitome of manners, ethics, and grace, with a sweet tongue, and everyone praised her character and shyness both at home and at school. She was martyred alongside her siblings, Issam and Abdulrahman, during their weekly visit to their mother on Thursday. In her last months, she was exceptionally devoted to voluntary fasting, completing the Qur’an, and giving hidden charity. She constantly reproached herself for anything she thought might be wrong. Every night, I would wake up to the sound of her performing night prayers Qiyam al-Lail, and she would be upset if I was late for Fajr. In her last days, she diligently pursued her online studies, and whenever I told her not to overexert herself, saying they would be rewarded in the war, she replied: “I study for the sake of striving in God’s path, because I will be accountable for my time, not for worldly grades.” She was extremely compassionate and sensitive, always careful not to upset anyone, seeking to reconcile and comfort everyone, and showing love and care for all with an extraordinary sense of religious devotion!.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٤/٢٤"
            data-en="Martyrdom Date: 24/4/2025">
          </p>
        </div>
        <img src="../imgs/shahed.jpeg" alt="Shahed Hashem Al_Saqqa">
      </article>

    <?php
      $sid = 1; // رقم القصة (غَيّريه لكل كرت)
      $comments = $conn->query("SELECT * FROM comments WHERE story_id = $sid ORDER BY created_at DESC");
    ?>
    <div class="comments-section-card">
      <h4 data-ar="التعليقات" data-en="Comments"></h4>

      <div class="comments-scroll">
        <?php if ($comments->num_rows > 0): ?>
          <?php while($c = $comments->fetch_assoc()): ?>
            <div class="comment-box">
              <p><?= htmlspecialchars($c['comment_text']) ?></p>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p data-ar="لا توجد تلعليقات بعد." data-en="No comments yet"></p>
        <?php endif; ?>
      </div>

      <!-- نموذج إضافة تعليق -->
      <form action="add_comment.php" method="POST" class="add-comment">
        <input type="hidden" name="story_id" value="<?= $sid ?>">
        <input type="hidden" name="user_id" value="1"> 

        <div class="comment-form-card">
          <textarea name="comment_text" data-ph-ar="اكتب تعليقك هنا..." data-ph-en="Write your comment here..." placeholder="اكتب تعليقك هنا..." required></textarea>
          <button type="submit" class="btn add-comment-btn" data-ar="إضافة تعليق" data-en="Add comment"></button>
        </div>
      </form>
    </div>


    </section>

    <!-- CTA إضافة قصة -->
    <div class="add-story-cta3">
      <a class="add-story-btn" href="addStory.php" id="addStoryBtn"
        data-ar="＋ إضافة قصة" data-en="＋ Add story"></a>

      <a class="view-more-btn2" href="#" id="viewMoreStoriesBtn"
        data-ar="عرض المزيد" data-en="View More"></a>
    </div>

  </main>

  <!-- زر إلى الأعلى -->
  <button class="to-top" id="toTop" title="إلى الأعلى" aria-label="إلى الأعلى">↑</button>

  <!-- سكربتات الأساس -->
  <script src="translator.js?v=3"></script>
  <script src="script.js?v=16" defer></script>

  <!-- تخصيصات هذه الصفحة -->
  <script>
    // فتح/إغلاق القوائم بالسهم
    document.addEventListener('click', (e)=>{
      const t = e.target.closest('.toggle-dd');
      if(!t) return;
      e.preventDefault();
      document.querySelectorAll('.dropdown').forEach(d=>d.classList.remove('open'));
      const dd = document.getElementById('dd-'+t.getAttribute('data-dd'));
      if(dd) dd.classList.toggle('open');
    });

    // طبّق الترجمة اليدوية فورًا
    document.addEventListener('DOMContentLoaded', ()=>{
      if (window.applyManualI18n) applyManualI18n();

      // تأثير زر الإضافة عند الاقتراب
      const addBtn = document.getElementById('addStoryBtn');
      if(addBtn){
        document.addEventListener('mousemove', (e)=>{
          const r = addBtn.getBoundingClientRect();
          const cx = r.left + r.width/2, cy = r.top + r.height/2;
          const dist = Math.hypot(e.clientX - cx, e.clientY - cy);
          if(dist < 140) addBtn.classList.add('near'); else addBtn.classList.remove('near');
        });
      }
    });

    window.addEventListener('DOMContentLoaded', function(){
      var searchInput   = document.getElementById('searchInput');
      var searchBtn     = document.getElementById('searchBtn');
      var searchMsg     = document.getElementById('searchMsg');
      var searchSuggest = document.getElementById('searchSuggest');

      if(!searchInput || !searchBtn) return;
      function isArabic(){ return (document.documentElement.lang === 'ar'); }

      function showNoResultMessage(q){
        var url = 'addStory.php?prefill=' + encodeURIComponent(q||'');
        searchSuggest && (searchSuggest.style.display='none');
        if(searchMsg){
          searchMsg.style.display='block';
          searchMsg.innerHTML = isArabic()
            ? `هذه القصة غير موجودة. <a href="${url}" style="color:#000;font-weight:bold">أضف قصتك</a>`
            : `This story was not found. <a href="${url}" style="color:#000;font-weight:bold">Add your story</a>`;
        }
      }

      // إعادة بناء كاش البحث بعد إدراج القصص من localStorage (إن وُجدت)
      function rebuildCache(){
        if(window.buildCardsCache){ try{ window.buildCardsCache(); }catch(e){} }
      }

      function runSearchStories(){
        var q = (searchInput.value || '').trim();
        if(!q){
          searchSuggest && (searchSuggest.style.display='none');
          searchMsg && (searchMsg.style.display='none');
          return;
        }

        // كاش البطاقات الموحد الذي يبنيه script.js
        if(!window.cardsCache || !window.cardsCache.length){
          if(window.buildCardsCache){ try{ window.buildCardsCache(); }catch(e){} }
        }
        var cache = (window.cardsCache || []).slice();
        var useAr = isArabic();
        var res = cache.filter(function(c){
          var nm = useAr ? (c.nameAr||'') : (c.nameEn||c.nameAr||'');
          return nm.toLowerCase().includes(q.toLowerCase());
        });

        if(res.length === 1){
          searchSuggest && (searchSuggest.style.display='none');
          searchMsg && (searchMsg.style.display='none');
          if(window.focusCardById){ window.focusCardById(res[0].id); }
        }else if(res.length > 1){
          if(window.showSuggestions){ window.showSuggestions(q); }
        }else{
          showNoResultMessage(q);
        }
      }

      // أثناء الكتابة: اقتراحات + إن لا يوجد اقتراح نعرض الرسالة
      searchInput.addEventListener('input', function(){
        var q = (searchInput.value || '').trim();
        if(!q){
          searchSuggest && (searchSuggest.style.display='none');
          searchMsg && (searchMsg.style.display='none');
          return;
        }
        if(window.showSuggestions){
          window.showSuggestions(q);
          setTimeout(function(){
            var hasItems = searchSuggest && searchSuggest.style.display !== 'none' && searchSuggest.children.length > 0;
            if(!hasItems){ showNoResultMessage(q); }
          }, 0);
        }else{
          showNoResultMessage(q);
        }
      });
      searchBtn.addEventListener('click', runSearchStories);
      searchInput.addEventListener('keydown', function(e){
        if(e.key === 'Enter'){ runSearchStories(); }
      });

      
      // بعد تحميل كل شيء: لو دخلنا بـ #hash نبدأ من الأعلى
      if (location.hash){
        history.replaceState(null,'',location.pathname+location.search);
        window.scrollTo({top:0, behavior:'instant'});
      }

      // إعادة بناء كاش البحث بعد قليل
      setTimeout(rebuildCache, 100);
    });
  </script>
</body>
</html>

<?php include 'footer.php'; ?>
