<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include "db.php";
$activePage = 'addStory';
include 'header.php';

if (!isset($_SESSION['username'])) {
    echo "<div style='text-align:center; margin:40px auto; font-family:Tajawal, sans-serif;'>
            <p style='color:#b20000; font-size:20px;'>
              من فضلك <a href='account.php' style='color:#b20000; font-weight:bold;'>سجّل دخولك</a> لإضافة قصة.
            </p>
          </div>";
} else {
    $username = htmlspecialchars($_SESSION['username']);
    echo "
    <div class='welcome-box' style=\"background:#fff; padding:15px 25px; text-align:center;
        border-radius:12px; box-shadow:0 2px 6px rgba(0,0,0,0.1); width:fit-content; margin:30px auto;\">
      <p><strong>مرحبًا $username 🌿</strong><br>يسعدنا وجودك معنا.</p>
    </div>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title data-ar="قصتي | إضافة قصة" data-en="Qissati | Add a story">قصتي | إضافة قصة</title>

  <!-- ثبّت اللغة مبكّرًا -->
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
  <link rel="stylesheet" href="style.css?v=33" />

  <style>
  .wrap {
    max-width: 960px;
    margin: 30px auto;
    font-family: 'Tajawal', sans-serif;
  }

  .form-card {
    background: #fff;
    border: none !important;
    border-radius: 8px;
    padding: 24px 30px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08); /* 🔸 ظل ناعم مثل الكروت */
    transition: box-shadow 0.3s ease, transform 0.3s ease;
  }

  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  .form-grid .full {
    grid-column: 1 / -1;
  }

  label {
    font-weight: 800;
    margin-bottom: 6px;
    display: block;
    color: #333;
  }

  input,
  textarea,
  select {
    width: 100%;
    padding: 12px 14px;
    border-radius: 8px;
    border: none;
    background: #f9f9f9;
    font-size: 16px;
    outline: none;
    transition: box-shadow 0.2s ease, background 0.2s ease;
  }

  input:focus,
  textarea:focus,
  select:focus {
    background: #fff;
    box-shadow: 0 0 0 3px #8b0000; /* نفس لون الموقع */
  }
  

  textarea {
    min-height: 140px;
    resize: vertical;
  }

  .select-wrap {
    position: relative;
  }

  .select-wrap select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    padding-inline-end: 34px;
    padding-inline-start: 14px;
  }

  .actions {
    display: flex;
    gap: 12px;
    justify-content: flex-start;
    margin-top: 10px;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    font-weight: 900;
    background: #b20000; /* 🎨 نفس لون أزرار الموقع */
    color: #fff;
    cursor: pointer;
  }

  .btn:hover {
    background-color: #8b0000; /* لون عند المرور */
    transform: scale(1.05);
  }

  .btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    font-weight: 900;
    background: #b20000; /* 🎨 نفس لون أزرار الموقع */
    color: #fff;
    cursor: pointer;
  }

  .btn-cancel:hover {
    background-color: #8b0000; /* لون عند المرور */
    transform: scale(1.05);
  }

  .hint {
    color: #666;
    font-size: 13px;
    margin-top: 8px;
  }

  .ok {
    color: #0a7a0a;
    font-weight: 700;
  }

  .warn {
    color: #a00;
    font-weight: 700;
  }

  .section-title3 {
    text-align: center;
    font-size: 26px;
    font-weight: 900;
    margin-bottom: 20px;
    color: #222;
  }

  .welcome-box {
    background: #fff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    padding: 20px 25px;
    margin: 30px auto;
    width: 80%;
    max-width: 500px;
    text-align: center;
  }

  .welcome-box strong {
    color: #b20000;;
    font-size: 20px;
  }

  .welcome-box p {
    margin: 0;
    font-size: 16px;
    color: #333;
  }
</style>
</head>
<body data-page="addStory.php">

