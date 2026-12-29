if (window.toastr) {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 4000,
    };

    ['success', 'error', 'validation'].forEach(function (type) {
        const element = document.getElementById('toastr-' + type);
        if (!element) return;
        const message = element.dataset.message;
        if (type === 'success') toastr.success(message);
        else toastr.error(message);
    });
}

document.querySelectorAll('form').forEach(function (form) {
    form.querySelectorAll('[required]').forEach(function (field) {
        const showClientError = function () {
            let anchor = field;
            if (field.tagName === 'SELECT' && field.nextElementSibling?.classList.contains('select2-container')) {
                anchor = field.nextElementSibling;
            }

            let error = anchor.nextElementSibling;
            if (!error || !error.classList.contains('client-validation-error')) {
                error = document.createElement('div');
                error.className = 'text-danger small mt-1 client-validation-error';
                anchor.insertAdjacentElement('afterend', error);
            }
            error.textContent = field.validity.valid ? '' : (field.options && field.options.length ? 'Please select a value.' : 'This field is required.');
        };

        field.addEventListener('invalid', showClientError);
        field.addEventListener('input', showClientError);
        field.addEventListener('change', showClientError);
    });
});

document.querySelectorAll('.delete-record-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!window.Swal) return;

        const recordName = form.dataset.recordName || 'this record';
        Swal.fire({
            title: 'Delete record?',
            text: 'Are you sure you want to delete ' + recordName + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#52658c',
            cancelButtonColor: '#9aa1ad',
        }).then(function (result) {
            if (result.isConfirmed) form.submit();
        });
    });

});

function initializeSelect2() {
    if (!window.jQuery || !window.jQuery.fn.select2) return;

    jQuery('select').each(function () {
        const select = jQuery(this);
        if (select.hasClass('select2-hidden-accessible')) return;

        let placeholder = select.attr('data-placeholder');
        if (!placeholder) {
            const label = this.id
                ? document.querySelector('label[for="' + this.id + '"]')
                : null;
            const labelTitle = label
                ? label.textContent.replace('*', '').trim()
                : ({ industry_id: 'Industry', category_id: 'Category', status: 'Status' }[this.name] || 'Option');
            placeholder = 'Select ' + labelTitle;
        }

        select.attr('data-placeholder', placeholder);
        const emptyOption = select.find('option[value=""]').first();
        if (emptyOption.length) {
            emptyOption.text(placeholder);
        } else {
            select.prepend(jQuery('<option>', { value: '' }).text(placeholder));
        }
        select.select2({
            theme: 'bootstrap-5',
            width: '100%',
            allowClear: true,
            placeholder: placeholder,
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeSelect2);
} else {
    initializeSelect2();
}
