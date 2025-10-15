<?php 
$lang = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'ar');
$_SESSION['lang'] = $lang;
include "db.php"; 
$activePage = 'Martyrs';
include 'header.php';
include 'search.php';

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>قصتي | Qissati — عرض الشهداء</title>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;800;900&family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=16" />
  <script>
    (function(){
      var lang = localStorage.getItem('q_lang') || 'ar';
      document.documentElement.lang = lang;
      document.documentElement.dir  = (lang==='ar'?'rtl':'ltr');
    })();
  </script>
</head>
<body data-page="Martyrs.php">

  <main class="container">
    <section class="hero">
      <p class="tagline big"
         data-ar="رحم الله شهداءنا، وألهم ذويهم الصبر والسلوان."
         data-en="May Allah have mercy on our martyrs and grant their families patience and steadfastness.">
      </p>
    </section>
    <br>
    <h3 class="section-title" data-ar="شهداؤنا" data-en="Our martyrs">شهداؤنا</h3>
    <section class="stories2" id="stories2">
      <div class="martyr-wrapper">
        <div class="martyr-card2" id="basha"
            data-name-ar="بشار طلال القصاص"
            data-name-en="Basha Talal Al-Qassas">
          <div class="info">
            <h3 class="martyr-name2" data-ar="بشار طلال القصاص" data-en="Basha Talal Al-Qassas"></h3>
            <p class="martyr-age2" data-ar="العمر: ۲٠" data-en="age: 20"></p>
            <p class="martyr-bio" data-ar="نبذة عن الشهيد/ة: شاب غزّي طموح ومعطاء، الأقرب لقلوب من عرفه. درس التجارة في جامعة الأزهر – غزة، لكنه أصبح ضحية للإبادة الجماعية." data-en="The Martyr’s Biography: A young ambitious and generous man from Gaza, closest to the hearts of those who knew him. He studied Commerce at Al-Azhar University – Gaza, but became a victim of the genocide."></p>
            <p class="martyr-martyrdom-date2" data-ar="تاريخ الاستشهاد: ۲۰۲٤/١۲/٧" data-en="Date of martyrdom: 7/12/2024"></p>
          </div>
          <img src="../imgs/bashar.jpeg" alt="Basha Talal Al-Qassas">
        </div>
        <a href="story.php?martyr_id=2" class="view-story-btn2" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
      </div>

      <div class="martyr-wrapper">
        <div class="martyr-card2" id="mera"
            data-name-ar="ميرا محمد السقا"
            data-name-en="Mera Mohammed Al-Saqqa">
          <div class="info">
            <h3 class="martyr-name2" data-ar="ميرا محمد السقا" data-en="Mera Mohammed Al-Saqqa"></h3>
            <p class="martyr-age2" data-ar="العمر: ٨" data-en="age: 8"></p>
            <p class="martyr-bio" data-ar="نبذة عن الشهيد/ة: طفلة فلسطينية تبلغ من العمر ثمانية سنوات كانت مع أمّها في السوق، خرجت تلعب مع صديقاتها قرب الحانوت وهي تنتظرها. فجأة استهدف القصف المكان، فأصيبت ميرا واستشهدت وهي ممسكة بيد صديقتها." data-en="The Martyr’s Biography: An eight-year-old Palestinian girl was at the market with her mother and went out to play near the shop with her friends while waiting for her. Suddenly, the place was targeted by a strike, and Mira was hit and martyred while holding her friend’s hand."></p>
            <p class="martyr-martyrdom-date2" data-ar="تاريخ الاستشهاد: ۲۰۲٤/٨/١" data-en="Date of martyrdom: 1/8/2024"></p>
          </div>
          <img src="../imgs/mera.jpeg" alt="Mera Mohammed Al-Saqqa">
        </div>
        <a href="story.php?martyr_id=3" class="view-story-btn2" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
      </div>

      <div class="martyr-wrapper">
        <div class="martyr-card2" id="mohammed_q"
            data-name-ar="محمد محمد قريقع"
            data-name-en="Mohammed Mohammed Quraiqea">
          <div class="info">
            <h3 class="martyr-name2" data-ar="محمد محمد قريقع" data-en="Mohammed Mohammed Quraiqea"></h3>
            <p class="martyr-age2" data-ar="العمر: ٣٣" data-en="age: 33"></p>
            <p class="martyr-bio" data-ar="نبذة عن الشهيد/ة: صوت الحقيقة الذي لن يُنسى. ارتقى وهو يحمل المايكروفون والكاميرا، لا السلاح؛ في مقدمة الصفوف ينقل صدى صرخات الأطفال ورجفة الأمهات ويزرع الحقيقة في عيون العالم." data-en="The Martyr’s Biography: The voice of truth that will never be forgotten. He rose while holding a microphone and a camera, not a weapon; at the front lines, conveying the cries of children and the trembling of mothers, planting the truth in the eyes of the world."></p>
            <p class="martyr-martyrdom-date2" data-ar="تاريخ الاستشهاد: ۲۰۲٥/٨/١۰" data-en="Date of martyrdom: 10/8/2025"></p>
          </div>
          <img src="../imgs/mohammed.jpeg" alt="Mohammed Mohammed Quraiqea">
        </div>
        <a href="story.php?martyr_id=4" class="view-story-btn2" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>

      </div>

      <div class="martyr-wrapper">
        <div class="martyr-card2" id="hind"
            data-name-ar="هند رجب حمادة"
            data-name-en="Hind Rajab Hamadah">
          <div class="info">
            <h3 class="martyr-name2" data-ar="هند رجب حمادة" data-en="Hind Rajab Hamadah"></h3>
            <p class="martyr-age2" data-ar="العمر: ٦" data-en="age: 6"></p>
            <p class="martyr-bio" data-ar="نبذة عن الشهيد/ة: طفلة فلسطينية تبلغ من العمر ست سنوات من حي تل الهوا في مدينة غزة قُتلت على يد الجيش الإسرائيلي أثناء الغزو الإسرائيلي لقطاع غزة، بعد أن كانت الناجية الوحيدة من نيران الدبابات الإسرائيلية على السيارة التي هربت فيها مع ستة من أقاربها." data-en="The Martyr’s Biography: A six-year-old Palestinian girl from Tel al-Hawa neighborhood in Gaza City was killed by the Israeli army during the Israeli invasion of the Gaza Strip, after having been the sole survivor of Israeli tank fire on the car she was fleeing in with six of her relatives."></p>
            <p class="martyr-martyrdom-date2" data-ar="تاريخ الاستشهاد: ۲۰۲٤/١/۲۹" data-en="Date of martyrdom: 29/1/2024"></p>
          </div>
          <img src="../imgs/hind.jpeg" alt="Hind Rajab Hamadah">
        </div>
        <a href="story.php?martyr_id=7" class="view-story-btn2" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
      </div>

      <div class="martyr-wrapper">
        <div class="martyr-card2" id="mohammed_t"
            data-name-ar="محمد طارق أحمد"
            data-name-en="Mohammed Tareq Ahmed">
          <div class="info">
            <h3 class="martyr-name2" data-ar="محمد طارق أحمد" data-en="Mohammed Tareq Ahmed"></h3>
            <p class="martyr-age2" data-ar="العمر: ١۹" data-en="age: 19"></p>
            <p class="martyr-bio" data-ar="نبذة عن الشهيد/ة: كان يحلم بالسفر والدراسة وصناعة مستقبل مليء بالأمل. عُرف بوفائه وإخلاصه، والصاحب الصادق الذي أحبه الجميع، اجتماعي وخلوق وترك أثرًا طيبًا في قلوب من عرفوه." data-en="The Martyr’s Biography: He dreamed of traveling, studying, and building a future full of hope. He was known for his loyalty and sincerity, a true friend loved by all, sociable and virtuous, leaving a positive mark on the hearts of those who knew him."></p>
            <p class="martyr-martyrdom-date2" data-ar="تاريخ الاستشهاد: ۲۰۲٤/١١/١۲" data-en="Date of martyrdom: 12/11/2024"></p>
          </div>
          <img src="../imgs/mohammedT.jpeg" alt="Mohammed Tareq Ahmed">
        </div>
        <a href="story.php?martyr_id=9" class="view-story-btn2" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
      </div>

      <div class="martyr-wrapper">
        <div class="martyr-card2" id="ayaat"
            data-name-ar="آيات خضورة"
            data-name-en="Ayaat Khadoura">
          <div class="info">
            <h3 class="martyr-name2" data-ar="آيات خضورة" data-en="Ayaat Khadoura"></h3>
            <p class="martyr-age2" data-ar="العمر: ۲٧" data-en="age: 27"></p>
            <p class="martyr-bio" data-ar="نبذة عن الشهيد/ة: هذه كانت أمنية الشهيدة الصحفية آيات خضورة، قبل أن يقتلها الاحتلال: (اليوم أحلامنا إنه لو استشهدنا، إنه الناس تعرفنا، نستشهد جسد واحد وما نكون أشلاء)." data-en="The Martyr’s Biography: This was the wish of the martyred journalist Ayat Khudour before she was killed by the occupation: (Today, our dream is that if we are martyred, people will know us, that we die as one whole body, not as scattered remains.)"></p>
            <p class="martyr-martyrdom-date2" data-ar="تاريخ الاستشهاد: ۲۰۲٣/١١/۲١" data-en="Date of martyrdom: 21/11/2023"></p>
          </div>
          <img src="../imgs/ayaat.jpg" alt="Ayaat Khadoura">
        </div>
        <a href="story.php?martyr_id=11" class="view-story-btn2" data-ar="عرض القصة" data-en="View Story">عرض القصة</a>
      </div>
    </section>
    <div class="add-martyr-cta2" id="add2">
      <a class="add-martyr-btn" href="addMartyr.php" id="addMartyrBtn"
         data-ar="＋ إضافة شهيد" data-en="+ Add a martyr"></a>

      <a class="view-more-button" href="#" id="viewMoreBtn" data-ar="عرض المزيد" data-en="View More"></a>
    </div>
  

  </main>
  <button class="to-top" id="toTop" title="إلى الأعلى" aria-label="إلى الأعلى">↑</button>
  <script src="translator.js?v=3"></script>
  <script src="script.js?v=16" defer></script>
  <script>
    document.addEventListener('click', (e)=>{
      const t = e.target.closest('.toggle-dd');
      if(!t) return;
      e.preventDefault();
      document.querySelectorAll('.dropdown').forEach(d=>d.classList.remove('open'));
      const dd = document.getElementById('dd-'+t.getAttribute('data-dd'));
      if(dd) dd.classList.toggle('open');
    });
    document.addEventListener('DOMContentLoaded', ()=>{
      if (window.applyManualI18n) applyManualI18n();
      const addBtn = document.getElementById('addMartyrBtn');
      if(addBtn){
        document.addEventListener('mousemove', (e)=>{
          const r = addBtn.getBoundingClientRect();
          const cx = r.left + r.width/2, cy = r.top + r.height/2;
          const dist = Math.hypot(e.clientX - cx, e.clientY - cy);
          if(dist < 140) addBtn.classList.add('near'); else addBtn.classList.remove('near');
        });
      }
      const input   = document.getElementById('searchInput');
      const btn     = document.getElementById('searchBtn');
      const ul      = document.getElementById('searchSuggest');
      const msg     = document.getElementById('searchMsg');
      const lang    = localStorage.getItem('q_lang') || document.documentElement.lang || 'ar';
      const cards = [...document.querySelectorAll('.story-card')].map(card=>({
        id: card.id,
        nameAr: (card.getAttribute('data-name-ar')||'').trim(),
        nameEn: (card.getAttribute('data-name-en')||'').trim()
      }));

      function findLocal(q){
        q = q.trim(); if(!q) return [];
        const ql = q.toLowerCase();
        return cards.filter(c =>
          c.nameAr.includes(q) || c.nameEn.toLowerCase().includes(ql)
        );
      }
      const crossIndex = [
        { names:['الشهيدة الطفلة هند رجب','Hind Rajab'], url:'category-children.php#hind' },
        { names:['الشهيد الطفل يوسف أبو موسى','Yousef Abu Mousa'], url:'category-children.php#yousef' },
        { names:['الشهيدة يارا الحصري','Yara Al-Hasri'], url:'category-women.php#yara' },
        { names:['الشهيدة إيمان الحصري','Iman Al-Hasri'], url:'category-women.php#iman' },
      ];
      function findCross(q){
        const ql = q.trim().toLowerCase(); if(!ql) return null;
        for(const item of crossIndex){
          if(item.names.some(n => n.toLowerCase().includes(ql))) return item.url;
        }
        return null;
      }

      function showSuggest(list){
        if(!list.length){ ul.style.display='none'; return; }
        ul.innerHTML = list.map(c=>{
          const name = (lang==='ar') ? c.nameAr : c.nameEn || c.nameAr;
          return `<li class="suggest-item" data-id="${c.id}">${name}</li>`;
        }).join('');
        ul.style.display='block';
      }
      function clearMsg(){ msg.style.display='none'; msg.innerHTML=''; }

      function search(){
        clearMsg();
        const q = input.value.trim();
        if(!q){ ul.style.display='none'; return; }

        const local = findLocal(q);
        if(local.length === 1){
          ul.style.display='none';
          const el = document.getElementById(local[0].id);
          el.scrollIntoView({behavior:'smooth', block:'center'});
          el.style.boxShadow='0 0 0 3px var(--tutti) inset';
          setTimeout(()=> el.style.boxShadow='none', 1200);
          return;
        }
        if(local.length > 1){ showSuggest(local); return; }

        const crossURL = findCross(q);
        if(crossURL){ location.href = crossURL; return; }
        const addURL = 'addMartyr.php';
        msg.innerHTML = (lang==='ar')
          ? `هذا الشهيد غير موجود. <a href="${addURL}" style="color:#000;text-decoration:underline">إضافة شهيد</a>`
          : `This martyr was not found. <a href="${addURL}" style="color:#000;text-decoration:underline">Add a martyr</a>`;
        msg.style.display='block';
        ul.style.display='none';
      }

      input.addEventListener('input', ()=>{
        const q = input.value.trim();
        if(!q){ ul.style.display='none'; clearMsg(); return; }
        showSuggest(findLocal(q));
      });
      input.addEventListener('keydown', e=>{ if(e.key==='Enter') search(); });
      btn.addEventListener('click', search);
      ul.addEventListener('click', (e)=>{
        const li = e.target.closest('.suggest-item'); if(!li) return;
        const id = li.getAttribute('data-id');
        document.getElementById(id)?.scrollIntoView({behavior:'smooth', block:'center'});
        ul.style.display='none';
      });
      if (location.hash){
        history.replaceState(null,'',location.pathname+location.search);
        window.scrollTo({top:0, behavior:'instant'});
      }
      applyDailyRotationOnMartyrs();
    });
    function hashDay(seed){
      let h = 2166136261;
      for(let i=0;i<seed.length;i++){ h ^= seed.charCodeAt(i); h = Math.imul(h, 16777619); }
      return (h>>>0);
    }
    function pickDaily(items, n, seedStr){
      const out = []; if(!items || !items.length || n<=0) return out;
      let h = hashDay(seedStr); const pool = items.slice();
      while(out.length < n && pool.length){
        h = (Math.imul(h, 1103515245) + 12345) >>> 0;
        const idx = h % pool.length;
        out.push(pool.splice(idx, 1)[0]);
      }
      return out;
    }
    function applyDailyRotationOnMartyrs(){
      const key = 'q_items_index';
      const idx = JSON.parse(localStorage.getItem(key) || '[]');
      const pool = idx.filter(x=>{
        if(x.page === 'Martyrs.php') return false;
        const notFixed = (x.id !== 'fouad' && x.id !== 'osama');
        return notFixed;
      });

      if(pool.length < 3) return;

      const today = new Date();
      const seed  = today.toISOString().slice(0,10);
      const picks = pickDaily(pool, 3, seed);
      const targets = Array.from(document.querySelectorAll('.stories .story-card[data-rot]')).slice(0,3);
      if(targets.length !== 3) return;

      targets.forEach((card, i)=>{
        const p = picks[i]; if(!p) return;

        const imgEl = card.querySelector('img');
        if(imgEl && p.imgSrc){ imgEl.src = p.imgSrc; }

        const titleEl = card.querySelector('.story-title');
        if(titleEl){
          if(p.nameAr) titleEl.setAttribute('data-ar', p.nameAr);
          if(p.nameEn) titleEl.setAttribute('data-en', p.nameEn);
        }

        const textEl = card.querySelector('.story-text');
        if(textEl){
          if(p.textAr) textEl.setAttribute('data-ar', p.textAr);
          if(p.textEn) textEl.setAttribute('data-en', p.textEn);
        }

        const dateEl = card.querySelector('.story-date');
        if(dateEl){
          if(p.dateISO) dateEl.setAttribute('data-date', p.dateISO);
        }

        card.setAttribute('data-src-page', p.page);
        card.setAttribute('data-src-id',   p.id);
      });
      if (window.setLang) setLang(localStorage.getItem('q_lang') || document.documentElement.lang || 'ar');
    }

    document.addEventListener('DOMContentLoaded', ()=>{
      const wrappers = Array.from(document.querySelectorAll('.martyr-wrapper'));
      const btn = document.getElementById('viewMoreBtn');
      let visibleCount = 3; // أول 3 كروت
      const increment = 3; // كل مرة يظهر 3 كروت إضافية

      // إخفاء الكروت الزائدة
      // إخفاء الكروت الزائدة — حافظ على flex لما تظهر
    wrappers.forEach((w, i)=>{
      if(i >= visibleCount) w.style.display = 'none';
      else w.style.display = 'flex'; // تأكد أنها flex للثلاثة الأولى
    });


      btn.addEventListener('click', (e)=>{
        e.preventDefault();
        const hidden = wrappers.filter(w => w.style.display === 'none');
        hidden.slice(0, increment).forEach(w => w.style.display = 'flex');
        visibleCount += increment;

        // لما تخلص الكروت، نخفي الزر
        if(visibleCount >= wrappers.length) btn.style.display = 'none';
      });
    });

    document.addEventListener('DOMContentLoaded', function() {
      const currentLang = localStorage.getItem('q_lang') || 'ar';
      document.querySelectorAll('.view-story-btn2').forEach(btn => {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          const url = new URL(this.href, window.location.origin);
          url.searchParams.set('lang', currentLang);
          window.location.href = url.toString();
        });
      });
    });

  </script>
</body>
</html>

<?php include 'footer.php'; ?>
