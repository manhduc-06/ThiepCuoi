<?php
 defined('BASEPATH') OR exit('No direct script access allowed');

/* Giao diện "Cắt giấy" — màn "Địa điểm" bản cho khách xem: mỗi địa điểm là một thẻ tab (Nhà trai / Nhà gái khi mỗi bên một nơi,
   không thì lấy tên sự kiện), bên trong: thứ – ngày – âm lịch bên trái, giờ thật lớn bên phải (trùng ngày cưới thì chỉ in giờ —
   ngày đã có ở màn "Lễ thành hôn"), cảnh bàn tiệc, tên nơi + địa chỉ, "Xem đường đi", "Thêm vào lịch". Ngày giờ đọc từ dòng "Thời gian" khách tự gõ (vd "10 giờ 30, Chủ nhật 24/10/2027"); không đọc ra thì in nguyên văn.
   Khi đang sửa vẫn dùng danh sách thẻ cũ (wedding.php) để sửa trực tiếp được. Không có JS: các địa điểm xếp dọc, ẩn hàng tab. */

$cgv_parse = function ($text) use ($date) {
$out = array('iso' => '', 'time' => '', 'rest' => trim((string) $text));
$s = $out['rest'];
$y0 = $date ? (int) substr($date, 0, 4) : (int) date('Y');
$d = $m = $y = 0;
if (preg_match('/(?<!\d)(\d{1,2})\s*[\/.\-]\s*(\d{1,2})(?:\s*[\/.\-]\s*(\d{4}))?(?!\d)/u', $s, $mm, PREG_OFFSET_CAPTURE)
|| preg_match('/(?:ngày\s*)?(?<!\d)(\d{1,2})\s*tháng\s*(\d{1,2})(?:\s*năm\s*(\d{4}))?/iu', $s, $mm, PREG_OFFSET_CAPTURE)) {
$d = (int) $mm[1][0]; $m = (int) $mm[2][0]; $y = isset($mm[3]) && $mm[3][0] !== '' ? (int) $mm[3][0] : $y0;
if (checkdate($m, $d, $y)) {
$out['iso'] = sprintf('%04d-%02d-%02d', $y, $m, $d);
$s = substr($s, 0, $mm[0][1]) . ' ' . substr($s, $mm[0][1] + strlen($mm[0][0]));
}
}
if (preg_match('/(?<!\d)(\d{1,2})\s*(?:giờ|:|h|g)\s*(\d{2})?(?!\d)/iu', $s, $tm, PREG_OFFSET_CAPTURE) && (int) $tm[1][0] < 24) {
$out['time'] = sprintf('%02d:%02d', (int) $tm[1][0], isset($tm[2]) ? min(59, (int) $tm[2][0]) : 0);
$s = substr($s, 0, $tm[0][1]) . ' ' . substr($s, $tm[0][1] + strlen($tm[0][0]));
}
// Phần chữ còn lại sau khi rút ngày giờ: bỏ tên thứ và dấu câu thừa; còn gì có nghĩa (vd "đón khách") thì in thêm.
$s = preg_replace('/chủ\s*nhật|thứ\s*(?:hai|ba|tư|năm|sáu|bảy|[2-7])|(?:sun|mon|tues|wednes|thurs|fri|satur)day|\b(?:lúc|vào|at|on)\b|(?<!\pL)ngày(?!\pL)/iu', ' ', $s);
$out['rest'] = ($out['iso'] !== '' || $out['time'] !== '') ? trim(preg_replace('/\s+/u', ' ', $s), " \t,;.-–—·|") : $out['rest'];
return $out;
};

