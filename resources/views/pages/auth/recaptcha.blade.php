@if (config('ddd.recaptcha.enabled') && config('ddd.recaptcha.site_key'))
    @push('scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('ddd.recaptcha.site_key') }}"></script>
    <script>
        window.submitWithRecaptcha = function (form) {
            grecaptcha.ready(function () {
                grecaptcha.execute(@json(config('ddd.recaptcha.site_key')), { action: form.dataset.recaptcha })
                    .then(function (token) {
                        form.querySelector('[name=recaptcha_token]').value = token;
                        form.submit();
                    });
            });
        };

        document.querySelectorAll('form[data-recaptcha]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                window.submitWithRecaptcha(form);
            });
        });
    </script>
    @endpush
@endif
