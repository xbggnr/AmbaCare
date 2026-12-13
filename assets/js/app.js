document.addEventListener('DOMContentLoaded', function () {
    const confirmModalEl = document.getElementById('confirmModal');
    if (confirmModalEl && typeof bootstrap !== 'undefined') {
        const confirmModal = new bootstrap.Modal(confirmModalEl);
        const titleEl = document.getElementById('confirmModalLabel');
        const messageEl = document.getElementById('confirmModalMessage');
        const formEl = document.getElementById('confirmModalForm');

        document.querySelectorAll('[data-confirm-url]').forEach(function (trigger) {
            trigger.addEventListener('click', function (event) {
                event.preventDefault();
                titleEl.textContent = trigger.getAttribute('data-confirm-title') || 'Konfirmasi hapus';
                messageEl.textContent = trigger.getAttribute('data-confirm-message') || 'Data yang dihapus tidak dapat dikembalikan.';
                formEl.setAttribute('action', trigger.getAttribute('data-confirm-url') || '');
                confirmModal.show();
            });
        });
    }

    document.querySelectorAll('form.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            form.querySelectorAll('[data-match-target]').forEach(function (input) {
                const targetSelector = input.getAttribute('data-match-target');
                const target = form.querySelector(targetSelector);
                if (target && input.value !== target.value) {
                    input.setCustomValidity('Konfirmasi tidak cocok.');
                } else {
                    input.setCustomValidity('');
                }
            });

            const startEl = form.querySelector('[name="jam_mulai"]');
            const endEl = form.querySelector('[name="jam_selesai"]');
            if (startEl && endEl) {
                if (startEl.value && endEl.value && endEl.value <= startEl.value) {
                    endEl.setCustomValidity('Jam selesai harus lebih besar dari jam mulai.');
                } else {
                    endEl.setCustomValidity('');
                }
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        });
    });
});
