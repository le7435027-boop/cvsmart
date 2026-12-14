    </div>
</div>
<script>
(function () {
    var $ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
    // Chọn tất cả
    $('[data-check-all]').forEach(function (all) {
        all.addEventListener('change', function () {
            $(all.getAttribute('data-check-all')).forEach(function (c) { c.checked = all.checked; });
        });
    });
    // Tự gửi form khi đổi select
    $('[data-autosubmit]').forEach(function (el) {
        el.addEventListener('change', function () { el.form && el.form.submit(); });
    });
    // Sao chép
    $('[data-copy]').forEach(function (b) {
        b.addEventListener('click', function () {
            var t = b.getAttribute('data-copy');
            if (navigator.clipboard) navigator.clipboard.writeText(t);
            var old = b.innerHTML; b.innerHTML = '<i class="bi bi-check2"></i>';
            setTimeout(function () { b.innerHTML = old; }, 1200);
        });
    });
    // Tab
    $('[data-tabs]').forEach(function (box) {
        var btns = $('[data-tab]', box), panes = $('[data-pane]', box);
        btns.forEach(function (b) {
            b.addEventListener('click', function (e) {
                e.preventDefault();
                btns.forEach(function (x) { x.classList.toggle('on', x === b); });
                panes.forEach(function (p) { p.hidden = p.getAttribute('data-pane') !== b.getAttribute('data-tab'); });
            });
        });
    });
    // Đóng banner
    $('[data-dismiss]').forEach(function (b) {
        b.addEventListener('click', function () { b.closest('.ad-note').remove(); });
    });
    // Chuyển lưới / bảng
    $('[data-view-toggle]').forEach(function (box) {
        var target = document.querySelector(box.getAttribute('data-view-toggle'));
        var key = 'ad-view-' + box.getAttribute('data-view-toggle');
        function set(v) {
            target.setAttribute('data-mode', v);
            $('button', box).forEach(function (b) { b.classList.toggle('on', b.getAttribute('data-v') === v); });
            try { localStorage.setItem(key, v); } catch (e) {}
        }
        $('button', box).forEach(function (b) { b.addEventListener('click', function () { set(b.getAttribute('data-v')); }); });
        var saved = null; try { saved = localStorage.getItem(key); } catch (e) {}
        set(saved || 'grid');
    });
    // Xuất CSV từ bảng đang hiển thị
    $('[data-export-csv]').forEach(function (b) {
        b.addEventListener('click', function () {
            var table = document.querySelector(b.getAttribute('data-export-csv'));
            if (!table) return;
            var rows = $('tr', table).map(function (tr) {
                return $('th,td', tr).filter(function (c) { return !c.hasAttribute('data-skip'); }).map(function (c) {
                    return '"' + c.innerText.replace(/\s*\n\s*/g, ' · ').replace(/"/g, '""').trim() + '"';
                }).join(',');
            });
            var blob = new Blob(['\ufeff' + rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob); a.download = (b.getAttribute('data-name') || 'export') + '.csv';
            document.body.appendChild(a); a.click(); a.remove();
        });
    });
    // Sinh mã ngẫu nhiên
    $('[data-gen-code]').forEach(function (b) {
        b.addEventListener('click', function () {
            var input = document.querySelector(b.getAttribute('data-gen-code'));
            var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789', s = '';
            for (var i = 0; i < 8; i++) s += chars[Math.floor(Math.random() * chars.length)];
            input.value = s;
        });
    });
    // Xem trước ảnh upload
    $('[data-preview]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var img = document.querySelector(inp.getAttribute('data-preview'));
            if (img && inp.files && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.hidden = false; }
        });
    });
    // % giảm giá của gói
    var list = document.querySelector('[name=list_price]'), sale = document.querySelector('[name=sale_price]'), out = document.querySelector('[data-discount]');
    if (list && sale && out) {
        var calc = function () {
            var l = parseFloat(list.value), s = parseFloat(sale.value);
            out.textContent = (l > 0 && s >= 0 && s <= l) ? 'Giảm ' + Math.round((1 - s / l) * 100) + '% so với giá niêm yết' : '';
        };
        list.addEventListener('input', calc); sale.addEventListener('input', calc); calc();
    }
})();
</script>
