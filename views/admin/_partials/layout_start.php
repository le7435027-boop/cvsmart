<?php
// Khung admin: menu bên trái + vùng nội dung.
// Dùng: (tuỳ chọn) đặt $adTitle, $adSub, $adActions (HTML), $adCrumb trước khi
//       require __DIR__ . '/../_partials/layout_start.php'; ... layout_end.php
require_once __DIR__ . '/helpers.php';

$adAction = $_GET['action'] ?? '';
$adNavGroups = [
    'Tổng quan' => [
        'admin/dashboard'  => ['Tổng quan & Doanh thu', 'bi-grid-1x2'],
    ],
    'Vận hành' => [
        'admin/users'      => ['Người dùng', 'bi-people'],
        'admin/jobs'       => ['Tin tuyển dụng', 'bi-briefcase'],
        'admin/templates'  => ['Mẫu CV', 'bi-file-earmark-richtext'],
    ],
    'Tài chính' => [
        'admin/invoices'   => ['Hoá đơn & Giao dịch', 'bi-receipt'],
        'admin/plans'      => ['Gói dịch vụ', 'bi-gem'],
        'admin/vouchers'   => ['Mã giảm giá', 'bi-ticket-perforated'],
    ],
    'Danh mục' => [
        'admin/skills'     => ['Kỹ năng', 'bi-tags'],
        'admin/industries' => ['Ngành nghề', 'bi-diagram-3'],
    ],
];
$adCurrentLabel = '';
foreach ($adNavGroups as $items) {
    foreach ($items as $act => $meta) {
        if (strpos($adAction, $act) === 0) $adCurrentLabel = $meta[0];
    }
}
$adTitle = $adTitle ?? $adCurrentLabel;
$adUser  = function_exists('auth') ? (auth() ?: []) : [];
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
.ad{--ad-primary:#3d2fd0;--ad-primary2:#6d3cf0;--ad-ink:#1b1b3a;--ad-muted:#6b6b8a;--ad-line:#e8e6f6;--ad-bg:#f6f5ff;--ad-soft:#eeedfd;
    --ad-green:#0f8a6b;--ad-green-bg:#dff6ee;--ad-red:#c62a3c;--ad-red-bg:#fde6e9;--ad-amber:#9a6100;--ad-amber-bg:#fff1d6;--ad-cyan:#0e7490;--ad-cyan-bg:#d9f4fb;
    font-family:'Plus Jakarta Sans',system-ui,sans-serif;color:var(--ad-ink);display:grid;grid-template-columns:240px minmax(0,1fr);gap:26px;align-items:start;margin:0 0 48px}