$cgv_n = count($events);
$cgv_sides = array();
foreach ($events as $ev) { $cgv_sides[] = $c->event_side($ev); }
$cgv_by_side = $cgv_n > 1 && !in_array('', $cgv_sides, TRUE) && count(array_unique($cgv_sides)) === $cgv_n;
$cgv_on = 0;
if ($cgv_by_side && isset($guest_side) && ($k = array_search($guest_side, $cgv_sides, TRUE)) !== FALSE) { $cgv_on = $k; }
$cgv_feast = '<svg class="cg-scene cg-scene-feast" viewBox="0 0 390 190" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<g class="cg-screen" fill="none" stroke="#d9a9a4" stroke-width="3">'
. '<path d="M44 14H346M50 8v12M340 8v12"/><path d="M62 14V150M150 14V150M240 14V150M328 14V150" stroke-width="4"/>'
. '<path d="M62 112H150M240 112H328M62 126H150M240 126H328" stroke-width="2"/>'
. '<svg x="70" y="24" width="72" height="72" viewBox="0 0 60 60" color="#d9a9a4"><use href="#cg-lattice"/></svg>'
. '<svg x="248" y="24" width="72" height="72" viewBox="0 0 60 60" color="#d9a9a4"><use href="#cg-lattice"/></svg></g>'
. '<g class="cg-table"><path d="M96 112C96 96 294 96 294 112L308 166C296 160 288 176 272 170 258 164 252 182 236 176 222 170 214 186 195 180 176 186 168 170 154 176 138 182 132 164 118 170 102 176 94 160 82 166Z" fill="#861726"/>'
. '<path d="M150 126 136 172M240 126 254 172M195 130V180" stroke="#6d1420" stroke-width="2" fill="none" opacity=".7"/>'
. '<ellipse cx="195" cy="112" rx="99" ry="19" fill="#a3202f"/><ellipse cx="195" cy="110" rx="99" ry="19" fill="#b93445"/>'
. '<g fill="#f6ecdf" stroke="#e2cdbb" stroke-width="1"><ellipse cx="150" cy="108" rx="15" ry="4.5"/><ellipse cx="240" cy="108" rx="15" ry="4.5"/><ellipse cx="195" cy="118" rx="16" ry="4.8"/><ellipse cx="195" cy="101" rx="12" ry="3.4"/></g></g>'
. '<path d="M40 186H350" stroke="#e2cdbb" stroke-width="1.5"/></svg>';
// Nhà gái: bàn thờ gia tiên + bàn tiệc · Nhà trai: cổng rước dâu + mâm quả (ảnh vẽ, assets/img/catgiay/).
// Hai lớp như cảnh vẽ cũ: lớp sau (.cg-screen) hiện dần, lớp trước (.cg-table) rơi xuống sau.
// Sự kiện không rõ bên nào (vd tiệc chung ở nhà hàng) thì giữ bàn tiệc vẽ bằng SVG ở trên.
$cgv_img = function ($name) {
return '<svg class="cg-scene cg-scene-feast" viewBox="0 0 390 190" preserveAspectRatio="xMidYMid meet" aria-hidden="true">'
. '<image class="cg-screen" href="' . asset_url('img/catgiay/' . $name . '-lop-sau.webp') . '" width="390" height="190"/>'
. '<image class="cg-table" href="' . asset_url('img/catgiay/' . $name . '-lop-truoc.webp') . '" width="390" height="190"/></svg>';
};
$cgv_art = array('bride' => $cgv_img('nha-gai'), 'groom' => $cgv_img('nha-trai'));
?>
<div class="cg-venue" data-cg-venue>
  <?php if ($cgv_n > 1): ?>
  <div class="cg-tabs" role="tablist">
    <?php foreach ($events as $i => $ev): $lbl = $cgv_by_side ? ($cgv_sides[$i] === 'groom' ? __('Nhà trai') : __('Nhà gái')) : $ev['title']; ?>
    <button type="button" class="cg-tab<?= $i === $cgv_on ? ' is-on' : '' ?>" role="tab" id="cg-tab-<?= $i ?>" aria-controls="cg-vn-<?= $i ?>" aria-selected="<?= $i === $cgv_on ? 'true' : 'false' ?>" data-cg-tab><?= e($lbl) ?></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php foreach ($events as $i => $ev):
    $w = $cgv_parse($ev['time']); $q = $map_q($ev);
    $href = $ev['map'] !== '' ? $ev['map'] : ($q !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($q) : '');
    $ts = $w['iso'] !== '' ? strtotime($w['iso']) : 0;
    $lun = $ts ? trim(str_replace('(Âm lịch)', '', vn_lunar_text($w['iso']))) : '';
    $show_title = $cgv_by_side || $cgv_n < 2;
    if ($ts && $w['time'] !== '' && $w['iso'] === $date) { $ts = 0; }   // cùng ngày cưới: màn "Lễ thành hôn" đã ghi ngày + âm lịch -> chỉ in giờ ?>
  <article class="cg-vn<?= $i === $cgv_on ? ' is-on' : '' ?>" id="cg-vn-<?= $i ?>" data-cg-panel<?= $cgv_n > 1 ? ' role="tabpanel" aria-labelledby="cg-tab-' . $i . '"' : '' ?>>
    <h3 class="cg-vn-title<?= $show_title ? '' : ' cg-vn-title--alt' ?>"><?= e($ev['title']) ?></h3>
    <?php if ($ts && $w['time'] !== ''): ?>
    <div class="cg-vn-when">
      <p class="cg-vn-date"><span><?= e(lang_weekday((int) date('w', $ts))) ?></span><b><?= e(date('d.m.Y', $ts)) ?></b><?php if ($lun !== ''): ?><i><?= e($lun) ?></i><?php endif; ?></p>
      <p class="cg-vn-time"><?= e($w['time']) ?></p>
    </div>
    <?php elseif ($ts): ?>
    <div class="cg-vn-when">
      <p class="cg-vn-time"><?= e(date('d', $ts)) ?></p>
      <p class="cg-vn-date"><span><?= e(lang_weekday((int) date('w', $ts))) ?></span><b><?= e(date('m.Y', $ts)) ?></b><?php if ($lun !== ''): ?><i><?= e($lun) ?></i><?php endif; ?></p>
    </div>
    <?php elseif ($w['time'] !== ''): ?>
    <div class="cg-vn-when cg-vn-when--solo"><p class="cg-vn-time"><?= e($w['time']) ?></p></div>
    <?php endif; ?>
    <?php if ($w['rest'] !== ''): ?><p class="cg-vn-note"><?= e($w['rest']) ?></p><?php endif; ?>
    <div class="cg-vn-art"><?= isset($cgv_art[$cgv_sides[$i]]) ? $cgv_art[$cgv_sides[$i]] : $cgv_feast ?></div>
    <?php if (trim($ev['place']) !== ''): ?><p class="cg-vn-place"><?= e($ev['place']) ?></p><?php endif; ?>
    <?php if (trim($ev['address']) !== ''): ?><p class="cg-vn-addr"><?= e($ev['address']) ?></p><?php endif; ?>
    <p class="cg-vn-links">
      <?php if ($href !== ''): ?><a class="cg-vn-go" href="<?= e($href) ?>" target="_blank" rel="noopener noreferrer"><?= e(__('Xem đường đi')) ?> <i aria-hidden="true">→</i></a><?php endif; ?>
      <?php if (isset($ics['events'][$i])): ?><?= $ics_btn($ics['events'][$i], __('Thêm vào lịch'), 'cg-vn-ics') ?><?php endif; ?>
    </p>
  </article>
  <?php endforeach; ?>
</div>
