<?php
/**
 * View: admin/plans/index
 * Dữ liệu từ controller: $plans
 */
$adTitle = 'Quản lý Gói dịch vụ';
$adSub   = 'Cấu hình giá niêm yết, giá bán, thời hạn và số seat cho từng gói của ứng viên, nhà tuyển dụng và doanh nghiệp.';
$adActions = '<a class="ad-btn main" href="' . e(url('admin/plans/create')) . '"><i class="bi bi-plus-circle"></i> Thêm gói dịch vụ</a>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$list   = $plans ?: [];
$active = count(array_filter($list, fn($p) => !empty($p['is_active'])));
$byAud  = [];
foreach ($list as $p) $byAud[$p['audience']] = ($byAud[$p['audience']] ?? 0) + 1;
?>

<div class="ad-kpis">
    <?php ad_kpi('Tổng số gói', (string) count($list), 'bi-gem', 'violet', $active . ' đang bán · ' . (count($list) - $active) . ' ngừng bán'); ?>
    <?php foreach (['candidate' => ['bi-person-badge', 'cyan'], 'recruiter' => ['bi-building', 'green'], 'enterprise' => ['bi-buildings', 'amber']] as $aud => $meta): ?>
        <?php ad_kpi('Gói ' . ad_lower(ad_label($aud)), (string) ($byAud[$aud] ?? 0), $meta[0], $meta[1]); ?>
    <?php endforeach; ?>
</div>

<?php if (!$list): ?>
    <div class="ad-empty"><i class="bi bi-gem"></i>Chưa có gói dịch vụ.</div>
<?php else: ?>
    <div class="ad-table-wrap">
        <table>
            <tr><th>Gói</th><th>Đối tượng</th><th>Loại</th><th class="num">Thời hạn</th><th class="num">Giá</th><th class="num">Seat</th><th>Trạng thái</th><th></th></tr>
            <?php foreach ($list as $p): ?>
                <?php $off = (float) $p['list_price'] > 0 && (float) $p['sale_price'] < (float) $p['list_price'] ? round((1 - $p['sale_price'] / $p['list_price']) * 100) : 0; ?>
                <tr>
                    <td><b class="name"><?= e($p['name']) ?></b><small class="mono"><?= e($p['code']) ?></small></td>
                    <td><?= ad_chip($p['audience']) ?></td>
                    <td><?= e(ad_label($p['product_type'])) ?></td>
                    <td class="num"><?= $p['duration_months'] ? (int) $p['duration_months'] . ' tháng' : '—' ?></td>
                    <td class="num ad-plan-price"><?php if ($off): ?><s><?= e(money($p['list_price'])) ?></s><?php endif; ?><b><?= e(money($p['sale_price'])) ?></b><?php if ($off): ?> <span class="ad-chip ad-active" style="padding:2px 8px;font-size:10.5px">-<?= $off ?>%</span><?php endif; ?></td>
                    <td class="num"><?= e($p['seats'] ?? '—') ?></td>
                    <td><?= $p['is_active'] ? ad_badge('active') : ad_badge('draft') ?></td>
                    <td>
                        <div class="ad-actions">
                            <a class="ad-ico" href="<?= e(url('admin/plans/edit', ['id' => $p['id']])) ?>" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <?php ad_ico_button('admin/plans/delete', ['id' => $p['id']], 'bi-trash3', 'Xoá gói', 'Xoá gói này? Gói đã có giao dịch sẽ chuyển sang ngừng bán.', 'danger'); ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
