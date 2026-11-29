// HerdLink Mandera — js/main.js, linked from every page.
// Four behaviours, each answering a user event:
//   1. Live search filter on the list tables.
//   2. Live field validation as the user types.
//   3. Herd value calculator (animals x price) as numbers change.
//   4. Show / hide the "How it works" section on the home page.
//   (Plus a confirm step before a delete form is submitted.)

document.addEventListener('DOMContentLoaded', function () {

    // 1. Live search filter — one search box filters its table as you type.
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

    // 2. Live field validation as the user types.
    // Fields carry data-validate="required|phone|email|tag|positive" and
    // the message is written into the .error span beside the field.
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

    // Stop a form submitting if its live checks fail (server still re-checks).
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var ok = true;
            form.querySelectorAll('[data-validate]').forEach(function (field) {
                if (!checkField(field)) { ok = false; }
            });
            if (!ok) { event.preventDefault(); }
        });
    });

    // 3. Herd value calculator — total updates as the numbers change.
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

    // 4. Show / hide the "How it works" section on the home page.
    var toggleBtn = document.getElementById('toggle-how');
    var howSection = document.getElementById('how-it-works');
    if (toggleBtn && howSection) {
        toggleBtn.addEventListener('click', function () {
            var hidden = howSection.classList.toggle('hidden');
            toggleBtn.textContent = hidden ? 'Show how HerdLink works' : 'Hide how HerdLink works';
        });
    }

    // Confirm before a delete form is submitted.
    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Delete this record? This cannot be undone.')) {
                event.preventDefault();
            }
        });
    });
});
