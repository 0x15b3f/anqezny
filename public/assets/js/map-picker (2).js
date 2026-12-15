/* أنقذني — خريطة تحديد الموقع: Leaflet + بلاطات OpenStreetMap المفتوحة، بدون مفتاح API وبدون خدمة مدفوعة.
   الخريطة تنسّق فقط مع الحقول المخفية latitude/longitude؛ الإحداثيات نفسها تأتي من زر «تحديد موقعي الحالي» في app.js. */
(function () {
  const box = document.getElementById('rescueMap');
  if (!box || typeof L === 'undefined') return;

  const latIn = document.getElementById('latitude');
  const lngIn = document.getElementById('longitude');
  const readout = document.getElementById('locationCoords');
  const status = document.getElementById('locationStatus');
  if (!latIn || !lngIn) return;

  const arDigits = (value) => String(value).replace(/[0-9]/g, (d) => '٠١٢٣٤٥٦٧٨٩'[d]);
  const setStatus = (text) => { if (status) status.textContent = text; };

  const EGYPT_CENTER = [26.8206, 30.8025];
  const savedLat = parseFloat(latIn.value);
  const savedLng = parseFloat(lngIn.value);
  const hasSaved = latIn.value !== '' && lngIn.value !== '' && isFinite(savedLat) && isFinite(savedLng);

  L.Icon.Default.imagePath = box.dataset.iconPath || '';

  const map = L.map(box, { scrollWheelZoom: false });
  map.setView(hasSaved ? [savedLat, savedLng] : EGYPT_CENTER, hasSaved ? 16 : 6);

  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: 'خريطة © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
  }).addTo(map);

  let marker = null;
  let accuracyCircle = null;

  function place(lat, lng, accuracy) {
    const la = Number(lat);
    const ln = Number(lng);
    if (!isFinite(la) || !isFinite(ln)) return;

    latIn.value = la.toFixed(7);
    lngIn.value = ln.toFixed(7);

    if (marker) {
      marker.setLatLng([la, ln]);
    } else {
      marker = L.marker([la, ln], { draggable: true }).addTo(map);
      marker.on('dragend', () => {
        const point = marker.getLatLng();
        place(point.lat, point.lng, null);
        setStatus('تم تحريك الدبوس يدويًا. تأكد أن المكان صحيح قبل الإرسال.');
      });
    }

    if (accuracy) {
      if (accuracyCircle) {
        accuracyCircle.setLatLng([la, ln]).setRadius(accuracy);
      } else {
        accuracyCircle = L.circle([la, ln], {
          radius: accuracy, color: '#f36b16', weight: 1, fillColor: '#f36b16', fillOpacity: 0.12,
        }).addTo(map);
      }
    }

    if (readout) readout.textContent = la.toFixed(5) + ', ' + ln.toFixed(5);
  }

  map.on('click', (event) => {
    place(event.latlng.lat, event.latlng.lng, null);
    setStatus('تم تحديد الموقع من الخريطة. اكتب اسم الشارع أو المنطقة في خانة «موقع السيارة» فوق.');
  });

  document.addEventListener('anq:location', (event) => {
    const detail = event.detail || {};
    place(detail.lat, detail.lng, detail.accuracy);
    map.setView([detail.lat, detail.lng], 16);
    const accuracy = Math.round(detail.accuracy || 0);
    setStatus(accuracy
      ? 'تم تحديد موقعك من الجهاز بدقة ' + arDigits(accuracy) + ' متر تقريبًا. حرّك الدبوس لو المكان مش مضبوط.'
      : 'تم تحديد موقعك من الجهاز. حرّك الدبوس لو المكان مش مضبوط.');
  });

  if (hasSaved) {
    place(savedLat, savedLng, null);
    setStatus('هذه إحداثيات آخر محاولة إرسال. اضغط «تحديد موقعي الحالي» لتحديثها.');
  }

  // الخريطة تُبنى قبل أن يكتمل تخطيط الصفحة أحيانًا، فيظهر جزء منها فقط.
  window.setTimeout(() => map.invalidateSize(), 250);
})();
