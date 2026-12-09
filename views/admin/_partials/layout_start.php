<?php
// Khung admin: menu bên trái + vùng nội dung. Dùng: require __DIR__ . '/../_partials/layout_start.php'; ... layout_end.php
require_once __DIR__ . '/helpers.php';

$adAction = $_GET['action'] ?? '';
$adNav = [
    'admin/dashboard'  => 'Tổng quan',
    'admin/users'      => 'Người dùng',
    'admin/jobs'       => 'Tin tuyển dụng',
    'admin/templates'  => 'Mẫu CV',
    'admin/plans'      => 'Gói dịch vụ',
    'admin/vouchers'   => 'Mã giảm giá',
    'admin/invoices'   => 'Hoá đơn',
    'admin/skills'     => 'Kỹ năng',
    'admin/industries' => 'Ngành nghề',
];
?>
<style>
.ad { display: grid; grid-template-columns: 190px 1fr; gap: 24px; align-items: start; }
.ad-nav { display: flex; flex-direction: column; gap: 2px; position: sticky; top: 12px; }
.ad-nav a { padding: 8px 12px; border-radius: 6px; color: #333; text-decoration: none; }
.ad-nav a:hover { background: #f0f0f0; }
.ad-nav a.on { background: #222; color: #fff; }
.ad-main { min-width: 0; padding-bottom: 40px; }
.ad h2 { font-size: 1.1rem; margin: 28px 0 10px; }
.ad h2:first-child { margin-top: 0; }
.ad-bar { display: flex; flex-wrap: wrap; gap: 10px; align-items: end; margin-bottom: 16px; }
.ad-bar .grow { flex: 1; }
.ad-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 12px; margin-bottom: 8px; }
.ad-card { border: 1px solid #ddd; border-radius: 8px; padding: 12px 14px; background: #fff; color: inherit; text-decoration: none; }
.ad-card b { display: block; font-size: 1.5rem; }
.ad-card small { color: #666; }
.ad-card.warn { border-color: #d9822b; }
.ad-table-wrap { overflow-x: auto; }
.ad table { width: 100%; border-collapse: collapse; font-size: .92rem; }
.ad th, .ad td { padding: 8px 10px; border-bottom: 1px solid #e6e6e6; text-align: left; vertical-align: middle; }
.ad th { background: #f7f7f7; font-weight: 600; white-space: nowrap; }
.ad td.num, .ad th.num { text-align: right; white-space: nowrap; }
.ad td small { color: #777; display: block; }
.ad-empty { padding: 24px; text-align: center; color: #777; border: 1px dashed #ccc; border-radius: 8px; }
.ad-badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: .8rem; background: #eee; color: #444; white-space: nowrap; }
.ad-active, .ad-success, .ad-published, .ad-open { background: #d9f2e0; color: #17612f; }
.ad-locked, .ad-failed, .ad-closed, .ad-cancelled { background: #fbdcdc; color: #8f1d1d; }
.ad-unverified, .ad-processing, .ad-paused { background: #fdecc8; color: #7a5200; }
.ad-draft, .ad-refunded, .ad-expired { background: #e8e8e8; color: #555; }
.ad-btn { display: inline-block; padding: 5px 12px; border: 1px solid #bbb; border-radius: 6px; background: #fff; color: #222; font-size: .88rem; text-decoration: none; cursor: pointer; }
.ad-btn:hover { background: #f0f0f0; }
.ad-btn.main { background: #222; border-color: #222; color: #fff; }
.ad-btn.main:hover { background: #000; }
.ad-btn.danger { color: #a11; border-color: #d99; }
.ad-actions { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
.ad-inline { display: inline-flex; gap: 6px; margin: 0; }
.ad-field { display: flex; flex-direction: column; gap: 3px; font-size: .9rem; }
.ad-field span { color: #555; }
.ad input[type=text], .ad input[type=number], .ad input[type=date], .ad input[type=file], .ad input[type=password], .ad select, .ad textarea {
    padding: 6px 8px; border: 1px solid #bbb; border-radius: 6px; font: inherit; background: #fff; }
.ad textarea { min-height: 90px; resize: vertical; }
.ad-err { color: #b00020; }
.ad-errors { background: #fdeaea; border: 1px solid #e8b4b4; border-radius: 6px; padding: 10px 10px 10px 28px; margin-bottom: 14px; color: #8f1d1d; }
.ad-form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; max-width: 760px; }
.ad-form .full { grid-column: 1 / -1; }
.ad-check { flex-direction: row; align-items: center; gap: 8px; }
.ad-checks { display: flex; flex-wrap: wrap; gap: 6px 16px; }
.ad-checks label { display: flex; gap: 6px; align-items: center; font-size: .9rem; }
.ad-pager { display: flex; gap: 4px; margin-top: 14px; flex-wrap: wrap; }
.ad-pager a { padding: 4px 10px; border: 1px solid #ccc; border-radius: 6px; color: #333; text-decoration: none; }
.ad-pager a.on { background: #222; color: #fff; border-color: #222; }
.ad-dl { display: grid; grid-template-columns: 170px 1fr; gap: 6px 16px; margin: 0; }
.ad-dl dt { color: #666; font-weight: 400; }
.ad-dl dd { margin: 0; }
.ad-bar-cell { background: #eee; border-radius: 4px; height: 10px; min-width: 80px; }
.ad-bar-cell i { display: block; height: 100%; background: #222; border-radius: 4px; }
.ad-thumb { width: 44px; height: 56px; object-fit: cover; border-radius: 4px; background: #eee; }
.ad-cols { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
@media (max-width: 800px) { .ad { grid-template-columns: 1fr; } .ad-nav { position: static; flex-direction: row; flex-wrap: wrap; } .ad-form { grid-template-columns: 1fr; } }
</style>
<div class="ad">
    <nav class="ad-nav">
        <?php foreach ($adNav as $act => $label): ?>
            <a href="<?= e(url($act)) ?>" class="<?= strpos($adAction, $act) === 0 ? 'on' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="ad-main">
