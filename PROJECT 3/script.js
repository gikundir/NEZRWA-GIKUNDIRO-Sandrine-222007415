document.addEventListener('DOMContentLoaded', function () {
    const yearSpan = document.getElementById('year');
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }

    function simpleValidation(formId) {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', function (event) {
            const requiredFields = form.querySelectorAll('[required]');
            let valid = true;

            requiredFields.forEach(function (field) {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#d77f2a';
                } else {
                    field.style.borderColor = '#d4d4d4';
                }
            });

            if (!valid) {
                event.preventDefault();
                alert('Please complete all required fields before submitting.');
            }
        });
    }

    simpleValidation('order-form');
    simpleValidation('contact-form');
});
