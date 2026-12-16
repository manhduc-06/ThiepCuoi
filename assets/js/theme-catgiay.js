/* Giao diện "Cắt giấy": lật từng màn như lật thiệp. Mỗi mục của trang là một màn chiếm trọn màn hình; thanh dưới đáy có nút
   màn trước / màn sau. Lật bằng: nút dưới đáy, vuốt lên/xuống khi đã ở mép màn, lăn chuột khi đã ở mép màn, phím ← →.
   Màn cao hơn màn hình thì cuộn bình thường bên trong.
   Tự lật như xem phim: khách để yên vài giây thì màn dài tự trôi xuống hết rồi sang màn kế; chạm / cuộn / gõ phím / rê chuột là dừng,
   để yên lại thì chạy tiếp. Tới màn cuối thì thôi. Nút ở giữa thanh dưới đáy để tạm dừng / chạy lại (nhớ trong phiên xem).
   Màn 1 là bìa (không có bìa đỏ riêng): đứng yên tới khi khách bấm "Mở thiệp" — cú chạm đó cũng bật nhạc (music.js).
   Không tự lật khi: thiệp mời riêng / menu đang mở, đang gõ hoặc đã gõ dở trong form, người dùng bật "giảm chuyển động".
   Không chạy khi đang sửa (trang soạn cần cuộn liền mạch);
   không có JS thì trang vẫn cuộn dọc như mọi giao diện khác. */
