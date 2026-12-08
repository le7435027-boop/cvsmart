<?php if (!defined('RC_STYLES_PRINTED')): define('RC_STYLES_PRINTED', true); ?>
<style>
.rc{--rc-primary:#3d2fd0;--rc-primary-2:#6d3cf0;--rc-primary-soft:#eeedfd;--rc-ink:#1b1b3a;--rc-muted:#6b6b8a;--rc-line:#e8e6f6;--rc-bg:#f6f5ff;--rc-card:#fff;--rc-green:#0f8a6b;--rc-green-soft:#dff6ee;--rc-amber:#b86e00;--rc-amber-soft:#fff1d6;--rc-red:#c62a3c;--rc-red-soft:#fde6e9;--rc-blue:#1e63c9;--rc-blue-soft:#e3eefd;
  font-family:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',sans-serif;color:var(--rc-ink);display:grid;grid-template-columns:230px minmax(0,1fr);gap:24px;align-items:start;margin-bottom:48px}
.rc *{box-sizing:border-box}
:where(.rc) a{color:var(--rc-primary);text-decoration:none}:where(.rc) a:hover{text-decoration:underline}.rc .btn:hover,.rc .rc-pills a:hover{text-decoration:none}
.rc-muted{color:var(--rc-muted)}.rc-danger{color:var(--rc-red)}.rc-warn{color:var(--rc-amber)}
/* sidebar */
.rc-side{position:sticky;top:16px;background:var(--rc-card);border:1px solid var(--rc-line);border-radius:18px;padding:18px 14px;display:flex;flex-direction:column;gap:14px}
.rc-brand{display:flex;gap:10px;align-items:center;padding:0 6px}
.rc-brand strong{display:block;font-size:17px;line-height:1.1}.rc-brand small{color:var(--rc-muted);font-size:11px}
.rc-brand-icon{width:38px;height:38px;border-radius:11px;background:linear-gradient(135deg,var(--rc-primary),var(--rc-primary-2));color:#fff;display:grid;place-items:center;font-size:18px}
.rc-nav-label{font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--rc-muted);padding:0 8px}
.rc-nav{display:flex;flex-direction:column;gap:2px}
.rc-nav a,.rc-side-foot a{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:11px;color:var(--rc-ink);font-size:14px;font-weight:600}
.rc-nav a:hover,.rc-side-foot a:hover{background:var(--rc-bg);text-decoration:none}
.rc-nav a.is-active{background:var(--rc-primary);color:#fff;box-shadow:0 6px 16px rgba(61,47,208,.25)}
.rc-side-foot{border-top:1px solid var(--rc-line);padding-top:10px;display:flex;flex-direction:column;gap:2px}
.rc-side-foot a{font-weight:500;color:var(--rc-muted);font-size:13px}
.rc-me{display:flex;gap:10px;align-items:center;padding:10px 8px 0}.rc-me strong{display:block;font-size:13px}.rc-me small{color:var(--rc-muted);font-size:11px}
/* main */
.rc-main{min-width:0;display:flex;flex-direction:column;gap:20px}
.rc-head{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap}
.rc-sub{margin:0;color:var(--rc-muted);max-width:620px;font-size:14px}
.rc-head-actions{display:flex;gap:8px;flex-wrap:wrap}
.rc-card{background:var(--rc-card);border:1px solid var(--rc-line);border-radius:18px;padding:20px;box-shadow:0 1px 2px rgba(27,27,58,.03)}
.rc-card>h2,.rc-card-title{font-size:15px;font-weight:800;margin:0 0 14px;display:flex;align-items:center;gap:8px;justify-content:space-between}
.rc-card-title small{font-weight:500;color:var(--rc-muted);font-size:12px}
.rc-grid-2{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:20px;align-items:start}
.rc-stack{display:flex;flex-direction:column;gap:20px;min-width:0}
/* kpi */
.rc-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.rc-kpi{background:var(--rc-card);border:1px solid var(--rc-line);border-radius:16px;padding:16px 18px;position:relative}
.rc-kpi .l{font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--rc-muted)}
.rc-kpi .v{font-size:30px;font-weight:800;line-height:1.15;margin-top:6px}.rc-kpi .v small{font-size:14px;font-weight:600;color:var(--rc-muted)}
.rc-kpi .n{font-size:12px;color:var(--rc-muted);margin-top:2px}
.rc-kpi .i{position:absolute;right:14px;top:14px;width:34px;height:34px;border-radius:10px;background:var(--rc-primary-soft);color:var(--rc-primary);display:grid;place-items:center}
.rc-kpi.is-hero{background:linear-gradient(135deg,var(--rc-primary),var(--rc-primary-2));border:0;color:#fff}.rc-kpi.is-hero .l,.rc-kpi.is-hero .n{color:rgba(255,255,255,.8)}.rc-kpi.is-hero .i{background:rgba(255,255,255,.18);color:#fff}
/* badges */
.rc-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap}
.rc-b-green{background:var(--rc-green-soft);color:var(--rc-green)}.rc-b-amber{background:var(--rc-amber-soft);color:var(--rc-amber)}
.rc-b-gray{background:#eceaf6;color:#575573}.rc-b-violet{background:var(--rc-primary-soft);color:var(--rc-primary)}
.rc-b-blue{background:var(--rc-blue-soft);color:var(--rc-blue)}.rc-b-red{background:var(--rc-red-soft);color:var(--rc-red)}
.rc-chip{display:inline-block;padding:3px 10px;border-radius:8px;background:var(--rc-bg);border:1px solid var(--rc-line);font-size:12px;font-weight:600;color:#3b3b63}
.rc-chip.is-must{background:var(--rc-primary-soft);border-color:#d9d6fa;color:var(--rc-primary)}
.rc-chip.is-nice{background:#e6f6f1;border-color:#c7ebe0;color:var(--rc-green)}
.rc-chips{display:flex;flex-wrap:wrap;gap:6px}
/* progress */
.rc-bar{height:8px;border-radius:99px;background:#eceaf6;overflow:hidden}.rc-bar>i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,var(--rc-primary),var(--rc-primary-2))}
.rc-bar.is-green>i{background:linear-gradient(90deg,#0f8a6b,#2cc29b)}
/* score */
.rc-score{display:inline-grid;place-items:center;min-width:44px;height:26px;padding:0 8px;border-radius:8px;font-size:12px;font-weight:800}
.rc-s-high{background:var(--rc-green-soft);color:var(--rc-green)}.rc-s-mid{background:var(--rc-blue-soft);color:var(--rc-blue)}.rc-s-low{background:var(--rc-amber-soft);color:var(--rc-amber)}.rc-s-none{background:#eceaf6;color:#7a7899}
.rc-star{color:#c98500;font-weight:700;font-size:13px}
/* avatar */
.rc-avatar{display:inline-grid;place-items:center;border-radius:50%;object-fit:cover;font-weight:800;flex:0 0 auto}
/* table */
.rc-table{width:100%;border-collapse:collapse;font-size:14px}
.rc-table th{font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--rc-muted);text-align:left;padding:8px 10px;border-bottom:1px solid var(--rc-line);white-space:nowrap}
.rc-table td{padding:12px 10px;border-bottom:1px solid var(--rc-line);vertical-align:middle}.rc-table tr:last-child td{border-bottom:0}
.rc-table-wrap{overflow-x:auto}
/* buttons (bổ sung cho bootstrap) */
.rc .btn{border-radius:11px;font-weight:700;font-size:14px}.rc .btn-sm{font-size:13px;border-radius:9px}
.rc .btn-primary{--bs-btn-bg:#3d2fd0;--bs-btn-border-color:#3d2fd0;--bs-btn-hover-bg:#3124b0;--bs-btn-hover-border-color:#3124b0;--bs-btn-active-bg:#2a1f9a;--bs-btn-active-border-color:#2a1f9a;--bs-btn-disabled-bg:#3d2fd0;--bs-btn-disabled-border-color:#3d2fd0}
.rc .btn-soft{background:var(--rc-primary-soft);color:var(--rc-primary);border:1px solid transparent}.rc .btn-soft:hover{background:#e2e0fb;color:var(--rc-primary);text-decoration:none}
.rc .btn-line{background:#fff;border:1px solid var(--rc-line);color:var(--rc-ink)}.rc .btn-line:hover{background:var(--rc-bg);text-decoration:none;color:var(--rc-ink)}
.rc .btn-danger-soft{background:var(--rc-red-soft);color:var(--rc-red);border:1px solid transparent}.rc .btn-danger-soft:hover{background:#fbd3d9;color:var(--rc-red)}
.rc .form-control,.rc .form-select{border-radius:11px;border-color:var(--rc-line);font-size:14px}
.rc .form-control:focus,.rc .form-select:focus{border-color:var(--rc-primary);box-shadow:0 0 0 .2rem rgba(61,47,208,.12)}
.rc .form-label{font-size:13px;font-weight:700;margin-bottom:5px}
.rc-field-error{color:var(--rc-red);font-size:12px;margin-top:4px}
.rc-hint{font-size:12px;color:var(--rc-muted);margin-top:4px}
/* tabs / pills */
.rc-pills{display:flex;gap:8px;flex-wrap:wrap}
.rc-pills a{padding:7px 14px;border-radius:999px;background:#fff;border:1px solid var(--rc-line);color:var(--rc-ink);font-size:13px;font-weight:700}
.rc-pills a:hover{text-decoration:none;background:var(--rc-bg)}.rc-pills a.is-active{background:var(--rc-primary);border-color:var(--rc-primary);color:#fff}
/* pager */
.rc-pager{display:flex;gap:6px;justify-content:center;margin-top:6px}
.rc-pager a,.rc-pager span{min-width:36px;height:36px;display:grid;place-items:center;border-radius:10px;font-weight:700;font-size:14px;border:1px solid var(--rc-line);background:#fff;color:var(--rc-ink)}
.rc-pager a:hover{background:var(--rc-bg);text-decoration:none}.rc-pager .is-active{background:var(--rc-primary);border-color:var(--rc-primary);color:#fff}
.rc-pager .is-disabled{opacity:.4}.rc-pager .is-gap{border:0;background:transparent}
/* empty */
.rc-empty{text-align:center;padding:40px 16px;color:var(--rc-muted)}.rc-empty i{font-size:34px;color:#b9b5e6;display:block;margin-bottom:8px}
/* alert */
.rc-alert{display:flex;gap:12px;padding:14px 16px;border-radius:14px;font-size:14px;align-items:flex-start}
.rc-alert i{font-size:18px;margin-top:1px}
.rc-alert.is-warn{background:var(--rc-amber-soft);color:#7a4a00}.rc-alert.is-info{background:var(--rc-blue-soft);color:#174d9e}
/* kv list */
.rc-kv{display:grid;grid-template-columns:130px 1fr;gap:9px 14px;margin:0;font-size:14px}.rc-kv dt{color:var(--rc-muted);font-weight:600}.rc-kv dd{margin:0;word-break:break-word}
/* kanban */
.rc-board{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(250px,1fr);gap:14px;overflow-x:auto;padding-bottom:10px;align-items:start}
.rc-col{background:#efeefb;border-radius:16px;padding:10px;min-height:160px;transition:background .15s}
.rc-col.is-over{background:#e1dffa;outline:2px dashed var(--rc-primary)}
.rc-col-head{display:flex;justify-content:space-between;align-items:center;padding:6px 8px 10px;font-weight:800;font-size:13px}
.rc-col-head .c{background:#fff;border-radius:99px;min-width:26px;height:22px;padding:0 8px;display:grid;place-items:center;font-size:12px;color:var(--rc-primary)}
.rc-col.is-hired .rc-col-head{color:var(--rc-green)}.rc-col.is-hired{background:#e3f5ee}
.rc-app{background:#fff;border:1px solid var(--rc-line);border-radius:13px;padding:12px;margin-bottom:10px;cursor:grab;box-shadow:0 1px 2px rgba(27,27,58,.04)}
.rc-app.is-dragging{opacity:.45}.rc-app:hover{border-color:#cfcaf7}
.rc-app-top{display:flex;gap:10px;align-items:center}.rc-app-top .nm{font-weight:800;font-size:14px;line-height:1.2;color:var(--rc-ink)}
.rc-app-top .hl{font-size:12px;color:var(--rc-muted);line-height:1.3}
.rc-app-meta{display:flex;gap:6px;flex-wrap:wrap;margin:10px 0 8px;align-items:center;font-size:12px;color:var(--rc-muted)}
.rc-app form{display:flex;gap:6px}.rc-app form select{flex:1;min-width:0;font-size:12px;padding:3px 6px}
/* filters / candidate list */
.rc-split{display:grid;grid-template-columns:270px minmax(0,1fr);gap:20px;align-items:start}
.rc-filter details{border-top:1px solid var(--rc-line);padding:10px 0}.rc-filter summary{cursor:pointer;font-size:13px;font-weight:800;list-style:none;display:flex;justify-content:space-between}
.rc-filter summary::-webkit-details-marker{display:none}
.rc-filter .opts{display:flex;flex-direction:column;gap:5px;margin-top:8px;max-height:200px;overflow:auto;font-size:13px}
.rc-cand{display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:14px;align-items:start;padding:16px 0;border-bottom:1px solid var(--rc-line)}
.rc-cand:last-child{border-bottom:0}.rc-cand .nm{font-size:16px;font-weight:800;color:var(--rc-ink)}
.rc-cand .hl{color:var(--rc-primary);font-weight:700;font-size:14px;margin:2px 0 6px}
.rc-cand .meta{display:flex;flex-wrap:wrap;gap:4px 14px;font-size:13px;color:var(--rc-muted);margin-bottom:8px}
.rc-cand .meta i{margin-right:4px}
/* job cards */
.rc-job{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:16px;align-items:start}
.rc-job h3{font-size:17px;font-weight:800;margin:0}.rc-job h3 a{color:var(--rc-ink)}
.rc-job .meta{display:flex;flex-wrap:wrap;gap:4px 14px;font-size:13px;color:var(--rc-muted);margin:6px 0 12px}
.rc-job .prog{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.rc-job .prog small{display:flex;justify-content:space-between;font-size:12px;margin-bottom:5px;color:var(--rc-muted)}.rc-job .prog small b{color:var(--rc-ink)}
.rc-actions{display:flex;flex-direction:column;gap:8px;align-items:stretch;min-width:150px}
.rc-actions form{margin:0}.rc-actions .btn{width:100%}
/* skills pick (job form) */
.rc-skillrow{display:grid;grid-template-columns:minmax(0,1fr) auto auto;gap:12px;align-items:center;padding:6px 0;font-size:13px;border-bottom:1px dashed var(--rc-line)}
.rc-skillrow:last-child{border-bottom:0}.rc-skillrow label{margin:0;display:flex;gap:5px;align-items:center;cursor:pointer;font-weight:600;color:var(--rc-muted)}
.rc-skillrow input:checked+span{color:var(--rc-primary);font-weight:800}
.rc-q{border:1px solid var(--rc-line);border-radius:13px;padding:12px;background:var(--rc-bg);display:grid;grid-template-columns:minmax(0,1fr) 170px auto auto;gap:10px;align-items:center;margin-bottom:10px}
.rc-seg{display:flex;gap:8px;flex-wrap:wrap}.rc-seg label{cursor:pointer;margin:0}.rc-seg input{position:absolute;opacity:0;pointer-events:none}
.rc-seg span{display:inline-block;padding:8px 16px;border-radius:11px;border:1px solid var(--rc-line);font-weight:700;font-size:14px;background:#fff}
.rc-seg input:checked+span{background:var(--rc-primary);border-color:var(--rc-primary);color:#fff}
.rc-seg input:focus-visible+span{box-shadow:0 0 0 .2rem rgba(61,47,208,.2)}
.rc-sticky-bar{position:sticky;bottom:12px;background:rgba(255,255,255,.94);backdrop-filter:blur(6px);border:1px solid var(--rc-line);border-radius:16px;padding:12px 16px;display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap;box-shadow:0 10px 30px rgba(27,27,58,.12);z-index:5}
/* cv preview */
.rc-cv h4{font-size:13px;font-weight:800;text-transform:uppercase;letter-spacing:.05em;color:var(--rc-muted);margin:18px 0 8px}
.rc-cv h4:first-child{margin-top:0}.rc-cv ul{margin:6px 0 0;padding-left:18px;font-size:14px}
.rc-tl{border-left:2px solid var(--rc-line);padding-left:14px;margin-bottom:14px}
.rc-ring{--p:0;width:84px;height:84px;border-radius:50%;background:conic-gradient(var(--rc-primary) calc(var(--p)*1%),#eceaf6 0);display:grid;place-items:center;flex:0 0 auto}
.rc-ring span{width:64px;height:64px;border-radius:50%;background:#fff;display:grid;place-items:center;font-weight:800;font-size:20px}
/* khung trang theo Figma */
body{background:#f6f5ff}
.container>h1.mt-3.mb-3{display:none}
.rc-topbar{display:flex;justify-content:space-between;gap:14px;align-items:center;flex-wrap:wrap}
.rc-search{flex:1;min-width:240px;max-width:520px;position:relative;margin:0}
.rc-search i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--rc-muted)}
.rc-search input{width:100%;height:44px;border:1px solid var(--rc-line);border-radius:14px;background:#fff;padding:0 14px 0 40px;font-size:14px}
.rc-search input:focus{outline:0;border-color:var(--rc-primary);box-shadow:0 0 0 .2rem rgba(61,47,208,.12)}
.rc-top-right{display:flex;gap:10px;align-items:center}
.rc-pill{background:#fff;border:1px solid var(--rc-line);border-radius:999px;padding:7px 14px;font-size:12px;font-weight:700;color:var(--rc-green);display:inline-flex;align-items:center}
.rc-iconbtn{width:40px;height:40px;border-radius:12px;background:#fff;border:1px solid var(--rc-line);display:grid;place-items:center;color:var(--rc-ink)}
.rc-user{display:flex;gap:10px;align-items:center;padding-left:10px;border-left:1px solid var(--rc-line)}.rc-user strong{display:block;font-size:13px}.rc-user small{color:var(--rc-muted);font-size:11px}
.rc-crumb{font-size:12px;color:var(--rc-muted);font-weight:600}.rc-crumb b{color:var(--rc-primary)}
.rc-title{font-size:32px;font-weight:800;letter-spacing:-.02em;margin:4px 0 0;line-height:1.15}
.rc-titlebar{margin-top:6px}
.rc-plan{background:var(--rc-primary-soft);border-radius:14px;padding:14px;margin-top:auto}
.rc-plan .t{font-weight:800;font-size:13px;color:var(--rc-primary);margin-bottom:4px}.rc-plan p{font-size:12px;color:var(--rc-muted);margin:0 0 10px}
.rc-funnel{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px}
.rc-fstep{background:var(--rc-bg);border:1px solid var(--rc-line);border-radius:14px;padding:14px}
.rc-fstep .r{display:flex;justify-content:space-between;font-size:11px;font-weight:800;color:var(--rc-primary)}
.rc-fstep .n{font-size:28px;font-weight:800;margin:6px 0 2px}.rc-fstep .l{font-size:12px;color:var(--rc-muted);margin-bottom:8px}
.rc-fstep.is-last{background:#e3f5ee;border-color:#c7ebe0}.rc-fstep.is-last .r{color:var(--rc-green)}
@media (max-width:1100px){.rc-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.rc-grid-2{grid-template-columns:1fr}.rc-split{grid-template-columns:1fr}.rc-job .prog{grid-template-columns:1fr}}
@media (max-width:860px){.rc{grid-template-columns:1fr}.rc-side{position:static}.rc-nav{flex-direction:row;overflow-x:auto}.rc-nav a{white-space:nowrap}.rc-side-foot,.rc-nav-label{display:none}
  .rc-job{grid-template-columns:1fr}.rc-actions{flex-direction:row;flex-wrap:wrap}.rc-actions .btn{width:auto}.rc-cand{grid-template-columns:auto 1fr}.rc-cand>:last-child{grid-column:1/-1}
  .rc-q{grid-template-columns:1fr 1fr}.rc-kv{grid-template-columns:110px 1fr}}
@media (max-width:520px){.rc-kpis{grid-template-columns:1fr}}
</style>
<?php endif; ?>
