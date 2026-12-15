<?php /* Khung chung cho các trang lỗi. Biến: $message (thông báo), $hint (gợi ý, tuỳ chọn) */ ?>
<div class="col-12">
    <p class="lead"><?= e($message ?? 'Đã xảy ra lỗi.') ?></p>
    <?php if (!empty($hint)): ?>
        <p class="text-muted"><?= e($hint) ?></p>
    <?php endif; ?>
    <p>
        <a href="javascript:history.back()">← Quay lại</a> ·
        <a href="<?= e(url()) ?>">Về trang chủ</a>
        <?php if (!auth()): ?> · <a href="<?= e(url('login')) ?>">Đăng nhập</a><?php endif; ?>
    </p>
</div>
