<?php
/**
 * View: admin/templates/index
 * Dữ liệu từ controller: $filters (status, tier, layout, q), $templates
 */
require dirname(__DIR__) . '/_partials/layout_start.php';
?>

<form method="get" class="ad-bar">
    <input type="hidden" name="action" value="admin/templates">
    <label class="ad-field grow"><span>Tìm kiếm</span><input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tên hoặc mã mẫu"></label>
    <?php ad_select('status', 'Trạng thái', ['published' => 'Đã xuất bản', 'draft' => 'Nháp'], $filters['status'], true); ?>
    <?php ad_select('tier', 'Hạng truy cập', ['free' => 'Free', 'pro_vip' => 'Pro / VIP', 'enterprise' => 'Doanh nghiệp'], $filters['tier'], true); ?>
    <?php ad_select('layout', 'Bố cục', ['1_column' => '1 cột', '2_column' => '2 cột'], $filters['layout'], true); ?>
    <button class="ad-btn main">Lọc</button>
    <a class="ad-btn" href="<?= e(url('admin/templates')) ?>">Xoá lọc</a>
    <a class="ad-btn main" href="<?= e(url('admin/templates/create')) ?>">Thêm mẫu CV</a>
</form>

<?php if (!$templates): ?>
    <div class="ad-empty">Không có mẫu CV phù hợp.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th></th><th>Mẫu</th><th>Bố cục</th><th>Hạng</th><th class="num">ATS</th><th class="num">Lượt dùng</th><th>Ngành</th><th>Trạng thái</th><th></th></tr>
            <?php foreach ($templates as $t): ?>
                <tr>
                    <td><?php if ($t['thumbnail_file']): ?><img class="ad-thumb" src="<?= e(BASE_ASSETS_UPLOADS . $t['thumbnail_file']) ?>" alt=""><?php endif; ?></td>
                    <td><?= e($t['name']) ?><small><?= e($t['code']) ?> · <?= e($t['version']) ?></small></td>
                    <td><?= e(ad_label($t['column_layout'])) ?></td>
                    <td><?= e(ad_label($t['access_tier'])) ?></td>
                    <td class="num"><?= e($t['ats_score'] ?? '—') ?></td>
                    <td class="num"><?= (int) $t['usage_count'] ?></td>
                    <td><?= e($t['industry_names'] ?? '—') ?></td>
                    <td><?= ad_badge($t['status']) ?></td>
                    <td>
                        <div class="ad-actions">
                            <a class="ad-btn" href="<?= e(url('admin/templates/edit', ['id' => $t['id']])) ?>">Sửa</a>
                            <?php ad_button('admin/templates/toggle', ['id' => $t['id']], $t['status'] === 'published' ? 'Chuyển nháp' : 'Xuất bản'); ?>
                            <?php ad_button('admin/templates/delete', ['id' => $t['id']], 'Xoá', 'Xoá mẫu CV này?', 'danger'); ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
