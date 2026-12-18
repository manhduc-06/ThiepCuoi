/* Ảnh Cưới — "Ảnh thiệp" (giao diện Cắt giấy): vẽ bìa thiệp có tên khách thành một ảnh để gửi kèm link.
   Dữ liệu: <script id="cg-card-data"> {eyebrow, groom, bride, date, lunar, greet, sub, img:{...}}; nút [data-card-img="Tên khách"].
   Bố cục theo bìa trên trang (khung rộng 390, vẽ ×3): chữ trên nền kem -> cảnh hiên nhà (390×300) -> dải đỏ "Trân trọng kính mời".
   Điện thoại: mở bảng chia sẻ (ảnh + tin nhắn + link). Máy tính: chép ảnh vào bộ nhớ để dán vào Zalo; không chép được thì tải ảnh về.
   Ảnh + font tải sẵn khi mở trang, nên lúc bấm vẽ xong ngay (Safari chỉ cho chia sẻ ngay sau cú bấm). */
(function () {
  'use strict';
  var el = document.getElementById('cg-card-data');
  if (!el) return;
  var D;
  try { D = JSON.parse(el.textContent); } catch (e) { return; }
  var __ = window.__ || function (s) { return s; };
  var toast = function (m, t) { if (window.AC && AC.toast) AC.toast(m, t); };

  var W = 390, K = 3, FONT = '"Noto Serif Display", "Cormorant Garamond", Georgia, serif';
  var SCRIPT = '"Pinyon Script", ' + FONT, AMP = '"Great Vibes", ' + FONT;
  var imgs = {}, ready = null, isReady = false;
  var load = function () {
    if (ready) return ready;
    var ps = Object.keys(D.img).map(function (k) {
      return new Promise(function (res) {
        var im = new Image();
        im.onload = function () { imgs[k] = im; res(); };
        im.onerror = function () { res(); };
        im.src = D.img[k];
      });
    });
    var sample = [D.eyebrow, D.groom, D.bride, D.date, D.lunar, D.greet, D.sub, 'ÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬĐÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỠỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴ'].join(' ');
    if (document.fonts && document.fonts.load) {
      ps.push(document.fonts.load('400 40px "Noto Serif Display"', sample + sample.toLowerCase()).catch(function () {}));
      ps.push(document.fonts.load('italic 400 40px "Noto Serif Display"', sample + sample.toLowerCase()).catch(function () {}));
      ps.push(document.fonts.load('400 40px "Pinyon Script"', sample + sample.toLowerCase()).catch(function () {}));
      ps.push(document.fonts.load('400 40px "Great Vibes"', '&').catch(function () {}));
    }
    ready = Promise.all(ps).then(function () { isReady = true; });
    return ready;
  };
  load();

  // Chữ giãn cách (letter-spacing) vẽ từng ký tự, căn giữa tại cx.
  var spaced = function (ctx, s, cx, y, sp) {
    var chars = Array.from(s), w = 0, i;
    for (i = 0; i < chars.length; i++) w += ctx.measureText(chars[i]).width + (i < chars.length - 1 ? sp : 0);
    var x = cx - w / 2;
    ctx.textAlign = 'left';
    for (i = 0; i < chars.length; i++) { ctx.fillText(chars[i], x, y); x += ctx.measureText(chars[i]).width + sp; }
    ctx.textAlign = 'center';
  };
  // Ngắt dòng theo bề rộng tối đa.
  var wrap = function (ctx, s, max) {
    var words = String(s).split(/\s+/), lines = [], cur = '';
    words.forEach(function (w) {
      var t = cur ? cur + ' ' + w : w;
      if (cur && ctx.measureText(t).width > max) { lines.push(cur); cur = w; } else cur = t;
    });
    if (cur) lines.push(cur);
    return lines;
  };
  // Cỡ chữ lớn nhất (≤ size) để s vừa max.
  var fit = function (ctx, s, style, size, max, fam) {
    for (; size > 14; size -= 1) { ctx.font = style + ' ' + size + 'px ' + (fam || FONT); if (ctx.measureText(s).width <= max) break; }
    return size;
  };
  // Vẽ ảnh vào khung (meet, căn giữa) như <use> của SVG.
  var meet = function (ctx, im, x, y, w, h) {
    if (!im) return;
    var k = Math.min(w / im.naturalWidth, h / im.naturalHeight), dw = im.naturalWidth * k, dh = im.naturalHeight * k;
    ctx.drawImage(im, x + (w - dw) / 2, y + (h - dh) / 2, dw, dh);
  };

  /** Vẽ cả ảnh; trả về canvas. Hai lượt: lượt đầu (ctx đo) để biết chiều cao. */
  var render = function (name) {
    var layout = function (ctx, draw) {
      var y = 0, cx = W / 2;
      ctx.textAlign = 'center'; ctx.textBaseline = 'alphabetic';
      // Phần chữ trên nền kem.
      if (draw) { ctx.fillStyle = '#f4eadd'; ctx.fillRect(0, 0, W, 4000); }
      y += 52;
      if (D.eyebrow) {
        ctx.font = '400 14.4px ' + FONT; ctx.fillStyle = '#a3202f';
        if (draw) spaced(ctx, D.eyebrow.toUpperCase(), cx, y, 14.4 * .14);
        // Nét gạch + bông hoa vàng (giống .eyebrow::after).
        y += 17;
        if (draw) {
          ctx.strokeStyle = '#c9a96b'; ctx.lineWidth = 1;
          ctx.beginPath(); ctx.moveTo(cx - 61, y); ctx.lineTo(cx - 15, y); ctx.moveTo(cx + 15, y); ctx.lineTo(cx + 61, y); ctx.stroke();
          ctx.fillStyle = '#b8924f';
          for (var a = 0; a < 5; a++) { ctx.save(); ctx.translate(cx, y); ctx.rotate(a * Math.PI * 2 / 5); ctx.beginPath(); ctx.ellipse(0, -3.4, 1.7, 2.6, 0, 0, Math.PI * 2); ctx.fill(); ctx.restore(); }
          ctx.beginPath(); ctx.arc(cx, y, 1.6, 0, Math.PI * 2); ctx.fill();
        }
        y += 6;
      }
      // Tên viết thư pháp, "&" vàng ở giữa.
      var nm = [D.groom, D.bride].filter(Boolean);
      var ns = Math.min.apply(null, nm.map(function (s) { return fit(ctx, s, '400', 52, W - 50, SCRIPT); }).concat([52]));
      nm.forEach(function (s, i) {
        if (i) {
          y += ns * .6 * .9;
          if (draw) { ctx.font = '400 ' + (ns * .6) + 'px ' + AMP; ctx.fillStyle = '#b8924f'; ctx.fillText('&', cx, y - ns * .08); }
        }
        y += ns * 1.25;
        if (draw) { ctx.font = '400 ' + ns + 'px ' + SCRIPT; ctx.fillStyle = '#861726'; ctx.fillText(s, cx, y - ns * .38); }
      });
      if (D.date) {
        y += 30; ctx.font = '400 14.7px ' + FONT; ctx.fillStyle = '#5a1a22';
        if (draw) spaced(ctx, D.date.toUpperCase(), cx, y, 14.7 * .2);
      }
      if (D.lunar) {
        ctx.font = 'italic 400 15.2px ' + FONT; ctx.fillStyle = '#8a5f5a';
        wrap(ctx, D.lunar, W - 40).forEach(function (l) { y += 24; if (draw) ctx.fillText(l, cx, y); });
      }
      y += 26;
      // Cảnh hiên nhà: các lớp giống $cg_scene('hero').
      var sy = y;
      if (draw) {
        ['bia-sau', 'bia-dao', 'bia-den-trai', 'bia-den-phai', 'bia-truoc'].forEach(function (k) { if (imgs[k]) ctx.drawImage(imgs[k], 0, sy, W, 300); });
        meet(ctx, imgs['co-dau'], 84, sy + 60, 116, 208);
        meet(ctx, imgs['chu-re'], 194, sy + 39, 102, 229);
        if (imgs.hoa) [[52, 34, 9], [318, 18, 8], [214, 96, 7], [150, -12, 8], [360, 150, 9]].forEach(function (p) { ctx.drawImage(imgs.hoa, p[0], sy + p[1], p[2], p[2]); });
      }
      y += 300;
      // Dải đỏ: lời mời có tên khách.
      var by = y;
      var lines = [];
      y += 34 + 14.4;
      // Tên ngắn (≤ 14 ký tự) viết thư pháp như trên bìa (.cg-invite b.cg-script); tên dài giữ chữ nghiêng.
      var script = Array.from(name).length <= 14;
      var gStyle = script ? '400' : 'italic 400', gFam = script ? SCRIPT : FONT, gLh = script ? 1.3 : 1.2;
      var gs = fit(ctx, name, gStyle, script ? 48 : 40, W - 40, gFam);
      ctx.font = gStyle + ' ' + gs + 'px ' + gFam;
      lines = wrap(ctx, name, W - 40);
      var ny = y + 6;
      y = ny + lines.length * gs * gLh;
      ctx.font = 'italic 400 16.3px ' + FONT;
      var sub = D.sub ? wrap(ctx, D.sub, W - 40) : [];
      var subY = y + 10;
      y = subY + sub.length * 24.5 + 40;
      if (draw) {
        var g = ctx.createLinearGradient(0, by, 0, y);
        g.addColorStop(0, '#8f1b2a'); g.addColorStop(1, '#6a141f');
        ctx.fillStyle = g; ctx.fillRect(0, by, W, y - by);
        ctx.fillStyle = '#ecd2c0'; ctx.font = '400 14.4px ' + FONT;
        spaced(ctx, D.greet.toUpperCase(), cx, by + 34 + 12, 14.4 * .16);
        ctx.fillStyle = '#fbf1e4'; ctx.font = gStyle + ' ' + gs + 'px ' + gFam;
        lines.forEach(function (l, i) { ctx.fillText(l, cx, ny + (i + 1) * gs * gLh - gs * (script ? .4 : .3)); });
        ctx.fillStyle = '#ecd2c0'; ctx.font = 'italic 400 16.3px ' + FONT;
        sub.forEach(function (l, i) { ctx.fillText(l, cx, subY + (i + 1) * 24.5 - 6); });
      }
      return Math.ceil(y);
    };
    var c = document.createElement('canvas'), ctx = c.getContext('2d');
    var h = layout(ctx, false);
    c.width = W * K; c.height = h * K;
    ctx = c.getContext('2d');
    ctx.scale(K, K);
    layout(ctx, true);
    return c;
  };

  // dataURL -> Blob, chạy đồng bộ để không lỡ "cú bấm" khi gọi navigator.share.
  var toBlob = function (url) {
    var p = url.split(','), bin = atob(p[1]), a = new Uint8Array(bin.length);
    for (var i = 0; i < bin.length; i++) a[i] = bin.charCodeAt(i);
    return new Blob([a], { type: p[0].split(':')[1].split(';')[0] });
  };
  var download = function (blob, file) {
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob); a.download = file;
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function () { URL.revokeObjectURL(a.href); }, 4000);
  };

  var go = function (b) {
    var name = b.getAttribute('data-card-img') || '';
    var file = 'thiep-' + (b.getAttribute('data-card-file') || 'khach');
    var text = (b.getAttribute('data-share-text') || '').trim(), url = b.getAttribute('data-share-url') || '';
    var c = render(name);
    var touch = /Mobi|Android|iPhone|iPad/i.test(navigator.userAgent) || (navigator.maxTouchPoints > 1 && /Mac/.test(navigator.platform));
    if (touch && navigator.canShare) {
      var f = new File([toBlob(c.toDataURL('image/jpeg', .9))], file + '.jpg', { type: 'image/jpeg' });
      var data = { files: [f], text: text ? text + ' ' + url : url };
      if (navigator.canShare(data)) {
        navigator.share(data).catch(function (err) {
          if (err && err.name === 'AbortError') return;
          download(f, f.name); toast(__('Đã tải ảnh thiệp về máy — gửi ảnh rồi gửi kèm link.'));
        });
        return;
      }
    }
    var png = toBlob(c.toDataURL('image/png'));
    if (navigator.clipboard && navigator.clipboard.write && window.ClipboardItem && window.isSecureContext) {
      navigator.clipboard.write([new ClipboardItem({ 'image/png': png })]).then(function () {
        var t = b.textContent; b.textContent = __('Đã chép ảnh ✓');
        setTimeout(function () { b.textContent = t; }, 2000);
        toast(__('Đã chép ảnh thiệp — dán (Ctrl+V) vào Zalo, rồi bấm "Sao chép link" để gửi kèm link.'));
      }, function () { download(png, file + '.png'); toast(__('Đã tải ảnh thiệp về máy.')); });
      return;
    }
    download(png, file + '.png'); toast(__('Đã tải ảnh thiệp về máy.'));
  };

  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-card-img]');
    if (!b) return;
    e.preventDefault();
    var done = function () { try { go(b); } catch (err) { toast(__('Chưa tạo được ảnh thiệp, thử lại giúp mình.'), 'error'); } };
    if (isReady) return done();
    // Bấm khi ảnh chưa tải xong: đợi rồi vẽ (trên điện thoại có thể phải bấm lại để mở bảng chia sẻ).
    b.disabled = true;
    load().then(function () { b.disabled = false; done(); });
  });
})();
