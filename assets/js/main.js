/* Khuông Việt – tương tác giao diện */
(function () {
  var d = document;

  // Menu di động
  var drawer = d.getElementById('kv-drawer');
  var burger = d.getElementById('kv-burger');
  function setDrawer(open) {
    if (!drawer) return;
    drawer.classList.toggle('open', open);
    d.body.style.overflow = open ? 'hidden' : '';
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (burger) burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) { var f = drawer.querySelector('input,a,button'); if (f) f.focus(); }
  }
  if (burger) burger.addEventListener('click', function () { setDrawer(true); });
  if (drawer) {
    drawer.addEventListener('click', function (e) {
      if (e.target.closest('.shade') || e.target.closest('.close')) setDrawer(false);
    });
  }
  d.addEventListener('keydown', function (e) { if (e.key === 'Escape') setDrawer(false); });

  // Bóng đổ khi menu dính đầu trang + nút lên đầu trang
  var nav = d.querySelector('.nav');
  var toTop = d.getElementById('kv-top');
  function onScroll() {
    var y = window.scrollY || 0;
    if (nav) nav.classList.toggle('is-stuck', nav.getBoundingClientRect().top <= 0 && y > 40);
    if (toTop) toTop.classList.toggle('show', y > 600);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  // Sao chép liên kết bài viết
  var copy = d.getElementById('kv-copy');
  if (copy) {
    copy.addEventListener('click', function () {
      var label = copy.querySelector('span');
      var done = function () { if (label) { label.textContent = 'Đã sao chép'; setTimeout(function () { label.textContent = 'Sao chép liên kết'; }, 2000); } };
      if (navigator.clipboard) navigator.clipboard.writeText(location.href).then(done, function () {});
    });
  }

  // Sao chép mã DOI (không mở trang khác)
  d.querySelectorAll('.doi-copy').forEach(function (b) {
    b.addEventListener('click', function () {
      var t = b.getAttribute('data-copy');
      var done = function () { b.textContent = 'Đã sao chép'; setTimeout(function () { b.textContent = 'Sao chép'; }, 2000); };
      if (navigator.clipboard) navigator.clipboard.writeText(t).then(done, function () {});
    });
  });

  // Bảng trong nội dung bài: bọc cuộn ngang trên điện thoại
  d.querySelectorAll('.entry > table').forEach(function (t) {
    var w = d.createElement('div'); w.className = 'table-wrap';
    t.parentNode.insertBefore(w, t); w.appendChild(t);
  });
})();
