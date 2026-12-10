(function () {
    const KHMER_DIGITS = "០១២៣៤៥៦៧៨៩";

    function toArabicDigits(str) {
        return str.replace(/[០-៩]/g, (d) => String(KHMER_DIGITS.indexOf(d)));
    }

    function sanitize(el) {
        const mode = el.dataset.numeric === "integer" ? "integer" : "decimal";
        let value = toArabicDigits(el.value);

        value = mode === "integer"
            ? value.replace(/[^0-9]/g, "")
            : value.replace(/[^0-9.]/g, "");

        if (mode === "decimal") {
            const firstDot = value.indexOf(".");
            if (firstDot !== -1) {
                value = value.slice(0, firstDot + 1) + value.slice(firstDot + 1).replace(/\./g, "");
            }
        }

        if (value !== el.value) {
            const pos = el.selectionStart;
            el.value = value;
            try { el.setSelectionRange(pos, pos); } catch (e) { /* ignore */ }
        }
    }

    document.addEventListener("input", function (e) {
        if (e.target.matches && e.target.matches("input[data-numeric]")) {
            sanitize(e.target);
        }
    }, true);

    // ===== Disable browser autofill suggestions dropdown on numeric fields =====
    // (it was covering the field and making it look like typing didn't work)
    document.querySelectorAll("input[data-numeric]").forEach(function (el) {
        el.setAttribute("autocomplete", "off");
    });
})();
