<?php
 defined('BASEPATH') OR exit('No direct script access allowed');

/* Thiệp mời riêng của giao diện "Cắt giấy" (tự dùng khi trang cưới chọn Cắt giấy — Home::invite_card_data).
   Bìa: thiếp đỏ đô dọc, viền chỉ nhũ vàng, trầu cau vàng, mái ngói cắt giấy dưới chân. Chạm -> tấm bìa đỏ trượt xuống,
   tấm thiệp kem có trầu cau đỏ nhô lên. Hình dáng + bố cục thiệp mở: assets/css/cards/catgiay.css. */
if ($part === 'cover'): ?>
<span class="cgc" aria-hidden="true">
  <span class="cgc-in"><span class="cgc-in-hy"></span></span>
  <span class="cgc-front"><span class="cgc-frame"></span><span class="cgc-hy"></span><span class="cgc-roof"></span></span>
</span>
<?php elseif ($part === 'deco'): ?>
<span class="ic-deco cgc-deco" aria-hidden="true"></span>
<?php endif;
