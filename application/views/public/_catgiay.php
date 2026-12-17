<?php
 defined('BASEPATH') OR exit('No direct script access allowed');

/* Giao diện "Cắt giấy" (catgiay): bộ hình minh hoạ kiểu tranh cắt giấy — mái ngói đao cong, cửa sổ hồi văn,
   cô dâu chú rể Việt phục và các cảnh (ảnh vẽ nhiều lớp, assets/img/catgiay/) ghép trong SVG để chạy chuyển động; chỉ nạp khi trang đang dùng giao diện này hoặc đang sửa.
   $cg_scene('hero' | 'walk' | 'door' | 'bow' | 'cam') trả về một cảnh ghép sẵn; $cg_gate là mái cổng đặt trên khung lời chúc. */

$cg_red = '#a3202f'; $cg_dark = '#861726'; $cg_light = '#b93445';
$cg_cream = '#f6ecdf'; $cg_shade = '#e2cdbb'; $cg_skin = '#f0d3bf'; $cg_hair = '#2b1114';

// Mái ngói: gân ngói + hàng đầu ngói tròn sinh bằng vòng lặp.
$cg_ribs = '';
for ($i = 0; $i <= 18; $i++) {
$xt = 122 + $i * (156 / 18); $xb = 34 + $i * (332 / 18);
$cg_ribs .= 'M' . round($xt, 1) . ' 40Q' . round($xt + ($xb - $xt) * .3, 1) . ' 82 ' . round($xb, 1) . ' 104';
}
$cg_tiles = '';
for ($x = 50; $x <= 350; $x += 12.5) { $cg_tiles .= '<circle cx="' . $x . '" cy="101" r="5"/>'; }
$cg_roof_body = 'M40 106C24 106 12 99 3 82C22 91 40 88 56 70C74 50 96 40 120 38H280C304 40 326 50 344 70C360 88 378 91 397 82C388 99 376 106 360 106Z';
?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <clipPath id="cg-roof-clip"><path d="<?= $cg_roof_body ?>"/></clipPath>
    <symbol id="cg-roof" viewBox="0 0 400 130">
      <path d="<?= $cg_roof_body ?>" fill="#ecd3c6" stroke="<?= $cg_dark ?>" stroke-width="1.6" stroke-linejoin="round"/>
      <g clip-path="url(#cg-roof-clip)"><path d="<?= $cg_ribs ?>" fill="none" stroke="#c98d88" stroke-width="1.2"/>
        <path d="M70 60Q200 44 330 60M48 80Q200 62 352 80" fill="none" stroke="#d9aaa2" stroke-width="1"/></g>
      <path d="M40 106C24 106 12 99 3 82C16 96 30 99 42 98H358C370 99 384 96 397 82C388 99 376 106 360 106Z" fill="<?= $cg_dark ?>"/>
      <g fill="#f8e9df" stroke="<?= $cg_dark ?>" stroke-width="1.3"><?= $cg_tiles ?></g>
      <rect x="110" y="25" width="180" height="15" rx="3" fill="<?= $cg_red ?>"/>
      <path d="M110 40C100 40 94 34 92 24C100 30 106 28 110 25ZM290 40C300 40 306 34 308 24C300 30 294 28 290 25Z" fill="<?= $cg_dark ?>"/>
      <path d="M200 6c5 0 8 4 8 8s-3 6-3 11h-10c0-5-3-7-3-11s3-8 8-8z" fill="<?= $cg_dark ?>"/>
      <rect x="52" y="108" width="296" height="9" fill="<?= $cg_red ?>"/>
      <path d="M60 121H340" stroke="<?= $cg_dark ?>" stroke-width="2.5" stroke-dasharray="14 5"/>
    </symbol>
    <symbol id="cg-lattice" viewBox="0 0 60 60">
      <g fill="none" stroke="currentColor" stroke-width="2.6">
        <rect x="2" y="2" width="56" height="56"/><rect x="20" y="20" width="20" height="20"/>
        <path d="M2 20H20V2M40 2V20H58M58 40H40V58M20 58V40H2M11 20V40M49 20V40M20 11H40M20 49H40"/>
      </g>
    </symbol>
    <!-- Chú rể: áo dài ngũ thân đỏ đô hoạ tiết chữ Thọ, khăn xếp — nhìn sang trái. -->
    <symbol id="cg-groom" viewBox="0 0 120 270"><image href="<?= asset_url('img/catgiay/chu-re.webp') ?>" width="120" height="270"/></symbol>
    <!-- Cô dâu: áo dài đỏ khoác áo the vàng, khăn vấn, cầm quạt — nhìn sang phải. -->
    <symbol id="cg-bride" viewBox="0 0 150 270"><image href="<?= asset_url('img/catgiay/co-dau.webp') ?>" width="150" height="270"/></symbol>
  </defs>
