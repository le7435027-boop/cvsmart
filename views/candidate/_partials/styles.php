<?php
/** CSS bổ sung cho giao diện ứng viên (nằm trên nền hệ thiết kế rc-* dùng chung với recruiter). */
require_once __DIR__ . '/../../recruiter/_partials/styles.php';
if (!defined('CD_STYLES_PRINTED')): define('CD_STYLES_PRINTED', true); ?>
<style>
/* hero */
.cd-hero{background:linear-gradient(120deg,#3d2fd0 0%,#6d3cf0 100%);color:#fff;border-radius:20px;padding:26px 28px;display:flex;justify-content:space-between;gap:20px;align-items:center;flex-wrap:wrap;box-shadow:0 14px 34px rgba(61,47,208,.22)}
.cd-hero .tag{display:inline-flex;gap:6px;align-items:center;background:rgba(255,255,255,.16);border-radius:999px;padding:4px 12px;font-size:11px;font-weight:800;letter-spacing:.05em;text-transform:uppercase}
.cd-hero h2{font-size:28px;font-weight:800;margin:10px 0 6px;letter-spacing:-.02em}
.cd-hero p{margin:0;max-width:540px;color:rgba(255,255,255,.86);font-size:14px}
.cd-hero .acts{display:flex;flex-direction:column;gap:8px;min-width:200px}
.cd-hero .btn-light{color:var(--rc-primary)}
.cd-hero .btn-ghost{background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);color:#fff}.cd-hero .btn-ghost:hover{background:rgba(255,255,255,.26);color:#fff}
/* cv cards */
.cd-cvgrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
.cd-cv{background:#fff;border:1px solid var(--rc-line);border-radius:18px;padding:18px;display:flex;flex-direction:column;gap:12px;position:relative}
.cd-cv.is-primary{border-color:#cfcaf8;box-shadow:0 8px 22px rgba(61,47,208,.1)}
.cd-cv h3{font-size:16px;font-weight:800;margin:0;line-height:1.3}.cd-cv h3 a{color:var(--rc-ink)}
.cd-cv .sub{font-size:13px;color:var(--rc-muted)}
.cd-cv .row1{display:flex;gap:14px;align-items:center}
.cd-cv .meter small{display:flex;justify-content:space-between;font-size:12px;color:var(--rc-muted);margin-bottom:5px}.cd-cv .meter small b{color:var(--rc-ink)}
.cd-cv .foot{display:flex;gap:6px;flex-wrap:wrap;margin-top:auto}
.cd-cv .foot form{margin:0}
.cd-cv-row{display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid var(--rc-line)}
.cd-cv-row:last-child{border-bottom:0}.cd-cv-row:first-child{padding-top:0}
.cd-cv-ico{width:46px;height:46px;border-radius:13px;background:var(--rc-primary-soft);color:var(--rc-primary);display:grid;place-items:center;font-size:20px}
.cd-cv-row .t{font-weight:800;font-size:15px;color:var(--rc-ink)}.cd-cv-row .m{font-size:12px;color:var(--rc-muted);margin-top:2px}
/* usage meter in sidebar */
.cd-usage{background:var(--rc-primary-soft);border-radius:14px;padding:14px;margin-top:auto}
.cd-usage .t{display:flex;justify-content:space-between;font-size:12px;font-weight:800;color:var(--rc-primary);margin-bottom:8px}
.cd-usage p{font-size:12px;color:var(--rc-muted);margin:8px 0 10px}
/* stage tracker */
.cd-track{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:6px;margin-top:10px}
.cd-track i{display:block;height:6px;border-radius:99px;background:#eceaf6}
.cd-track i.is-done{background:linear-gradient(90deg,var(--rc-primary),var(--rc-primary-2))}
.cd-track i.is-now{background:var(--rc-primary-2);box-shadow:0 0 0 3px rgba(109,60,240,.18)}
.cd-track.is-hired i.is-done,.cd-track.is-hired i.is-now{background:linear-gradient(90deg,#0f8a6b,#2cc29b);box-shadow:none}
.cd-app{padding:18px 0;border-bottom:1px solid var(--rc-line);display:grid;grid-template-columns:minmax(0,1fr) auto;gap:14px;align-items:start}
.cd-app:first-child{padding-top:4px}.cd-app:last-child{border-bottom:0;padding-bottom:4px}
.cd-app h3{font-size:16px;font-weight:800;margin:0}.cd-app h3 a{color:var(--rc-ink)}
.cd-app .meta{display:flex;flex-wrap:wrap;gap:4px 14px;font-size:13px;color:var(--rc-muted);margin:5px 0 0}.cd-app .meta i{margin-right:4px}
.cd-app .side{display:flex;flex-direction:column;gap:8px;align-items:flex-end}.cd-app .side form{margin:0}
.cd-offer{margin-top:12px;background:#e3f5ee;border:1px solid #c7ebe0;border-radius:12px;padding:10px 14px;font-size:13px;color:#0b6b52;display:flex;gap:18px;flex-wrap:wrap}
/* interview list */
.cd-iv{display:flex;gap:12px;align-items:flex-start;padding:12px 0;border-bottom:1px solid var(--rc-line)}.cd-iv:last-child{border-bottom:0;padding-bottom:0}.cd-iv:first-child{padding-top:0}
.cd-date{width:50px;flex:0 0 50px;text-align:center;border-radius:12px;background:var(--rc-primary-soft);color:var(--rc-primary);padding:6px 0}
.cd-date b{display:block;font-size:19px;line-height:1.1}.cd-date small{font-size:10px;font-weight:800;text-transform:uppercase}
/* job cards */
.cd-jobs{display:grid;grid-template-columns:repeat(auto-fill,minmax(330px,1fr));gap:16px}
.cd-job{background:#fff;border:1px solid var(--rc-line);border-radius:18px;padding:18px;display:flex;flex-direction:column;gap:10px}
.cd-job .co{font-size:12px;font-weight:700;color:var(--rc-muted);text-transform:uppercase;letter-spacing:.04em}
.cd-job h3{font-size:16px;font-weight:800;margin:0;line-height:1.35}.cd-job h3 a{color:var(--rc-ink)}
.cd-job .meta{display:flex;flex-wrap:wrap;gap:4px 14px;font-size:13px;color:var(--rc-muted)}.cd-job .meta i{margin-right:4px}
.cd-job .sal{font-weight:800;color:var(--rc-primary);font-size:15px}
.cd-job .foot{display:flex;gap:8px;margin-top:auto;flex-wrap:wrap}.cd-job .foot form{margin:0}
.cd-job.is-off{opacity:.78}
/* choose-cv radios */
.cd-pick{display:grid;gap:10px}
.cd-pick label{display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:12px;align-items:center;border:1.5px solid var(--rc-line);border-radius:14px;padding:12px 14px;cursor:pointer;margin:0;background:#fff}
.cd-pick label:hover{background:var(--rc-bg)}
.cd-pick input:checked ~ .b{color:var(--rc-primary)}
.cd-pick label:has(input:checked){border-color:var(--rc-primary);background:var(--rc-primary-soft)}
.cd-pick .t{font-weight:800;font-size:14px}.cd-pick .m{font-size:12px;color:var(--rc-muted)}
/* forms */
.cd-sec{background:#fff;border:1px solid var(--rc-line);border-radius:18px;padding:20px;scroll-margin-top:16px}
.cd-sec>h2{font-size:16px;font-weight:800;margin:0 0 4px;display:flex;gap:10px;align-items:center}
.cd-sec>h2 .n{width:26px;height:26px;border-radius:8px;background:var(--rc-primary-soft);color:var(--rc-primary);display:grid;place-items:center;font-size:13px}
.cd-sec>.d{font-size:13px;color:var(--rc-muted);margin:0 0 16px}
.cd-rep{border:1px solid var(--rc-line);border-radius:14px;background:var(--rc-bg);padding:14px;margin-bottom:12px;position:relative}
.cd-rep .rm{position:absolute;right:10px;top:10px}
.cd-formgrid{display:grid;grid-template-columns:minmax(0,1fr) 400px;gap:20px;align-items:start}
.cd-formgrid>.rc-stack{min-width:0}
.cd-livewrap{position:sticky;top:16px}
.cd-skillbox{border:1px solid var(--rc-line);border-radius:14px;padding:12px;max-height:300px;overflow:auto;background:#fff}
.cd-skillbox h4{font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:var(--rc-muted);margin:10px 0 6px;font-weight:800}.cd-skillbox h4:first-child{margin-top:0}
.cd-tag{display:inline-block;margin:0 6px 6px 0}.cd-tag input{position:absolute;opacity:0;pointer-events:none}
.cd-tag span{display:inline-block;padding:5px 12px;border-radius:999px;border:1px solid var(--rc-line);font-size:13px;font-weight:600;background:#fff;cursor:pointer}
.cd-tag input:checked+span{background:var(--rc-primary);border-color:var(--rc-primary);color:#fff}
.cd-tag input:focus-visible+span{box-shadow:0 0 0 .2rem rgba(61,47,208,.2)}
.cd-tplpick{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px}
.cd-tplpick label{border:1.5px solid var(--rc-line);border-radius:14px;padding:12px;cursor:pointer;margin:0;display:flex;flex-direction:column;gap:6px;background:#fff;position:relative}
.cd-tplpick input{position:absolute;opacity:0;pointer-events:none}
.cd-tplpick label:has(input:checked){border-color:var(--rc-primary);background:var(--rc-primary-soft)}
.cd-tplpick label.is-locked{opacity:.55;cursor:not-allowed}
.cd-tplpick .thumb{height:64px;border-radius:8px;background:#fff;border:1px solid var(--rc-line);display:grid;gap:4px;padding:8px}
.cd-tplpick .thumb.c2{grid-template-columns:1fr 2fr}.cd-tplpick .thumb i{display:block;background:#e4e1f7;border-radius:3px}
.cd-tplpick .tn{font-size:13px;font-weight:800}.cd-tplpick .ts{font-size:11px;color:var(--rc-muted)}
/* CV paper */
.cd-paper{background:#fff;border:1px solid var(--rc-line);border-radius:6px;box-shadow:0 12px 34px rgba(27,27,58,.12);padding:34px 36px;color:#222;font-size:13px;line-height:var(--lh,1.15);aspect-ratio:auto;min-height:420px}
.cd-paper.is-letter{max-width:816px}
.cd-paper .nm{font-size:25px;font-weight:800;text-align:center;color:#2b22a8;text-transform:uppercase;letter-spacing:.02em;margin:0}
.cd-paper .tt{text-align:center;font-weight:700;margin:2px 0 4px}
.cd-paper .ct{text-align:center;font-size:12px;color:#555;border-bottom:2px solid #d9d6fa;padding-bottom:10px;margin-bottom:6px}
.cd-paper h5{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:#2b22a8;margin:14px 0 5px}
.cd-paper .ex{margin-bottom:10px}.cd-paper .ex .h{display:flex;justify-content:space-between;gap:10px;font-weight:800}.cd-paper .ex .h span{font-weight:600;color:#555;white-space:nowrap;font-size:12px}
.cd-paper .ex .p{font-style:italic;color:#444}.cd-paper ul{margin:4px 0 0;padding-left:18px}
.cd-paper.is-2col .cols{display:grid;grid-template-columns:minmax(0,1fr) 190px;gap:22px}
.cd-paper.is-2col .cols>aside{border-left:1px solid #e7e5f6;padding-left:16px}
.cd-paper .sk{display:flex;flex-wrap:wrap;gap:5px}.cd-paper .sk b{background:#f0eefd;color:#2b22a8;border-radius:5px;padding:2px 8px;font-size:12px;font-weight:700}
.cd-paper .empty{color:#a9a7bd;font-style:italic}
/* misc */
.cd-steps{display:flex;flex-direction:column;gap:10px;margin:0;padding:0;list-style:none}
.cd-steps li{display:flex;gap:10px;align-items:flex-start;font-size:13px}.cd-steps i{color:var(--rc-primary);margin-top:2px}
.cd-letter{background:#fff;border:1px solid var(--rc-line);border-radius:18px;padding:18px;display:flex;flex-direction:column;gap:10px}
.cd-letter h3{font-size:16px;font-weight:800;margin:0}.cd-letter h3 a{color:var(--rc-ink)}
.cd-letter p{margin:0;font-size:13px;color:#4b4b6e;line-height:1.55}
.cd-letter .foot{display:flex;gap:8px;margin-top:auto;align-items:center;flex-wrap:wrap}.cd-letter .foot form{margin:0}
.cd-avatarbox{display:flex;gap:18px;align-items:center;flex-wrap:wrap}
.cd-quick{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:10px}
.cd-quick a{display:flex;flex-direction:column;gap:6px;align-items:flex-start;padding:12px;border-radius:14px;background:var(--rc-bg);border:1px solid var(--rc-line);color:var(--rc-ink);font-size:13px;font-weight:700}
.cd-quick a:hover{text-decoration:none;background:var(--rc-primary-soft)}.cd-quick i{font-size:18px;color:var(--rc-primary)}
@media (max-width:1100px){.cd-formgrid{grid-template-columns:1fr}.cd-livewrap{position:static}.cd-app{grid-template-columns:1fr}.cd-app .side{align-items:flex-start;flex-direction:row;flex-wrap:wrap}}
@media (max-width:860px){.cd-usage{display:none}.cd-cv-row{grid-template-columns:auto 1fr}.cd-cv-row>:last-child{grid-column:1/-1}.cd-hero{padding:20px}.cd-hero h2{font-size:23px}.cd-paper{padding:22px 18px}.cd-paper.is-2col .cols{grid-template-columns:1fr}.cd-paper.is-2col .cols>aside{border-left:0;padding-left:0}}
</style>
<?php endif; ?>