<?php
// ✅ السماح بالوصول للنموذج فقط عند تسجيل الدخول
if (isset($_SESSION['username'])):
?>
  <main class="wrap">
    <h2 class="section-title3" data-ar="إضافة قصة" data-en="Add A Story">إضافة قصة</h2>
    <div class="form-card">
      <!-- هنا نعرض أي رسالة أنشأناها في الـPHP -->
      <?php if (!empty($message)): ?>
        <div class="message"><?php echo $message; ?></div>
      <?php endif; ?>

      <!-- الفورم: method POST و enctype للصور -->
      <form id="storyForm" class="form-grid" method="POST" action="" enctype="multipart/form-data" novalidate>
        <div class="full">
          <label for="title" data-ar="عنوان القصة" data-en="Story title"><span class="req">*</span></label>
          <input id="title" name="title" type="text"
                 data-ph-ar="أدخل عنوان القصة"
                 data-ph-en="Enter The Story Title"
                 placeholder="أدخل عنوان القصة" required>
        </div>

        <div class="full">
          <label for="text" data-ar="نص القصة" data-en="Story text"><span class="req">*</span></label>
          <textarea id="text" name="content"
                    data-ph-ar="أكتب القصة هنا..."
                    data-ph-en="Write the story here…"
                    placeholder="أكتب القصة هنا..." required></textarea>

        </div>

        <div>
          <label for="dateISO" data-ar="تاريخ الاستشهاد" data-en="Martyrdom date"></label>
          <input id="dateISO" name="dateISO" type="date">
        </div>

        <div class="full">
          <label for="photo" data-ar="صورة" data-en="Image"></label>
          <input id="photo" name="photo" type="file" accept="image/*">
          <div class="preview" id="imgPreview" style="display:none">
            <img id="imgPreviewTag" alt="preview"/>
          </div>
        </div>

        <div class="full form-actions">
          <button type="submit" name="submit" class="btn" id="saveBtn" data-ar="حفظ القصة" data-en="Save story">حفظ القصة</button>
          <a href="stories.php#top" class="btn btn-secondary" data-ar="إلغاء" data-en="Cancel">إلغاء</a>
          <span id="saveMsg" class="hint"></span>
        </div>
      </form>
    </div>
  </main>
