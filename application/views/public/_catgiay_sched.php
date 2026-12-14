<?php
 defined('BASEPATH') OR exit('No direct script access allowed');

/* Giao diện "Cắt giấy" — màn "Lịch trình ngày vui": các mốc giờ trong ngày của từng nhà, mỗi dòng "giờ + việc" (vd "09:00 Đón khách").
   Soạn ở hai ô chữ nhiều dòng (c.schedule_groom / c.schedule_bride), mỗi dòng một mốc. Bản khách xem: có cả hai nhà thì thành hai tab;
   cả hai ô đều trống thì không có màn này. Giao diện khác không dùng mục này (ẩn bằng CSS khi đang sửa, không in ra ở bản khách). */

$cgs_rows = function ($text) {
$rows = array();
foreach (preg_split('/\R/u', (string) $text) as $line) {
$line = trim($line);
if ($line === '') { continue; }
if (preg_match('/^(\d{1,2})\s*(?:giờ|[:hg.])\s*(\d{2})?\s*[-–—:|·]?\s*(.*)$/iu', $line, $m) && (int) $m[1] < 24) {
$rows[] = array(sprintf('%02d:%02d', (int) $m[1], isset($m[2]) && $m[2] !== '' ? min(59, (int) $m[2]) : 0), trim($m[3]));
} else {
$rows[] = array('', $line);
}
}
return $rows;
};
$cgs = array();
foreach (array('groom' => __('Nhà trai'), 'bride' => __('Nhà gái')) as $k => $lbl) {
$rows = $cgs_rows($c->text('c.schedule_' . $k));
if ($draft || $rows) { $cgs[] = array($k, $lbl, $rows); }
}
if ($cgs):
$cgs_on = 0;
foreach ($cgs as $i => $g) { if (isset($guest_side) && $guest_side === $g[0]) { $cgs_on = $i; } }
$cgs_hands = '<svg class="cg-scene cg-scene-hands" viewBox="0 0 390 200" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<g class="cg-hand-l"><path d="M-10 118 124 96 140 168-10 214Z" fill="#f6ecdf" stroke="#e2cdbb" stroke-width="1.2"/>'
. '<path d="M-10 150 128 122M-10 184 134 148" stroke="#e2cdbb" stroke-width="1" fill="none"/>'
. '<path d="M124 96 146 93 162 164 140 168Z" fill="#fbf4ea" stroke="#a3202f" stroke-width="1.4"/>'
. '<path d="M131 104l8-1 2 9-8 1 2 9 8-1 2 9-8 1 2 9 8-1 2 9-8 1 2 9 8-1" fill="none" stroke="#a3202f" stroke-width="1.5"/>'
. '<path d="M148 108c18-6 40-6 58 0 12 4 22 10 26 18 2 6-4 10-12 8l-20-6c8 6 10 14 2 16-14 4-34 6-48 0Z" fill="#f0d3bf" stroke="#dcb7a2" stroke-width="1"/></g>'
. '<g class="cg-hand-r"><path d="M400 -6 258 92 296 150 400 104Z" fill="#a3202f"/><path d="M400 30 300 96 400 70Z" fill="#861726"/>'
. '<path d="M400 -6 330 42 400 20Z" fill="#b93445"/>'
. '<path d="M258 92 240 104 278 162 296 150Z" fill="#861726" stroke="#f6ecdf" stroke-width="1.2"/>'
. '<path d="M253 104l6 9-7 5 6 9 7-5 6 9-7 5 6 9 7-5 6 9-7 5" fill="none" stroke="#f6ecdf" stroke-width="1.4"/>'
. '<path d="M246 110c-18 0-38 6-52 14-10 6-14 14-8 18 6 2 14-2 22-6-6 8-4 16 6 14 18-4 40-12 54-22Z" fill="#f6dccb" stroke="#dcb7a2" stroke-width="1"/>'
. '<path d="M196 130c6-2 12-2 16 0M200 140c6-3 12-4 18-3" stroke="#dcb7a2" stroke-width="1" fill="none"/></g></svg>';
?>
<section id="lich-trinh" class="cg-sched">
  <div class="sec-head"><?= ed_text($c, 'c.schedule_title', 'h2') ?><div class="divider"><span>♥</span></div></div>
  <?php if ($draft): ?>
  <div class="cg-sc-edit">
    <p class="cg-sc-help"><?= e(__('Mỗi dòng một mốc: giờ rồi tới việc. Để trống cả hai ô thì khách không thấy mục này.')) ?></p>
    <?php foreach ($cgs as $g): ?>
    <div class="cg-sc-box"><b><?= e($g[1]) ?></b><?= ed_text($c, 'c.schedule_' . $g[0], 'p', 'cg-sc-text', __('09:00 Đón khách')) ?></div>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="cg-venue cg-sc-wrap" data-cg-venue>
    <?php if (count($cgs) > 1): ?>
    <div class="cg-tabs" role="tablist">
      <?php foreach ($cgs as $i => $g): ?>
      <button type="button" class="cg-tab<?= $i === $cgs_on ? ' is-on' : '' ?>" role="tab" id="cg-sct-<?= $i ?>" aria-controls="cg-sc-<?= $i ?>" aria-selected="<?= $i === $cgs_on ? 'true' : 'false' ?>" data-cg-tab><?= e($g[1]) ?></button>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php foreach ($cgs as $i => $g): ?>
    <div class="cg-sc<?= $i === $cgs_on ? ' is-on' : '' ?>" id="cg-sc-<?= $i ?>" data-cg-panel<?= count($cgs) > 1 ? ' role="tabpanel" aria-labelledby="cg-sct-' . $i . '"' : '' ?>>
      <?php if (count($cgs) > 1): ?><h3 class="cg-sc-side"><?= e($g[1]) ?></h3><?php endif; ?>
      <ol class="cg-sc-list">
        <?php foreach ($g[2] as $r): ?><li<?= $r[0] === '' ? ' class="cg-sc-notime"' : '' ?>><?php if ($r[0] !== ''): ?><time><?= e($r[0]) ?></time><?php endif; ?><span><?= e($r[1]) ?></span></li>
        <?php endforeach; ?>
      </ol>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="cg-sc-art"><?= $cgs_hands ?></div>
  <?php endif; ?>
</section>
<?php endif; ?>
