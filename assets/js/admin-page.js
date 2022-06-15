function airtableSyncSettingsHandler() {
    var config = window.atSyncImporterData || {};
    if (!config.hasOwnProperty('mapping')) {
        config.mapping = [];
    }

    if (!config.hasOwnProperty('active')) {
        config.active = true;
    }

    if (!config.hasOwnProperty('scheduled_sync')) {
        config.scheduled_sync = {
            enabled: false,
            recurrence: null,
        };
    }

    for (var i=0;i<config.mapping.length;i++) {
        if (!config.mapping[i].hasOwnProperty('options')) {
            config.mapping[i].options = {};
        }
    }

    return {
        config,
        addNewField() {
            this.config.mapping.push({
                airtable: '',
                wordpress: 'post::post_title',
                options: {},
            });
        },
        removeField(index) {
            this.config.mapping.splice(index, 1);
        }
    }
}

(function($) {
    var $nonceField;
  
    function init() {
        $nonceField = $('#airtable-sync-trigger-update-nonce');
  
        var $button = $('#airtable-sync-import-button');
        var $feedback = $('#airtable-sync-import-feedback');
        var $infos = $('#airtable-sync-import-stats');
  
        $button.on('click', function() {
            $button.addClass('loading').attr('disabled', 'disabled');
            $feedback.html('');
            var data = {
                'action': 'airtable_sync_trigger_update',
                'nonce': $nonceField.val(),
                'importer': $(this).data('importer'),
              };
              $.post(ajaxurl, data, function(response) {
                $nonceField.val(response.data.nonce);
                $button.removeClass('loading').removeAttr('disabled');
                $feedback.html(response.data.feedback);
                $infos.html(response.data.infosHtml);
                setTimeout(function() {
                    $feedback.fadeOut();
                }, 6000);
              }).fail(function() {
                $button.removeClass('loading').removeAttr('disabled');
              });
        });
    }
  
    $(init);
})(jQuery);

(function($) {
    function init() {
        $('#titlewrap').addClass('form-required');

        var $notice = $('#atsync-validation-notice');

        $('#atsync-alpine-container').on('input', '.form-required', function() {
            $(this).parents('.form-required').removeClass('form-invalid');
        });

        $('#publish').on('click', function(e) {
            var formValid = true;
            $notice.hide();
            var $fields = $('#atsync-alpine-container .form-required').find('input, select');
            $fields.parents('.form-required').removeClass('form-invalid');
            $fields.each(function() {
                var inputvalid = $(this).val().trim() !== '';
                if (!inputvalid) {
                    formValid = false;
                    $notice.show();
                    $(this).parents('.form-required').addClass('form-invalid');
                }
            });
            if (!formValid) {
                e.preventDefault();
            }
        });
    }
  
    $(init);
})(jQuery);