</svg>
<?php
$cg_use = function ($id, $x, $y, $w, $h, $cls = '', $flip = FALSE) {
return '<g' . ($cls !== '' ? ' class="' . $cls . '"' : '') . '><use href="#' . $id . '"'
. ($flip ? ' transform="translate(' . (2 * $x + $w) . ' 0) scale(-1 1)"' : '')
. ' x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '"/></g>';
};
// Lớp ảnh vẽ (assets/img/catgiay/*.webp) phủ trọn khung cảnh. $h = chiều cao khung (viewBox rộng 390).
$cg_img = function ($file, $h, $cls = '', $attr = '') {
return '<image' . ($cls !== '' ? ' class="' . $cls . '"' : '') . ' href="' . asset_url('img/catgiay/' . $file . '.webp') . '" width="390" height="' . $h . '"' . $attr . '/>';
};
// Đèn lồng / cành: cả khung là một lớp, xoay quanh điểm treo ($px, $py theo toạ độ khung); $k < 1 thì thu nhỏ quanh điểm treo.
$cg_hang = function ($file, $h, $px, $py, $cls, $k = 1) use ($cg_img) {
$t = $k != 1 ? ' transform="translate(' . $px . ' ' . $py . ') scale(' . $k . ') translate(' . (-$px) . ' ' . (-$py) . ')"' : '';
return '<g class="' . $cls . '" style="transform-origin:' . $px . 'px ' . $py . 'px">' . $cg_img($file, $h, '', $t) . '</g>';
};
// Cánh hoa đào rơi: $n cánh, mỗi cánh một nhịp / chỗ bắt đầu riêng.
$cg_petals = function ($h, $n) {
$o = '<g class="cg-petals">';
for ($i = 0; $i < $n; $i++) {
$x = 20 + ($i * 67) % 350; $sz = 7 + ($i * 5) % 6;
$o .= '<image class="cg-petal" href="' . asset_url('img/catgiay/hoa.webp') . '" x="' . $x . '" y="-14" width="' . $sz . '" height="' . $sz . '"'
. ' style="--fall:' . ($h + 30) . 'px;--dx:' . ((($i % 3) - 1) * 34) . 'px;animation-duration:' . (8 + ($i * 1.7) % 5) . 's;animation-delay:' . (1.6 + $i * 1.3) . 's"/>';
}
return $o . '</g>';
};
// Chú rể cao hơn cô dâu một chút: phóng 8%, giữ nguyên chân và tâm ngang.
$cg_groom = function ($x, $y, $w, $h, $cls = '', $flip = FALSE) use ($cg_use) {
$h2 = round($h * 1.08); $w2 = round($w * 1.08);
return $cg_use('cg-groom', $x - ($w2 - $w) / 2, $y + $h - $h2, $w2, $h2, $cls, $flip);
};
$cg_scene = function ($name) use ($cg_use, $cg_groom, $cg_img, $cg_hang, $cg_petals) {
$o = '';
if ($name === 'hero') {
// Hiên nhà ngói + cửa bức bàn, cành đào, 2 đèn lồng, đôn sứ + chậu hoa + nền gạch; cô dâu chú rể đi từ hai bên vào giữa.
$o = '<svg class="cg-scene cg-scene-hero" viewBox="0 0 390 300" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. $cg_img('bia-sau', 300, 'cg-house')
. $cg_hang('bia-dao', 300, 0, 30, 'cg-branch')
. $cg_hang('bia-den-trai', 300, 40, 0, 'cg-lamp2') . $cg_hang('bia-den-phai', 300, 350, 0, 'cg-lamp2 cg-lamp2--b')
. $cg_img('bia-truoc', 300, 'cg-st')
. $cg_use('cg-bride', 84, 60, 116, 208, 'cg-b') . $cg_groom(198, 56, 94, 212, 'cg-g')
. $cg_petals(300, 6) . '</svg>';
} elseif ($name === 'walk') {
// Cổng nhà trai bên phải, lối gạch + hoa; đôi uyên ương dắt tay bước về phía cổng.
$o = '<svg class="cg-scene cg-scene-walk" viewBox="0 0 390 250" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. $cg_img('le-sau', 250, 'cg-house')
. $cg_hang('le-den', 250, 290, 0, 'cg-lamp2', .62)
. $cg_img('le-truoc', 250, 'cg-ground')
. '<g class="cg-pair">' . $cg_use('cg-bride', 70, 46, 104, 187) . $cg_groom(158, 40, 84, 189, '', TRUE) . '</g></svg>';
} elseif ($name === 'door') {
// Trước cửa nhà: lòng cửa sáng vàng, 2 cánh cửa gỗ (hé mở khi vào màn, mở hẳn khi khách đã xác nhận), đèn lồng, bậc thềm.
// Hai cánh vẽ to hơn khung cửa -> thu 0.56 và đặt vào lòng cửa (toạ độ theo ảnh gốc 1248×800).
$leaf = function ($file, $cls, $hx) {
return '<g class="' . $cls . '" style="transform-origin:' . $hx . 'px 345px"><image href="' . asset_url('img/catgiay/' . $file . '.webp') . '" width="1248" height="800" transform="translate(519.6 273.3) scale(.56)"/></g>';
};
$o = '<svg class="cg-scene cg-scene-door" viewBox="0 0 390 250" preserveAspectRatio="xMaxYMax meet" aria-hidden="true">'
. '<g class="cg-house">' . $cg_img('cua-sau', 250)
. '<svg class="cg-doors" viewBox="0 0 1248 800" width="390" height="250">' . $leaf('cua-trai', 'cg-door-l', 901) . $leaf('cua-phai', 'cg-door-r', 1129) . '</svg></g>'
. $cg_hang('cua-den', 250, 248, 0, 'cg-lamp2', .55)
. $cg_img('cua-truoc', 250, 'cg-ground')
. $cg_use('cg-bride', 44, 60, 98, 176, 'cg-b') . $cg_groom(150, 56, 80, 180, 'cg-g') . '</svg>';
} elseif ($name === 'bow') {
// Màn cảm ơn: cổng nguyệt môn có trúc + đào phía sau, hai người đứng giữa, cánh đào rơi.
$o = '<svg class="cg-scene cg-scene-bow" viewBox="0 0 390 230" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. $cg_img('camon-sau', 230, 'cg-house')
. $cg_use('cg-bride', 100, 22, 106, 190, 'cg-b') . $cg_groom(196, 18, 86, 194, 'cg-g')
. $cg_petals(230, 5) . '</svg>';
} elseif ($name === 'cam') {
// Màn "Gửi ảnh": máy ảnh gỗ trên giá + dây phơi ảnh; đèn flash loé một lần.
$o = '<svg class="cg-scene cg-scene-cam" viewBox="95 12 200 200" preserveAspectRatio="xMidYMid meet" aria-hidden="true">'
. $cg_img('guianh', 225, 'cg-cam-art')
. '<g class="cg-flash" style="transform-origin:195px 83px">' . $cg_img('guianh-flash', 225) . '</g></svg>';
}
return $o;
};
$cg_gate = '<svg class="cg-gate" viewBox="0 0 400 124" aria-hidden="true"><use href="#cg-roof" width="400" height="130"/></svg>';
