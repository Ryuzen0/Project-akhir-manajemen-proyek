(() => {
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.js-auto-submit').forEach((field) => {
            field.addEventListener('change', () => field.form?.submit());
        });
    });
})();
