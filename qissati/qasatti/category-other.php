<?php include "db.php"; ?>
<?php 
$activePage = 'category-other';
include 'header.php';
include 'search.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title data-ar="قصتي |تصنيف: أخرى" data-en="Qissati | Other">قصتي | أخرى </title>

  <!-- ثبات اللغة قبل الرسم -->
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
  <link rel="stylesheet" href="style.css?v=22"/>

  <!-- تنسيقات خاصة بهذه الصفحة -->
  <style>
    .impact-wrap{
      max-width: 1100px;
      margin: 20px auto;
      display: flex;
      flex-direction: column;
      gap: 18px;
    } 

    .impact-block{
      background: #fff;
      border-radius: 8px;
      padding: 22px 24px;
      line-height: 1.9;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08); /* نفس ظل الكروت */
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .impact-block:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12); /* تأثير hover مثل الكرت */
    }

    .impact-block h3 {
      margin: 0 0 10px;
      font-weight: 900;
      font-size: 22px;
      color: #000;
    }

    .impact-block p {
      margin: 0;
      color: #222;
      font-size: 17.5px;
      line-height: 1.95;
    }

    .impact-block .num {
      font-weight: 900;
      color: #c00; /* نفس لون الأرقام أو الأجزاء البارزة في الكروت */
      font-size: 18.5px;
    }
    .num{
      font-weight:700; /* أرفع من 900 */
      font-size:18px;  /* تكبير الرقم قليلاً */
      font-variant-numeric:tabular-nums;
      white-space:nowrap
    }
    .badge{display:inline-block;padding:2px 8px;border:1px solid #000;border-radius:999px;background:var(--beige-dark);font-size:12px;margin-inline-start:6px}
    .divider-thin{height:1px;background:#000;opacity:.25;margin:18px auto;max-width:860px}

    /* فورم الإضافة (اختياري) */
    .gallery {
      max-width: 1100px;
      margin: 24px auto;
    }
    .g-form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      background: #fff;                 /* نفس خلفية الكروت */
      border-radius: 8px;               /* زوايا ناعمة */
      padding: 22px 24px;               /* نفس التباعد الداخلي للكروت */
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08); /* نفس ظل الكروت */
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .g-form:hover {
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12); /* تأثير hover مثل الكروت */
    }
    .g-form input,
    .g-form select,
    .g-form textarea {
      border: none;                     /* إزالة الحدود */
      border-radius: 8px;
      padding: 10px;
      font-size: 14px;
      background: #f9f9f9;              /* لون خفيف للفصل بين الحقول */
      outline: none;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08); /* ظل خفيف تحت كل حقل */
      transition: all 0.2s ease;
    }

    .g-form input:focus,
    .g-form select:focus,
    .g-form textarea:focus {
      background: #fff;
      box-shadow: 0 0 0 2px rgba(231,84,128,0.25); /* لمسة تركيز خفيفة */
    }

    .g-form textarea{grid-column:1/-1;min-height:80px}
    .g-form .actions{grid-column:1/-1;display:flex;gap:10px}
    .g-form button {
      grid-column: 1 / -1;
      background-color: #b20000; /* نفس لون أزرار الموقع */
      color: #fff;
      border: none;
      border-radius: 10px;
      font-size: 17px;
      font-weight: 700;
      padding: 12px 20px;
      cursor: pointer;
      transition: all 0.25s ease;
    }
    .g-form button:hover {
      background-color: #8b0000; /* أغمق شوي عند الهوفر */
      transform: translateY(-2px);
    }

    .g-form button:active {
      transform: translateY(1px);
    }

    /* العناصر التي يضيفها المستخدم */
    .gallery-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:14px}
    .g-item{border:1px solid #000;border-radius:8px;overflow:hidden;background:#fff}
    .g-item img{width:100%;height:170px;object-fit:cover}
    .g-item .g-meta{padding:10px}
    .g-item h4{margin:0 0 6px;font-size:16px}
    .g-item p{margin:0;color:#222;font-size:14px;line-height:1.6}

    @media(max-width:900px){ .gallery-grid{grid-template-columns:1fr 1fr} }
    @media(max-width:600px){ .gallery-grid{grid-template-columns:1fr} }
  </style>
</head>
<body>

  <main class="container">
    <section class="hero">
      <p class="tagline big"
       data-ar="أصعب من الفقد أن تبقى لا تعلم مصير أحبّتك. ."
       data-en="Harder than loss is not knowing the fate of your loved ones.">> 
      </p>
    </section>
    <div class="impact-wrap">

      <!-- المفقودون -->
      <section class="impact-block">
        <h3 data-ar="المفقودون" data-en="Missing persons">المفقودون</h3>
        <p>
          <span data-ar="آلاف الأرواح ما زالت مفقودة تحت الركام، قصصهم لم تُروَ بعد، وعيون تنتظرهم كل يوم"
          data-en="Thousands remain missing under the rubble—their stories untold, while eyes wait for them every day."></span>
          <span data-ar="تقديرات أممية تشير إلى وجود أكثر من " data-en="UN estimates indicate more than ">
            تقديرات أممية تشير إلى وجود أكثر من
          </span>
          <!-- نضع قيمة ابتدائية ليظهر الرقم حتى بدون JS -->
          <span id="missingCount" class="num" data-target="11000">11,000</span><span>+</span>
          <span
            data-ar="مفقود في غزة حتى 22 إبريل 2025 (برنامج تلفزيون الأمم المتحدة). كما ذكرت رويترز لاحقًا تقدير «عدة آلاف» تحت الأنقاض—ما قد يعني رقمًا أعلى."
            data-en="missing in Gaza as of Apr 22, 2025 (UN TV). Reuters later cited MoH estimates of 'several thousands' under rubble—true toll may be higher.">
            مفقود في غزة حتى 22 إبريل 2025 (برنامج تلفزيون الأمم المتحدة). كما ذكرت رويترز لاحقًا تقدير «عدة آلاف» تحت الأنقاض—ما قد يعني رقمًا أعلى.
          </span>
        </p>
      </section>

      <!-- الدفاع المدني -->
      <section class="impact-block">
        <h3 data-ar="رجال الدفاع المدني/الإطفائيون" data-en="Civil Defense / Firefighters">رجال الدفاع المدني/الإطفائيون</h3>
        <p>
          <span data-ar="تقرير ميداني لـ The New Humanitarian ذكر مقتل " data-en="Field reporting by The New Humanitarian documented ">
          </span>
          <span id="civilCount" class="num" data-target="113">113</span>
          <span data-ar="من أفراد الدفاع المدني الفلسطيني حتى 10 يونيو 2025، بينهم ستة أُعدموا ميدانيًا ضمن هجوم واحد في رفح."
                data-en="Palestinian civil defense personnel up to Jun 10, 2025, including six executed in one Rafah incident.">
          </span>
        </p>
      </section>

      <!-- الصحفيون -->
      <section class="impact-block">
        <h3 data-ar="الصحفيون/الإعلاميون" data-en="Journalists / Media">الصحفيون/الإعلاميون</h3>
        <p>
          <span data-ar="إحصاءات لجنة حماية الصحفيين (CPJ) تُظهر مقتل " data-en="CPJ data shows at least ">
          </span>
          <span id="journCount" class="num" data-target="235">235</span><span>+</span>
          <span
            data-ar="صحفي/عامل إعلام حتى 22 سبتمبر 2025. أمثلة: يحيى صبيح، حسام شبات، إسماعيل أبو حطب، مريم دقة؛ إضافةً إلى أنس الشريف، إسماعيل الغول، محمد قريقع، محمد نوفل."
            data-en="journalists/media workers as of Sep 22, 2025. Examples: Yahya Sobeih, Hossam Shabat, Ismail Abu Hatab, Mariam Dagga; plus Anas Al-Sharif, Ismail Al-Ghoul, Mohammed Qreiqa, Mohammed Noufal.">
          </span>
        </p>
      </section>

      <!-- الأطباء -->
      <section class="impact-block">
        <h3 data-ar="الأطباء/المهنيون الصحيون" data-en="Doctors / Health workers">الأطباء/المهنيون الصحيون</h3>
        <p>
          <span
            data-ar="عدد شهداء القطاع الصحي في غزة بلغ"
            data-en="The number of martyrs in the health sector in Gaza has reached">
          </span>
          <span id="docCount" class="num" data-target="986">986</span>
          <span
            data-ar=". أمثلة موثّقة: د. محمد دبور (أكتوبر 2023)، د. رأفت لبّاد (نوفمبر 2023)، د. مروان السلطان (منتصف 2025)."
            data-en=". Documented examples: Dr. Mohammed Dabbour (Oct 2023), Dr. Rafat Lubbad (Nov 2023), Dr. Marwan Al-Sultan (mid 2025).">
          </span>
        </p>
      </section>

      <!-- الأكاديميون -->
      <section class="impact-block">
        <h3 data-ar="الأساتذة/الأكاديميون" data-en="University faculty / Academics">الأساتذة/الأكاديميون</h3>
        <p>
          <span data-ar="حتى 24 سبتمبر 2025، تم توثيق قرابة " data-en="As of Sep 24, 2025, around ">
          </span>
          <span id="acadCount" class="num" data-target="120">120</span>
          <span
            data-ar="أكاديمي (تقدير محافظ). أمثلة: أ. عبد الناصر السقا، أ. أدهم حسونة، د. نسمة أبو شيّرة، د. نضال قدورة، د. فاضل أبو هين."
            data-en="academics (conservative). Examples: Prof. Abdel Nasser Al-Saqqa, Prof. Adham Hassouna, Prof. Nesma Abu Shaira, Prof. Nidal Qudura, Prof. Fadel Abu Hein.">
          </span>
        </p>
      </section>

      <!-- المهندسون -->
      <section class="impact-block">
        <h3 data-ar="المهندسون" data-en="Engineers">المهندسون</h3>
        <p>
          <span
            data-ar="لا يوجد رقم مجمّع موثّق حتى الآن؛ أمثلة مؤكدة تشمل مقتل "
            data-en="No consolidated verified total yet; confirmed examples include ">
          </span>
          <span id="engCount" class="num" data-target="4">4</span>
          <span
            data-ar="مهندسين/عمّال مياه (أوكسفام، أكتوبر 2024)، كما وثّقت جهات حقوقية استهداف «عشرات» من خبراء التقنية والمهندسين."
            data-en="engineers/water workers (Oxfam, Oct 2024). Rights groups cite 'dozens' of targeted tech experts and engineers.">
          </span>
        </p>
      </section>

      <div class="divider-thin"></div>

      <!-- إبقاء الإضافة فقط (بدون بطاقات جاهزة) -->
      <section class="gallery">
        <h3 class="section-title" data-ar="أضف توثيقًا (صورة + اسم + وصف)" data-en="Add documentation (photo + name + caption)">
          أضف توثيقًا (صورة + اسم + وصف)
        </h3>

        <form class="g-form" id="gForm">
          <select id="gType">
            <option value="missed" data-ar="مفقود" data-en="Missed">مفقود</option>
            <option value="civil defense/firefighting" data-ar="دفاع مدني/إطفاء" data-en="Civil Defense/Firefighting">دفاع مدني/إطفاء</option>
            <option value="journalist/media professional" data-ar="صحفي/إعلامي" data-en="Journalist/Media Professional">صحفي/إعلامي</option>
            <option value="doctor/health worker"     data-ar="طبيب/صحي"   data-en="Doctor/Health Worker">طبيب/صحي</option>
            <option value="teacher/academic"   data-ar="أستاذ/أكاديمي"     data-en="Teacher/Academic">أستاذ/أكاديمي</option>
            <option value="engineer"   data-ar="مهندس"       data-en="Engineer">مهندس</option>
          </select>
          <input type="text" id="gName" placeholder="الاسم الكامل" data-ph-ar="الاسم الكامل" data-ph-en="Full name"/>
          <textarea id="gCaption" placeholder="وصف/قصة قصيرة" data-ph-ar="وصف/قصة قصيرة" data-ph-en="Caption / short story"></textarea>
          <div class="actions">
            <input type="file" id="gImage" accept="image/*"/>
            <button type="submit" class="btn" id="gAddBtn" data-ar="إضافة" data-en="Add">إضافة</button>
          </div>
        </form>

        <div class="gallery-grid" id="gGrid"></div>
      </section>
    </div>
  </main>

  <button class="to-top" id="toTop" title="إلى الأعلى" aria-label="إلى الأعلى">↑</button>


  <!-- سكربت عام للموقع -->
  <script src="script.js?v=22" defer></script>

  <!-- سكربت خاص: تنسيق الأرقام + فورم الإضافة -->
  <script>
    // عدّادات نصية داخل الفقرات
    (function(){
      function formatByLang(n){
        var lang = document.documentElement.lang || 'ar';
        return Number(n).toLocaleString(lang==='ar'?'ar-EG':'en-US');
      }
      function animateInline(id){
        var el = document.getElementById(id);
        if(!el) return;
        var target = parseInt(el.getAttribute('data-target'),10) || 0;
        var start = performance.now();
        function step(now){
          var t = Math.min(1,(now-start)/1200);
          var eased = 1 - Math.pow(1-t,3);
          var v = Math.floor(target * eased);
          el.textContent = formatByLang(v);
          if(t<1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      }
      document.addEventListener('DOMContentLoaded', function(){
        ['missingCount','civilCount','journCount','docCount','acadCount','engCount'].forEach(animateInline);
      });
      // إعادة تنسيق عند تغيير اللغة
      document.addEventListener('click', function(e){
        if(e.target.closest('#dd-lang a[data-lang]')){
          setTimeout(function(){
            ['missingCount','civilCount','journCount','docCount','acadCount','engCount'].forEach(function(id){
              var el = document.getElementById(id);
              if(!el) return;
              var target = parseInt(el.getAttribute('data-target'),10) || 0;
              el.textContent = formatByLang(target);
            });
          }, 0);
        }
      });
    })();

    // فورم الإضافة (يحفظ محلياً)
    (function(){
      const KEY = 'q_impact_gallery';
      const grid = document.getElementById('gGrid');
      const form = document.getElementById('gForm');
      const type = document.getElementById('gType');
      const name = document.getElementById('gName');
      const caption = document.getElementById('gCaption');
      const file = document.getElementById('gImage');

      function load(){ try{return JSON.parse(localStorage.getItem(KEY)||'[]')}catch(e){return[]} }
      function save(arr){ localStorage.setItem(KEY, JSON.stringify(arr)); }
      function readFileAsDataURL(f){
        return new Promise((res,rej)=>{
          const fr = new FileReader();
          fr.onload = ()=>res(fr.result); fr.onerror = rej; fr.readAsDataURL(f);
        });
      }
      function render(){
        const lang = document.documentElement.lang || 'ar';
        const arr = load();
        grid.innerHTML = arr.map(it=>`
          <div class="g-item">
            <img src="${it.img}" alt="${it.name||''}" onerror="this.style.display='none'"/>
            <div class="g-meta">
              <h4>${it.name||''} <span class="badge">${lang==='ar'?it.typeAr:it.typeEn}</span></h4>
              <p>${lang==='ar'?it.captionAr:it.captionEn}</p>
            </div>
          </div>
        `).join('');
      }
      form.addEventListener('submit', async (e)=>{
        e.preventDefault();
        if(!file.files[0]) return;
        const lang = document.documentElement.lang || 'ar';
        const map = {
          missed:{ar:'مفقود',en:'Missed'},
          firefighting:{ar:'دفاع مدني/إطفاء',en:'Civil Defense/Firefighting'},
          journalist:{ar:'صحفي/إعلامي',en:'Journalist/Media Professional'},
          doctor:{ar:'طبيب/صحي',en:'Doctor/Health Worker'},
          academic:{ar:'أستاذ/أكاديمي',en:'Doctor/Health Worker'},
          engineer:{ar:'مهندس',en:'Engineer'}
        };
        const img64 = await readFileAsDataURL(file.files[0]);
        const item = {
          id:'imp_'+Date.now(),
          type:type.value, typeAr:map[type.value].ar, typeEn:map[type.value].en,
          name:name.value.trim(),
          captionAr:(lang==='ar'?caption.value.trim():''),
          captionEn:(lang==='en'?caption.value.trim():''),
          img:img64
        };
        const arr = load(); arr.unshift(item); save(arr);
        form.reset(); render();
      });
      document.addEventListener('DOMContentLoaded', render);

      // ترجمة placeholders وخيارات السلكت والزر عند تغيير اللغة
      function applyLangToForm(){
        var lang = document.documentElement.lang || 'ar';
        document.querySelectorAll('#gType option').forEach(op=>{
          op.textContent = (lang==='ar') ? op.getAttribute('data-ar') : op.getAttribute('data-en');
        });
        document.querySelectorAll('#gForm [data-ph-ar]').forEach(el=>{
          el.setAttribute('placeholder',(lang==='ar')?el.getAttribute('data-ph-ar'):el.getAttribute('data-ph-en'));
        });
        var btn = document.getElementById('gAddBtn');
        if(btn){ btn.textContent = (lang==='ar')?btn.getAttribute('data-ar'):btn.getAttribute('data-en'); }
      }
      document.addEventListener('DOMContentLoaded', applyLangToForm);
      document.addEventListener('click', function(e){
        if(e.target.closest('#dd-lang a[data-lang]')){
          setTimeout(()=>{ applyLangToForm(); render(); },0);
        }
      });
    })();
  </script>
</body>
</html>

<?php include 'footer.php'; ?>
