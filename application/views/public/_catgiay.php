<?php
 defined('BASEPATH') OR exit('No direct script access allowed');

/* Giao diện "Cắt giấy" (catgiay): bộ hình minh hoạ kiểu tranh cắt giấy — mái ngói đao cong, cửa sổ hồi văn,
   cô dâu chú rể áo dài khăn vấn, đôn đỏ. Tự vẽ bằng SVG, chỉ nạp khi trang đang dùng giao diện này hoặc đang sửa.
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
    <!-- Chú rể: áo dài đỏ, khăn xếp, quần trắng — nhìn sang trái, đang bước. -->
    <symbol id="cg-groom" viewBox="0 0 120 270">
      <path d="M52 190 34 251l15 2 17-57Z" fill="<?= $cg_cream ?>"/>
      <path d="M62 190 75 251l14-2-10-59Z" fill="<?= $cg_shade ?>"/>
      <path d="M27 250h24l-1 9H22c0-4 2-8 5-9zM71 249h20l3 9H69Z" fill="#3a1319"/>
      <path d="M70 70 93 206c-8 8-20 6-28-2l-7-84Z" fill="<?= $cg_dark ?>"/>
      <path d="M42 66c8-8 26-8 34 0l4 54-14 94c-12 6-28 2-38-8l12-86Z" fill="<?= $cg_red ?>"/>
      <path d="M57 61c-6 12-10 22-12 36M45 97l-9 112" stroke="<?= $cg_dark ?>" stroke-width="1.4" fill="none"/>
      <path d="M72 68c10 4 14 20 16 44l2 26c0 6-8 8-9 2l-7-36Z" fill="<?= $cg_dark ?>"/>
      <circle cx="86" cy="144" r="5.5" fill="<?= $cg_skin ?>"/>
      <path d="M44 70c-8 4-12 20-16 48l-4 22c0 6 8 8 10 2l10-38Z" fill="<?= $cg_light ?>"/>
      <circle cx="28" cy="146" r="5.5" fill="<?= $cg_skin ?>"/>
      <path d="M52 46h14v14H52z" fill="<?= $cg_skin ?>"/>
      <path d="M49 56c5 4 15 4 20 0l1 8c-6 4-16 4-22 0Z" fill="<?= $cg_dark ?>"/>
      <ellipse cx="58" cy="34" rx="15" ry="16" fill="<?= $cg_skin ?>"/>
      <path d="M60 18c12 0 16 10 14 22-2 6-6 10-8 10 2-8 2-16-4-22Z" fill="<?= $cg_hair ?>"/>
      <path d="M40 31c0-17 12-23 22-22 12 1 18 11 16 23-6-10-14-14-22-13-7 1-12 6-16 12Z" fill="<?= $cg_red ?>"/>
      <path d="M43 25c6-9 18-12 31-4" stroke="<?= $cg_dark ?>" stroke-width="1.4" fill="none"/>
    </symbol>
    <!-- Cô dâu: áo dài kem, khăn vấn, voan dài — nhìn sang phải, đang bước. -->
    <symbol id="cg-bride" viewBox="0 0 150 270">
      <path d="M86 20C62 30 42 70 32 120 24 160 16 200 4 238c28-8 54-22 68-48 12-30 18-90 26-150Z" fill="#fffaf3" fill-opacity=".72" stroke="<?= $cg_shade ?>" stroke-width="1"/>
      <path d="M40 132C34 168 26 204 12 232M56 96C50 140 44 186 30 224" stroke="<?= $cg_shade ?>" stroke-width=".8" fill="none" opacity=".8"/>
      <path d="M86 200 79 253l14 0 7-49ZM102 200l9 51 14-2-11-49Z" fill="#fbf4ea" stroke="<?= $cg_shade ?>" stroke-width=".8"/>
      <path d="M77 252h19l3 7H74ZM109 250h18l4 8h-22Z" fill="<?= $cg_red ?>"/>
      <path d="M88 110C78 150 66 190 54 232c14 8 28 4 38-8l8-74Z" fill="<?= $cg_shade ?>"/>
      <path d="M84 66c6-6 20-6 26 0 6 18 2 34-2 46 8 38 18 78 24 114-12 12-32 12-42 2 0-38-2-78-2-116-6-12-8-30-4-46Z" fill="<?= $cg_cream ?>" stroke="<?= $cg_shade ?>" stroke-width="1"/>
      <path d="M98 62c-3 16-6 32-8 50M108 112c6 36 12 72 16 110" stroke="<?= $cg_shade ?>" stroke-width="1" fill="none"/>
      <path d="M106 70c8 6 12 22 16 42l6 22c2 6-6 10-9 4l-13-32Z" fill="#fbf4ea" stroke="<?= $cg_shade ?>" stroke-width="1"/>
      <circle cx="126" cy="140" r="5" fill="<?= $cg_skin ?>"/>
      <path d="M91 46h12v14H91z" fill="<?= $cg_skin ?>"/>
      <path d="M88 57c5 4 13 4 18 0l1 7c-6 4-14 4-20 0Z" fill="<?= $cg_shade ?>"/>
      <ellipse cx="97" cy="34" rx="14" ry="15.5" fill="<?= $cg_skin ?>"/>
      <circle cx="82" cy="31" r="8.5" fill="<?= $cg_hair ?>"/>
      <path d="M84 38c-4-14 4-24 16-23 8 1 13 7 12 15-6-6-14-6-20 0-3 4-5 8-6 14Z" fill="<?= $cg_hair ?>"/>
      <path d="M82 27c1-14 13-21 24-18 7 2 10 9 8 16-6-9-16-11-24-6-3 2-6 5-8 8Z" fill="<?= $cg_cream ?>" stroke="#d9bfae" stroke-width="1"/>
    </symbol>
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
$cg_scene = function ($name) use ($cg_use, $cg_wall, $cg_dark, $cg_red, $cg_cream, $cg_shade) {
$o = '';
if ($name === 'hero') {
$o = '<svg class="cg-scene cg-scene-hero" viewBox="0 0 390 300" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<g class="cg-house">' . $cg_wall(0, 104, 162, 'l') . $cg_use('cg-roof', -240, 0, 400, 130) . '</g>'
. $cg_use('cg-stool', 16, 212, 64, 55, 'cg-st') . $cg_use('cg-stool', 312, 212, 64, 55, 'cg-st')
. $cg_use('cg-bride', 84, 60, 116, 208, 'cg-b') . $cg_use('cg-groom', 198, 56, 94, 212, 'cg-g')
. '<path d="M20 264H370L390 300H0Z" fill="' . $cg_cream . '"/><path d="M20 264H370" stroke="' . $cg_shade . '" stroke-width="1.5"/>'
. '<path d="M42 282H348M42 277v10M348 277v10" stroke="' . $cg_shade . '" stroke-width="1.2" fill="none"/></svg>';
} elseif ($name === 'walk') {
$o = '<svg class="cg-scene cg-scene-walk" viewBox="0 0 390 250" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<g class="cg-house">' . $cg_wall(328, 104, 124, 'r') . $cg_use('cg-roof', 222, 0, 400, 130) . '</g>'
. '<path d="M0 232H250l16-12H390v30H0Z" fill="' . $cg_dark . '"/><path d="M0 228H248l16-12H390" stroke="' . $cg_red . '" stroke-width="3" fill="none"/>'
. '<g class="cg-pair">' . $cg_use('cg-bride', 70, 46, 104, 187) . $cg_use('cg-groom', 158, 40, 84, 189, '', TRUE) . '</g></svg>';
} elseif ($name === 'door') {
$o = '<svg class="cg-scene cg-scene-door" viewBox="0 0 390 250" preserveAspectRatio="xMaxYMax meet" aria-hidden="true">'
. '<g class="cg-house">' . $cg_wall(318, 110, 124, 'r') . $cg_use('cg-roof', 212, 6, 400, 130) . '</g>'
. '<g class="cg-lamp"><svg x="222" y="100" width="44" height="88" viewBox="0 0 60 120"><use href="#d-lantern"/></svg></g>'
. $cg_use('cg-bride', 44, 60, 98, 176, 'cg-b') . $cg_use('cg-groom', 150, 56, 80, 180, 'cg-g')
. '<path d="M0 236H390v14H0Z" fill="' . $cg_dark . '"/><path d="M0 233H390" stroke="' . $cg_red . '" stroke-width="3"/></svg>';
} elseif ($name === 'bow') {
$o = '<svg class="cg-scene cg-scene-bow" viewBox="0 0 390 230" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<svg x="286" y="96" width="34" height="34" viewBox="0 0 60 60" color="' . $cg_shade . '"><use href="#cg-lattice"/></svg>'
. '<svg x="70" y="96" width="34" height="34" viewBox="0 0 60 60" color="' . $cg_shade . '"><use href="#cg-lattice"/></svg>'
. $cg_use('cg-bride', 100, 22, 106, 190, 'cg-b') . $cg_use('cg-groom', 196, 18, 86, 194, 'cg-g')
. '<path d="M70 214H320M88 221H302" stroke="' . $cg_shade . '" stroke-width="1.5"/></svg>';
}
return $o;
};
$cg_gate = '<svg class="cg-gate" viewBox="0 0 400 124" aria-hidden="true"><use href="#cg-roof" width="400" height="130"/></svg>';
