<?php include "db.php"; ?>

<?php
$activePage = 'category-children';
include 'header.php';
include 'search.php';
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title data-ar="قصتي |تصنيف: أطفال" data-en="Qissati | Childrens">قصتي | تصنيف: أطفال</title>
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
  <link rel="stylesheet" href="style.css?v=21" />
</head>

<body data-page="category-children.php" id="top">

  <section class="stats" id="childrenStats">
    <div class="stats-inner">
      <p class="stats-line">
        <strong data-ar="عدد الأطفال الذين قُتلوا: " data-en="Number of children who were killed: "></strong>
        <strong><span id="childrenCount" data-target="14500">14,500</span></strong>
      </p>
    </div>
  </section>

  <main class="container">
    <h3 class="section-title2" data-ar="قصص الأطفال" data-en="Children’s stories">قصص الأطفال</h3>

    <section class="stories" id="catList">
      <article class="story-card-cta" id="hind-rajab"
               data-name-ar="هند رجب حمادة"
               data-name-en="Hind Rajab Hamadah">
        <div>
          <h3 class="story-title-cta" data-ar="هند رجب حمادة" data-en="Hind Rajab Hamadah"></h3>
          <p class="story-text-cta"
             data-ar="طفلة فلسطينية بلغت من العمر ست أعوام. قبل استشهادها، ضجّ العالم بقصتها المأساوية، حيث قتلها الاحتلال بدمٍ بارد أثناء تواجدها مع أفراد عائلتها في سيارة في حي تل الهوا غرب غزة. اغتال الاحتلال أفراد عائلتها الذين كانوا معها في السيارة، بينما بقيت هي حيّة، واتصلت بعناصر الهلال الأحمر وقالت إنها التي بقيت حية بينهم، وطلبت إنقاذها. حاول أفراد الهلال الأحمر إعادة الاتصال، وتبيَّن أن هند، ما زالت على قيد الحياة. كما استمر عمها في التواصل معها وحاول تهدئتها بأن سيارة الإسعاف في طريقها لإجلائها. في مهمة مستعجلة، توجه طاقم من الهلال الأحمر بتنسيق من خلال الارتباط الفلسطيني من أجل إنقاذها، لكن انقطع الاتصال مع الطاقم بعد ساعات من إنطلاقه لإنقاذ الطفلة هند، وبقيت مفقودة ومصيرها غير معروف لأكثر من ١٠ أيام، قبل اكتشاف استشهادها وقتلها، مع طاقم الإسعاف وكل من في السيارة."
             data-en="A six-year-old Palestinian girl. Before her martyrdom, the world was shaken by her tragic story: she was cold-bloodedly killed by the occupation while she was in a car with her family in Tel al-Hawa neighborhood, west of Gaza. The occupation assassinated her family members who were with her in the car, while she remained alive and contacted the Red Crescent, saying that she was the only survivor and asking for help. The Red Crescent personnel tried to call her back and confirmed that Hind was still alive. Her uncle also kept in touch, trying to reassure her that the ambulance was on its way. In an urgent mission, a Red Crescent team coordinated with the Palestinian liaison to rescue her, but contact with the team was lost hours after they set out. Hind remained missing, her fate unknown, for more than ten days before it was discovered that she had been martyred along with the ambulance crew and everyone in the car.">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ۲۰۲٤/١/۲۹"
             data-en="Date of Martyrdom: 29/1/2024">
          </p>
        </div>
        <img src="../imgs/hind.jpeg" alt="Hind Rajab Hamadah">
      </article>

      <article class="story-card-cta" id="yousef-abu-mousa"
               data-name-ar="يوسف أبو موسى"
               data-name-en="Yousef Abu Mousa">
        <div>
          <h3 class="story-title-cta" data-ar="يوسف أبو موسى" data-en="Yousef Abu Mousa"></h3>
          <p class="story-text-cta"
             data-ar="الطفل الشهيد يوسف الذي بلغ من العمر سبع سنوات الذي استشهد أول أيام الحرب القاهرة والغاشمة والذي اشتهر بصرخات والدته وهي تبحث عنه بين الشهداء والمصابين (يوسف شعره كيرلي وأبيضاني وحلو). قال والد الطفل يوسف، (الطبيب محمد حميد أبو موسى)، إن لحظات البحث عن طفله يوسف بين غرف الإنعاش والطوارئ وصولاً لثلاجة الموتى، والتي كانت بمثابة صدمة ونهاية رحلة البحث، فوجد ابنه جثة هامدة وكل ما فعله أنه احتضن طفله واحتسبه عند الله شهيدًا ولم يقل سوى كلمة واحدة: (الحمد لله)."
             data-en="The martyred child Yousef, who was seven years old, was killed on the first day of the brutal and devastating war. He became widely known through the heart-wrenching cries of his mother as she searched for him among the martyrs and the wounded (Yousef had curly hair, fair skin, and a sweet face). His father, (Dr. Mohammed Humaid Abu Mousa), said that the moments he spent searching for his son from the emergency rooms and intensive care units to the morgue were filled with shock and grief. When he finally found his son’s lifeless body, he simply held him close, counted him as a martyr before God, and said only one word: (Alhamdulillah).">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ٢٠٢٣/١٠/١٥"
             data-en="Date of Martyrdom: 15/10/2023">
          </p>
        </div>
        <img src="../imgs/yousef.jpg" alt="Yousef Abu Mousa">
      </article>

      <article class="story-card-cta" id="sedra-hassouna"
               data-name-ar="سيدرا حسونة"
               data-name-en="Sedra Hassouna">
        <div>
          <h3 class="story-title-cta" data-ar="سيدرا حسونة" data-en="Sedra Hassouna"></h3>
          <p class="story-text-cta"
             data-ar="طفلة فلسطينية بلغت من العمر سبع سنوات من شمال قطاع غزة قُتلت مع عائلتها بالإضافة إلى ٦٧ - ١٠٠ آخرين، خلال سلسلة من الغارات الجوية شنها الجيش الإسرائيلي في رفح في ١٢ فبراير ٢٠٢٤. نتيجة للقصف، قُتلت سيدرا وشقيقتها التوأم وشقيقها البالغ من العمر ١٥ شهراً ووالديها وأجدادها وعمها بعد أن قصف الجيش الإسرائيلي المبنى الذي كانوا يحتمون به في رفح، حيث كانوا قد هُجروا إليه قسراً. وحظي مقتلها باهتمام كبير على وسائل التواصل الإجتماعي، حيث تداول المستخدمون صورة تظهر جثتها المشوهة. حيث تمزقت ساقاها بسبب الغارات الجوية، وتُركت جثتها الهامدة مُعلقة من أعلى نقطة في منزل مدمر. ووقعت الهجمات التي شنها الجيش الإسرائيلي خلال عملية لتحرير رهينتين كانت حماس تحتجزهما على بعد ١.٧ كم من المكان الذي قُتلت فيه عائلتها. وربطت مصادر الحكومة الإسرائيلية الغارات الجوية بعملية إنقاذ الرهينتين، عملية اليد الذهبية، واصفة الغارات الجوية بأنها تمويه أو (غطاء ناري)."
             data-en="A seven-year-old Palestinian girl from northern Gaza was killed along with her family and between 67–100 others during a series of airstrikes carried out by the Israeli army in Rafah on February 12, 2024. As a result of the bombing, Sidra, her twin sister, her 15-month-old brother, her parents, grandparents, and uncle were killed when the Israeli army struck the building where they had taken shelter after being forcibly displaced. Her death drew significant attention on social media, where users shared an image showing her mutilated body, with her legs torn apart by the airstrikes, and her lifeless body left hanging from the highest point of a destroyed house. The Israeli attacks occurred during an operation to rescue two hostages held by Hamas, approximately 1.7 km from where her family was killed. Israeli government sources linked the airstrikes to the hostage rescue operation, Operation Golden Hand, describing the strikes as a cover or (fire screen).">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ۲۰۲٤/۲/١۲"
             data-en="Date of Martyrdom: 12/2/2024">
          </p>
        </div>
        <img src="../imgs/sedra.jpg" alt="Sedra Hassouna">
      </article>

      <article class="story-card-cta" id="al-najjar-children"
               data-name-ar="أطفال عائلة النجار"
               data-name-en="Al-Najjar Children">
        <div>
          <h3 class="story-title-cta" data-ar="أطفال عائلة النجار" data-en="Al-Najjar Children"></h3>
          <p class="story-text-cta"
             data-ar="كانوا تسعة أطفال، يحيى، ركان، جبران، رسلان، ريفان، إيف، وسيدين، لقمان، سيدرا كانت تسبقهم تسعة أحلام صغيرة، تسعة فراشات أكبرهم عمره ١٢ عاماً وأصغرهم ستة شهور جميعهم (الأطفال الكبار) حافظون لكتاب الله والفرق بين كل منهم والآخر سنة واحدة فقط لا غير، تسعة من أصل عشرة أطفال فقدتهم أمهم دفعة واحدة، الناجي الوحيد من هذه المذبحة كان طفلها آدم الذي يرقد حالياً في العناية المركزة وحالته مستقرة بعد إجرائه عمليتين جراحيتين عاجلتين، ذهبوا في زيارة عائلية لأمهم طبيبة الأطفال ألاء النجار في مستشفى ناصر، استقبلتهم جثثًا لا يحملون سوى حبها الذي لم ينطفىء بعد أن أصاب صاروخ أعمى منزلهم، وجعل الليل جاثمًا في قلبها إلى الأبد"
             data-en="Nine children, Yahya, Rakan, Jibran, Ruslan, Rivan, Eve, Sideen, Luqman, and Sidra, preceded by nine little dreams, nine butterflies. The oldest was 12 years old, the youngest just six months. All the older children had memorized the Quran, and there was only a one-year age difference between each of them. A mother lost nine out of her ten children all at once. The sole survivor of this massacre was her child Adam, who is currently in intensive care, stable after undergoing two urgent surgeries. They had gone for a family visit to their mother, pediatrician Alaa Al-Najjar, at Nasser Hospital, only to be met by lifeless bodies. They carried nothing but her love, which remained undimmed, after a blind missile struck their home, leaving a night forever etched in her heart.">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ۲۰۲٥/٥/٢٣"
             data-en="Date of Martyrdom: 23/5/2025">
          </p>
        </div>
        <img src="../imgs/alnajjar.webp" alt="al-Najjar children">
      </article>

      <article class="story-card-cta" id="rawad-qreinawi"
               data-name-ar="رواد صهيب القريناوي"
               data-name-en="Ruwad Suhaib Al-Qreinawi">
        <div>
          <h3 class="story-title-cta" data-ar="رواد صهيب القريناوي" data-en="Ruwad Suhaib Al-Qreinawi"></h3>
          <p class="story-text-cta"
             data-ar="طفل فلسطيني بلغ من العمر سبع أعوام، رواد الطفل الذكي، المشاكس، صاحب القلب الطيب والضحكة التي لا تُنسى. كان يحب اللعب واللهو، يحمل في قلبه الصغير أحلامًا كبيرة، منها أن ينتقم لخاله الشهيد خميس، الذي ارتقى قبل أسبوعين فقط من استشهاد رواد. براءته لم تشفع له، وأحلامه الكبيرة توقفت في عمر الزهور. رحل رواد، لكن حلمه ما زال حيًا، وصوته يهمس في ضمير العالم."
             data-en="A seven-year-old Palestinian boy, Rawad was a clever, mischievous child with a kind heart and an unforgettable laugh. He loved to play and have fun, carrying big dreams in his little heart, including avenging his uncle, the martyr Khamis, who had been killed just two weeks before Rawad’s own death. His innocence could not save him, and his great dreams were cut short in the bloom of his youth. Rawad has departed, but his dream remains alive, and his voice whispers in the conscience of the world.">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ۲۰۲٥/٧/١۲"
             data-en="Date of Martyrdom: 12/7/2025">
          </p>
        </div>
        <img src="../imgs/ruwad.jpeg"alt="Ruwad Al-Qreinawi">
      </article>

      <article class="story-card-cta" id="ghaith-qreinawi"
               data-name-ar="غيث صهيب القريناوي"
               data-name-en="Ghaith Suhaib Al-Qreinawi">
        <div>
          <h3 class="story-title-cta" data-ar="غيث صهيب القريناوي" data-en="Ghaith Suhaib Al-Qreinawi"></h3>
          <p class="story-text-cta"
             data-ar="بلغ من العمر سنتان ونصف، غيث صاحب الضحكة العذبة، والكلمات البريئة المملوءة حنانًا. رغم صغر سنه، كان مثالًا في الطيبة والإيثار؛ كلما تناول حلوى، بادر ليُطعم إخوته قبل أن يذوقها بنفسه. استشهد غيث وهو في حضن أمه، برفقة إخوته، تاركًا خلفه قلبًا مكسورًا وذكرى لا تُنسى. غاب جسده الصغير، لكن روحه ما زالت تملأ المكان دفئًا وحنينًا."
             data-en="Ghaith, two and a half years old, was a child with a sweet laugh and innocent words full of tenderness. Despite his young age, he was an example of kindness and selflessness; whenever he had candy, he would offer it to his siblings before tasting it himself. Ghaith was martyred in his mother’s arms, along with his siblings, leaving behind a broken heart and unforgettable memories. His small body is gone, but his spirit continues to fill the space with warmth and love.">
          </p>
          <p class="story-date-cta"
             data-ar="تاريخ الاستشهاد: ۲۰۲٥/٧/١۲"
             data-en="Date of Martyrdom: 12/7/2025">
          </p>
        </div>
        <img src="../imgs/ghaith.jpeg" alt="Ghaith Al-Qreinawi">
      </article>

    </section>

    <div class="add-martyr-categories">
      <a class="add-martyr-btn-cta" href="addMartyr.php?cat=children"
         data-ar="＋ إضافة شهيد"
         data-en="+ Add martyr"
         id="addChildBtn">＋ إضافة شهيد</a>
      <a class="view-more-btn2" href="#" id="viewMoreStoriesBtn"
        data-ar="عرض المزيد" data-en="View More"></a>
    </div>
  </main>

  <button class="to-top" id="toTop" title="إلى الأعلى" aria-label="إلى الأعلى">↑</button>


  <script src="translator.js?v=3"></script>
  <script src="script.js?v=21" defer></script>
  <script>
    document.addEventListener('click', (e)=>{
      const t = e.target.closest('.toggle-dd');
      if(!t) return;
      e.preventDefault();
      document.querySelectorAll('.dropdown').forEach(d=>d.classList.remove('open'));
      const dd = document.getElementById('dd-'+t.getAttribute('data-dd'));
      if(dd) dd.classList.toggle('open');
    });

    document.addEventListener('mousemove', (e)=>{
      const addBtn = document.getElementById('addChildBtn');
      if(!addBtn) return;
      const r = addBtn.getBoundingClientRect();
      const cx = r.left + r.width/2, cy = r.top + r.height/2;
      const dist = Math.hypot(e.clientX - cx, e.clientY - cy);
      if(dist < 140) addBtn.classList.add('near'); else addBtn.classList.remove('near');
    });

    document.addEventListener('DOMContentLoaded', ()=>{
      if (window.applyManualI18n) applyManualI18n();
      const counterEl = document.getElementById('childrenCount');
      if(counterEl && window.animateCount){
        const target = parseInt(counterEl.getAttribute('data-target'), 10) || 14500;
        const io = new IntersectionObserver((entries)=>{
          entries.forEach(entry=>{
            if(entry.isIntersecting){
              animateCount(counterEl, target, 1800);
              io.disconnect();
            }
          });
        }, {threshold:0.3});
        io.observe(counterEl);
      }
    });

      function animateChildrenCount(){
        var el = document.getElementById('childrenCount');
        if(!el) return;
        var target = parseInt(el.getAttribute('data-target'), 10) || 14500;
        var start  = performance.now();
        var lang   = document.documentElement.lang || 'ar';
        function step(now){
          var t = Math.min(1, (now - start)/1800);
          var eased = 1 - Math.pow(1 - t, 3);
          var val = Math.floor(target * eased);
          el.textContent = val.toLocaleString(lang==='ar' ? 'ar-EG' : 'en-US');
          if(t < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      }

      document.addEventListener('DOMContentLoaded', ()=>{
        if (window.applyManualI18n) applyManualI18n();
        const counterEl = document.getElementById('childrenCount');
        if(counterEl){
          const io = new IntersectionObserver((entries)=>{
            entries.forEach(entry=>{
              if(entry.isIntersecting){
                animateChildrenCount();
                io.disconnect();
              }
            });
          }, {threshold:0.3});
          io.observe(counterEl);
        }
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
