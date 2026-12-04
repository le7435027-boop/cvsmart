<?php

/**
 * View: client/pricing/billing
 * Dữ liệu dự kiến từ controller: không có
 */
$viewTitle = 'Billing';
$viewVariables = [];
$escapeView = static function ($value): string {
    if (function_exists('e')) return e((string) $value);
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0"><?= $escapeView($viewTitle) ?></h2>
    </div>
    <div class="card">
        <div class="card-body">
            <p class="text-muted mb-3">View đã được khởi tạo. Bạn có thể bổ sung giao diện và xử lý hiển thị tại đây.</p>
            <?php if ($viewVariables): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($viewVariables as $variable): ?>
                        <div class="list-group-item px-0">
                            <div class="fw-semibold mb-2">$<?= $escapeView($variable) ?></div>
                            <pre class="bg-light border rounded p-3 mb-0 text-wrap"><?=
                                                                                    $escapeView(json_encode($$variable ?? null, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR) ?: 'null')
                                                                                    ?></pre>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="mb-0">Chưa có dữ liệu controller cần hiển thị cho view này.</p>
            <?php endif; ?>
        </div>
    </div>
</div>