<?php /* Khung tạm: hiển thị khi view thật chưa được tạo. Xoá file này khi đã làm xong views. */ ?>
<div class="col-12">
    <div class="alert alert-warning">
        View <code>views/<?= e($missingView ?? '') ?>.php</code> chưa được tạo.
    </div>
    <details open>
        <summary>Dữ liệu controller truyền xuống view (<code>$viewData</code>)</summary>
        <pre class="bg-light p-3 border mt-2"><?= e(json_encode($viewData ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR)) ?></pre>
    </details>
</div>