<?php endif; ?>

  <!-- زر للأعلى -->
  <button class="to-top" id="toTop" title="إلى الأعلى" aria-label="إلى الأعلى">↑</button>

  <!-- سكربتات -->
  <script> window.TRANSLATE_ENDPOINT = "https://translate.argosopentech.com/translate"; </script>
  <script src="translator.js?v=6"></script>

  <script>
    // ===== مفاتيح التخزين =====
    const LS_STORIES_KEY = 'q_user_stories';

    function getLang(){ return localStorage.getItem('q_lang') || document.documentElement.lang || 'ar'; }
    function setLang(lang){
      localStorage.setItem('q_lang', lang);
      document.documentElement.lang = lang;
      document.documentElement.dir  = (lang==='ar'?'rtl':'ltr');
    }

    function setUILangTexts(){
      const lang = getLang();
      document.querySelectorAll('[data-ar][data-en]').forEach(el=>{
        const ar = el.getAttribute('data-ar');
        const en = el.getAttribute('data-en');
        el.textContent = (lang==='ar') ? ar : en;
      });
      document.querySelectorAll('[data-ph-ar][data-ph-en]').forEach(el=>{
        const ar = el.getAttribute('data-ph-ar');
        const en = el.getAttribute('data-ph-en');
        el.placeholder = (lang==='ar') ? ar : en;
      });
      document.querySelectorAll('option[data-ar][data-en]').forEach(op=>{
        op.textContent = (lang==='ar') ? op.getAttribute('data-ar') : op.getAttribute('data-en');
      });
      const t = document.querySelector('title');
      if(t && t.hasAttribute('data-ar')) t.textContent = (lang==='ar') ? t.getAttribute('data-ar') : t.getAttribute('data-en');
    }

    // معاينة الصورة
    const photoInput = document.getElementById('photo');
    const previewBox = document.getElementById('imgPreview');
    const previewImg = document.getElementById('imgPreviewTag');
    if(photoInput){
      photoInput.addEventListener('change', ()=>{
        const f = photoInput.files && photoInput.files[0];
        if(!f){ previewBox.style.display='none'; return; }
        const fr = new FileReader();
        fr.onload = ()=>{ previewImg.src = fr.result; previewBox.style.display='flex'; };
        fr.readAsDataURL(f);
      });
    }

    // تحويل ملف لصورة base64
    function readFileAsDataURL(file){
      return new Promise((res,rej)=>{
        if(!file) return res('');
        const fr = new FileReader();
        fr.onload = ()=>res(fr.result);
        fr.onerror = rej;
        fr.readAsDataURL(file);
      });
    }

    // ------------ هنا التعديل الأساسي على حدث submit ------------
    document.getElementById('storyForm').addEventListener('submit', async function handleSubmit(e) {
  e.preventDefault();
  const lang = localStorage.getItem('q_lang') || 'ar';
  const saveMsg = document.getElementById('saveMsg');

  const title = (document.getElementById('title').value || '').trim();
  const text  = (document.getElementById('text').value  || '').trim();
  const date  = (document.getElementById('dateISO').value || '').trim();
  const file  = document.getElementById('photo').files[0];

  // التحقق من الحقول الأساسية
  if (!title || !text) {
    saveMsg.textContent = (lang === 'ar')
      ? '⚠️ الرجاء إدخال العنوان والنص.'
      : '⚠️ Please enter title and story text.';
    saveMsg.style.color = '#a00';
    return;
  }

  // عرض رسالة انتظار مؤقتة
  saveMsg.textContent = (lang === 'ar')
    ? '⏳ جاري الترجمة والحفظ...'
    : '⏳ Translating & saving...';
  saveMsg.style.color = '#555';

  // إعداد المسودة للحفظ المحلي
  const hasArabic = /[\u0600-\u06FF]/;
  const titleLang = hasArabic.test(title) ? 'ar' : 'en';
  const textLang  = hasArabic.test(text)  ? 'ar' : 'en';
  const imgDataURL = await readFileAsDataURL(file);

  const draft = {
    id: 's_' + Date.now(),
    dateISO: date,
    imgDataURL,
    title_ar: (titleLang === 'ar') ? title : '',
    title_en: (titleLang === 'en') ? title : '',
    text_ar:  (textLang === 'ar')  ? text  : '',
    text_en:  (textLang === 'en')  ? text  : ''
  };

  // ترجمة اختيارية
  if (window.QTranslate && typeof QTranslate.ensureBilingual === 'function') {
    try {
      const out1 = await QTranslate.ensureBilingual({ name_ar: draft.title_ar, name_en: draft.title_en }, ['name']);
      draft.title_ar = out1.data.name_ar || draft.title_ar;
      draft.title_en = out1.data.name_en || draft.title_en;

      const out2 = await QTranslate.ensureBilingual({ text_ar: draft.text_ar, text_en: draft.text_en }, ['text']);
      draft.text_ar = out2.data.text_ar || draft.text_ar;
      draft.text_en = out2.data.text_en || draft.text_en;
    } catch (err) {
      console.warn('translation failed', err);
    }
  }

  // حفظ محليًا (اختياري)
  try {
    const raw = localStorage.getItem('q_user_stories');
    const arr = raw ? JSON.parse(raw) : [];
    arr.unshift(draft);
    localStorage.setItem('q_user_stories', JSON.stringify(arr));
  } catch (err) {
    console.error('localStorage error', err);
  }

  // إلغاء الحدث ثم إرسال فعلي
  saveMsg.textContent = (lang === 'ar')
    ? '✅ تم الحفظ، جارٍ الإرسال...'
    : '✅ Saved locally, sending...';
  saveMsg.style.color = '#060';

  // إزالة المستمع حتى لا يتكرر الإرسال
  document.getElementById('storyForm').removeEventListener('submit', handleSubmit);

  // إرسال النموذج فعليًا للسيرفر
  setTimeout(() => {
    document.getElementById('storyForm').submit();
  }, 400);
});
    // ------------------------------------------------------------

    // تطبيق نصوص الواجهة بعد التحميل
    document.addEventListener('DOMContentLoaded', setUILangTexts);
  </script>

  <script>
    // زر للأعلى (مثال موجود عندك)
    const toTop = document.getElementById('toTop');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 250) toTop.classList.add('show'); else toTop.classList.remove('show');
    });
    toTop && toTop.addEventListener('click', ()=>window.scrollTo({ top:0, behavior:'smooth' }));
  </script>

</body>
</html>
<?php
if (!isset($_SESSION['username'])) {
    exit();
}
?>
<?php include 'footer.php'; ?>