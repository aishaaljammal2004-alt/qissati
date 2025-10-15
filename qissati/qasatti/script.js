/* ============ لغة الواجهة ============ */
function getLang() {
  try { return localStorage.getItem('q_lang') || document.documentElement.lang || 'ar'; }
  catch(e){ return 'ar'; }
}
function setLang(lang) {
  localStorage.setItem('q_lang', lang);
  document.documentElement.lang = lang;
  document.documentElement.dir  = (lang === 'ar' ? 'rtl' : 'ltr');
  
}

/* ترجمة عناصر الواجهة اليدوية */
function applyUILangTexts() {
  const lang = getLang();

  // نصوص
  document.querySelectorAll('[data-ar]').forEach(el => {
    const ar = el.getAttribute('data-ar');
    const en = el.getAttribute('data-en') || ar || '';
    el.textContent = (lang === 'ar') ? ar : en;
  });

  // Placeholder
  document.querySelectorAll('[data-ph-ar]').forEach(el => {
    const ar = el.getAttribute('data-ph-ar');
    const en = el.getAttribute('data-ph-en') || ar || '';
    el.setAttribute('placeholder', (lang === 'ar') ? ar : en);
  });

  // خيارات select
  document.querySelectorAll('select option[data-ar]').forEach(op => {
    const ar = op.getAttribute('data-ar');
    const en = op.getAttribute('data-en') || ar || '';
    op.textContent = (lang === 'ar') ? ar : en;
  });

  // عنوان الصفحة
  const t = document.querySelector('title');
  if (t && t.hasAttribute('data-ar')) {
    t.textContent = (lang === 'ar') ? t.getAttribute('data-ar') : t.getAttribute('data-en');
  }

  // عدّاد
  const countEl = document.getElementById('martyrsCount');
  if (countEl) {
    const val = parseInt(countEl.getAttribute('data-target') || countEl.textContent.replace(/[^\d]/g, ''), 10) || 0;
    const fmt = new Intl.NumberFormat(lang === 'ar' ? 'ar-EG' : 'en-US');
    countEl.textContent = fmt.format(val);
  }

  // ✅ تمييز اللغة المختارة داخل القائمة
  document.querySelectorAll('#dd-lang a').forEach(a => {
    a.classList.toggle('active', a.getAttribute('data-lang') === lang);
  });
}

/* تشغيل القوائم المنسدلة */
document.addEventListener('click', (e) => {
  const trg = e.target.closest('.has-caret.toggle-dd');
  if (!trg) return;
  e.preventDefault();
  document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('open'));
  const dd = document.getElementById('dd-' + trg.getAttribute('data-dd'));
  if (dd) dd.classList.toggle('open');
});

document.querySelectorAll('.toggle-dd').forEach(function(btn){
  btn.addEventListener('click', function(e){
    e.preventDefault();
    const parentLi = btn.parentElement;

    // إغلاق أي dropdown مفتوح آخر
    document.querySelectorAll('.menu li.has-dropdown').forEach(function(li){
      if(li !== parentLi) li.classList.remove('open');
    });

    // فتح/إغلاق الـ dropdown الحالي
    parentLi.classList.toggle('open');
  });
});


/* تغيير اللغة من القائمة */
document.addEventListener('click', (e) => {
  const a = e.target.closest('#dd-lang a[data-lang]');
  if (!a) return;
  e.preventDefault();
  setLang(a.getAttribute('data-lang'));
  location.reload();
  applyUILangTexts();

  // ✅ إغلاق كل القوائم المفتوحة بعد تغيير اللغة
  document.querySelectorAll('.dropdown, .menu li.has-dropdown').forEach(el => el.classList.remove('open'));
});


/* زر للأعلى */
(function setupToTop() {
  const toTop = document.getElementById('toTop');
  if (!toTop) return;
  window.addEventListener('scroll', () => {
    toTop.style.display = (window.scrollY > 200) ? 'grid' : 'none';
  });
  toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();

/* تأثير اقتراب زر الإضافة */
(function setupAddBtnNear() {
  const addBtn = document.getElementById('addStoryBtn') || document.getElementById('addChildBtn') || document.querySelector('.add-btn');
  if (!addBtn) return;
  document.addEventListener('mousemove', (e) => {
    const r = addBtn.getBoundingClientRect();
    const cx = r.left + r.width / 2, cy = r.top + r.height / 2;
    const dist = Math.hypot(e.clientX - cx, e.clientY - cy);
    if (dist < 140) addBtn.classList.add('near'); else addBtn.classList.remove('near');
  });
})();

/* ============ تحميل الصفحة ============ */
document.addEventListener('DOMContentLoaded', () => {
  setLang(getLang());
  applyUILangTexts();
});


const currentLang = document.documentElement.lang; // "ar" أو "en"
const wrappers = document.querySelectorAll(".martyr-wrapper");
const cards = document.querySelectorAll(".martyr-card2");

if (currentLang === "en") {
  wrappers.forEach(w => w.classList.add("en"));
  cards.forEach(c => c.classList.add("en"));
}

// زر الرجوع للأعلى
const toTopBtn = document.getElementById("toTop");

window.addEventListener("scroll", () => {
  if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
    toTopBtn.classList.add("show");
  } else {
    toTopBtn.classList.remove("show");
  }
});

toTopBtn.addEventListener("click", () => {
  window.scrollTo({ top: 0, behavior: "smooth" });
});
