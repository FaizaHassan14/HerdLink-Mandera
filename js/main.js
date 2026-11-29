// main.js - search, check fields as you type, herd calculator, show/hide

document.addEventListener('DOMContentLoaded', function () {

    // search - filter the table as you type
    var searchInputs = document.querySelectorAll('.search-input');
    searchInputs.forEach(function (input) {
        input.addEventListener('input', function () {
            var term = input.value.trim().toLowerCase();
            var table = document.getElementById(input.getAttribute('data-target'));
            if (!table) { return; }
            var rows = table.querySelectorAll('tbody tr');
            var visible = 0;
            rows.forEach(function (row) {
                var match = row.textContent.toLowerCase().indexOf(term) !== -1;
                row.style.display = match ? '' : 'none';
                if (match) { visible += 1; }
            });
            var none = document.getElementById(input.getAttribute('data-target') + '-none');
            if (none) { none.style.display = visible === 0 ? 'block' : 'none'; }
        });
    });

    // check fields as you type
    function checkField(field) {
        var rule = field.getAttribute('data-validate');
        var errorEl = field.parentElement.querySelector('.error');
        if (!rule || !errorEl) { return true; }
        var value = field.value.trim();
        var message = '';
        if (rule.indexOf('required') !== -1 && value === '') {
            message = 'This field is required.';
        } else if (rule.indexOf('phone') !== -1 && value !== '' &&
                   !/^(\+254|0)7\d{8}$/.test(value.replace(/\s/g, ''))) {
            message = 'Enter a Kenyan phone number, e.g. 0712345678.';
        } else if (rule.indexOf('email') !== -1 && value !== '' &&
                   !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            message = 'Enter a valid email address.';
        } else if (rule.indexOf('tag') !== -1 && value !== '' &&
                   !/^[A-Za-z0-9-]{3,20}$/.test(value)) {
            message = 'Tag number: letters, numbers and hyphens only, 3–20 characters.';
        } else if (rule.indexOf('positive') !== -1 && value !== '' &&
                   !(Number(value) > 0)) {
            message = 'Enter a number greater than 0.';
        }
        errorEl.textContent = message;
        field.classList.toggle('field-error', message !== '');
        return message === '';
    }

    document.querySelectorAll('[data-validate]').forEach(function (field) {
        field.addEventListener('input', function () { checkField(field); });
        field.addEventListener('blur', function () { checkField(field); });
    });

    // stop the form if something is wrong
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var ok = true;
            form.querySelectorAll('[data-validate]').forEach(function (field) {
                if (!checkField(field)) { ok = false; }
            });
            if (!ok) { event.preventDefault(); }
        });
    });

    // herd calculator - total changes as you type
    var calcCount = document.getElementById('calc-count');
    var calcPrice = document.getElementById('calc-price');
    var calcTotal = document.getElementById('calc-total');
    function updateCalc() {
        if (!calcCount || !calcPrice || !calcTotal) { return; }
        var count = Number(calcCount.value);
        var price = Number(calcPrice.value);
        if (count > 0 && price > 0) {
            calcTotal.textContent = 'Estimated herd value: KES ' +
                (count * price).toLocaleString('en-KE');
        } else {
            calcTotal.textContent = 'Enter a number of animals and an average price.';
        }
    }
    if (calcCount) { calcCount.addEventListener('input', updateCalc); }
    if (calcPrice) { calcPrice.addEventListener('input', updateCalc); }
    updateCalc();

    // show / hide how it works
    var toggleBtn = document.getElementById('toggle-how');
    var howSection = document.getElementById('how-it-works');
    if (toggleBtn && howSection) {
        toggleBtn.addEventListener('click', function () {
            var hidden = howSection.classList.toggle('hidden');
            toggleBtn.textContent = hidden ? 'Show how HerdLink works' : 'Hide how HerdLink works';
        });
    }

    // ask before deleting
    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Delete this record? This cannot be undone.')) {
                event.preventDefault();
            }
        });
    });
});
