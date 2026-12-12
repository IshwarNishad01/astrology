(function () {
    var geo = window.__USER_GEO || {};
    var userTz = geo.timezone || 'Asia/Kolkata';
    try {
        if (!geo.timezone && window.Intl) {
            userTz = Intl.DateTimeFormat().resolvedOptions().timeZone || 'Asia/Kolkata';
        }
    } catch (e) {}

    function istDayKey(dateStr) {
        if (dateStr) return dateStr;
        try {
            return new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Kolkata' });
        } catch (e) {
            return new Date().toISOString().slice(0, 10);
        }
    }

    function formatInUserTz(dt, baseDayKey) {
        var timeFmt = new Intl.DateTimeFormat('en-US', {
            timeZone: userTz,
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        }).format(dt);

        var userDayKey = dt.toLocaleDateString('en-CA', { timeZone: userTz });
        if (userDayKey < baseDayKey) return timeFmt + ' (Prev Day)';
        if (userDayKey > baseDayKey) return timeFmt + ' (Next Day)';
        return timeFmt;
    }

    document.querySelectorAll('form').forEach(function (form) {
        var tzInput = form.querySelector('input[name="timezone"]');
        if (tzInput) {
            tzInput.value = userTz;
            tzInput.readOnly = true;
        }

        var timeSel = form.querySelector('select[name="time"]');
        if (timeSel) {
            var dateInput = form.querySelector('input[name="date"]');
            var updateSlots = function () {
                var baseDay = istDayKey(dateInput && dateInput.value ? dateInput.value : '');
                timeSel.querySelectorAll('option[value]').forEach(function (opt) {
                    var val = opt.value;
                    if (!/^\d{2}:\d{2}$/.test(val)) return;
                    var dt = new Date(baseDay + 'T' + val + ':00+05:30');
                    if (!isNaN(dt.getTime())) {
                        opt.textContent = formatInUserTz(dt, baseDay);
                    }
                });
            };
            updateSlots();
            if (dateInput) dateInput.addEventListener('change', updateSlots);
        }

        if (geo.calling_code) {
            var codeEl = form.querySelector('[data-phone-code], select#phone_code');
            var numEl = form.querySelector('[data-phone-number], input#phone_number');
            if (codeEl && (!numEl || !numEl.value.trim())) {
                var applyDial = function () {
                    for (var i = 0; i < codeEl.options.length; i++) {
                        if (codeEl.options[i].value === geo.calling_code) {
                            codeEl.value = geo.calling_code;
                            codeEl.dispatchEvent(new Event('change'));
                            break;
                        }
                    }
                };
                applyDial();
                setTimeout(applyDial, 500);
            }
        }
    });
})();