.ad *{box-sizing:border-box}
/* ---------- Sidebar ---------- */
.ad-nav{position:sticky;top:16px;background:#fff;border:1px solid var(--ad-line);border-radius:20px;padding:18px 12px;display:flex;flex-direction:column;gap:3px;min-width:0;box-shadow:0 4px 18px rgba(27,27,58,.04)}
.ad-brand{display:flex;align-items:center;gap:10px;padding:0 8px 14px;margin-bottom:4px;border-bottom:1px solid var(--ad-line);font-size:16px;font-weight:800;line-height:1.2}
.ad-brand i{flex:none;width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,var(--ad-primary),var(--ad-primary2));color:#fff;display:grid;place-items:center;font-size:18px}
.ad-brand small{display:block;font-size:10px;font-weight:700;color:var(--ad-primary);letter-spacing:.06em;text-transform:uppercase}
.ad-nav-group{font-size:10px;font-weight:800;color:#9a98b8;letter-spacing:.09em;text-transform:uppercase;padding:12px 10px 4px}
.ad-nav a{display:flex;align-items:center;gap:10px;padding:9px 11px;border-radius:11px;color:var(--ad-ink);text-decoration:none;font-size:13px;font-weight:600;transition:.15s}
.ad-nav a i{font-size:15px;color:#8b89ad;width:18px;text-align:center}
.ad-nav a:hover{background:var(--ad-bg);color:var(--ad-primary)}.ad-nav a:hover i{color:var(--ad-primary)}
.ad-nav a.on{background:var(--ad-primary);color:#fff;box-shadow:0 6px 16px rgba(61,47,208,.22)}.ad-nav a.on i{color:#fff}
.ad-me{margin-top:10px;padding:12px 10px 2px;border-top:1px solid var(--ad-line);display:flex;align-items:center;gap:10px;font-size:12px;min-width:0}
.ad-me b{display:block;font-size:13px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.ad-me small{color:var(--ad-muted)}.ad-me>span:last-child{min-width:0}
/* ---------- Header ---------- */
.ad-main{min-width:0;padding:4px 0 40px}
.ad-crumb{font-size:12px;color:var(--ad-muted);font-weight:600;margin-bottom:6px}.ad-crumb a{color:var(--ad-primary);text-decoration:none}.ad-crumb i{font-size:9px;margin:0 6px}
.ad-head{display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;align-items:flex-end;margin-bottom:22px}
.ad-head h1{font-size:1.65rem;font-weight:800;margin:0;letter-spacing:-.01em;line-height:1.2}
.ad-head p{margin:6px 0 0;color:var(--ad-muted);font-size:13.5px;max-width:640px;line-height:1.55}
.ad-head-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.ad h2{font-size:1.02rem;font-weight:800;margin:30px 0 12px;color:var(--ad-ink);display:flex;align-items:center;gap:8px}.ad h2:first-child{margin-top:0}
.ad h2 small{font-size:12px;font-weight:700;color:var(--ad-muted);background:var(--ad-soft);padding:3px 9px;border-radius:99px}
.ad-back{display:inline-flex;align-items:center;gap:6px;color:var(--ad-muted);font-size:13px;font-weight:700;text-decoration:none;margin-bottom:14px}.ad-back:hover{color:var(--ad-primary)}
/* ---------- KPI ---------- */
.ad-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;margin-bottom:20px}
.ad-kpi{--t:var(--ad-primary);--tb:var(--ad-soft);position:relative;display:block;background:#fff;border:1px solid var(--ad-line);border-radius:18px;padding:16px 18px 18px;color:inherit;text-decoration:none;box-shadow:0 2px 10px rgba(27,27,58,.03);overflow:hidden;transition:.18s}
.ad-kpi::after{content:"";position:absolute;left:0;right:0;bottom:0;height:4px;background:var(--t)}
a.ad-kpi:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(61,47,208,.1)}
.ad-kpi-top{display:flex;justify-content:space-between;align-items:center;gap:8px}.ad-kpi-top span{font-size:10.5px;font-weight:800;color:var(--ad-muted);letter-spacing:.07em;text-transform:uppercase}
.ad-kpi-top i{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;background:var(--tb);color:var(--t);font-size:16px;flex:none}
.ad-kpi b{display:block;font-size:1.9rem;font-weight:800;margin:10px 0 2px;letter-spacing:-.02em;line-height:1.1}.ad-kpi small{color:var(--ad-muted);font-size:12px}
.ad-t-cyan{--t:#0891b2;--tb:var(--ad-cyan-bg)}.ad-t-green{--t:var(--ad-green);--tb:var(--ad-green-bg)}.ad-t-red{--t:var(--ad-red);--tb:var(--ad-red-bg)}.ad-t-amber{--t:#d98a00;--tb:var(--ad-amber-bg)}
.ad-kpi.ad-warn{border-color:#f2d6a8;background:#fffcf5}
/* ---------- Panel / toolbar ---------- */
.ad-panel{background:#fff;border:1px solid var(--ad-line);border-radius:18px;padding:20px;box-shadow:0 2px 10px rgba(27,27,58,.03);min-width:0}
.ad-panel>h3{font-size:.95rem;font-weight:800;margin:0 0 4px}.ad-panel>p.sub{margin:0 0 14px;color:var(--ad-muted);font-size:12.5px}
.ad-bar{display:flex;flex-wrap:wrap;gap:10px;align-items:end;margin-bottom:16px}.ad-bar .grow{flex:1;min-width:200px}
.ad-toolbar{display:flex;flex-wrap:wrap;gap:10px;align-items:end;background:#fff;border:1px solid var(--ad-line);border-radius:16px;padding:14px;margin-bottom:16px}
.ad-toolbar .grow{flex:1;min-width:220px}
.ad-search{position:relative}.ad-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9a98b8;pointer-events:none}.ad-search input{padding-left:34px!important}
.ad-pills{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px}.ad-pills a{padding:7px 14px;border-radius:99px;font-size:12.5px;font-weight:700;color:var(--ad-muted);background:#fff;border:1px solid var(--ad-line);text-decoration:none;transition:.15s}.ad-pills a:hover{color:var(--ad-primary);border-color:#c9c4f7}.ad-pills a.on{background:var(--ad-primary);border-color:var(--ad-primary);color:#fff}
.ad-meta{color:var(--ad-muted);font-size:13px;margin:0 0 10px}.ad-meta b{color:var(--ad-ink)}
.ad-note{display:flex;gap:12px;align-items:flex-start;background:#f0efff;border:1px solid #dcd8fb;border-radius:14px;padding:14px 16px;margin-bottom:18px;font-size:13px;color:#3b3a63;line-height:1.55}.ad-note>i:first-child{color:var(--ad-primary);font-size:18px;margin-top:1px}.ad-note b{color:var(--ad-ink)}.ad-note button{margin-left:auto;border:0;background:0;color:var(--ad-muted);cursor:pointer;font-size:16px}
/* ---------- Table ---------- */
.ad-table-wrap{overflow-x:auto;background:#fff;border:1px solid var(--ad-line);border-radius:16px;box-shadow:0 2px 10px rgba(27,27,58,.03)}
.ad table{width:100%;border-collapse:collapse;font-size:13px;background:#fff}.ad th,.ad td{padding:13px 14px;border-bottom:1px solid var(--ad-line);text-align:left;vertical-align:middle}
.ad th{background:#f8f7ff;color:var(--ad-muted);font-size:10.5px;text-transform:uppercase;letter-spacing:.06em;font-weight:800;white-space:nowrap}
.ad tbody tr:hover td,.ad table tr:not(:first-child):hover td{background:#fbfaff}.ad tr:last-child td{border-bottom:0}
.ad td.num,.ad th.num{text-align:right;white-space:nowrap}.ad td small,.ad .sm{color:var(--ad-muted);display:block;font-size:11.5px;margin-top:1px}
.ad td b.name{font-weight:700}.ad .mono{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px}
.ad td.cb,.ad th.cb{width:38px;padding-right:0}.ad input[type=checkbox]{accent-color:var(--ad-primary);width:16px;height:16px}
.ad-empty{padding:34px;text-align:center;color:var(--ad-muted);border:1px dashed #cfcaf0;border-radius:16px;background:#fff}.ad-empty i{display:block;font-size:30px;color:#c9c4f7;margin-bottom:6px}
.ad-user{display:flex;align-items:center;gap:12px;min-width:220px}.ad-user>div{min-width:0}.ad-user b{display:block;font-weight:700;overflow:hidden;text-overflow:ellipsis}
/* ---------- Badge / chip / avatar ---------- */
.ad-badge{display:inline-flex;align-items:center;gap:6px;padding:5px 11px;border-radius:99px;font-size:11.5px;font-weight:700;background:#eceaf6;color:#575573;white-space:nowrap}
.ad-badge::before{content:"";width:6px;height:6px;border-radius:50%;background:currentColor}
.ad-active,.ad-success,.ad-published,.ad-open{background:var(--ad-green-bg);color:var(--ad-green)}
.ad-locked,.ad-failed,.ad-closed,.ad-cancelled{background:var(--ad-red-bg);color:var(--ad-red)}
.ad-unverified,.ad-processing,.ad-paused{background:var(--ad-amber-bg);color:var(--ad-amber)}
.ad-draft,.ad-refunded,.ad-expired{background:#eceaf6;color:#575573}
.ad-chip{display:inline-block;padding:4px 11px;border-radius:99px;font-size:11.5px;font-weight:700;background:#eceaf6;color:#575573;white-space:nowrap}
.ad-chip-admin,.ad-chip-enterprise{background:#e4e0ff;color:#3d2fd0}.ad-chip-recruiter,.ad-chip-pro_vip{background:#e6e7ff;color:#4b50d8}.ad-chip-candidate{background:#e3f1ff;color:#1f6fb5}.ad-chip-free{background:#eceaf6;color:#6b6b8a}
.ad-av{flex:none;display:inline-grid;place-items:center;width:40px;height:40px;border-radius:50%;font-size:13px;font-weight:800;background:#e4e0ff;color:#3d2fd0}.ad-av-lg{width:64px!important;height:64px!important;font-size:20px!important}.ad-av-sm{width:32px!important;height:32px!important;font-size:11px!important}
.ad-av1{background:#d9f4fb;color:#0e7490}.ad-av2{background:#dff6ee;color:#0f8a6b}.ad-av3{background:#fff1d6;color:#9a6100}.ad-av4{background:#fde6e9;color:#c62a3c}.ad-av5{background:#f1e4ff;color:#7a2bd0}
.ad-quota{min-width:150px}.ad-quota .t{display:flex;justify-content:space-between;gap:10px;font-size:11.5px;font-weight:700;margin-bottom:5px;white-space:nowrap}
/* ---------- Buttons ---------- */
.ad-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:8px 14px;border:1px solid var(--ad-line);border-radius:11px;background:#fff;color:var(--ad-ink);font:600 12.5px 'Plus Jakarta Sans',system-ui,sans-serif;text-decoration:none;cursor:pointer;transition:.15s;white-space:nowrap}
.ad-btn:hover{background:var(--ad-bg);border-color:#c9c4f7;color:var(--ad-primary)}
.ad-btn.main{background:linear-gradient(135deg,var(--ad-primary),var(--ad-primary2));border-color:transparent;color:#fff;box-shadow:0 6px 16px rgba(61,47,208,.22)}.ad-btn.main:hover{filter:brightness(1.08);color:#fff}
.ad-btn.soft{background:var(--ad-soft);border-color:transparent;color:var(--ad-primary)}
.ad-btn.danger{color:var(--ad-red);border-color:#f0c7ce}.ad-btn.danger:hover{background:var(--ad-red-bg);color:var(--ad-red)}
.ad-btn.lg{padding:11px 20px;font-size:13.5px}
.ad-actions{display:flex;flex-wrap:wrap;gap:6px;align-items:center}.ad-inline{display:inline-flex;gap:6px;margin:0;align-items:center}
.ad-ico{width:32px;height:32px;display:inline-grid;place-items:center;border:1px solid transparent;background:transparent;color:#6b6b8a;border-radius:9px;cursor:pointer;text-decoration:none;font-size:15px;transition:.15s;padding:0}
.ad-ico:hover{background:var(--ad-soft);color:var(--ad-primary)}.ad-ico.danger:hover{background:var(--ad-red-bg);color:var(--ad-red)}.ad-ico.ok:hover{background:var(--ad-green-bg);color:var(--ad-green)}
.ad-seg{display:inline-flex;background:var(--ad-soft);border-radius:11px;padding:3px}.ad-seg button{border:0;background:0;padding:7px 12px;border-radius:9px;font:700 12px 'Plus Jakarta Sans',system-ui,sans-serif;color:var(--ad-muted);cursor:pointer}.ad-seg button.on{background:#fff;color:var(--ad-primary);box-shadow:0 2px 6px rgba(27,27,58,.08)}
/* ---------- Form ---------- */
.ad-field{display:flex;flex-direction:column;gap:6px;font-size:13px;min-width:0}.ad-field>span{color:var(--ad-ink);font-weight:700}.ad-field>span em{color:var(--ad-red);font-style:normal}.ad-field .hint{color:var(--ad-muted);font-size:11.5px}
.ad input[type=text],.ad input[type=number],.ad input[type=date],.ad input[type=file],.ad input[type=password],.ad input[type=search],.ad select,.ad textarea{padding:10px 12px;border:1px solid var(--ad-line);border-radius:11px;font:inherit;font-size:13px;background:#fff;color:var(--ad-ink);width:100%;max-width:100%}
.ad input:focus,.ad select:focus,.ad textarea:focus{outline:0;border-color:var(--ad-primary);box-shadow:0 0 0 3px rgba(61,47,208,.1)}
.ad textarea{min-height:110px;resize:vertical}.ad textarea.code{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:12px;min-height:220px;background:#fbfaff}
.ad-err{color:var(--ad-red)}.ad-errors{background:var(--ad-red-bg);border:1px solid #f3cbd1;border-radius:12px;padding:12px 12px 12px 32px;margin-bottom:14px;color:#9e2031;font-size:13px}
.ad-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;background:#fff;border:1px solid var(--ad-line);border-radius:18px;padding:22px;box-shadow:0 2px 10px rgba(27,27,58,.03)}.ad-form .full{grid-column:1/-1}
.ad-form-wrap{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:20px;align-items:start}
.ad-check{flex-direction:row;align-items:center;gap:8px}.ad-checks{display:flex;flex-wrap:wrap;gap:8px}
.ad-checks label{display:inline-flex;gap:6px;align-items:center;font-size:12.5px;font-weight:600;padding:7px 12px;border:1px solid var(--ad-line);border-radius:99px;cursor:pointer;background:#fff}
.ad-checks label:has(input:checked){background:var(--ad-soft);border-color:#c9c4f7;color:var(--ad-primary)}.ad-checks input{display:none}
.ad-switch{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border:1px solid var(--ad-line);border-radius:12px;background:#fbfaff;font-weight:700;font-size:13px}.ad-switch small{display:block;color:var(--ad-muted);font-weight:500;font-size:11.5px}
.ad-radios{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px}
.ad-radio{position:relative;display:flex;flex-direction:column;gap:2px;padding:12px 14px;border:1px solid var(--ad-line);border-radius:13px;cursor:pointer;background:#fff;transition:.15s}.ad-radio input{position:absolute;opacity:0}.ad-radio b{font-size:13px}.ad-radio small{color:var(--ad-muted);font-size:11.5px}
.ad-radio:hover{border-color:#c9c4f7}.ad-radio:has(input:checked){border-color:var(--ad-primary);background:var(--ad-soft);box-shadow:0 0 0 3px rgba(61,47,208,.08)}.ad-radio:has(input:checked) b{color:var(--ad-primary)}
.ad-tabs{display:flex;gap:4px;background:var(--ad-soft);padding:4px;border-radius:13px;margin-bottom:18px;width:fit-content;max-width:100%;overflow-x:auto}.ad-tabs button{border:0;background:0;padding:8px 16px;border-radius:10px;font:700 12.5px 'Plus Jakarta Sans',system-ui,sans-serif;color:var(--ad-muted);cursor:pointer;white-space:nowrap}.ad-tabs button.on{background:#fff;color:var(--ad-primary);box-shadow:0 2px 6px rgba(27,27,58,.08)}
.ad [hidden]{display:none!important}
.ad-formfoot{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:6px}
.ad-upload{display:flex;gap:14px;align-items:center;padding:12px;border:1px dashed #cfcaf0;border-radius:13px;background:#fbfaff}.ad-upload img{width:72px;height:92px;object-fit:cover;border-radius:9px;background:#eee;flex:none}.ad-upload .info{flex:1;min-width:0}
/* ---------- Detail ---------- */
.ad-dl{display:grid;grid-template-columns:170px minmax(0,1fr);gap:10px 16px;margin:0;font-size:13px}.ad-dl dt{color:var(--ad-muted);font-weight:600}.ad-dl dd{margin:0;overflow-wrap:anywhere;font-weight:600}
.ad-hero{display:flex;flex-wrap:wrap;gap:18px;align-items:center;background:#fff;border:1px solid var(--ad-line);border-radius:20px;padding:22px;margin-bottom:18px;box-shadow:0 2px 10px rgba(27,27,58,.03)}
.ad-hero h2{margin:0 0 6px;font-size:1.25rem}.ad-hero .sub{color:var(--ad-muted);font-size:13px}.ad-hero .tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}.ad-hero>div:nth-child(2){flex:1;min-width:220px}
.ad-cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px}.ad-cols>section{min-width:0}
.ad-amount{font-size:2rem;font-weight:800;letter-spacing:-.02em;color:var(--ad-primary);margin:4px 0 12px}
/* ---------- Pagination ---------- */
.ad-pagebar{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;margin-top:14px;font-size:12.5px;color:var(--ad-muted)}.ad-pagebar b{color:var(--ad-ink)}
.ad-pager{display:flex;gap:6px;flex-wrap:wrap;align-items:center}.ad-pager a{min-width:34px;height:34px;padding:0 6px;display:grid;place-items:center;border:1px solid var(--ad-line);border-radius:10px;color:var(--ad-ink);text-decoration:none;font-size:12.5px;font-weight:700;background:#fff}.ad-pager a:hover{border-color:#c9c4f7;color:var(--ad-primary)}.ad-pager a.on{background:var(--ad-primary);color:#fff;border-color:var(--ad-primary)}.ad-pager .gap{color:#9a98b8}
/* ---------- Charts ---------- */
.ad-bar-cell{background:#eceaf6;border-radius:6px;height:9px;min-width:80px;overflow:hidden}.ad-bar-cell i{display:block;height:100%;background:linear-gradient(90deg,var(--ad-primary),var(--ad-primary2));border-radius:6px}
.ad-bar-cell.green i{background:linear-gradient(90deg,#0f8a6b,#34c79d)}.ad-bar-cell.red i{background:#e0556a}
.ad-chart{width:100%;height:auto;display:block}.ad-chart text{font:600 10px 'Plus Jakarta Sans',system-ui,sans-serif;fill:#8b89ad}
.ad-donut{position:relative;width:170px;height:170px;border-radius:50%;margin:6px auto 14px}.ad-donut::after{content:"";position:absolute;inset:26px;background:#fff;border-radius:50%}
.ad-donut-c{position:absolute;inset:0;display:grid;place-content:center;text-align:center;z-index:1}.ad-donut-c b{font-size:1.15rem;font-weight:800;line-height:1.1}.ad-donut-c small{color:var(--ad-muted);font-size:11px}
.ad-legend{display:flex;flex-direction:column;gap:9px;font-size:12.5px}.ad-legend div{display:flex;align-items:center;gap:8px}.ad-legend i{width:10px;height:10px;border-radius:50%;flex:none}.ad-legend span{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.ad-legend b{white-space:nowrap}
.ad-grid-2{display:grid;grid-template-columns:minmax(0,2fr) minmax(260px,1fr);gap:18px;margin-bottom:18px}
.ad-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px;font-size:13px}.ad-list li{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 12px;align-items:center}.ad-list .ad-bar-cell{grid-column:1/-1}
/* ---------- Template cards ---------- */
.ad-tpls{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:18px}
.ad-tpl{background:#fff;border:1px solid var(--ad-line);border-radius:18px;overflow:hidden;display:flex;flex-direction:column;transition:.18s;box-shadow:0 2px 10px rgba(27,27,58,.03)}.ad-tpl:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(61,47,208,.1);border-color:#c9c4f7}
.ad-tpl-img{position:relative;aspect-ratio:3/3.4;background:linear-gradient(135deg,#eeedfd,#f7f6ff);display:grid;place-items:center;color:#c9c4f7;font-size:44px;overflow:hidden}.ad-tpl-img img{width:100%;height:100%;object-fit:cover;object-position:top}
.ad-tpl-img .tl{position:absolute;top:10px;left:10px;display:flex;gap:6px}.ad-tpl-img .ad-badge{background:rgba(255,255,255,.94);box-shadow:0 2px 8px rgba(27,27,58,.12)}.ad-tpl-img .ad-chip{background:var(--ad-primary);color:#fff;box-shadow:0 2px 8px rgba(27,27,58,.18)}
.ad-tpl-body{padding:14px 16px 16px;display:flex;flex-direction:column;gap:10px;flex:1}.ad-tpl-body h3{font-size:1rem;font-weight:800;margin:0;display:flex;justify-content:space-between;gap:8px;align-items:baseline}.ad-tpl-body h3 small{font-size:10.5px;color:var(--ad-muted);font-weight:700;background:var(--ad-soft);padding:2px 8px;border-radius:7px;white-space:nowrap}
.ad-tpl-body p{margin:0;color:var(--ad-muted);font-size:12.5px;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ad-tags{display:flex;flex-wrap:wrap;gap:6px}.ad-tags span{font-size:11px;font-weight:700;padding:3px 9px;border-radius:99px;background:#f1f0fb;color:#575573}
.ad-tpl-stats{display:flex;justify-content:space-between;font-size:12px;font-weight:700;color:var(--ad-muted);margin-top:auto}.ad-tpl-stats .ats{color:var(--ad-green)}
.ad-tpl-foot{display:flex;gap:8px;align-items:center}.ad-tpl-foot .ad-btn.main,.ad-tpl-foot .ad-btn.soft{flex:1}
[data-mode=grid] .ad-only-table{display:none}[data-mode=table] .ad-only-grid{display:none}
/* ---------- Misc ---------- */
.ad-sec{display:flex;flex-direction:column;gap:12px}.ad-rowform{display:flex;gap:8px;align-items:center;flex:1;min-width:0}.ad-rowform input{flex:1;min-width:0}
.ad-cat{margin-bottom:18px}.ad-cat-head{display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-bottom:1px solid var(--ad-line)}.ad-cat-head b{font-size:14px}
.ad-cat-row{display:flex;gap:10px;align-items:center;padding:10px 18px;border-bottom:1px solid var(--ad-line)}.ad-cat-row:last-child{border-bottom:0}
.ad-vcode{display:inline-flex;align-items:center;gap:8px;padding:6px 8px 6px 12px;border:1px dashed #b8b0f5;border-radius:10px;background:#f6f5ff;font:800 13px ui-monospace,SFMono-Regular,Menlo,monospace;color:var(--ad-primary);letter-spacing:.05em}
.ad-vcode button{border:0;background:#fff;border-radius:7px;width:26px;height:26px;cursor:pointer;color:var(--ad-primary)}
.ad-plan-price s{color:#9a98b8;font-size:11.5px;font-weight:500;display:block}.ad-plan-price b{font-size:14px}
.ad-pos{color:var(--ad-green);font-weight:800}.ad-neg{color:var(--ad-red);font-weight:800}
.ad-vat{font-size:9.5px;font-weight:800;background:var(--ad-soft);color:var(--ad-primary);padding:2px 6px;border-radius:5px;margin-left:6px;vertical-align:2px}
.ad-inv-no{color:var(--ad-primary);font-weight:800;text-decoration:none}.ad-inv-no:hover{text-decoration:underline}
.ad-method{display:flex;align-items:center;gap:8px;font-weight:600}.ad-method i{color:var(--ad-primary);font-size:16px}
body{background:#f6f5ff}body>.container{max-width:1440px;padding-top:12px}body>.container>h1{display:none}
@media(max-width:1000px){.ad-grid-2,.ad-form-wrap{grid-template-columns:1fr}}
@media(max-width:800px){.ad{grid-template-columns:1fr;gap:16px}.ad-nav{position:static;flex-direction:row;flex-wrap:wrap}.ad-nav-group,.ad-me{display:none}.ad-brand{width:100%;padding-bottom:12px}.ad-form{grid-template-columns:1fr;padding:15px}.ad-form .full{grid-column:auto}.ad-dl{grid-template-columns:1fr;gap:3px}.ad-dl dd{margin-bottom:8px}.ad-head h1{font-size:1.3rem}}
</style>
<div class="ad">
    <nav class="ad-nav">
        <div class="ad-brand"><i class="bi bi-stars"></i><span><?= e(APP_NAME) ?><small>Admin Console</small></span></div>
        <?php foreach ($adNavGroups as $group => $items): ?>
            <div class="ad-nav-group"><?= e($group) ?></div>
            <?php foreach ($items as $act => $meta): ?>
                <a href="<?= e(url($act)) ?>" class="<?= strpos($adAction, $act) === 0 ? 'on' : '' ?>"><i class="bi <?= e($meta[1]) ?>"></i><?= e($meta[0]) ?></a>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <?php if ($adUser): ?>
            <div class="ad-me">
                <?= ad_avatar((string) ($adUser['full_name'] ?? 'Admin'), 'sm') ?>
                <span><b><?= e($adUser['full_name'] ?? 'Admin') ?></b><small>Quản trị viên</small></span>
            </div>
        <?php endif; ?>
    </nav>
    <div class="ad-main">
        <?php if ($adTitle !== ''): ?>
            <div class="ad-crumb"><a href="<?= e(url('admin/dashboard')) ?>">Quản trị hệ thống</a><?php if ($adCurrentLabel !== '' && $adCurrentLabel !== $adTitle): ?><i class="bi bi-chevron-right"></i><?= e($adCurrentLabel) ?><?php endif; ?></div>
            <div class="ad-head">
                <div>
                    <h1><?= e($adTitle) ?></h1>
                    <?php if (!empty($adSub)): ?><p><?= e($adSub) ?></p><?php endif; ?>
                </div>
                <?php if (!empty($adActions)): ?><div class="ad-head-actions"><?= $adActions ?></div><?php endif; ?>
            </div>
        <?php endif; ?>
