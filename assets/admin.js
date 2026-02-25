jQuery(function ($) {
    var importing = false;

    $('#dlm-start-import').on('click', function () {
        if (importing) return;
        importing = true;

        var $btn = $(this);
        var total = parseInt($btn.data('total')) || 0;
        var offset = 0;

        // Deshabilitar botón
        $btn.prop('disabled', true).text('Importando...');

        // Mostrar barra de progreso
        $('#dlm-import-progress').show();

        function updateProgress(imported) {
            var pct = total > 0 ? Math.min(Math.round((imported / total) * 100), 100) : 0;
            $('#dlm-progress-bar').css('width', pct + '%');
            $('#dlm-progress-text').html(
                '<strong>' + imported + '</strong> de <strong>' + total + '</strong> registros importados (' + pct + '%)'
            );
        }

        function run() {
            $.post(ajaxurl, {
                action: 'dlm_aei_import_batch',
                offset: offset
            }, function (r) {
                offset = r.next;
                updateProgress(r.imported);

                if (!r.done) {
                    run();
                } else {
                    $btn.text('✔ Importación completada').removeClass('button-primary').addClass('button-secondary');
                    $('#dlm-progress-text').html(
                        '<strong style="color:#46b450;">✔ Importación finalizada:</strong> ' +
                        '<strong>' + total + '</strong> registros importados correctamente.'
                    );
                    importing = false;
                }
            }).fail(function () {
                $btn.prop('disabled', false).text('Reintentar importación');
                $('#dlm-progress-text').html(
                    '<strong style="color:#dc3232;">✖ Error durante la importación.</strong> Puedes reintentar.'
                );
                importing = false;
            });
        }

        run();
    });
});