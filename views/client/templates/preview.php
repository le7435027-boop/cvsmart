<?php
/** Trang xem trước mẫu CV dành cho Guest và người dùng đã đăng nhập. */
$template = is_array($template ?? null) ? $template : [];
$industries = is_array($template['industries'] ?? null) ? $template['industries'] : [];
$h = static fn($value): string => e((string) ($value ?? ''));
$id = (int) ($template['id'] ?? 0);
$name = (string) ($template['name'] ?? 'Mẫu CV');
$description = trim((string) ($template['description'] ?? ''));
$layout = (string) ($template['column_layout'] ?? '1_column');
$tier = (string) ($template['access_tier'] ?? 'free');
$score = (float) ($template['ats_score'] ?? 0);
$locked = !empty($template['locked']);
$backUrl = url('templates');
$chooseUrl = url('candidate/cvs/create', ['template_id' => $id]);
$pricingUrl = url('pricing');
$loginUrl = url('login');
$me = function_exists('auth') ? auth() : null;
?>
<style>
    body:has(.cv-template-preview){background:#f7f6ff;color:#20243a}
    body:has(.cv-template-preview)>nav,body:has(.cv-template-preview) .container>h1{display:none!important}
    body:has(.cv-template-preview) .container{width:100%;max-width:100%!important;padding:0!important}
    body:has(.cv-template-preview) .container>.row{margin:0}
    .cv-template-preview{--purple:#4936dc;--ink:#20243a;--muted:#73798e;min-height:75vh;padding:34px 18px 55px;font-family:Inter,"Segoe UI",Arial,sans-serif}
    .cv-preview-wrap{width:min(1120px,100%);margin:auto}
    .cv-preview-back{display:inline-flex;gap:8px;align-items:center;margin-bottom:22px;color:var(--purple);font-size:13px;font-weight:700;text-decoration:none}
    .cv-preview-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(300px,.8fr);gap:28px;align-items:start}
    .cv-preview-paper{min-height:650px;padding:48px 42px;background:#fff;border:1px solid #e8e7f3;border-radius:12px;box-shadow:0 15px 45px #28205b12;color:#252b3c}
    .cv-preview-paper.two-col{display:grid;grid-template-columns:34% 1fr;gap:24px;padding:34px 28px}
    .cv-preview-side{padding:18px;background:#f0f1f8;border-radius:7px}
    .cv-preview-name{font-size:25px;font-weight:850;letter-spacing:.5px;text-align:center}
    .cv-preview-role{text-align:center;color:#687087;font-size:11px;margin:8px 0 28px}
    .cv-preview-paper h3{font-size:12px;font-weight:850;letter-spacing:.7px;border-bottom:2px solid #333b50;padding-bottom:7px;margin:22px 0 9px}
    .cv-preview-line{height:7px;margin:8px 0;border-radius:4px;background:#e4e6ed}
    .cv-preview-line.short{width:58%}.cv-preview-line.mid{width:82%}.cv-preview-line.dark{width:42%;background:#aeb4c2}
    .cv-preview-meta{display:flex;flex-wrap:wrap;gap:7px;margin:14px 0 20px}
    .cv-preview-chip{padding:6px 10px;border-radius:20px;background:#efedff;color:#5141d4;font-size:11px;font-weight:700}
    .cv-preview-info{padding:25px;background:#fff;border:1px solid #ebeaf5;border-radius:15px;box-shadow:0 8px 25px #28205b08}
    .cv-preview-info h1{font-size:25px;font-weight:850;line-height:1.2;margin:0 0 10px;color:var(--ink)}
    .cv-preview-description{color:var(--muted);font-size:13px;line-height:1.7}
    .cv-preview-stats{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:20px 0}
    .cv-preview-stat{padding:12px;background:#f7f6ff;border-radius:10px}
    .cv-preview-stat b{display:block;font-size:19px;color:var(--purple)}
    .cv-preview-stat small{color:var(--muted);font-size:11px}
    .cv-preview-actions{display:grid;gap:9px;margin-top:22px}
    .cv-preview-button{display:flex;justify-content:center;align-items:center;padding:12px 16px;border-radius:10px;text-decoration:none;font-size:13px;font-weight:750}
    .cv-preview-primary{background:linear-gradient(100deg,#4433df,#7837e8);color:#fff}
    .cv-preview-secondary{background:#efedff;color:#4d3bd5}
    .cv-preview-note{margin-top:14px;color:#7b8092;font-size:11px;line-height:1.6}
    @media(max-width:760px){.cv-preview-grid{grid-template-columns:1fr}.cv-preview-paper{min-height:560px;padding:32px 24px}.cv-preview-info{order:-1}.cv-template-preview{padding:22px 12px}}
</style>
<div class="cv-template-preview">
    <div class="cv-preview-wrap">
        <a class="cv-preview-back" href="<?= $h($backUrl) ?>">← Quay lại thư viện mẫu</a>
        <div class="cv-preview-grid">
            <section class="cv-preview-paper <?= $layout === '2_column' ? 'two-col' : '' ?>" aria-label="Minh họa bố cục CV">
                <?php if ($layout === '2_column'): ?>
                    <aside class="cv-preview-side">
                        <div class="cv-preview-name" style="font-size:17px;text-align:left">NGUYEN VAN A</div>
                        <?php foreach (['CONTACT','SKILLS','LANGUAGES'] as $heading): ?>
                            <h3><?= $h($heading) ?></h3>
                            <?php for ($i=0;$i<4;$i++): ?><div class="cv-preview-line <?= $i===3?'short':'' ?>"></div><?php endfor; ?>
                        <?php endforeach; ?>
                    </aside>
                    <div>
                        <div class="cv-preview-name" style="text-align:left">NGUYEN VAN A</div>
                        <div class="cv-preview-role" style="text-align:left">YOUR PROFESSIONAL TITLE</div>
                        <?php foreach (['PROFILE','EXPERIENCE','PROJECTS','EDUCATION'] as $heading): ?>
                            <h3><?= $h($heading) ?></h3>
                            <?php for ($i=0;$i<4;$i++): ?><div class="cv-preview-line <?= $i===0?'dark':($i===3?'short':'') ?>"></div><?php endfor; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="cv-preview-name">NGUYEN VAN A</div>
                    <div class="cv-preview-role">YOUR PROFESSIONAL TITLE · EMAIL · PHONE</div>
                    <?php foreach (['PROFESSIONAL SUMMARY','WORK EXPERIENCE','EDUCATION','SKILLS'] as $heading): ?>
                        <h3><?= $h($heading) ?></h3>
                        <?php for ($i=0;$i<4;$i++): ?><div class="cv-preview-line <?= $i===0?'dark':($i===3?'short':'') ?>"></div><?php endfor; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
            <aside class="cv-preview-info">
                <span class="cv-preview-chip">XEM TRƯỚC MẪU CV</span>
                <h1><?= $h($name) ?></h1>
                <p class="cv-preview-description"><?= $h($description !== '' ? $description : 'Mẫu CV được thiết kế để trình bày thông tin rõ ràng, dễ đọc và thân thiện với hệ thống ATS.') ?></p>
                <div class="cv-preview-meta">
                    <span class="cv-preview-chip"><?= $layout === '2_column' ? 'Bố cục 2 cột' : 'Bố cục 1 cột' ?></span>
                    <span class="cv-preview-chip"><?= $tier === 'free' ? 'Miễn phí' : ($tier === 'enterprise' ? 'Enterprise' : 'Pro') ?></span>
                </div>
                <?php if ($industries): ?>
                    <p class="cv-preview-description"><strong>Ngành nghề:</strong> <?= $h(implode(', ', $industries)) ?></p>
                <?php endif; ?>
                <div class="cv-preview-stats">
                    <div class="cv-preview-stat"><b><?= $h(number_format($score, 0)) ?>%</b><small>Điểm ATS mẫu</small></div>
                    <div class="cv-preview-stat"><b><?= number_format((int)($template['usage_count'] ?? 0)) ?></b><small>Lượt sử dụng</small></div>
                </div>
                <div class="cv-preview-actions">
                    <?php if ($locked): ?>
                        <a class="cv-preview-button cv-preview-primary" href="<?= $h($pricingUrl) ?>">Xem gói nâng cấp</a>
                    <?php elseif (!$me): ?>
                        <a class="cv-preview-button cv-preview-primary" href="<?= $h($loginUrl) ?>">Đăng nhập để sử dụng mẫu</a>
                        <a class="cv-preview-button cv-preview-secondary" href="<?= $h(url('register')) ?>">Tạo tài khoản</a>
                    <?php else: ?>
                        <a class="cv-preview-button cv-preview-primary" href="<?= $h($chooseUrl) ?>">Sử dụng mẫu này</a>
                    <?php endif; ?>
                    <a class="cv-preview-button cv-preview-secondary" href="<?= $h($backUrl) ?>">Chọn mẫu khác</a>
                </div>
                <p class="cv-preview-note">Đây là bản minh họa bố cục. Nội dung CV thực tế sẽ được thay bằng thông tin hồ sơ của bạn khi tạo CV.</p>
            </aside>
        </div>
    </div>
</div>
