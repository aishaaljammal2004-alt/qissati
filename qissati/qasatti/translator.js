// ===== translator.js =====

// كاش محلي خفيف
const Q_TR_CACHE_KEY = 'q_translate_cache_v1';
function trLoadCache(){
  try { return JSON.parse(localStorage.getItem(Q_TR_CACHE_KEY) || '{}'); }
  catch(e){ return {}; }
}
function trSaveCache(c){ localStorage.setItem(Q_TR_CACHE_KEY, JSON.stringify(c)); }

function detectLang(text){
  // بسيط: وجود أحرف عربية
  const hasArabic = /[\u0600-\u06FF]/.test(text);
  return hasArabic ? 'ar' : 'en';
}

async function translateText(text, from, to){
  if(!text || from===to) return text;

  // كاش
  const cache = trLoadCache();
  const key = `${from}:${to}:${text}`.slice(0, 5000);
  if(cache[key]) return cache[key];

  const endpoint = (window.TRANSLATE_ENDPOINT || "https://translate.argosopentech.com/translate");

  try{
    const res = await fetch(endpoint, {
      method: "POST",
      headers: {"Content-Type":"application/json"},
      body: JSON.stringify({
        q: text,
        source: from,
        target: to,
        format: "text"
      })
    });
    if(!res.ok) throw new Error('translate http '+res.status);
    const data = await res.json();
    const out = (data.translatedText || '').trim() || text;
    cache[key] = out; trSaveCache(cache);
    return out;
  }catch(err){
    console.warn('translate error:', err);
    // فشل الترجمة ⇒ نرجع النص الأصلي (حتى لا يتعطل الحفظ)
    return text;
  }
}

/**
 * يضمن أن الكائن يحتوي حقول عربية/إنجليزية لكل field
 * fields مثال: ['name','story','bio'...]
 * returns: {needs_review: boolean, data: obj}
 */
async function ensureBilingual(obj, fields){
  let needsReview = false;
  const out = {...obj};

  for(const f of fields){
    const v_ar = out[`${f}_ar`] ?? '';
    const v_en = out[`${f}_en`] ?? '';

    if(v_ar && v_en) continue; // جاهز

    // أحدهما ناقص ⇒ اكتشاف اللغة من النص الموجود
    const seed = v_ar || v_en || '';
    const seedLang = detectLang(seed) || 'ar';
    const otherLang = (seedLang === 'ar') ? 'en' : 'ar';

    // لو ما في نص أساساً (فارغ)، تجاهل
    if(!seed.trim()) { out[`${f}_ar`] = ''; out[`${f}_en`] = ''; continue; }

    // ترجم للنقص
    const translated = await translateText(seed, seedLang, otherLang);

    // لو الترجمة رجعت نفس النص، اعتبره يحتاج مراجعة فقط لو اللغتين مختلفتين
    if(translated.trim() === seed.trim()) needsReview = true;

    out[`${f}_${seedLang}`] = seed;
    out[`${f}_${otherLang}`] = translated;
  }

  return { needs_review: needsReview, data: out };
}

// لغة الواجهة ثابتة عبر الصفحات
function getCurrentLang(){
  try { return localStorage.getItem('q_lang') || document.documentElement.lang || 'ar'; }
  catch(e){ return 'ar'; }
}
function setCurrentLang(lang){
  localStorage.setItem('q_lang', lang);
  document.documentElement.lang = lang;
  document.documentElement.dir  = (lang==='ar'?'rtl':'ltr');
}

window.QTranslate = {
  detectLang,
  translateText,
  ensureBilingual,
  getCurrentLang,
  setCurrentLang
};
