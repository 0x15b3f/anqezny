/* أنقذني — سكربت الواجهة بعد التحويل إلى Blade: قوائم ونوافذ صغيرة فقط، والبيانات تأتي من الخادم */
(function () {
  const $ = (s) => document.querySelector(s);
  const $$ = (s) => Array.from(document.querySelectorAll(s));

  function toast(message) {
    const el = $('#toast');
    if (!el || !message) return;
    el.textContent = message;
    el.classList.add('show');
    clearTimeout(window.__toastTimer);
    window.__toastTimer = setTimeout(() => el.classList.remove('show'), 3500);
  }
  window.toast = toast;

  document.addEventListener('DOMContentLoaded', function () {
    if (window.__anqToast) toast(window.__anqToast);

    const menu = $('#menu');
    const nav = $('#nav');
    if (menu && nav) {
      menu.addEventListener('click', () => nav.classList.toggle('open'));
      nav.addEventListener('click', (e) => {
        if (e.target.tagName === 'A') nav.classList.remove('open');
      });
    }

    $$('.tabs [data-tab]').forEach((btn) => {
      btn.addEventListener('click', () => {
        $$('.tabs [data-tab]').forEach((b) => b.classList.toggle('active', b === btn));
        $$('.tab-content').forEach((panel) => panel.classList.toggle('hidden', panel.id !== btn.dataset.tab));
      });
    });

    const locate = $('#getLocation');
    if (locate) {
      locate.addEventListener('click', () => {
        if (!navigator.geolocation) {
          toast('المتصفح لا يدعم تحديد الموقع. اكتب العنوان يدويًا.');
          return;
        }
        const original = locate.textContent;
        locate.disabled = true;
        locate.textContent = 'جارٍ تحديد موقعك…';
        navigator.geolocation.getCurrentPosition(
          (pos) => {
            const lat = $('#latitude');
            const lng = $('#longitude');
            if (lat) lat.value = pos.coords.latitude.toFixed(7);
            if (lng) lng.value = pos.coords.longitude.toFixed(7);
            // كما كان قبل التعديل: لو خانة العنوان فاضية تُملأ بالإحداثيات حتى لا يفشل التحقق من الحقل المطلوب
            const address = $('#rescueLocation');
            if (address && !address.value.trim()) {
              address.value = 'موقع GPS: ' + pos.coords.latitude.toFixed(5) + ', ' + pos.coords.longitude.toFixed(5);
            }
            locate.disabled = false;
            locate.textContent = '◎ تحديث موقعي الحالي';
            // الخريطة في map-picker.js تسمع هذا الحدث وترسم الدبوس في نفس المكان
            document.dispatchEvent(new CustomEvent('anq:location', {
              detail: { lat: pos.coords.latitude, lng: pos.coords.longitude, accuracy: pos.coords.accuracy },
            }));
            toast('تم تحديد موقعك الحالي');
          },
          (err) => {
            locate.disabled = false;
            locate.textContent = original;
            const reasons = {
              1: 'المتصفح مش مسموح له بموقعك. اسمح بالوصول للموقع من إعدادات المتصفح ثم جرّب تاني، أو اكتب العنوان يدويًا.',
              2: 'تعذر تحديد موقعك الآن (إشارة GPS ضعيفة). جرّب تاني أو اكتب العنوان يدويًا.',
              3: 'تحديد الموقع أخد وقت أطول من المتوقع. جرّب تاني أو اكتب العنوان يدويًا.',
            };
            toast(reasons[err && err.code] || 'تعذر تحديد الموقع، اكتب العنوان يدويًا');
          },
          { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
      });
    }

    const roleSelect = $('#account_type');
    if (roleSelect) {
      const providerFields = $$('[data-provider-field]');
      const sync = () => {
        const isCustomer = roleSelect.value === 'customer' || roleSelect.value === '';
        providerFields.forEach((f) => f.classList.toggle('hidden', isCustomer));
      };
      roleSelect.addEventListener('change', sync);
      sync();
    }

    const chatForm = $('#chatForm');
    if (chatForm) {
      const box = $('#chatMessages');
      const input = $('#chatInput');
      const append = (text, who) => {
        const p = document.createElement('p');
        p.className = who;
        p.textContent = text;
        box.appendChild(p);
        box.scrollTop = box.scrollHeight;
      };
      const send = async (text) => {
        if (!text.trim()) return;
        append(text, 'user');
        input.value = '';
        try {
          const res = await fetch(chatForm.dataset.endpoint, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '',
            },
            body: JSON.stringify({ message: text }),
          });
          const data = await res.json();
          append(data.answer || 'تعذر الحصول على رد الآن.', 'bot');
        } catch (e) {
          append('تعذر الاتصال بالخادم. حاول مرة أخرى.', 'bot');
        }
      };
      chatForm.addEventListener('submit', (e) => {
        e.preventDefault();
        send(input.value);
      });
      $$('.quick button').forEach((b) => b.addEventListener('click', () => send(b.textContent)));
    }
  });
})();
