<?php include "db.php"; ?>
<?php 
$activePage = 'category-women';
include 'header.php';
include 'search.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title data-ar="قصتي |تصنيف: نساء" data-en="Qissati | Women">قصتي | تصنيف: نساء</title>

  <!-- ثبات اللغة قبل الرسم لمنع القفزة -->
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
  <link rel="stylesheet" href="style.css?v=21" />
</head>
<body data-page="category-women.php" id="top">

  <!-- ======= العداد ======= -->
  <section class="stats" id="womenStats">
    <div class="stats-inner">
      <p class="stats-line">
          <strong data-ar="عدد النساء اللواتي قُتلن: " data-en="Number of women who were killed: "></strong>
          <strong><span id="womenCount" data-target="28000">28,000</span></strong>
      </p>
    </div>
  </section>

  <main class="container">
    <h3 class="section-title2" data-ar="قصص النساء" data-en="Women’s stories">قصص النساء</h3>

    <!-- ======= القصص (بدون تغيير على النص العربي) ======= -->
    <section class="stories" id="catList">

      <article class="story-card" id="iman"
        data-name-ar="إيمان محمد الحصري"
        data-name-en="Iman Mohammed Al_Hossari">
        <div>
          <h3 class="story-title"
            data-ar="إيمان محمد الحصري"
            data-en="Iman Mohammed Al_Hossari"></h3>
          <p class="story-text"
            data-ar="ابنة غزة، وُلدت في ٢٠٠٤/١/١ في ليبيا ثم انتقلت مع عائلتها للعيش في غزة سنة ٢٠١٤ وكانت تبلغ من العمر ٢٢ عاماً، وتدرس التمريض في الجامعة الإسلامية – غزة، في سنتها الرابعة والأخيرة. في فجر ٢٠٢٥/٩/٩ تعرّض منزل عائلتها في مخيم الشاطئ لقصف عنيف أدى إلى انهياره. بقيت صامدة تحت الركام تقاوم ما يقارب ١١ ساعة، إلا أن ضعف الإمكانيات حال دون إنقاذها. عند الثالثة مساءً أُخرجت شهيدة. ارتقى معها إخوتها: فؤاد، بلال، أسامة، إلى جانب نحو ٣٠ شهيداً من نفس المنزل. كانت رمزاً للعطاء والأمل وحلمت بزيّ التخرج الأبيض، لكنها ارتدت بياض الكفن وخلّدت أثراً خالداً."
            data-en="A daughter of Gaza, born on January 1, 2004, in Libya, she moved with her family to Gaza in 2014. At 22 years old, she was a fourth-year nursing student at the Islamic University of Gaza, in her final year. At dawn on September 9, 2025, her family’s home in Al-Shati Camp was bombed and collapsed. She remained trapped under the rubble for nearly 11 hours, but the lack of resources prevented her rescue, and by 3 p.m. she was brought out a martyr. Along with her, her brothers Fouad, Bilal, and Osama were also martyred, as well as around 30 others from the same house. She was a symbol of generosity and hope, dreaming of wearing her white graduation gown, but instead, she wore the white shroud and left behind an everlasting legacy.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٩/٩"
            data-en="Date of Martyrdom: 9/9/2025">
          </p>
        </div>
        <img src="../imgs/iman.jpeg" alt="Iman Mohammed Al_Hossari">
      </article>

      <article class="story-card" id="yara"
        data-name-ar="يارا نادر الحصري"
        data-name-en="Yara Nader Al_Hossari">
        <div>
          <h3 class="story-title"
            data-ar="يارا نادر الحصري"
            data-en="Yara Nader Al_Hossari"></h3>
          <p class="story-text"
            data-ar="كتبت صديقتها: يارا نزحت على الجنوب أول الحرب ، وتعبت كتير وهي تتنقل بين عدة مدارس وعدة أماكن ، ورجعت على مخيم الشاطئ مسقط رأسها في الهدنة، كانت زعلانة كتير عشان بيتهم راح، واستقرت هي وأهلها ٦ افراد في غرفة لا تتجاوز عدة أمتار لانه بيتهم تدمر، بيوم ٢٠٢٥/٩/٩ الساعة ٢ ونصف في منتصف الليل، استهدفوا بيتهم الذي يحوي ٣٠ فرداً بعدة صواريخ، يارا كانت مشروع طبيبة ناجحة، مثابرة وشاطرة وكانت بدها تعمل صفحة عامة تفيد الناس وزملائها الطلاب اللي انحرموا من التخرج مثلها. يارا ما في أطيب من قلبها، يارا أنقى حدا بالدنيا ، يارا رفيقة طفولتي وعمري كله، يارا كان نفسها تسافر وتتخرج وتتخصص برا ، يارا بتحب الأطفال كتير ، كنت أناديها يا أجمل عيون وأحلى عيون ، يا دكتورتي المفضلة، الاحتلال حرمني منها ، وحرمها من تحقيق حلمها ، يارا كانت بتحب الحياة كتير ونفسها تعيش."
            data-en="Her friend wrote: Yara was displaced to the south at the beginning of the war. She suffered greatly, moving between several schools and different places. During the truce, she returned to Al-Shati refugee camp, her birthplace. She was very upset because her home was destroyed. Yara and her six family members settled in a small room only a few meters wide. On September 9, 2025, at 2:30 a.m., their house, which sheltered 30 people, was bombed with several missiles. Yara was a future doctor in the making, hardworking, determined, and brilliant. She dreamed of creating a public page to help people and her fellow students who were deprived of graduation like her. There was no one with a kinder heart than Yara, she was the purest soul, my childhood and lifelong friend. She dreamed of traveling abroad, graduating, and specializing. She loved children deeply. I used to call her ‘the most beautiful eyes,’ ‘my favorite doctor.’ The occupation stole her from me and robbed her of her dreams. Yara loved life so much and wanted nothing more than to live.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٩/٩"
            data-en="Date of Martyrdom: 9/9/2025">
          </p>
        </div>
        <img src="../imgs/yara.jpeg" alt="Yara Nader Al_Hossari">
      </article>

      <article class="story-card" id="shahed"
        data-name-ar="شهد هاشم السقا"
        data-name-en="Shahed Hashem Al_Saqqa">
        <div>
          <h3 class="story-title"
            data-ar="شهد هاشم السقا"
            data-en="Shahed Hashem Al_Saqqa"></h3>
          <p class="story-text"
            data-ar="بلغت من العمر ١٦ عامًا، قمة الأدب والأخلاق والذوق واللسان العسل والكل كان يشهد بأخلاقها وخجلها بالعيلة والمدرسة، استشهدت مع أخواتها عصام وعبد الرحمن في زيارة أمهم الأسبوعية يوم الخميس. بآخر الأشهر كانت ملتزمة بصيام النوافل بشكل مش طبيعي وبختمة القرآن والصدقات المخفية، وكانت دايماً تعاتب نفسها على كل شي تحسه ممكن يكون غلط، كل يوم كنت أصحى بالليل ع صوتها وهي بتصلي قيام الليل وتصحى متنكدة لو تأخرت عليها صلاة الفجر بموعدها، شهد بآخر آيامها كانت مجتهدة في الدراسة الإلكترونية وكل ما احكيلها لا تتعبي نفسك رح تترفعوا كلكم بالحرب ترد عليا وتحكيلي أنا بدرس جهاد في سبيل الله عشان وقتي رح أتحاسب عليه مش عشان علامات الدنيا. حنونة جداً وحساسة جدًا، كانت تخاف حد يزعل منها وتسعى تراضي الكل وتواسي الكل وتحنن عالكل بوازع ديني رهيب!."
            data-en="She was 16 years old, the epitome of manners, ethics, and grace, with a sweet tongue, and everyone praised her character and shyness both at home and at school. She was martyred alongside her siblings, Issam and Abdulrahman, during their weekly visit to their mother on Thursday. In her last months, she was exceptionally devoted to voluntary fasting, completing the Qur’an, and giving hidden charity. She constantly reproached herself for anything she thought might be wrong. Every night, I would wake up to the sound of her performing night prayers Qiyam al-Lail, and she would be upset if I was late for Fajr. In her last days, she diligently pursued her online studies, and whenever I told her not to overexert herself, saying they would be rewarded in the war, she replied: “I study for the sake of striving in God’s path, because I will be accountable for my time, not for worldly grades.” She was extremely compassionate and sensitive, always careful not to upset anyone, seeking to reconcile and comfort everyone, and showing love and care for all with an extraordinary sense of religious devotion!.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ٢٠٢٥/٤/٢٤"
            data-en="Date of Martyrdom: 24/4/2025">
          </p>
        </div>
        <img src="../imgs/shahed.jpeg" alt="Shahed Hashem Al_Saqqa">
      </article>

      <article class="story-card" id="suzan"
        data-name-ar="سوزان عبد العزيز البيومي"
        data-name-en="Suzan Abdel Aziz Al-Bayoumi">
        <div>
          <h3 class="story-title"
            data-ar="سوزان عبد العزيز البيومي"
            data-en="Suzan Abdel Aziz Al-Bayoumi"></h3>
          <p class="story-text"
            data-ar="صاحبة الضحكة الجميلة التي تخرج من القلب، والوجه الحسن البشوش وصفاء قلبها الطيب. أمي، ما بلاقي مثلها في الدنيا كلها، ولا مثل قلبها الطيب، ولكن هذا قدر الله، الحمد لله. رغم أن فراقها كسر خاطري وقلبي، وصورتها ما تفارق بالي أبدًا، لدرجة أني حتى الآن غير قادر أن أتخطى غيابها. أمي كانت مدللتي كثيرًا، وتخاف على مصلحتي، وكانت تريد لي أن أكون من أفضل الناس. حتى الآن، لا أستطيع أن أكمل حياتي من دون هذا البلسم لروحي وقلبي وحياتي كلها. استقبلت الكثير من الناس، ولم تفكر أبدًا في أن تزعل أحدًا أو تضايقهم، وكانت تعاملهم كأنهم أهل البيت، لا مجرد ضيوف. لا أنسى يوم الاستهداف، حين كان عمي يريد الخروج، قالت له جملة لن أنساها في حياتي: (نحن يا محمد بدأنا معًا وسنكمل معًا). في ذلك اليوم، كسرت أمي خاطري وقلبي بفراقها. لم أحب أكلًا إلا من يدها، لأنها كانت طيبة جدًا في الطهي، ولا ذقت أبدًا أطيب من أكله. هذا نصيبها، الحمد لله."
            data-en="She was the one with the beautiful, heartfelt laughter, the kind and radiant face, and the pure, gentle heart. My mother, I will never find anyone like her in this entire world, nor a heart as kind as hers. But this was God’s will, and praise be to Him. Even though her loss shattered my heart and soul, and her image never leaves my mind, I still can’t overcome her absence. My mother pampered me so much, always cared for my well-being, and wanted me to be among the best people. To this day, I can’t continue my life without this balm to my soul, my heart, and my entire being. She welcomed everyone with warmth, never wanted to upset or hurt anyone, and treated every guest as if they were part of our family. I’ll never forget the day of the attack, when my uncle was about to leave, she said a sentence I’ll remember for the rest of my life: (We started together, Mohammed, and we will finish together). That day, my mother broke my heart with her departure. I never loved food except when it was made by her hands, she was an amazing cook, and I’ve never tasted anything more delicious. This was her fate, and praise be to God.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ٢٠٢٤/١٢/١٠"
            data-en="Date of Martyrdom: 10/12/2024">
          </p>
        </div>
        <img src="../imgs/suzan.jpeg" alt="Suzan Abdel Aziz Al-Bayoumi">
      </article>

      <article class="story-card" id="amaal-abdellatif"
        data-name-ar="آمال عبد اللطيف (الشيخ خليل)"
        data-name-en="Amaal Abd Al-Latif (Al-Sheikh Khalil)">
        <div>
          <h3 class="story-title"
            data-ar="آمال عبد اللطيف (الشيخ خليل)"
            data-en="Amaal Abd Al-Latif (Al-Sheikh Khalil)"></h3>
          <p class="story-text"
            data-ar="كتبت صديقتها: كانت طالبة توجيهي متميزة ومتفوقة استشهدت الساعة ١ صباحاً، في مدرسة عمرو بن العاص برفقة جميع أفراد عائلتها، مُسِحوا من السجل المدني، آمال صديقتي المُقربة، حقيقةً هذه البنت تمتلك أرق قلب، لم أقابل في حياتي طيبة ونقاء بهذا القدر كانت رقيقة لدرجة أنها لم تكن لتؤذي نملة، آمال فتاة متفوقة تحصد في كل عام دراسي معدل ٩٨ فما فوق كانت تطمح أن تصبح دكتورة علاج طبيعي لتساعد كل من لا يقدر على تلقي العلاج الطبيعي وتكون رائدةً في خدمة هذا الوطن وأبناءه، عُرفت بين الجميع بشخصيتها الهادئة وخلقها الزاهد ومظهرها الأنيق، أرجو من الله أن يرحمها فبمفارقتها خسِر هذا الكون، جوهرةً ثمينة ودكتورةً يُشفى الجميع بإبتسامتها."
            data-en="Her friend wrote: She was an outstanding and distinguished high school student. She was martyred at 1 a.m. in Amr Ibn Al-As School along with all her family members, they were erased from the civil registry. Amaal, my dearest friend, truly had the kindest heart. I have never met anyone with such purity and gentleness; she was so delicate that she wouldn’t even hurt an ant. Amaal was a brilliant student, always achieving an average of 98 or above each year. She dreamed of becoming a physiotherapist to help those unable to afford treatment and to serve her homeland and its people. She was known among everyone for her calm personality, humble manners, and elegant appearance. I pray that God has mercy on her soul, for with her departure, this world lost a precious gem and a doctor whose smile could heal hearts.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ۲۰۲٥/٦/۲٦"
            data-en="Date of Martyrdom: 26/6/2025">
          </p>
        </div>
        <img src="../imgs/amaal.jpeg" alt="Amaal Abd Al-Latif (Al-Sheikh Khalil)">
      </article>

      <article class="story-card" id="safaa-abdelhadi"
        data-name-ar="صفاء سميح عبد الهادي"
        data-name-en="Safaa Sameeh Abdelhadi">
        <div>
          <h3 class="story-title"
            data-ar="صفاء سميح عبد الهادي"
            data-en="Safaa Sameeh Abdelhadi"></h3>
          <p class="story-text"
            data-ar="كتبت صديقتها: صفاء تخرجت من كلية هندسة البيئة عام ٢٠١٧، كانت متفوقة بدراستها ومجتهدة بكل شئ، حافظةً للقرآن الكريم ختمته سنة ٢٠١٠، كان صوتها بالقرآن جميلًا جداً، وكانت تطور من نفسها دائما، وكانت تشتغل. كما كانت دائمة التعلم وكانت تأخذ خبرةً ودورات، وكانت تعطي من وقتها للتطوع، طباعها جميلة وحنونة وبريئة، كانت هادئة، لا تحكي على أحد، كانت إيجابية ومتفائلة دائماً، كريمةً وقلبها كبير وتعطي باهتمام للكل وما تبخل على أحد، كانت دائماً تنصح أخواتها وتوجههم، استشهدت في مجزرة استراحة الباقة يوم الثلاثاء."
            data-en="Her friend wrote: Safaa graduated from the Faculty of Environmental Engineering in 2017. She was excellent in her studies and diligent in everything she did. She had memorized the entire Quran, completing it in 2010, and her recitation was truly beautiful. She was always striving to improve herself and was actively working. She constantly sought knowledge, gained experience through courses, and dedicated her time to volunteering. Her character was kind, gentle, and innocent. She was calm, never spoke ill of anyone, and was always positive and optimistic. Generous and big-hearted, she cared for everyone and never held back from helping others. She always advised and guided her sisters. She was martyred in the Al-Baqa Rest House massacre on Tuesday.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ۲۰۲٥/٦/۳۰"
            data-en="Date of Martyrdom: 30/6/2025">
          </p>
        </div>
        <img src="../imgs/safaa.jpeg" alt="Safaa Sameeh Abdelhadi">
      </article>

      <article class="story-card" id="nedaa"
        data-name-ar="نداء فايز أبو عامر"
        data-name-en="Nedaa Fayez Abu Amer">
        <div>
          <h3 class="story-title"
            data-ar="نداء فايز أبو عامر"
            data-en="Nedaa Fayez Abu Amer"></h3>
          <p class="story-text"
            data-ar="كتبت ابنتها: ماما كانت صديقتي وأختي وأمي وكل شيء بحياتي، كانت دايما تنقل همنا حتى وهي بشغلها ماما دكتورة صيدلانية كانت بتحب شغلها جداً، الكل بيشهد على أخلاقها وتصرفاتها وتعاملها مع الناس، كل الكلام مابيوصف ماما، ماما كانت كل شي حلو بحياتنا، تم استهدافنا بقذيفة مدفعية وإحنا بالبيت وتم ارتقاء ماما وصفينا إحنا لوحدنا، الله يرحمك يا ماما ويصبرنا على فراقك يا أغلى حد."
            data-en="Her daughter wrote: that her mom was her friend, sister, mother, and everything in her life. She always carried their worries even while at work. Mom was a pharmacist who loved her job deeply, and everyone admired her morals, behavior, and how she treated people. Words cannot describe her—she was everything beautiful in their lives. They were targeted by an artillery shell while at home, and Mom was martyred, leaving them all alone. May God have mercy on her and grant them patience in her absence.">
            …
          </p>
          <p class="story-date"
            data-ar="تاريخ الاستشهاد: ۲۰۲٥/٨/۳۰"
            data-en="Date of Martyrdom: 30/8/2025">
          </p>
        </div>
        <img src="../imgs/nedaa.jpg" alt="Nedaa Fayez Abu Amer">
      </article>

    </section>

    <!-- زر الإضافة -->
 <div class="add-martyr-categories">
  <a class="add-martyr-btn-cta" href="addMartyr.php?cat=women"
     data-ar="＋ إضافة شهيد"
     data-en="+ Add martyr"
     id="addWomenBtn">
     ＋ إضافة شهيد
  </a>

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
    function animateWomenCount(){
      var el = document.getElementById('womenCount');
      if(!el) return;
      var target = parseInt(el.getAttribute('data-target'), 10) || 28000;
      var start = performance.now();
      var lang  = document.documentElement.lang || 'ar';
      function step(now){
        var t = Math.min(1, (now-start)/1600);
        var eased = 1 - Math.pow(1 - t, 3);
        var val = Math.floor(target * eased);
        el.textContent = val.toLocaleString(lang==='ar' ? 'ar-EG' : 'en-US');
        if(t < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    }
    function insertUserWomen(){
      var raw = localStorage.getItem('q_user_martyrs'); var arr = [];
      try{ arr = raw ? JSON.parse(raw) : []; }catch(e){}
      var list = arr.filter(m => (m.category||'') === 'women');
      if(!list.length) return;

      var sec  = document.getElementById('catList');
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
            <p class="story-text" data-ar="${storyAr}" data-en="${storyEn}">${lang==='ar'?storyAr:storyEn}</p>
            <p class="story-date" data-date="${date}" data-prefix-ar="تاريخ الاستشهاد: " data-prefix-en="Date: "></p>
          </div>`;
        sec.appendChild(el);
      });

      if(typeof applyManualI18n==='function'){ applyManualI18n(); }
      if(typeof buildCardsCache==='function'){ buildCardsCache(); }
    }

    document.addEventListener('DOMContentLoaded', function(){
      if (window.applyManualI18n) applyManualI18n();
      if (window.initGlobalSearch) {
        initGlobalSearch({
          scope: 'women',          
          suggestWithinPage: true, 
          navigateOnPick: true     
        });
      }

      // تفعيل عداد النساء عند الظهور
      var stats = document.getElementById('womenStats');
      if('IntersectionObserver' in window && stats){
        var io = new IntersectionObserver(function(es){
          es.forEach(e=>{ if(e.isIntersecting){ animateWomenCount(); io.disconnect(); }});
        }, {threshold: .3});
        io.observe(stats);
      }else{
        animateWomenCount();
      }

      // إدراج إضافات المستخدم المصنّفة "نساء"
      insertUserWomen();
    });
    
document.addEventListener('DOMContentLoaded', function() {
  const stories = document.querySelectorAll('.story-card');
  const btn = document.getElementById('viewMoreStoriesBtn');
  const initialCount = 3; // عدد القصص الظاهرة بالبداية

  // إخفاء القصص بعد أول 3
  stories.forEach((story, i) => {
    if (i >= initialCount) story.style.display = 'none';
  });

  // عند الضغط على الزر
  btn.addEventListener('click', function(e) {
    e.preventDefault(); // 🚫 منع القفز لأعلى الصفحة
    stories.forEach(story => story.style.display = 'flex');
    btn.style.display = 'none'; // إخفاء الزر بعد العرض
  });
});

  </script>
</body>
</html>

<?php include 'footer.php'; ?>
