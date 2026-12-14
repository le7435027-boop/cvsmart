<?php
/**
 * View: admin/templates/index
 * Dữ liệu từ controller: $filters (status, tier, layout, q), $templates
 */
$adTitle = 'Quản lý Thư viện Mẫu CV & Chuẩn ATS';
$adSub   = 'Thêm mới, chỉnh bố cục CSS/HTML, liên kết ngành nghề và kiểm soát quyền sử dụng mẫu CV trên toàn hệ thống.';
$adActions = '<a class="ad-btn main" href="' . e(url('admin/templates/create')) . '"><i class="bi bi-plus-circle"></i> Thêm mẫu CV mới</a>';
require dirname(__DIR__) . '/_partials/layout_start.php';

$list      = $templates ?: [];
$total     = count($list);
$published = count(array_filter($list, fn($t) => $t['status'] === 'published'));
$drafts    = $total - $published;
$atsVals   = array_values(array_filter(array_map(fn($t) => $t['ats_score'] ?? null, $list), fn($v) => $v !== null && $v !== ''));
$avgAts    = $atsVals ? round(array_sum($atsVals) / count($atsVals), 1) : null;
$top       = null;
foreach ($list as $t) if ($top === null || (int) $t['usage_count'] > (int) $top['usage_count']) $top = $t;
$free      = count(array_filter($list, fn($t) => $t['access_tier'] === 'free'));
$locked    = $total - $free;
$nf        = fn($n) => number_format((int) $n, 0, ',', '.');
?>

<div class="ad-kpis">
    <?php ad_kpi('Tổng số mẫu CV', (string) $total, 'bi-collection', 'violet', $published . ' đang hiển thị · ' . $drafts . ' bản nháp'); ?>
    <?php ad_kpi('Mẫu được ưa chuộng nhất', $top ? $top['name'] : '—', 'bi-trophy', 'amber', $top ? $nf($top['usage_count']) . ' lượt dùng' : 'Chưa có dữ liệu'); ?>
    <?php ad_kpi('Điểm ATS trung bình', $avgAts !== null ? $avgAts . '%' : '—', 'bi-bullseye', 'green', $avgAts !== null ? 'Trên ' . count($atsVals) . ' mẫu đã chấm' : 'Chưa chấm điểm'); ?>
    <?php ad_kpi('Phân hạng giấy phép', $free . ' Free', 'bi-shield-lock', 'cyan', $locked . ' mẫu khoá Pro / Doanh nghiệp'); ?>
</div>

<form method="get" class="ad-toolbar">
    <input type="hidden" name="action" value="admin/templates">
    <label class="ad-field grow ad-search"><i class="bi bi-search"></i><input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm theo tên mẫu, mã template…"></label>
    <?php ad_select('tier', 'Gói dịch vụ', ['free' => 'Miễn phí', 'pro_vip' => 'Pro / VIP', 'enterprise' => 'Doanh nghiệp'], $filters['tier'], true); ?>
    <?php ad_select('layout', 'Bố cục', ['1_column' => '1 cột', '2_column' => '2 cột'], $filters['layout'], true); ?>
    <?php ad_select('status', 'Trạng thái', ['published' => 'Đã xuất bản', 'draft' => 'Nháp'], $filters['status'], true); ?>
    <button class="ad-btn main"><i class="bi bi-funnel"></i> Lọc</button>
    <a class="ad-btn" href="<?= e(url('admin/templates')) ?>" title="Xoá lọc"><i class="bi bi-arrow-clockwise"></i></a>
    <div class="ad-seg" data-view-toggle="#ad-tpl-view"><button type="button" data-v="grid"><i class="bi bi-grid"></i> Lưới thẻ</button><button type="button" data-v="table"><i class="bi bi-list-ul"></i> Bảng chi tiết</button></div>
</form>

<div class="ad-note">
    <i class="bi bi-info-circle"></i>
    <div><b>Quy chuẩn ATS &amp; lưu ý khi thao tác mẫu CV.</b> Mẫu chuẩn ATS nên dùng bố cục 1–2 cột, văn bản UTF-8, không dùng bảng biểu phức tạp. Khi <b style="color:var(--ad-red)">xoá mẫu</b>, mẫu ngừng được phân phối cho lượt tạo mới; các CV đã tạo của người dùng vẫn được giữ nguyên.</div>
    <button type="button" data-dismiss aria-label="Đóng"><i class="bi bi-x-lg"></i></button>
</div>

<?php if (!$list): ?>
    <div class="ad-empty"><i class="bi bi-file-earmark-x"></i>Không có mẫu CV phù hợp.</div>
