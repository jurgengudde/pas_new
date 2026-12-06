(function () {
    'use strict';
    var form = document.getElementById('pash-laposta-form');
    if (!form || typeof pashAjax === 'undefined') {
        return;
    }
    var message = document.getElementById('pash-laposta-message');
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        message.textContent = '';
        message.className = 'laposta-message';
        var data = new FormData();
        data.append('action', 'pash_laposta_subscribe');
        data.append('nonce', pashAjax.nonce);
        data.append('email', form.querySelector('#pash-laposta-email').value);
        data.append('naam', form.querySelector('#pash-laposta-naam').value);
        fetch(pashAjax.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: data
        })
            .then(function (response) { return response.json(); })
            .then(function (result) {
                message.textContent = result.data && result.data.message ? result.data.message : '';
                message.classList.add(result.success ? 'success' : 'error');
                if (result.success) {
                    form.reset();
                }
            })
            .catch(function () {
                message.textContent = 'Er ging iets mis, probeer het opnieuw.';
                message.classList.add('error');
            });
    });
})();
