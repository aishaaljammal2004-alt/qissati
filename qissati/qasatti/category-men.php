<?php include "db.php"; ?>
<?php 
$activePage = 'category-men';
include 'header.php';
include 'search.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title data-ar="قصتي |تصنيف: رجال" data-en="Qissati | Men">قصتي | تصنيف: رجال</title>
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
  <link rel="stylesheet" href="style.css?v=23" />
</head>
<body data-page="category-men.php" id="top">
  <section class="stats" id="menStats">
    <div class="stats-inner">
      <p class="stats-line">
        <strong data-ar="عدد الرجال الذين قُتلوا: " data-en="Number of men who were killed: "></strong>
        <strong><span id="menCount" data-target="28543">28,543</span></strong>
      </p>
    </div>
  </section>

  <main class="container">
    <h3 class="section-title2" data-ar="قصص الرجال" data-en="Men’s stories">قصص الرجال</h3>

    <section class="stories" id="catList">

      <article class="story-card-cta" id="fouad-alhossari">
        <div>
          <h3 class="story-title-cta"
            data-ar="فؤاد محمد الحصري"
            data-en="Fouad Mohammed Al-Hossari"></h3>
          <p class="story-text-cta"
            data-ar="مواليد ٢٠٠٢/١٠/٢١ (٢٣ عامًا). الابن البكر للعائلة وأكبر إخوتِه. تخرّج عام ٢٠٢٤ من كلية تطوير البرمجيات في الجامعة الإسلامية – غزة. صاحب خُلق رفيع وأدب جم، حافظ لكتاب الله. محب لكرة القدم ومن عشّاق ريال مدريد. كان يحلم بالعمل في تخصّصه، وإكمال الدراسات العليا، وبحياة طبيعية بعيدًا عن الحرب."
            data-en="Born on 21/10/2002 (23 years old), he was the eldest son in his family. He graduated in 2024 from the Faculty of Software Development at the Islamic University of Gaza. Known for his high morals and refined manners, he was a memorizer of the Holy Qur’an, a football enthusiast, and a devoted Real Madrid fan. He dreamed of working in his field, pursuing higher studies, and living a normal life away from the war.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٩/٩"
            data-en="Date of Martyrdom: 9/9/2025"></p>
        </div>
        <img src="../imgs/fouad.jpeg" alt="Fouad Mohammed Al-Hossari" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="bashar">
        <div>
          <h3 class="story-title-cta"
            data-ar="بشار طلال القصاص"
            data-en="Bashar Talal Al-Qassas"></h3>
          <p class="story-text-cta"
            data-ar="كتب صديقه: ترك في قلوبنا أثرًا لا يمحى، كان رمزًا للحب والعطف خاصةً تجاه عائلته وأصدقائه حيث كان يفيض عليهم بحنانه وطيبته، كان حبيبًا لعائلته ولأصدقائه، سندًا لهم في كل الأوقات، ومصدرًا للسعادة والبهجة فيهم. تميز بشار بكرمٍ نادر، ليس فقط في العطاء المادي، بل في كرم الأخلاق والمشاعر كان يزرع البسمة في وجوه من حوله، ويُشعرهم بالأمان والمحبة، طيبته وحنانه كانا يغمران كل من عرفه، مما جعله شخصًا استثنائيًا في حياته، ترك بصمة لا تُمحى بصفاته النبيلة، يتردد في قلبي صدى إنسان نادر، شخص أضاء حياة من حوله بدفء روحه وعطائه، أتخيل بشار، بقلبه الكبير، كان السند والعون لأصدقائه وعائلته، يزرع البسمة أينما حلّ، ويُشعر من حوله بالأمان والمحبة طيبته كانت تفيض، وحنانه كان يغمر كل من عرفه مثل هذه النفوس الطيبة تترك فراغًا عميقًا برحيلها، لكن ذكراها تبقى حية في قلوب محبيها، رحل بشار، ولكن ذكراه ستظل حية في قلوبنا، نستلهم منها قيم الحب والعطاء والكرم."
            data-en="His friend wrote: He left an indelible mark on our hearts, a symbol of love and compassion, especially toward his family and friends, upon whom he showered kindness and warmth. Bashar was deeply loved by his family and friends; a pillar of support in all times, and a source of joy and happiness for everyone around him. He was distinguished by a rare generosity, not only in material giving but in his noble manners and emotions. He brought smiles to faces, spreading comfort and love wherever he went. His kindness and tenderness touched everyone who knew him, making him an exceptional person whose noble character left an unforgettable impression. I still feel the echo of a rare soul, a man who illuminated the lives of those around him with the warmth of his spirit and his giving heart. Bashar was a steadfast friend and a devoted son and brother, always bringing joy and safety to others. Such pure souls leave behind a deep emptiness when they depart, yet their memory remains alive in the hearts of those who loved them, inspiring us with the values of love, generosity, and kindness.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ۲۰۲٤/١۲/٧"
            data-en="Date of Martyrdom: 7/12/2024"></p>
        </div>
        <img src="../imgs/bashar.jpeg" alt="Bashar Talal Al-Qassas" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="osama-alhasri" >
        <div>
          <h3 class="story-title-cta"
            data-ar="أسامة محمد الحصري"
            data-en="Osama Mohammed Al-Hossari"></h3>
          <p class="story-text-cta"
            data-ar="مواليد ٢٠٠٩/٨/١٩ (١٦ عاماً). أصغر العائلة (آخر العنقود)، تحمّل مسؤولية البيت صغيرًا وساعد والديه. عمل في التجارة خلال الحرب وكان فخورًا بذلك ويحلم أن يصبح تاجرًا كبيرًا. نشيط وذكي ومرح يُدخل السرور على من حوله."
            data-en="Born on 19/8/2009 (16 years old). The youngest of the family, he took on responsibilities at an early age and helped his parents with dedication. During the war, he worked in trade and was proud of it, dreaming of becoming a successful businessman one day. Energetic, intelligent, and cheerful, he brought joy and positivity to everyone around him.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٩/٩"
            data-en="Date of Martyrdom: 9/9/2025"></p>
        </div>
        <img src="../imgs/osama.jpeg" alt="Osama Mohammed Al-Hossari" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="mohammed-tareq">
        <div>
          <h3 class="story-title-cta"
            data-ar="محمد طارق أحمد"
            data-en="Mohammed Tareq Ahmed"></h3>
          <p class="story-text-cta"
            data-ar="مواليد ٢٠٠٥/١١/١. كان يحلم بالسفر والدراسة وصناعة مستقبل مليء بالأمل. عُرف بوفائه وإخلاصه، والصاحب الصادق الذي أحبه الجميع، اجتماعي وخلوق وترك أثرًا طيبًا في قلوب من عرفوه."
            data-en="Born on 1/11/2005. Dreamed of traveling, studying, and building a hopeful future. Known for loyalty and sincerity—a genuine friend loved by many; sociable, well-mannered, and left a kind mark on all who knew him.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ۲۰۲٤/١١/١۲"
            data-en="Date of Martyrdom: 12/11/2024"></p>
        </div>
        <img src="../imgs/mohammedT.jpeg" alt="Mohammed Tareq Ahmed" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="mohammed-qreiqa">
        <div>
          <h3 class="story-title-cta"
            data-ar="محمد محمد قريقع"
            data-en="Mohammed Mohammed Qreiqea"></h3>
          <p class="story-text-cta"
            data-ar="ابن غزة المولود في ١٩٩٤، نشأ في أزقتها حاملاً في قلبه حب الكلمة وعدسة الحقيقة. كان ودودًا مع الجميع، خفيف الظل، واسع الابتسامة، إذا تحدّث أنصت له الجميع، وإذا حضر شعر المحيطون به بالطمأنينة. أحبّ الناس وأحبّوه، وكان بارًّا بعائلته، قريبًا من زملائه، وفيًا لأصدقائه. لم يكن مجرّد صحفي؛ كان شاهدًا على جراح غزة، ينقل للعالم صدى الصواريخ وبكاء الأطفال وأحلام البيوت المهدّمة. عام تاريخ الاستشهاد: ۲۰۲٤ ترك في قلبه جرحًا لا يندمل، حين فقد والدته قرب مستشفى الشفاء. رحلت فجأة، ليبقى ألم الفقد رفيق روحه، يدفعه أكثر لإيصال الحقيقة. وفي تلك الفترة، اضطرّت زوجته وأطفاله للنزوح بينما بقي في الميدان. وطوال شهور، كان اللقاء حلمًا مؤجلاً، حتى جاء يناير تاريخ الاستشهاد: ۲۰۲٥، حيث التقوا أخيرًا بعد غياب طويل. الاحتلال لم يُعجبه هذا الصوت، فقرر إسكاته. وفي ١۰ أغسطس ۲۰۲٥، وأثناء تغطيته أمام مستشفى الشفاء، استهدفته الغارات الإسرائيلية فسقط شهيدًا، تاركًا خلفه إرثًا من المصداقية والشجاعة."
            data-en="A son of Gaza, born in 1994, he grew up in its streets carrying within him a love for words and the lens of truth. Kind-hearted, light-spirited, and always smiling, he brought comfort to everyone around him. Deeply devoted to his family and loyal to his friends, he was more than just a journalist, he was a witness to Gaza’s wounds, conveying to the world the echoes of explosions, the cries of children, and the dreams buried beneath the rubble. In 2024, he lost his mother near Al-Shifa Hospital, a loss that left a scar on his heart but strengthened his resolve to deliver the truth. While his wife and children were displaced, he remained in the field, determined to keep reporting. In January 2025, he was finally reunited with his family after months apart, but the occupation silenced his voice soon after. On August 10, 2025, during his coverage in front of Al-Shifa Hospital, Israeli airstrikes took his life, leaving behind a legacy of courage, integrity, and unwavering dedication to truth.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ۲۰۲٥/۸/۱۰"
            data-en="Date of Martyrdom: 10/8/2025"></p>
        </div>
        <img src="../imgs/mohammed.jpeg" alt="Mohammed Qreiqea" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="bilal-alhasri">
        <div>
          <h3 class="story-title-cta"
              data-ar="بلال محمد الحصري"
              data-en="Bilal Mohammed Al-Hossari"></h3>
          <p class="story-text-cta"
             data-ar="مواليد ۲۰۰۸/٣/۲ (١٧ عامًا). طالب توجيهي طموح وحافظ لكتاب الله، حلم أن يصبح مهندسًا ومن الأوائل في الوطن، محبوب بخلقه وطيبته."
             data-en="Born 2/3/2008 (17 years old). An ambitious senior student and memorizer of the Qur’an; dreamed of becoming an engineer and among the top in the nation—loved for his character and kindness.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٩/٩"
            data-en="Date of Martyrdom: 9/9/2025"></p>
        </div>
        <img src="../imgs/belal.jpeg" alt="Bilal Mohammed Al-Hossari" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="mohammed-ayman-albatsh">
        <div>
          <h3 class="story-title-cta"
            data-ar="محمد أيمن البطش"
            data-en="Mohammed Ayman Al-Batsh"></h3>
          <p class="story-text-cta"
            data-ar="محمد كان لقبه (أبو مالك)، استشهد ونفسه بشاي نعناع، كان مطيعاً ومرحًا، يحب المزاح مع الجميع ولا يحب أن يعاند أحدًا ، قد نزح من بيته في الحادي عشر من ابريل الماضي دون رجعة إليه، في يوم استشهاده كان يقول إنه يشعر بالنعس، وهو بحاجة إلى الراحة ؛ بعدها بعشر دقائق ، نام نومته الأبدية وقد ارتاح من هذه الدنيا وترك خلفه أحبة يتحسرون عليه كل يوم."
            data-en="Mohammad, known by his nickname (Abu Malik), was martyred while craving a cup of mint tea. He was obedient, cheerful, and loved to joke with everyone, never liking to argue with anyone. He had been displaced from his home on April 11 and never returned. On the day of his martyrdom, he said he felt sleepy and needed some rest; ten minutes later, he fell into his eternal sleep, finally resting from this world and leaving behind loved ones who mourn him every day.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٤/٢٧"
            data-en="Martyrdom Date: 27/4/2025"></p>
        </div>
        <img src="../imgs/mohammedAY.jpeg" alt="Mohammed Ayman Al-Batsh" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="bilal-baraka">
        <div>
          <h3 class="story-title-cta"
              data-ar="بلال محمد بركة"
              data-en="Bilal Mohammed Baraka"></h3>
          <p class="story-text-cta"
             data-ar="كتبت ابنة أخته: خالي بلال، الناس كلها كانت تحبه وتعزه، وفراقه ترك جرحًا كبيرًا في قلوبنا. كل واحد زعل عليه لأنه كان طيب القلب وأصيل، وكان دائمًا محل ثقة وسند للجميع. رحيله كان صدمة كبيرة، ولم يكن أحد يتوقع أنه سيتركنا بهذه السرعة. رغم كل الحزن، ستظل ذكراك باقية بيننا، ومحبتك لن تموت أبدًا. الله يرحمك ويجعل مثواك الجنة، ويصبرنا على فراقك."
             data-en="Written by his niece: Uncle Bilal, everyone loved and respected you, and your departure left a deep wound in our hearts. You were kind-hearted, genuine, and always someone everyone could trust and rely on. Your passing was a huge shock that no one expected, and it’s still hard to believe you’re gone so soon. We will always remember you with love, and your memory will live forever in our hearts. May God have mercy on you, grant you paradise, and give us patience to bear your loss.">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ۲۰۲٥/۸/۲۱"
            data-en="Date of martyrdom: 21/8/2025"></p>
        </div>
        <img src="../imgs/belalB.jpeg" alt="Bilal Mohammed Baraka" loading="lazy" onerror="this.style.display='none'">
      </article>

      <article class="story-card-cta" id="zaher-albayoumi">
        <div>
          <h3 class="story-title-cta"
            data-ar="زاهر عبد الحميد البيومي"
            data-en="Zaher Abdelhameed Al-Bayoumi"></h3>
          <p class="story-text-cta"
            data-ar="كتب ابنه: صاحب الوجه البشوش دائمًا والقلب الحنون، عمره ما فكر يجي على أحد ولا يضر الناس. طوال فترة الحرب كان قائمًا على خدمة الناس، من استقبال الزوار في البيت ومساعدة المحتاجين، ميّ مالحة وشغّلات كثيرة. رغم الخوف وكل ما حصل خلال حرب الإبادة التي عشناها، قرر أن يترك الدنيا كلها ليشتري الآخرة. لا أنسى ليلة الاستهداف، هذا الكلام كان الساعة العاشرة صباحًا. يومها، عمي اللي استشهد عنا كان يريد الخروج خوفًا علينا، فحكاله أبي الله يرحمه بالحرف الواحد جملة عمري ما بنساها: (اللي يصير عليّ وعلى ولادي، يصير عليك)."
            data-en="Written by his son: He always had a cheerful face and a kind heart. He never thought of hurting anyone or causing harm. Throughout the war, he dedicated himself to helping others — welcoming guests into our home, assisting those in need, fetching salty water, and doing countless good deeds. Despite the fear and everything we went through during the genocide, he chose to leave this world for the sake of the Hereafter. I will never forget the night of the strike — it was around ten in the morning. That day, my uncle, who was martyred with us, wanted to leave out of fear for our safety. My father, may God have mercy on him, told him words I will never forget: (Whatever happens to me and my children, let it happen to you as well).">
          </p>
          <p class="story-date-cta"
            data-ar="تاريخ الاستشهاد: ۲۰۲٤/١۲/١۰"
            data-en="Date of martyrdom: 10/12/2024"></p>
        </div>
        <img src="../imgs/zaher.jpeg" alt="Zaher Abdelhameed Al-Bayoumi" loading="lazy" onerror="this.style.display='none'">
      </article>
    </section>
    <div class="add-martyr-categories">
      <a class="add-martyr-btn-cta" href="addMartyr.php?cat=men"
         data-ar="＋ إضافة شهيد"
         data-en="+ Add martyr">
        ＋ إضافة شهيد
      </a>

      <a class="view-more-btn2" href="#" id="viewMoreStoriesBtn"
        data-ar="عرض المزيد" data-en="View More"></a>
    </div>
  </main>
  <button class="to-top" id="toTop" title="إلى الأعلى" aria-label="إلى الأعلى">↑</button>

  <script src="translator.js?v=3"></script>
  <script src="script.js?v=23" defer></script>
  <script>
    document.addEventListener('click', (e)=>{
      const t = e.target.closest('.has-caret.toggle-dd');
      if(!t) return;
      e.preventDefault();
      document.querySelectorAll('.dropdown').forEach(d=>d.classList.remove('open'));
      const dd = document.getElementById('dd-'+t.getAttribute('data-dd'));
      if(dd) dd.classList.toggle('open');
    });

    function animateMenCount(){
      var el = document.getElementById('menCount');
      if(!el) return;
      var target = parseInt(el.getAttribute('data-target'), 10) || 28543;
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

    document.addEventListener('DOMContentLoaded', function(){
      if (window.applyManualI18n) applyManualI18n();
      if (window.initGlobalSearch) {
        initGlobalSearch({
          scope: 'men',
          suggestWithinPage: true,
          navigateOnPick: true
        });
      }
      var stats = document.getElementById('menStats');
      if('IntersectionObserver' in window && stats){
        var io = new IntersectionObserver(function(es){
          es.forEach(e=>{ if(e.isIntersecting){ animateMenCount(); io.disconnect(); }});
        }, {threshold:.3});
        io.observe(stats);
      }else{
        animateMenCount();
      }
      try{
        var raw = localStorage.getItem('q_user_martyrs'); var arr = raw?JSON.parse(raw):[];
        var list = arr.filter(m => (m.category||'') === 'men');
        if(list.length){
          var sec = document.getElementById('catList');
          var lang = document.documentElement.lang || 'ar';
          list.forEach(function(m){
            if(document.getElementById(m.id)) return;
            var nameAr = m.nameAr || m.nameEn || '';
            var nameEn = m.nameEn || m.nameAr || '';
            var storyAr = m.storyAr || m.storyEn || '';
            var storyEn = m.storyEn || m.storyAr || '';
            var img  = m.imgDataURL || '../imgs/placeholder.jpg';
            var date = m.dateISO || '';

            var el = document.createElement('article');
            el.className = 'story-card'; el.id = m.id;
            el.innerHTML = `
              <img src="${img}" alt="${nameEn||nameAr}" loading="lazy" onerror="this.style.display='none'">
              <div>
                <h3 class="story-title" data-ar="${nameAr}" data-en="${nameEn}">${lang==='ar'?nameAr:nameEn}</h3>
                <p class="story-text"  data-ar="${storyAr}" data-en="${storyEn}">${lang==='ar'?storyAr:storyEn}</p>
                <p class="story-date"  data-date="${date}" data-prefix-ar="تاريخ الاستشهاد: " data-prefix-en="Date: "></p>
              </div>`;
            sec.appendChild(el);
          });
          if (window.applyManualI18n) applyManualI18n();
          if (window.buildCardsCache) buildCardsCache();
        }
      }catch(e){}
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
