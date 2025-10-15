<?php include "db.php"; ?>
<?php 
$activePage = 'category-elderly';
include 'header.php';
include 'search.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title data-ar="قصتي |تصنيف: كبار السن" data-en="Qissati | Elderly">قصتي | كبار السن</title>

  <!-- ثبّت اللغة مبكرًا لمنع القفزة -->
  <script>
    (function(){
      try{
        var lang = localStorage.getItem('q_lang') || 'ar';
        document.documentElement.lang = lang;
        document.documentElement.dir  = (lang==='ar'?'rtl':'ltr');
      }catch(e){}
    })();
  </script>

  <!-- خطوط + CSS العام -->
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800;900&family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=8" />
</head>
<body data-page="category-elderly.php" id="top">

  <main class="container">
    <!-- العداد -->
    <section class="stats" id="elderlyStats">
      <div class="stats-inner">
        <p class="stats-line">
          <strong data-ar="أكثر من" data-en="More than">أكثر من</strong>
          <strong><span id="elderlyCount" data-target="5122">5,122</span></strong>
          <strong data-ar="شهيد من كبار السن" data-en="elderly martyrs">شهيد من كبار السن</strong>
        </p>
      </div>
    </section>

    <br>
    <h3 class="section-title2" data-ar="شهداؤنا من كبار السن" data-en="Our elderly martyrs">شهداؤنا من كبار السن</h3>

    <!-- قصص كبار السن (لم يتم تغيير النصوص) -->
    <section class="stories" id="catList">
      <article class="story-card-cta" id="naeem-baroud">
        <div>
          <h3 class="story-title-cta"
              data-ar="نعيم سلمان بارود"
              data-en="Naeem Salman Baroud"></h3>
          <p class="story-text-cta"
             data-ar="بروفيسور الجغرافيا والعميد السابق لكلية الآداب في الجامعة الإسلامية، وُلد في مخيم الشاطئ سنة ١٩٦٢، علِمَ الله تعلّقه الشديد بعائلته وأهل بيته ومنزله والمخيم، فشاء له سُبحانَه أن يَستشهِد فِي نفس المَنزل الذي وُلِد فيه ، صدَق الله فصدّقه. شَهِدَت له سِيرته ومَسيرَتَه، فكُلُ مَن عَرِفه شهِد بأنّه رجُلٌ مِن أَهل الله وأتقيائِه، رجلٌ مِن زمنِ الصّحابة، كان قلبهُ عامراً بالإيمان وحُبِّ الله، فطَلبَ الشّهادةَ من ربِّهِ صادقًا مُحِبَّاً للِقائِه، وما كان الله ليترَكه يتجرع مرارةَ هذِه الحرب ولَوعَةُ الفَقد، فاصطفاهُ نِعم الاصطفاء ومَنّ عليه بحُسن الخاتمة. كان الدكتور نعيم نِعم الزّوج ونِعم الأبِ الحنون ونِعمَ المُرَبّي، ونُشهد الله أنه أدّى الأمانة، وأحسن التّربية، فلم نعهد منه إلا ارتياد المساجد بل كانَ حريصاً على الحُضورِ مُبَكّراً قبل موعد الصلاة وقراءة القرآن وقيام الليل."
             data-en="a professor of geography and the former dean of the Faculty of Arts at the Islamic University. Born in Al-Shati refugee camp in 1962, he had a deep attachment to his family, home, and neighborhood. It was as if God, in His wisdom, chose to grant him martyrdom in the very house where he was born, indeed, he was truthful with God, and God was truthful with him. His life and journey spoke for themselves; everyone who knew him testified that he was a man of faith, piety, and sincerity, a man who resembled the companions of the Prophet in his humility and devotion. His heart was filled with love for God, and he sincerely longed for martyrdom and to meet his Creator. God, in His mercy, spared him the bitterness of war and the pain of loss, and chose him for the most honorable ending. Dr. Naeem was a devoted husband, a loving father, and a wise mentor. We bear witness before God that he fulfilled his duty, raised his children well, and lived a life devoted to worship, attending the mosque early, reciting the Qur’an, and praying at night.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ٢٠٢٣/١٠/٢٥"
            data-en="Date of Martyrdom: 25/10/2023"
            ></p>
        </div>
        <img src="../imgs/naeam.jpeg" alt="نعيم سلمان بارود" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="fawzi-abu-samra">
        <div>
          <h3 class="story-title-cta"
              data-ar="فوزي محمد أبو سمرة"
              data-en="Fawzi Mohammed Abu Samra"></h3>
          <p class="story-text-cta"
             data-ar="كتبت ابنته: أبي الشهيد… ما كنت بس أب، كنت الحضن الدافئ، والسند اللي ما يوم اهتز، والوجه البشوش اللي دايمًا بيزرع فينا الطمأنينة. كنت تمشي بين الناس، والكل يشهد بأخلاقك، بتواضعك، بكلامك الطيب اللي عمره ما جرح حدا. كنت تحب الخير وتزرعه وين ما رحت، تساعد بصمت، وتبتسم حتى لو تعبتك الدنيا. كل من عرفك دعا لك، لأنك زرعت أثرًا طيبًا ما بينمحي. واليوم بعد رحيلك، صارت الدنيا ناقصة، بس عزائي إنك رحلت شهيدًا، رحلت وأنت بتدافع عنّا، عن أرضك، عن كرامتك."
             data-en="His daughter wrote: My martyred father… you were more than just a dad, you were our warm embrace, our steady support, and the smiling face that always filled our hearts with peace. You walked among people with humility and grace; everyone testified to your good manners, your kindness, and your gentle words that never hurt anyone. You loved doing good and spread it wherever you went, helping others quietly and smiling even when life was hard. Everyone who knew you prayed for you, because you left behind a trace of goodness that will never fade. And now, after your passing, life feels incomplete, but my comfort lies in knowing that you left as a martyr, defending us, your land, and your dignity.">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ٢٠٢٥/٧/١"
            data-en="Date of Martyrdom: 1/7/2025"></p>
        </div>
        <img src="../imgs/fozy.jpeg" alt="فوزي محمد أبو سمرة" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="khadra">
        <div>
          <h3 class="story-title-cta"
              data-ar="خضرة سليم الحرازين"
              data-en="Khadra Saleem Al-Harazeen"></h3>
          <p class="story-text-cta"
             data-ar="أو كما تُعرف (بركة الحارة)، حاجة طيبة كفيفة لم تبخل على أحد بلسانها الطيب وعطائها ومساعدتها بما تستطيع، كان قلبها طيب أحبت الجميع وأحبوها، ورغم عجزها إلا أنها رفضت النزوح وفضلت البقاء في غزة. أطلق الاحتلال النار على الحاجة خضرة وأعدمها ميدانيًا في حي الشجاعية دون أن يكترث لسنها أو عجزها."
             data-en="Also known as (Barakat Al-Hara), Hajjah Khadra was a kind blind woman who never withheld her kind words, generosity, or help from anyone. She had a pure heart, loved everyone, and was deeply loved in return. Despite her disability, she refused to flee and chose to stay in Gaza. The occupation forces shot and executed Hajjah Khadra in Al-Shuja’iya neighborhood, showing no regard for her age or disability.">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ٢٠٢٣/١٢/٢٣"
            data-en="Date of Martyrdom: 23/12/2023"></p>
        </div>
        <img src="../imgs/khadra.jpg" alt="خضرة سليم الحرازين" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="um sidqi">
        <div>
          <h3 class="story-title-cta"
              data-ar="أم صدقي برهوم"
              data-en="Um Sidqi Barhoum"></h3>
          <p class="story-text-cta"
             data-ar="الحاجة الصابرة المحتسبة، أم الشهداء وجدة الشهداء، قبل يوم من استشهادها ودعت ابنها إبراهيم شهيدًا وقبل تسع سنوات استشهد ابنها الأول محمد، وفقدت ثلاثة من أحفادها في هذا العدوان وهم علي ويحيى وإبراهيم، حتى التحقت بهم شهيدة. كانت بركة العائلة وكبيرتها، كان الجميع يُحب مجالستها وحديثها لِطيب لسانها ودعائها الدائم بالخير."
             data-en="The patient and faithful mother, known as the Mother and Grandmother of Martyrs, bid farewell to her son Ibrahim just one day before her own martyrdom. Nine years earlier, she had lost her first son, Muhammad, and in this recent aggression, three of her grandchildren, Ali, Yahya, and Ibrahim, were also martyred. Soon after, she joined them in heaven. She was the blessing and elder of her family; everyone loved her company and her gentle words, always accompanied by prayers for goodness and peace.">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ٢٠٢٣/١٠/٢٤"
            data-en="Date of Martyrdom: 24/10/2023"></p>
        </div>
        <img src="../imgs/um-sidqi.jpg" alt="أم صدقي برهوم" loading="lazy" onerror="this.style.display='none'">
      </article>
    </section>

    <!-- زر إضافة (بنفس سلوك الرئيسية) -->
    <div class="add-martyr-categories">
      <a class="add-martyr-btn-cta" id="addElderlyBtn"
         href="addMartyr.php?cat=elderly"
         data-ar="＋ إضافة شهيد"
         data-en="+ Add Martyr">
         ＋ إضافة شهيد
      </a>

      <a class="view-more-btn2" href="#" id="viewMoreStoriesBtn"
        data-ar="عرض المزيد" data-en="View More"></a>
    </div>

    
  </main>

  <!-- زر للأعلى -->
  <button class="to-top" id="toTop" title="إلى الأعلى" aria-label="إلى الأعلى">↑</button>

  <!-- سكربتات عامة (تضمن الترجمة اليدوية + البحث الشامل + تأثير زر الإضافة) -->
  <script src="translator.js?v=6"></script>
  <script src="script.js?v=14" defer></script>

  <script>
    // فتح/غلق القوائم المنسدلة في المنيو
    document.addEventListener('click', (e)=>{
      const t = e.target.closest('.has-caret.toggle-dd');
      if(!t) return;
      e.preventDefault();
      document.querySelectorAll('.dropdown').forEach(d=>d.classList.remove('open'));
      const dd = document.getElementById('dd-'+t.getAttribute('data-dd'));
      if(dd) dd.classList.toggle('open');
    });

    // عدّاد كبار السن حسب اللغة
    function animateElderlyCount(){
      var el = document.getElementById('elderlyCount');
      if(!el) return;
      var target = parseInt(el.getAttribute('data-target'), 10) || 5122;
      var start  = performance.now();
      var lang   = document.documentElement.lang || 'ar';
      function step(now){
        var t = Math.min(1, (now - start)/1600);
        var eased = 1 - Math.pow(1 - t, 3);
        var val = Math.floor(target * eased);
        el.textContent = val.toLocaleString(lang==='ar'?'ar-EG':'en-US');
        if(t < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    }

    // تأثير "القرب" لزر الإضافة (كما في الرئيسية)
    document.addEventListener('mousemove', (e)=>{
      const btn = document.getElementById('addElderlyBtn');
      if(!btn) return;
      const r = btn.getBoundingClientRect();
      const cx = r.left + r.width/2, cy = r.top + r.height/2;
      const dist = Math.hypot(e.clientX - cx, e.clientY - cy);
      if(dist < 140) btn.classList.add('near'); else btn.classList.remove('near');
    });

    document.addEventListener('DOMContentLoaded', function(){
      // ترجم كل عناصر الصفحة يدويًا من data-ar/data-en
      if (window.applyManualI18n) applyManualI18n();

      // البحث الشامل مع اقتراحات من جميع الصفحات
      if (window.initGlobalSearch) {
        initGlobalSearch({
          scope: 'elderly',          // اسم الصفحة (لإرسال المستخدم للصفحة المناسبة)
          suggestWithinPage: true,   // اعرض اقتراحات داخل الصفحة
          navigateOnPick: true       // انتقل عند اختيار عنصر من القائمة
        });
      }

      // تشغيل عدّاد كبار السن عند الظهور
      var stats = document.getElementById('elderlyStats');
      if('IntersectionObserver' in window && stats){
        var io = new IntersectionObserver(function(es){
          es.forEach(e=>{ if(e.isIntersecting){ animateElderlyCount(); io.disconnect(); }});
        }, {threshold:.3});
        io.observe(stats);
      }else{
        animateElderlyCount();
      }

      // عرض قصص مضافة من المستخدم ضمن هذه الفئة (إن وجدت) دون المساس بالمحتوى الأصلي
      try{
        var raw = localStorage.getItem('q_user_martyrs'); var arr = raw?JSON.parse(raw):[];
        var list = arr.filter(m => (m.category||'') === 'elderly');
        if(list.length){
          var sec = document.getElementById('catList');
          var lang = document.documentElement.lang || 'ar';
          list.forEach(function(m){
            if(document.getElementById(m.id)) return; // لا تكرار
            var nameAr = m.name_ar || m.nameAr || m.nameEn || '';
            var nameEn = m.name_en || m.nameEn || m.nameAr || '';
            var storyAr = m.story_ar || m.storyAr || m.storyEn || '';
            var storyEn = m.story_en || m.storyEn || m.storyAr || '';
            var img  = m.img || m.imgDataURL || '../imgs/placeholder.jpg';
            var date = m.date || m.dateISO || '';

            var el = document.createElement('article');
            el.className = 'story-card'; el.id = m.id;
            el.innerHTML = `
              <img src="${img}" alt="${nameEn||nameAr}" loading="lazy" onerror="this.style.display='none'">
              <div>
                <h3 class="story-title" data-ar="${nameAr}" data-en="${nameEn}">${lang==='ar'?nameAr:nameEn}</h3>
                <p class="story-text"  data-ar="${storyAr}" data-en="${storyEn}">${lang==='ar'?storyAr:storyEn}</p>
                <p class="story-date"  data-date="${date}" data-prefix-ar="تاريخ الاستشهاد: " data-prefix-en="Date of martyrdom: "></p>
              </div>`;
            sec.appendChild(el);
          });
          if (window.applyManualI18n) applyManualI18n();
          if (window.buildCardsCache) buildCardsCache(); // لتحديث الكاش الخاص بالبحث داخل الصفحة
        }
      }catch(e){}
    });

    // تغيير اللغة من المنيو (يبقى ثابتًا عبر كل الصفحات)
    document.addEventListener('click', (e)=>{
      const a = e.target.closest('#dd-lang a[data-lang]');
      if(!a) return;
      e.preventDefault();
      const lang = a.getAttribute('data-lang');
      try{ localStorage.setItem('q_lang', lang); }catch(e){}
      document.documentElement.lang = lang;
      document.documentElement.dir  = (lang==='ar'?'rtl':'ltr');
      if (window.applyManualI18n) applyManualI18n();
      // تحديث تنسيق الأرقام/التاريخ بعد تبديل اللغة
      if (window.refreshAllDates) refreshAllDates();
    });

    document.addEventListener('DOMContentLoaded', function() {
    // جميع القصص (الكروت)
    const stories = document.querySelectorAll('.story-card-cta');
    const btn = document.getElementById('viewMoreStoriesBtn');

    const initialCount = 3; // عدد القصص المعروضة أولاً
    const totalCount = stories.length; // العدد الكلي للقصص

    // إخفاء القصص بعد أول 3
    stories.forEach((story, index) => {
      if (index >= initialCount) {
        story.style.display = 'none';
      }
    });

    // عند الضغط على "عرض المزيد"
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      stories.forEach(story => {
        story.style.display = 'flex';
      });
      btn.style.display = 'none'; // إخفاء الزر بعد العرض
    });
  });
  </script>
</body>
</html>

<?php include 'footer.php'; ?>
