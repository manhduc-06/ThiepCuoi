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
$cgs_img = function ($f) { return asset_url('img/catgiay/' . $f . '.webp'); };
// Đôi tay: tay cô dâu từ trái, tay chú rể từ phải gặp nhau, loé sáng, rồi sợi chỉ đỏ hiện dần buộc hai tay.
$cgs_hands = '<svg class="cg-scene cg-scene-hands" viewBox="0 0 390 200" preserveAspectRatio="xMidYMax meet" aria-hidden="true">'
. '<defs><radialGradient id="cg-glow-g"><stop offset="0" stop-color="#fff6d8"/><stop offset=".45" stop-color="#f3d58a" stop-opacity=".7"/><stop offset="1" stop-color="#f3d58a" stop-opacity="0"/></radialGradient></defs>'
. '<image class="cg-hand-l" href="' . $cgs_img('tay-dau') . '" width="390" height="200"/>'
. '<image class="cg-hand-r" href="' . $cgs_img('tay-re') . '" width="390" height="200"/>'
. '<circle class="cg-glow" cx="199" cy="119" r="34" fill="url(#cg-glow-g)" style="transform-origin:199px 119px"/>'
. '<image class="cg-thread" href="' . $cgs_img('tay-chi') . '" width="390" height="200"/></svg>';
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
