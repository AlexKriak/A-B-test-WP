jQuery(document).ready(function ($) {
    // Отслеживание показов
    $('.ab-test-block').each(function () {
        var $block = $(this);
        var variant = $block.data('variant');

        // Отправляем AJAX-запрос для записи показа
        $.post(ab_test_ajax.ajax_url, {
            action: 'ab_test_log_event',
            event_type: 'view',
            variant: variant,
            nonce: ab_test_ajax.nonce
        }).fail(function (xhr, status, error) {
             // Можно добавить логирование ошибок в консоль для отладки
             console.error('Failed to log view:', status, error);
        });
    });

    // Отслеживание кликов
    $(document).on('click', '.ab-test-button', function (e) {
        e.preventDefault();

        var $button = $(this);
        var $block = $button.closest('.ab-test-block');
        var variant = $block.data('variant');
        var nonce = $button.data('nonce');

        // Отправляем AJAX-запрос для записи клика
        $.post(ab_test_ajax.ajax_url, {
            action: 'ab_test_log_event',
            event_type: 'click',
            variant: variant,
            nonce: nonce
        }).done(function () {
            // После успешной записи клика можно перенаправить пользователя
            alert('Button clicked! (Variant ' + variant + ')');
        }).fail(function (xhr, status, error) {
             console.error('Failed to log click:', status, error);
             alert('An error occurred. Please try again.');
        });
    });
});