(function () {
  'use strict';
  var root = document.documentElement, body = document.body;
  if (root.getAttribute('data-theme') !== 'catgiay' || body.classList.contains('is-draft')) return;
  var t = window.__ || function (s) { return s; };
  var $ = function (sel, el) { return (el || document).querySelector(sel); };

  // ── Danh sách màn (theo thứ tự trên trang; mục nào không có thì bỏ qua) ──
  var pages = [];
  var add = function (el, label, part) { if (el) pages.push({ el: el, label: label, part: part || '' }); };
  var title = function (el, fallback) {
    var h = el && $('h2', el);
    var s = h ? h.textContent.replace(/\s+/g, ' ').trim() : '';
    return s || fallback;
  };
  var intro = $('section.intro');
  add(intro, t('Thiệp cưới'), 'a');
  if (intro && $('.main-photo:not(.slot-empty), .pw:not(.slot-empty)', intro)) add(intro, 'Save the date', 'b');
  [['#couple', 'Hai bên gia đình'], ['#event', 'Lễ cưới'], ['#location', 'Địa điểm'], ['#lich-trinh', 'Lịch trình'], ['section.quote', 'Lời yêu thương'], ['#gallery', 'Album'],
    ['section.cta', 'Gửi ảnh'], ['#rsvp', 'Xác nhận'], ['#loi-chuc', 'Lời chúc'], ['#mung-cuoi', 'Mừng cưới']].forEach(function (p) {
    var el = $(p[0]);
    if (p[0] === '#loi-chuc' && el) {             // 2 màn: (a) form gửi lời chúc · (b) đọc lời chúc (chưa có lời nào thì chưa có màn b)
      add(el, t('Gửi lời chúc'), 'a');
      if ($('[data-wish-list] .wish', el)) add(el, title(el, t(p[1])), 'b');
      return;
    }
    add(el, title(el, t(p[1])));
  });
  add($('footer.wd-foot'), t('Lời cảm ơn'));
  if (pages.length < 2) return;

  // ── Thanh điều hướng dưới đáy ──
  var bar = document.createElement('nav');
  bar.className = 'cg-pager';
  bar.setAttribute('aria-label', t('Chuyển màn'));
  bar.innerHTML = '<button type="button" class="cg-pager-prev"><i aria-hidden="true">←</i> <span></span></button>' +
    '<button type="button" class="cg-pager-n"><i aria-hidden="true"></i><span aria-live="polite"></span></button>' +
    '<button type="button" class="cg-pager-next"><span></span> <i aria-hidden="true">→</i></button>';
  var btnPrev = bar.children[0], btnAuto = bar.children[1], count = btnAuto.lastElementChild, btnNext = bar.children[2];
  body.appendChild(bar);

  var opened = false, cur = -1, lockUntil = 0, navBar = $('[data-nav]');
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var arm = function () {};                       // gán thật ở phần "Tự lật" bên dưới
  var edges = function () {}, edgeTop = 0, edgeBottom = 0;   // gán thật ở phần lăn chuột bên dưới

  var labels = function () {
    var i = cur, first = i === 0, last = i === pages.length - 1;
    btnPrev.hidden = first;
    if (!first) btnPrev.lastElementChild.textContent = pages[i - 1].label;
    bar.classList.toggle('cg-first', first);   // màn 1 = bìa: nút "Mở thiệp" nổi bật
    btnNext.firstElementChild.textContent = first ? t('Mở thiệp') : (last ? t('Về đầu thiệp') : pages[i + 1].label);
    count.textContent = (i + 1) + ' / ' + pages.length;
  };

  // Lời chúc quá dài: thu còn 6 dòng + nút "Xem thêm" / "Thu gọn".
  var wishList = $('[data-wish-list]');
  var clampWishes = function () {
    if (!wishList) return;
    [].forEach.call(wishList.querySelectorAll('.wish:not([hidden]):not([data-cg-cut])'), function (w) {
      var p = $('p', w);
      if (!p || !p.clientHeight) return;
      w.setAttribute('data-cg-cut', '');
      if (p.scrollHeight <= p.clientHeight + 4) return;
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'cg-wish-more'; b.textContent = t('Xem thêm');
      b.setAttribute('aria-expanded', 'false');
      b.addEventListener('click', function () {
        var open = w.classList.toggle('cg-open');
        b.textContent = open ? t('Thu gọn') : t('Xem thêm');
        b.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      p.parentNode.insertBefore(b, p.nextSibling);
    });
  };

  var show = function (i, dir, anchor) {
    i = (i + pages.length) % pages.length;
    if (i === cur && !anchor) return;
    var p = pages[i];
    pages.forEach(function (q) { q.el.classList.remove('cg-on', 'cg-fwd', 'cg-back'); });
    if (p.part) p.el.setAttribute('data-cg-part', p.part);
    void p.el.offsetWidth;                        // màn vừa hiện lại -> hiệu ứng vào màn chạy lại từ đầu
    [].forEach.call(p.el.querySelectorAll('.cg-swapped'), function (b) { b.classList.remove('cg-swapped'); });   // vào màn: chạy hoạt cảnh đầy đủ
    p.el.classList.add('cg-on');
    if (!reduced && cur !== -1) p.el.classList.add(dir < 0 ? 'cg-back' : 'cg-fwd');
    if (cur !== -1) { var hint = $('[data-music-hint]'); if (hint) hint.hidden = true; }   // như khi cuộn: khách đã tương tác -> tắt gợi ý nhạc
    cur = i;
    if (i > 0) opened = true;
    root.classList.toggle('cg-dark', p.el.matches('.quote'));   // ảnh nền tối -> logo + ☰ màu kem
    labels();
    if (p.part === 'b') clampWishes();
    var sb = root.style.scrollBehavior;
    root.style.scrollBehavior = 'auto';           // app.css đặt smooth cho html — sang màn mới phải về đầu màn ngay
    window.scrollTo(0, 0);
    if (anchor && anchor !== p.el && p.el.contains(anchor)) anchor.scrollIntoView({ block: 'start' });
    root.style.scrollBehavior = sb;
    lockUntil = Date.now() + 700;
    edgeTop = edgeBottom = 0; edges();          // màn mới: tính lại "đã nằm yên ở mép" từ lúc này
    // Phần "hiện dần khi cuộn tới" (wedding.js) của màn này: cho hiện luôn theo nhịp vào màn, không chờ cuộn.
    setTimeout(function () {
      [].forEach.call(p.el.querySelectorAll('.reveal:not(.in)'), function (el) { el.classList.add('in'); });
    }, 60);
    arm();
  };
  var go = function (dir) { if (Date.now() >= lockUntil) show(cur + dir, dir); };

  // Mở màn chứa một phần tử (liên kết #muc trong menu, nút "Xem địa điểm", địa chỉ có sẵn #rsvp…).
  var reveal = function (target) {
    if (!target) return false;
    for (var i = 0; i < pages.length; i++) {
      var p = pages[i];
      if (p.el !== target && !p.el.contains(target)) continue;
      if (p.part) {
        var inB = !!(target.closest && target.closest('.intro-main, .photowall, .wish-list, .wish-more-row'));
        if ((p.part === 'b') !== inB) continue;
      }
      show(i, i < cur ? -1 : 1, target);
      return true;
    }
    return false;
  };
  var byHash = function (hash) {
    if (!hash || hash.length < 2) return null;
    try { return document.getElementById(decodeURIComponent(hash.slice(1))); } catch (e) { return null; }
  };

  root.classList.add('cg-paged');
  if (!reveal(byHash(location.hash))) show(0, 1);
  lockUntil = 0;

  // Khách vừa gửi lời chúc / bấm "Xem thêm lời chúc": thu gọn lời mới hiện; lời chúc đầu tiên thì thêm màn đọc lời chúc.
  if (wishList && window.MutationObserver) new MutationObserver(function () {
    var at = -1, has = false;
    pages.forEach(function (p, i) { if (p.el.id === 'loi-chuc') { if (p.part === 'b') has = true; else at = i; } });
    if (!has && at > -1 && $('.wish', wishList)) {
      pages.splice(at + 1, 0, { el: pages[at].el, label: title(pages[at].el, t('Lời chúc')), part: 'b' });
      if (cur > at) cur++;
      labels();
    }
    clampWishes();
  }).observe(wishList, { childList: true, subtree: true, attributes: true, attributeFilter: ['hidden'] });

  btnPrev.addEventListener('click', function () { go(-1); });
  btnNext.addEventListener('click', function () { go(1); });
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href^="#"]');
    if (!a || e.defaultPrevented) return;
    if (reveal(byHash(a.getAttribute('href')))) e.preventDefault();
  });
  window.addEventListener('hashchange', function () { reveal(byHash(location.hash)); });

  // ── Vuốt / lăn chuột / phím: chỉ lật khi thao tác BẮT ĐẦU lúc trang đã nằm ở mép màn (đang đọc dở thì cuộn như thường) ──
  var blocked = function () {
    var a = document.activeElement;
    return root.classList.contains('has-cover') || root.classList.contains('ic-lock') || root.classList.contains('ic-open') ||
      body.style.overflow === 'hidden' || !!$('[data-nav].open') || !!(a && /^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName));
  };
  var atTop = function () { return window.scrollY <= 1; };
  var atBottom = function () { return window.scrollY + window.innerHeight >= root.scrollHeight - 2; };

  var ty = 0, tx = 0, tTop = false, tBottom = false, tOk = false;
  window.addEventListener('touchstart', function (e) {
    tOk = e.touches.length === 1 && !blocked() && !(e.target.closest && e.target.closest('input, textarea, select, iframe, .cg-pager'));
    if (!tOk) return;
    ty = e.touches[0].clientY; tx = e.touches[0].clientX; tTop = atTop(); tBottom = atBottom();
  }, { passive: true });
  window.addEventListener('touchend', function (e) {
    if (!tOk || !e.changedTouches.length) return;
    tOk = false;
    var dy = e.changedTouches[0].clientY - ty, dx = e.changedTouches[0].clientX - tx;
    if (Math.abs(dy) < 56 || Math.abs(dy) < Math.abs(dx) * 1.4) return;
    if (dy < 0 && tBottom) go(1); else if (dy > 0 && tTop) go(-1);
  }, { passive: true });

  /* Lăn chuột / bàn rê. Hai điều phải xử lý:
     (1) bàn rê có quán tính: sự kiện wheel còn bắn 1–2 giây sau khi nhấc tay, lực giảm dần. "Thao tác mới" = có quãng nghỉ > 200ms
         HOẶC lực bỗng mạnh lên (khách đẩy tiếp) — nếu chỉ chờ quãng nghỉ thì cuối màn dài đẩy mãi không sang màn;
     (2) vừa lật xong, quán tính còn lại không được cuộn luôn màn mới xuống dưới -> nuốt hết phần còn lại của thao tác đó.
     Chỉ lật khi trang đã nằm yên ở mép màn ít nhất 350ms (đang cuộn đà tới mép thì dừng ở mép, đẩy thêm lần nữa mới sang). */
  edges = function () {
    var now = Date.now();
    edgeTop = atTop() ? (edgeTop || now) : 0;
    edgeBottom = atBottom() ? (edgeBottom || now) : 0;
    if (navBar) navBar.classList.toggle('cg-stuck', window.scrollY > 4);   // cuộn chút là thanh menu có nền, tiêu đề không đè logo
  };
  edges();
  window.addEventListener('scroll', edges, { passive: true });
  window.addEventListener('resize', edges, { passive: true });
  var lastWheel = 0, lastAbs = 0, eating = false, eatFrom = 0;
  window.addEventListener('wheel', function (e) {
    var now = Date.now(), abs = Math.abs(e.deltaY);
    var fresh = now - lastWheel > 200 || abs > lastAbs + 3;
    lastWheel = now; lastAbs = abs;
    if (eating) {
      if ((fresh && now > eatFrom + 450) || now > eatFrom + 1600) eating = false;
      else { e.preventDefault(); return; }
    }
    if (!fresh || abs < 4 || abs < Math.abs(e.deltaX) || now < lockUntil || blocked()) return;
    edges();
    var since = e.deltaY > 0 ? edgeBottom : edgeTop;
    if (!since || now - since < 350) return;
    eating = true; eatFrom = now;
    e.preventDefault();
    go(e.deltaY > 0 ? 1 : -1);
  }, { passive: false });

  // ── Nhóm tab trong màn ("Địa điểm", "Lịch trình": Nhà trai / Nhà gái). Khi tự lật: xem hết các tab rồi mới sang màn kế. ──
  var groups = [].map.call(document.querySelectorAll('[data-cg-venue]'), function (box) {
    var tabs = [].slice.call(box.querySelectorAll('[data-cg-tab]')), panels = [].slice.call(box.querySelectorAll('[data-cg-panel]'));
    var g = { box: box, n: tabs.length };
    g.on = function () { for (var i = 0; i < tabs.length; i++) if (tabs[i].classList.contains('is-on')) return i; return 0; };
    g.set = function (n, focus) {
      if (!tabs[n] || n === g.on()) return;
      tabs.forEach(function (b, i) {
        b.classList.toggle('is-on', i === n);
        b.setAttribute('aria-selected', i === n ? 'true' : 'false');
        b.tabIndex = i === n ? 0 : -1;
        panels[i].classList.toggle('is-on', i === n);
      });
      box.classList.add('cg-swapped');
      if (focus) tabs[n].focus();
    };
    tabs.forEach(function (b, i) {
      b.tabIndex = b.classList.contains('is-on') ? 0 : -1;
      b.addEventListener('click', function () { g.set(i); });
      b.addEventListener('keydown', function (e) {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        e.stopPropagation(); e.preventDefault();    // ← → ở đây là đổi tab, không phải lật màn
        g.set((i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length, true);
      });
    });
    return g;
  });
  var groupIn = function (el) { for (var i = 0; i < groups.length; i++) if (el.contains(groups[i].box)) return groups[i]; return null; };

  // ── Tự lật như xem phim ──
  var ss = function (v) {
    try { if (v === undefined) return sessionStorage.getItem('cg-auto'); sessionStorage.setItem('cg-auto', v); } catch (e) { /* chế độ riêng tư */ }
    return null;
  };
  var DWELL = 6500, DWELL_FORM = 12000, AFTER_DRIFT = 3000, SPEED = 30;   // ms · ms · ms · px/giây
  var paused = reduced || ss() === '0', timer = 0, raf = 0, pos = 0, last = 0;
  var dirty = function (el) {                     // khách đã gõ dở gì đó trong màn này -> không lật đi mất
    return [].some.call(el.querySelectorAll('textarea, input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"]):not(.hp)'),
      function (f) { return f.value !== f.defaultValue; });
  };
  var stopDrift = function () { if (raf) { cancelAnimationFrame(raf); raf = 0; root.style.scrollBehavior = ''; } };
  var step = function (now) {
    if (blocked() || Math.abs(window.scrollY - pos) > 40) { stopDrift(); return arm(); }   // khách tự cuộn -> nhường lại
    pos += Math.min(now - last, 100) / 1000 * SPEED;
    last = now;
    window.scrollTo(0, pos);
    if (atBottom()) { stopDrift(); return arm(AFTER_DRIFT); }
    raf = requestAnimationFrame(step);
  };
  var tick = function () {
    if (document.hidden || blocked() || dirty(pages[cur].el)) return arm();
    // Chỉ trôi khi phần còn khuất đủ dài; dư chút "chân" (≤ 1/5 màn) thì lật luôn, khỏi bò chậm rồi chờ thêm.
    var rest = root.scrollHeight - window.scrollY - window.innerHeight;
    if (rest > Math.max(120, window.innerHeight * 0.2)) {
      root.style.scrollBehavior = 'auto';
      pos = window.scrollY; last = performance.now();
      raf = requestAnimationFrame(step);
      return;
    }
    var g = groupIn(pages[cur].el);
    if (g && g.on() < g.n - 1) { g.set(g.on() + 1); return arm(); }
    lockUntil = 0;
    go(1);
  };
  arm = function (ms) {
    clearTimeout(timer);
    bar.classList.remove('cg-run');
    if (paused || cur === pages.length - 1 || (cur === 0 && !opened)) return;   // bìa: chờ khách bấm "Mở thiệp"
    ms = ms || (pages[cur].el.matches('#rsvp, #loi-chuc, #mung-cuoi') ? DWELL_FORM : DWELL);
    bar.style.setProperty('--cg-dwell', ms + 'ms');
    void bar.offsetWidth;                         // vạch đếm chạy lại từ đầu
    bar.classList.add('cg-run');
    timer = setTimeout(tick, ms);
  };
  var poke = function () { stopDrift(); arm(); };
  var paint = function () {
    bar.classList.toggle('cg-paused', paused);
    btnAuto.setAttribute('aria-pressed', paused ? 'false' : 'true');
    btnAuto.title = paused ? t('Tự lật màn') : t('Tạm dừng tự lật');
    btnAuto.setAttribute('aria-label', btnAuto.title);
  };
  if (reduced) btnAuto.disabled = true;
  btnAuto.addEventListener('click', function () { paused = !paused; ss(paused ? '0' : '1'); paint(); poke(); });
  ['touchstart', 'pointerdown', 'wheel', 'keydown'].forEach(function (ev) {
    window.addEventListener(ev, poke, { passive: true, capture: true });
  });
  // Chrome tự bắn mousemove khi trang cuộn dưới con trỏ đứng yên -> chỉ tính khi con trỏ thật sự dời chỗ.
  var mx = -1, my = -1;
  window.addEventListener('mousemove', function (e) {
    if (Math.abs(e.screenX - mx) + Math.abs(e.screenY - my) < 4) return;
    mx = e.screenX; my = e.screenY;
    poke();
  }, { passive: true });
  document.addEventListener('visibilitychange', poke);
  paint();
  arm();

  window.addEventListener('keydown', function (e) {
    if (blocked() || e.altKey || e.ctrlKey || e.metaKey) return;
    if (e.key === 'ArrowRight' || (e.key === 'PageDown' && atBottom())) go(1);
    else if (e.key === 'ArrowLeft' || (e.key === 'PageUp' && atTop())) go(-1);
  });
})();
