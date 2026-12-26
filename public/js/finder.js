(function () {
  'use strict';
  var list = document.getElementById('list');
  if (!list) return;
  var rows = Array.prototype.slice.call(list.children);
  var status = document.getElementById('locate-status');
  var area = document.getElementById('area');
  var chips = Array.prototype.slice.call(document.querySelectorAll('[data-filter]'));
  var title = document.getElementById('title');
  var startButton = document.getElementById('start');
  var team = document.querySelector('.finder').dataset.team === '1';
  var none = document.getElementById('none');
  var me = null, meMarker = null, map = null, markers = {};

  function point(row) { return row.dataset.lat ? [+row.dataset.lat, +row.dataset.lng] : null; }

  function km(a, b) {
    var r = Math.PI / 180, dLat = (b[0] - a[0]) * r, dLng = (b[1] - a[1]) * r;
    var h = Math.pow(Math.sin(dLat / 2), 2) + Math.cos(a[0] * r) * Math.cos(b[0] * r) * Math.pow(Math.sin(dLng / 2), 2);
    return 12742 * Math.asin(Math.sqrt(h));
  }

  function dot(row) { return L.divIcon({ className: 'pin ' + row.dataset.status, iconSize: [20, 20] }); }

  // The five nearest chargers show their distance on the map; the rest stay small dots.
  function flag(row, first) {
    var tag = document.createElement('span');
    tag.className = first ? 'flag first' : 'flag';
    tag.textContent = row._text.replace('About ', '~');
    return L.divIcon({ className: 'flagwrap', html: tag, iconSize: [0, 0] });
  }

  if (window.L) {
    map = L.map('map', { zoomControl: false }).setView([31.49, 74.31], 11);
    map.attributionControl.setPrefix(false);
    L.control.zoom({ position: 'bottomleft' }).addTo(map);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    rows.forEach(function (row) {
      var p = point(row);
      if (!p) return;
      var link = document.createElement('a');
      link.href = row.dataset.url;
      link.textContent = row.dataset.name;
      markers[row.dataset.id] = L.marker(p, {
        title: row.dataset.name, alt: row.dataset.name,
        icon: dot(row)
      }).bindPopup(link);
    });
  } else {
    document.getElementById('map').hidden = true;
  }

  function matches(row, f) {
    if (f === 'to_call') return row.dataset.status === 'not_checked' || row.dataset.status === 'no_answer';
    if (f === 'working') return row.dataset.status === 'working';
    if (f === 'trial') return row.dataset.trial === 'yes';
    return true;
  }

  function draw() {
    var on = chips.filter(function (c) { return c.getAttribute('aria-pressed') === 'true'; })[0];
    var f = on ? on.dataset.filter : 'all', shown = [];
    rows.forEach(function (row) {
      var p = point(row), d = me && p ? km(me, p) : null, rough = row.dataset.exact !== '1';
      row._d = d === null ? Infinity : d;
      row._text = d === null ? '' : (rough ? 'About ' + Math.max(1, Math.round(d)) : (d < 10 ? d.toFixed(1) : Math.round(d))) + ' km';
      row.querySelector('.dist').textContent = row._text;
      row.hidden = !matches(row, f);
      if (!row.hidden) shown.push(row);
      var m = markers[row.dataset.id];
      if (m) { if (row.hidden) m.remove(); else m.addTo(map); }
    });
    if (me) rows.sort(function (a, b) { return a._d === b._d ? 0 : a._d - b._d; }).forEach(function (r) { list.appendChild(r); });
    none.hidden = shown.length > 0;
    if (me && !team) title.textContent = rows.length + (rows.length === 1 ? ' working charger' : ' working chargers');
    if (!map) return;
    var seen = rows.filter(function (r) { return !r.hidden && point(r); });
    seen.forEach(function (r, i) {
      var near = me && i < 5;
      markers[r.dataset.id].setIcon(near ? flag(r, i === 0) : dot(r)).setZIndexOffset(near ? 500 - i : 0);
    });
    var pts = seen.map(point);
    if (me) pts = [me].concat(pts.slice(0, 5));
    if (pts.length) map.fitBounds(pts, { paddingTopLeft: [45, 105], paddingBottomRight: [45, 50], maxZoom: 14, animate: false });
  }

  function start(p, label) {
    me = p;
    status.textContent = label;
    startButton.hidden = true;
    if (map) {
      if (meMarker) meMarker.remove();
      meMarker = L.marker(p, { icon: L.divIcon({ className: 'pin me', iconSize: [18, 18] }), title: 'Your starting point', alt: 'Your starting point', zIndexOffset: -1000 }).addTo(map);
    }
    try { sessionStorage.setItem('start', JSON.stringify([p, label, area.value])); } catch (e) { /* private mode */ }
    draw();
  }

  function locate() {
    if (!navigator.geolocation) { status.textContent = 'This browser cannot share a location. Choose an area instead.'; return; }
    status.textContent = 'Finding your location…';
    navigator.geolocation.getCurrentPosition(function (r) {
      area.value = '';
      start([r.coords.latitude, r.coords.longitude], 'Nearest to you first, in a straight line.');
    }, function (e) {
      status.textContent = e.code === 1
        ? 'Location is blocked. Allow it in your browser settings, or choose an area on the map.'
        : 'We could not find your location. Try again, or choose an area on the map.';
    }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 60000 });
  }
  document.querySelectorAll('[data-locate]').forEach(function (b) { b.addEventListener('click', locate); });

  area.addEventListener('change', function () {
    if (area.value) start(area.value.split(',').map(Number), 'Nearest to ' + area.options[area.selectedIndex].text + ' first, in a straight line.');
  });

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
      draw();
    });
  });

  // Keep the starting point while moving between the list and a charger.
  try {
    var saved = JSON.parse(sessionStorage.getItem('start'));
    if (saved) { area.value = saved[2]; start(saved[0], saved[1]); return; }
  } catch (e) { /* nothing saved */ }
  draw();

  // People who already allowed location do not need to tap again.
  if (navigator.permissions && navigator.permissions.query) {
    navigator.permissions.query({ name: 'geolocation' }).then(function (p) { if (p.state === 'granted' && !me) locate(); }).catch(function () {});
  }
})();