<?php else: ?>
<div id="ad-tpl-view" data-mode="grid">
    <h2>Danh sách mẫu tuyển dụng <small><?= $total ?> kết quả</small></h2>

    <div class="ad-tpls ad-only-grid">
        <?php foreach ($list as $t): ?>
            <?php $inds = array_filter(array_map('trim', explode(',', (string) ($t['industry_names'] ?? '')))); ?>
            <article class="ad-tpl">
                <div class="ad-tpl-img">
                    <?php if ($t['thumbnail_file']): ?><img src="<?= e(BASE_ASSETS_UPLOADS . $t['thumbnail_file']) ?>" alt="<?= e($t['name']) ?>" loading="lazy"><?php else: ?><i class="bi bi-file-earmark-richtext"></i><?php endif; ?>
                    <div class="tl"><?= ad_badge($t['status']) ?><?php if ($t['access_tier'] !== 'free'): ?><?= ad_chip($t['access_tier']) ?><?php endif; ?></div>
                </div>
                <div class="ad-tpl-body">
                    <h3><span><?= e($t['name']) ?></span><small>#<?= e($t['code']) ?></small></h3>
                    <?php if (!empty($t['description'])): ?><p><?= e($t['description']) ?></p><?php endif; ?>
                    <?php if ($inds): ?><div class="ad-tags"><?php foreach (array_slice($inds, 0, 3) as $ind): ?><span><?= e($ind) ?></span><?php endforeach; ?><?php if (count($inds) > 3): ?><span>+<?= count($inds) - 3 ?></span><?php endif; ?></div><?php endif; ?>
                    <div class="ad-tpl-stats">
                        <span class="ats"><i class="bi bi-patch-check"></i> ATS <?= $t['ats_score'] !== null && $t['ats_score'] !== '' ? e($t['ats_score']) . '%' : '—' ?></span>
                        <span><?= e(ad_label($t['column_layout'])) ?> · <?= $nf($t['usage_count']) ?> lượt</span>
                    </div>
                    <div class="ad-tpl-foot">
                        <a class="ad-btn soft" href="<?= e(url('admin/templates/edit', ['id' => $t['id']])) ?>"><i class="bi bi-sliders"></i> Chỉnh sửa</a>
                        <?php ad_ico_button('admin/templates/toggle', ['id' => $t['id']], $t['status'] === 'published' ? 'bi-eye-slash' : 'bi-cloud-upload', $t['status'] === 'published' ? 'Chuyển về nháp' : 'Xuất bản'); ?>
                        <?php ad_ico_button('admin/templates/delete', ['id' => $t['id']], 'bi-trash3', 'Xoá mẫu', 'Xoá mẫu CV này?', 'danger'); ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="ad-table-wrap ad-only-table">
        <table>
            <tr><th></th><th>Mẫu</th><th>Bố cục</th><th>Hạng</th><th class="num">ATS</th><th class="num">Lượt dùng</th><th>Ngành</th><th>Trạng thái</th><th></th></tr>
            <?php foreach ($list as $t): ?>
                <tr>
                    <td><?php if ($t['thumbnail_file']): ?><img class="ad-thumb" src="<?= e(BASE_ASSETS_UPLOADS . $t['thumbnail_file']) ?>" alt="" style="width:44px;height:56px;object-fit:cover;border-radius:7px"><?php endif; ?></td>
                    <td><b class="name"><?= e($t['name']) ?></b><small class="mono"><?= e($t['code']) ?> · <?= e($t['version']) ?></small></td>
                    <td><?= e(ad_label($t['column_layout'])) ?></td>
                    <td><?= ad_chip($t['access_tier']) ?></td>
                    <td class="num"><b><?= e($t['ats_score'] ?? '—') ?></b></td>
                    <td class="num"><?= $nf($t['usage_count']) ?></td>
                    <td><?= e($t['industry_names'] ?? '—') ?></td>
                    <td><?= ad_badge($t['status']) ?></td>
                    <td>
                        <div class="ad-actions">
                            <a class="ad-ico" href="<?= e(url('admin/templates/edit', ['id' => $t['id']])) ?>" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <?php ad_ico_button('admin/templates/toggle', ['id' => $t['id']], $t['status'] === 'published' ? 'bi-eye-slash' : 'bi-cloud-upload', $t['status'] === 'published' ? 'Chuyển về nháp' : 'Xuất bản'); ?>
                            <?php ad_ico_button('admin/templates/delete', ['id' => $t['id']], 'bi-trash3', 'Xoá mẫu', 'Xoá mẫu CV này?', 'danger'); ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require dirname(__DIR__) . '/_partials/layout_end.php'; ?>
