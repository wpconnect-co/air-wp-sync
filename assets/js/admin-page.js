function airWpSyncSettingsHandler() {
    return {
        config: airWpSyncGetConfig(),
        originalConfigJson: JSON.stringify(airWpSyncGetConfig()),
        addNewField() {
            this.config.mapping.push({
                airtable: '',
                wordpress: 'post::post_title',
                options: {},
            });
        },
        removeField(index) {
            this.config.mapping.splice(index, 1);
        },
        getValidationCssClass(key) {
            if (this.config.validation[key]) {
                if (this.config.validation[key].status === 'success') {
                    return 'dashicons-before dashicons-yes-alt';
                }
                if (this.config.validation[key].status === 'error') {
                    return 'dashicons-before dashicons-dismiss';
                }
            }
            return '';
        },
        configHasChanged() {
            var config = JSON.parse(JSON.stringify(this.config));
            delete config.validation;
            var originalConfig = JSON.parse(this.originalConfigJson);
            delete originalConfig.validation;
            return JSON.stringify(config) !== JSON.stringify(originalConfig);
        },
        checkAirtableSettings(e) {
            this.config.validation.apiKey = { status: null };
            this.config.validation.appId = { status: null };
            this.config.validation.table = { status: null };

            self = this;
            if (this.config.api_key && this.config.app_id && this.config.table) {
                var data = {
                    'action': 'air_wp_sync_check_airtable_settings',
                    'nonce': document.getElementById('air-wp-sync-check-airtable-settings-nonce').value,
                    'apiKey': this.config.api_key,
                    'appId': this.config.app_id,
                    'table': this.config.table,
                };
                jQuery.post(window.ajaxurl, data, function(response) {
                    document.getElementById('air-wp-sync-check-airtable-settings-nonce').value = response.data.nonce;
                    if (response.success) {
                        self.config.validation.apiKey = { status: 'success' };
                        self.config.validation.appId = { status: 'success' };
                        self.config.validation.table = { status: 'success' };
                    }
                    else {
                        jQuery.each(response.data.fields, function(i, field) {
                            self.config.validation[field] = { status: 'error' };
                        });
                    }
                });
            }
        } 
    }
}


function airWpSyncGetConfig() {
    var config = window.airwpsyncImporterData || {};
    if (!config.hasOwnProperty('mapping')) {
        config.mapping = [];
    }

    if (!config.hasOwnProperty('validation')) {
        config.validation = {};
    }

    if (!config.hasOwnProperty('scheduled_sync')) {
        config.scheduled_sync = {
            type: 'manual',
            recurrence: '',
        };
    }

    for (var i=0;i<config.mapping.length;i++) {
        if (!config.mapping[i].hasOwnProperty('options')) {
            config.mapping[i].options = {};
        }
    }
    return config;
}

(function($) {
    var $nonceField;
    var originalConfigJson;

    function init() {
        $nonceField = $('#air-wp-sync-trigger-update-nonce');
  
        var $button = $('#air-wp-sync-import-button');
        var $feedback = $('#air-wp-sync-import-feedback');
        var $infos = $('#air-wp-sync-import-stats');

        originalConfigJson = JSON.stringify(airWpSyncGetConfig());

        $button.on('click', function() {
            $button.addClass('loading').attr('disabled', 'disabled');
            $feedback.html('');
            var data = {
                'action': 'air_wp_sync_trigger_update',
                'nonce': $nonceField.val(),
                'importer': $(this).data('importer'),
            };
            $.post(window.ajaxurl, data, function(response) {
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

        $(window).on('beforeunload', beforeUnload);

        $('#delete-action').on('click', function() {
            $(window).off('beforeunload', beforeUnload);
        })
        $('#post').on('submit', function() {
            $(window).off('beforeunload', beforeUnload);
        })
    }


    function beforeUnload() {
        if ( originalConfigJson !== $('[name="content"]').val() ) {
            return "You have unsaved changes.";
        }
    }
  
    $(init);
})(jQuery);

(function($) {
    function init() {
        $('#titlewrap').addClass('form-required');

        var $notice = $('#airwpsync-validation-notice');

        $(document).tooltip({
            items: '.airwpsync-tooltip',
            tooltipClass: 'arrow-bottom',
            content: function() {
                return $(this).attr('aria-label');
            },
            position: {
                my: 'center bottom',
                at: 'center-3 top-11',
            },
            open: function (event, ui) {
                self = this;
                if (typeof (event.originalEvent) === 'undefined') {
                    return false;
                }
    
                var $id = ui.tooltip.attr('id');
                $('div.ui-tooltip').not('#' + $id).remove();
            },
            close: function (event, ui) {
                ui.tooltip.hover(function () {
                    $(this).stop(true).fadeTo(400, 1);
                },
                function () {
                    $(this).fadeOut('500', function() {
                        $(this).remove();
                    });
                });
            }
        });

        $('#airwpsync-alpine-container').on('input', '.form-required', function() {
            $(this).parents('.form-required').removeClass('form-invalid');
        });

        $('#publish').on('click', function(e) {
            var formValid = true;
            $notice.hide();
            var $fields = $('#airwpsync-alpine-container .form-required').find('input, select');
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