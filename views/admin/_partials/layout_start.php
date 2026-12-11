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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
.ad{--ad-primary:#3d2fd0;--ad-primary2:#6d3cf0;--ad-ink:#1b1b3a;--ad-muted:#6b6b8a;--ad-line:#e8e6f6;--ad-bg:#f6f5ff;font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:var(--ad-ink);display:grid;grid-template-columns:230px minmax(0,1fr);gap:24px;align-items:start;margin:0 0 48px}
.ad *{box-sizing:border-box}.ad-nav{position:sticky;top:16px;background:#fff;border:1px solid var(--ad-line);border-radius:18px;padding:18px 14px;display:flex;flex-direction:column;gap:5px;min-width:0}
.ad-brand{display:flex;align-items:center;gap:10px;padding:0 6px 16px;margin-bottom:6px;border-bottom:1px solid var(--ad-line);font-size:16px;font-weight:800}
.ad-brand i{width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,var(--ad-primary),var(--ad-primary2));color:#fff;display:grid;place-items:center;font-size:18px}
.ad-nav a{padding:10px 12px;border-radius:11px;color:var(--ad-ink);text-decoration:none;font-size:13px;font-weight:600;transition:.15s}
.ad-nav a:hover{background:var(--ad-bg);color:var(--ad-primary)}.ad-nav a.on{background:var(--ad-primary);color:#fff;box-shadow:0 6px 16px rgba(61,47,208,.2)}
.ad-main{min-width:0;padding:8px 0 40px}.ad h2{font-size:1.1rem;font-weight:800;margin:28px 0 12px;color:var(--ad-ink)}.ad h2:first-child{margin-top:0}
.ad-bar{display:flex;flex-wrap:wrap;gap:10px;align-items:end;margin-bottom:16px}.ad-bar .grow{flex:1}
.ad-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;margin-bottom:12px}.ad-card{border:1px solid var(--ad-line);border-radius:16px;padding:17px;background:#fff;color:inherit;text-decoration:none;box-shadow:0 2px 8px rgba(27,27,58,.025);transition:.18s}.ad-card:hover{border-color:#c9c4f7;transform:translateY(-2px);box-shadow:0 8px 22px rgba(61,47,208,.08)}.ad-card b{display:block;font-size:1.65rem;font-weight:800;color:var(--ad-primary)}.ad-card small{color:var(--ad-muted)}.ad-card.warn{border-color:#f2d6a8}
.ad-table-wrap{overflow-x:auto;background:#fff;border:1px solid var(--ad-line);border-radius:15px}.ad table{width:100%;border-collapse:collapse;font-size:13px;background:#fff}.ad th,.ad td{padding:12px 14px;border-bottom:1px solid var(--ad-line);text-align:left;vertical-align:middle}.ad th{background:#f8f7ff;color:var(--ad-muted);font-size:11px;text-transform:uppercase;letter-spacing:.04em;font-weight:800;white-space:nowrap}.ad tr:last-child td{border-bottom:0}.ad td.num,.ad th.num{text-align:right;white-space:nowrap}.ad td small{color:var(--ad-muted);display:block}
.ad-empty{padding:28px;text-align:center;color:var(--ad-muted);border:1px dashed #cfcaf0;border-radius:14px;background:#fff}.ad-badge{display:inline-block;padding:4px 10px;border-radius:99px;font-size:11px;font-weight:700;background:#eceaf6;color:#575573;white-space:nowrap}
.ad-active,.ad-success,.ad-published,.ad-open{background:#dff6ee;color:#0f8a6b}.ad-locked,.ad-failed,.ad-closed,.ad-cancelled{background:#fde6e9;color:#c62a3c}.ad-unverified,.ad-processing,.ad-paused{background:#fff1d6;color:#9a6100}.ad-draft,.ad-refunded,.ad-expired{background:#eceaf6;color:#575573}
.ad-btn{display:inline-flex;align-items:center;justify-content:center;padding:7px 13px;border:1px solid var(--ad-line);border-radius:10px;background:#fff;color:var(--ad-ink);font:600 12px inherit;text-decoration:none;cursor:pointer;transition:.15s}.ad-btn:hover{background:var(--ad-bg);border-color:#c9c4f7;color:var(--ad-primary)}.ad-btn.main{background:var(--ad-primary);border-color:var(--ad-primary);color:#fff}.ad-btn.main:hover{background:#3124b0}.ad-btn.danger{color:#c62a3c;border-color:#f0c7ce}.ad-actions{display:flex;flex-wrap:wrap;gap:6px;align-items:center}.ad-inline{display:inline-flex;gap:6px;margin:0}
.ad-field{display:flex;flex-direction:column;gap:5px;font-size:13px}.ad-field span{color:var(--ad-ink);font-weight:700}.ad input[type=text],.ad input[type=number],.ad input[type=date],.ad input[type=file],.ad input[type=password],.ad select,.ad textarea{padding:10px 12px;border:1px solid var(--ad-line);border-radius:10px;font:inherit;font-size:13px;background:#fff;color:var(--ad-ink);width:100%;max-width:100%}.ad input:focus,.ad select:focus,.ad textarea:focus{outline:0;border-color:var(--ad-primary);box-shadow:0 0 0 3px rgba(61,47,208,.1)}.ad textarea{min-height:100px;resize:vertical}.ad-err{color:#c62a3c}.ad-errors{background:#fde6e9;border:1px solid #f3cbd1;border-radius:12px;padding:12px 12px 12px 32px;margin-bottom:14px;color:#9e2031;font-size:13px}
.ad-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;max-width:820px;background:#fff;border:1px solid var(--ad-line);border-radius:16px;padding:20px}.ad-form .full{grid-column:1/-1}.ad-check{flex-direction:row;align-items:center;gap:8px}.ad-checks{display:flex;flex-wrap:wrap;gap:8px 16px}.ad-checks label{display:flex;gap:6px;align-items:center;font-size:13px}
.ad-pager{display:flex;gap:6px;margin-top:14px;flex-wrap:wrap}.ad-pager a{min-width:34px;height:34px;display:grid;place-items:center;border:1px solid var(--ad-line);border-radius:9px;color:var(--ad-ink);text-decoration:none;font-size:12px}.ad-pager a.on{background:var(--ad-primary);color:#fff;border-color:var(--ad-primary)}.ad-dl{display:grid;grid-template-columns:170px minmax(0,1fr);gap:8px 16px;margin:0}.ad-dl dt{color:var(--ad-muted);font-weight:500}.ad-dl dd{margin:0;overflow-wrap:anywhere}.ad-bar-cell{background:#eceaf6;border-radius:5px;height:10px;min-width:80px}.ad-bar-cell i{display:block;height:100%;background:linear-gradient(90deg,var(--ad-primary),var(--ad-primary2));border-radius:5px}.ad-thumb{width:44px;height:56px;object-fit:cover;border-radius:7px;background:#eee}.ad-cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px}
body{background:#f6f5ff}body>.container{max-width:1440px;padding-top:24px}
@media(max-width:800px){.ad{grid-template-columns:1fr;gap:16px}.ad-nav{position:static;flex-direction:row;flex-wrap:wrap}.ad-brand{width:100%;padding-bottom:12px}.ad-form{grid-template-columns:1fr;padding:15px}.ad-form .full{grid-column:auto}.ad-dl{grid-template-columns:1fr;gap:3px}.ad-dl dd{margin-bottom:8px}}
</style>
<div class="ad">
    <nav class="ad-nav">
        <div class="ad-brand"><i class="bi bi-stars"></i><span><?= e(APP_NAME) ?></span></div>
        <?php foreach ($adNav as $act => $label): ?>
            <a href="<?= e(url($act)) ?>" class="<?= strpos($adAction, $act) === 0 ? 'on' : '' ?>"><i class="bi bi-circle-fill" style="font-size:6px;margin-right:8px;vertical-align:middle"></i><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="ad-main">
