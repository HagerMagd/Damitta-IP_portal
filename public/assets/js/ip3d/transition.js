/* Door page transition: the doors close before leaving a page and open on the next one. */
(function () {
  var door = document.getElementById('ip-door');
  var root = document.documentElement;
  if (!door || matchMedia('(prefers-reduced-motion: reduce)').matches) { try { sessionStorage.removeItem('ipDoor'); } catch (e) {} return; }

  function openDoors() {
    door.classList.add('is-open');
    setTimeout(function () { root.classList.remove('ip-door-in'); door.classList.remove('is-closing', 'is-open'); }, 900);
  }
  if (root.classList.contains('ip-door-in')) {
    try { sessionStorage.removeItem('ipDoor'); } catch (e) {}
    requestAnimationFrame(function () { requestAnimationFrame(openDoors); });
  }
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) { root.classList.remove('ip-door-in'); door.classList.remove('is-closing', 'is-open'); }
  });

  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest('a[href]');
    if (!a || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-bs-toggle')) return;
    var url;
    try { url = new URL(a.href, location.href); } catch (err) { return; }
    if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) return;
    if (url.pathname === location.pathname && url.search === location.search) return; // same page / anchors
    e.preventDefault();
    try { sessionStorage.setItem('ipDoor', '1'); } catch (err) {}
    door.classList.remove('is-open'); door.classList.add('is-closing');
    setTimeout(function () { location.href = url.href; }, 780);
  });
})();
