<?php
 defined('BASEPATH') OR exit('No direct script access allowed');

/* Giao diện "Cắt giấy" (catgiay): bộ hình minh hoạ kiểu tranh cắt giấy — mái ngói đao cong, cửa sổ hồi văn,
   cô dâu chú rể Việt phục (ảnh assets/img/catgiay/), đôn đỏ. Cảnh dựng bằng SVG, chỉ nạp khi trang đang dùng giao diện này hoặc đang sửa.
   $cg_scene('hero' | 'walk' | 'door' | 'bow') trả về một cảnh ghép sẵn; $cg_gate là mái cổng đặt trên khung lời chúc. */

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
    <symbol id="cg-stool" viewBox="0 0 70 60">
      <path d="M14 30 8 59h7l6-23h28l6 23h7L56 30Z" fill="<?= $cg_dark ?>"/>
      <path d="M6 14C6 5 64 5 64 14L67 33C59 30 56 39 48 35 42 32 40 41 35 37 30 41 28 32 22 35 14 39 11 30 3 33Z" fill="<?= $cg_red ?>"/>
      <ellipse cx="35" cy="13" rx="29" ry="7.5" fill="<?= $cg_light ?>"/>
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
// Vách + cột + cửa sổ hồi văn dưới mái. $x = mép trái vách, $side = 'l' (cột bên phải vách) | 'r' (cột bên trái vách).
$cg_wall = function ($x, $y, $h, $side) use ($cg_dark, $cg_red) {
$post = $side === 'l' ? $x + 62 : $x - 8;
return '<rect x="' . $x . '" y="' . $y . '" width="62" height="' . $h . '" fill="#f1e2d5"/>'
. '<rect x="' . $post . '" y="' . $y . '" width="8" height="' . $h . '" fill="' . $cg_dark . '"/>'
. '<svg x="' . ($x + 11) . '" y="' . ($y + 26) . '" width="40" height="40" viewBox="0 0 60 60" color="' . $cg_red . '"><use href="#cg-lattice"/></svg>';
};
// Chú rể cao hơn cô dâu một chút: phóng 8%, giữ nguyên chân và tâm ngang.
$cg_groom = function ($x, $y, $w, $h, $cls = '', $flip = FALSE) use ($cg_use) {
$h2 = round($h * 1.08); $w2 = round($w * 1.08);
return $cg_use('cg-groom', $x - ($w2 - $w) / 2, $y + $h - $h2, $w2, $h2, $cls, $flip);
};
$cg_scene = function ($name) use ($cg_use, $cg_groom, $cg_wall, $cg_dark, $cg_red, $cg_cream, $cg_shade) {
$o = '';
if ($name === 'hero') {
$o = '<svg class="cg-scene cg-scene-hero" viewBox="0 0 390 300" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<g class="cg-house">' . $cg_wall(0, 104, 162, 'l') . $cg_use('cg-roof', -240, 0, 400, 130) . '</g>'
. $cg_use('cg-stool', 16, 212, 64, 55, 'cg-st') . $cg_use('cg-stool', 312, 212, 64, 55, 'cg-st')
. $cg_use('cg-bride', 84, 60, 116, 208, 'cg-b') . $cg_groom(198, 56, 94, 212, 'cg-g')
. '<path d="M20 264H370L390 300H0Z" fill="' . $cg_cream . '"/><path d="M20 264H370" stroke="' . $cg_shade . '" stroke-width="1.5"/>'
. '<path d="M42 282H348M42 277v10M348 277v10" stroke="' . $cg_shade . '" stroke-width="1.2" fill="none"/></svg>';
} elseif ($name === 'walk') {
$o = '<svg class="cg-scene cg-scene-walk" viewBox="0 0 390 250" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<g class="cg-house">' . $cg_wall(328, 104, 124, 'r') . $cg_use('cg-roof', 222, 0, 400, 130) . '</g>'
. '<path d="M0 232H250l16-12H390v30H0Z" fill="' . $cg_dark . '"/><path d="M0 228H248l16-12H390" stroke="' . $cg_red . '" stroke-width="3" fill="none"/>'
. '<g class="cg-pair">' . $cg_use('cg-bride', 70, 46, 104, 187) . $cg_groom(158, 40, 84, 189, '', TRUE) . '</g></svg>';
} elseif ($name === 'door') {
$o = '<svg class="cg-scene cg-scene-door" viewBox="0 0 390 250" preserveAspectRatio="xMaxYMax meet" aria-hidden="true">'
. '<g class="cg-house">' . $cg_wall(318, 110, 124, 'r') . $cg_use('cg-roof', 212, 6, 400, 130) . '</g>'
. '<g class="cg-lamp"><svg x="222" y="100" width="44" height="88" viewBox="0 0 60 120"><use href="#d-lantern"/></svg></g>'
. $cg_use('cg-bride', 44, 60, 98, 176, 'cg-b') . $cg_groom(150, 56, 80, 180, 'cg-g')
. '<path d="M0 236H390v14H0Z" fill="' . $cg_dark . '"/><path d="M0 233H390" stroke="' . $cg_red . '" stroke-width="3"/></svg>';
} elseif ($name === 'bow') {
$o = '<svg class="cg-scene cg-scene-bow" viewBox="0 0 390 230" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<svg x="286" y="96" width="34" height="34" viewBox="0 0 60 60" color="' . $cg_shade . '"><use href="#cg-lattice"/></svg>'
. '<svg x="70" y="96" width="34" height="34" viewBox="0 0 60 60" color="' . $cg_shade . '"><use href="#cg-lattice"/></svg>'
. $cg_use('cg-bride', 100, 22, 106, 190, 'cg-b') . $cg_groom(196, 18, 86, 194, 'cg-g')
. '<path d="M70 214H320M88 221H302" stroke="' . $cg_shade . '" stroke-width="1.5"/></svg>';
}
return $o;
};
$cg_gate = '<svg class="cg-gate" viewBox="0 0 400 124" aria-hidden="true"><use href="#cg-roof" width="400" height="130"/></svg>';
