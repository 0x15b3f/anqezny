/* أنقذني — الموقع الجغرافي: فلتر «الأقرب إليّ» في صفحة مراكز الصيانة، وخريطة موقع المركز في صفحة التفاصيل.
   لا يعمل أي شيء هنا إلا إذا وجد العنصر الخاص به، فالصفحتان تستخدم الملف نفسه. */
(function () {
  // ١) فلتر الأقرب: المتصفح يطلب إذن الموقع، ثم يُرسل الإحداثيين مع نموذج البحث نفسه.
  const nearbyBtn = document.getElementById('nearbyBtn');
  if (nearbyBtn) {
    const form = nearbyBtn.closest('form');
    const latIn = document.getElementById('nearbyLat');
    const lngIn = document.getElementById('nearbyLng');
    const status = document.getElementById('nearbyStatus');
    const say = (text) => { if (status) status.textContent = text; };

    nearbyBtn.addEventListener('click', function () {
      if (!navigator.geolocation) {
        say('متصفحك لا يدعم تحديد الموقع. اكتب المنطقة في خانة البحث بدلًا من ذلك.');
        return;
      }
      if (!form || !latIn || !lngIn) return;

      nearbyBtn.disabled = true;
      say('جارٍ طلب موقعك الحالي من المتصفح…');

      navigator.geolocation.getCurrentPosition(
        function (position) {
          latIn.value = position.coords.latitude.toFixed(7);
          lngIn.value = position.coords.longitude.toFixed(7);
          say('تم تحديد موقعك، جارٍ ترتيب المراكز من الأقرب…');
          form.submit();
        },
        function (error) {
          nearbyBtn.disabled = false;
          say(error && error.code === 1
            ? 'لم تسمح بالوصول إلى موقعك، فبقيت النتائج بترتيبها الافتراضي. يمكنك كتابة المنطقة في خانة البحث.'
            : 'تعذّر تحديد موقعك الآن، فبقيت النتائج بترتيبها الافتراضي. جرّب مرة أخرى أو اكتب المنطقة.');
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
      );
    });
  }

  // ٢) خريطة مراكز الصيانة: كل المراكز + موقع الزائر إن سمح، والترتيب من الأقرب.
  const centersMap = document.getElementById('centersMap');
  if (centersMap && typeof L !== 'undefined') {
    const dataEl = document.getElementById('centersMapData');
    let points = [];
    try { points = JSON.parse(dataEl ? dataEl.textContent : '[]') || []; } catch (e) { points = []; }

    const cityLat = parseFloat(centersMap.dataset.cityLat);
    const cityLng = parseFloat(centersMap.dataset.cityLng);
    const userLat = parseFloat(centersMap.dataset.userLat);
    const userLng = parseFloat(centersMap.dataset.userLng);
    const hasUser = isFinite(userLat) && isFinite(userLng);

    L.Icon.Default.imagePath = centersMap.dataset.iconPath || '';
    const map = L.map(centersMap, { scrollWheelZoom: false });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: 'خريطة © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
    }).addTo(map);

    const bounds = [];
    points.forEach(function (point) {
      const lat = parseFloat(point.lat);
      const lng = parseFloat(point.lng);
      if (!isFinite(lat) || !isFinite(lng)) return;
      const popup = document.createElement('div');
      const link = document.createElement('a');
      link.href = point.url;
      link.textContent = point.name;
      popup.appendChild(link);
      if (point.area) {
        const small = document.createElement('small');
        small.textContent = ' — ' + point.area;
        popup.appendChild(small);
      }
      L.marker([lat, lng]).addTo(map).bindPopup(popup);
      bounds.push([lat, lng]);
    });

    if (hasUser) {
      L.circleMarker([userLat, userLng], {
        radius: 9, color: '#f36b16', weight: 2, fillColor: '#f36b16', fillOpacity: 0.85,
      }).addTo(map).bindPopup('موقعك الحالي');
      bounds.push([userLat, userLng]);
    }

    if (bounds.length > 1) {
      map.fitBounds(bounds, { padding: [28, 28], maxZoom: 15 });
    } else if (bounds.length === 1) {
      map.setView(bounds[0], 14);
    } else if (isFinite(cityLat) && isFinite(cityLng)) {
      map.setView([cityLat, cityLng], 12);
    }
  }

  // ٣) خريطة موقع المركز في صفحة التفاصيل: Leaflet + بلاطات OpenStreetMap المفتوحة.
  const mapBox = document.getElementById('providerMap');
  if (mapBox && typeof L !== 'undefined') {
    const lat = parseFloat(mapBox.dataset.lat);
    const lng = parseFloat(mapBox.dataset.lng);
    if (isFinite(lat) && isFinite(lng)) {
      L.Icon.Default.imagePath = mapBox.dataset.iconPath || '';
      const map = L.map(mapBox, { scrollWheelZoom: false }).setView([lat, lng], 16);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: 'خريطة © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
      }).addTo(map);
      L.marker([lat, lng]).addTo(map).bindPopup(mapBox.dataset.name || 'موقع المركز');
    }
  }
})();
