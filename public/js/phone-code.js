(function () {
    var groups = document.querySelectorAll('[data-phone-group]');
    if (!groups.length) return;

    var scriptEl = document.currentScript || document.querySelector('script[src*="phone-code.js"]');
    var codesUrl = (scriptEl && scriptEl.src.indexOf('/public/') !== -1)
        ? '/public/data/country-codes.json'
        : '/data/country-codes.json';

    var codesCache = null;
    function loadCodes(cb) {
        if (codesCache) return cb(codesCache);
        fetch(codesUrl)
            .then(function (res) { return res.json(); })
            .then(function (json) {
                codesCache = (json && Array.isArray(json.data)) ? json.data : [];
                cb(codesCache);
            })
            .catch(function () { cb([]); });
    }

    groups.forEach(function (group) {
        var codeEl = group.querySelector('[data-phone-code]');
        var numEl = group.querySelector('[data-phone-number]');
        var hiddenEl = group.querySelector('input[type="hidden"][name="phone"]');
        if (!codeEl || !numEl || !hiddenEl) return;

        var raw = (hiddenEl.value || '').trim();
        if (raw) {
            var m = raw.match(/^(\+\d{1,4})\s*(.*)$/);
            if (m) {
                codeEl.value = m[1];
                numEl.value = m[2];
            } else {
                numEl.value = raw;
            }
        }

        function sync() {
            var num = numEl.value.trim();
            hiddenEl.value = num ? (codeEl.value + ' ' + num) : '';
        }
        codeEl.addEventListener('change', sync);
        numEl.addEventListener('input', sync);
        var parentForm = group.closest('form');
        if (parentForm) parentForm.addEventListener('submit', sync);

        loadCodes(function (list) {
            if (!list.length) return;
            var selected = codeEl.value || '+91';
            var seen = {};
            codeEl.innerHTML = '';
            list.forEach(function (item) {
                if (!item || !item.dial_code) return;
                var dial = item.dial_code.trim();
                var key = dial + '|' + (item.code || '');
                if (seen[key]) return;
                seen[key] = true;
                var opt = document.createElement('option');
                opt.value = dial;
                opt.textContent = dial + (item.code ? ' (' + item.code + ')' : '');
                if (dial === selected) opt.selected = true;
                codeEl.appendChild(opt);
            });
            if (!Array.from(codeEl.options).some(function (o) { return o.value === selected; })) {
                var custom = document.createElement('option');
                custom.value = selected;
                custom.textContent = selected;
                custom.selected = true;
                codeEl.appendChild(custom);
            }
        });
    });
})();
