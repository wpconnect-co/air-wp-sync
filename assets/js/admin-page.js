function airWpSyncSettingsHandler() {
    return {
        config: airWpSyncGetConfig(),
        bases: [],
        tables: [],
        views: function() {
            var views = [];
            var tableId = this.config.table;
            if (tableId) {
                var table = this.tables.find(function(table) {
                    return table.id == tableId;
                });
                if (table) {
                    views = table.views;
                }
            }
            return views;
        },
        fields: function() {
            var fields = [];
            var tableId = this.config.table;
            if (tableId) {
                var table = this.tables.find(function(table) {
                    return table.id == tableId;
                });
                if (table) {
                    fields = table.fields;
                }
            }
            return fields;
        },
        originalConfigJson: JSON.stringify(airWpSyncGetConfig()),
        originalPostTypeSlug: airWpSyncGetConfig().post_type_slug || '',
        loadingBases: false,
        loadingTables: false,
        validation: {},
        nonce: document.getElementById('air-wp-sync-ajax-nonce').value,
        init() {
            this.loadAirtableBases();
        },
        addMappingRow() {
            this.config.mapping.push({
                airtable: this.getAirtableFirstOption(),
                wordpress: this.getWordpressFirstOption(this.getAirtableFirstOption()),
                options: {},
            });
        },
        removeMappingRow(index) {
            this.config.mapping.splice(index, 1);
        },
        getWordPressOptions(airtableId) {
            var airtableField = this.fields().find(function(field) {
                return field.id === airtableId;
            });

            var self = this;
            var mappingOptions = {};
            var defaultMappingOptions = JSON.parse(JSON.stringify(window.airWpSync.mappingOptions));

            // Filter options by post type
            for (var groupName in defaultMappingOptions) {
                var group = defaultMappingOptions[groupName];
                group.options = group.options.filter(function(option) {
                    return self.isOptionavailable(option.value);
                });
                if (group.options.length > 0) {
                    mappingOptions[groupName] = group;
                }
            }

            // Filter options by supported types
            var airtableType = airtableField ? airtableField.type : '';
            // Use result type for computed fields (formula, lookup)
            if (airtableField && airtableField.options && airtableField.options.result && airtableField.options.result.type ) {
                airtableType = airtableField.options.result.type;
            }
            for (var groupName in defaultMappingOptions) {
                var group = defaultMappingOptions[groupName];
                group.options = group.options.filter(function(option) {
                    return option.supported_sources.indexOf(airtableType) > -1
                });
                if (group.options.length > 0) {
                    mappingOptions[groupName] = group;
                }
            }

            // Check if some options must be disabled
            for (var groupName in mappingOptions) {
                var group = mappingOptions[groupName];
                group.options.forEach(function(option) {
                    option.enabled = option.enabled && !self.isOptionDisabled(option);
                });
            }

            return mappingOptions;
        },
        isOptionavailable(value) {
            var available = false;
            var featuresByPostType = window.airWpSync.featuresByPostType || {};

            var postType = this.config.post_type || '';
            if (postType === 'custom') {
                var newpostType = this.config.post_type_slug || '';
                if (newpostType && featuresByPostType.hasOwnProperty(newpostType)) {
                    postType = newpostType;
                }
            }

            var group = value.substring(0, value.indexOf('::'));
            var feature = value.substring(value.indexOf('::') + 2);

            // Check if feature is available for post type
            if (featuresByPostType.hasOwnProperty(postType) && featuresByPostType[postType].hasOwnProperty(group) && Array.isArray(featuresByPostType[postType][group])) {
                available = featuresByPostType[postType][group].indexOf(feature) > -1;
            }

            return available;
        },
        isOptionDisabled(option) {
            if (option.allow_multiple) {
                return false;
            }
            return this.config.mapping.reduce(function(result, current) {
                return current.wordpress && current.wordpress === option.value ? true : result;
            }, false);
        },
        getAirtableFirstOption() {
            return this.fields().length > 0 ? this.fields()[0].id : '';
        },
        getWordpressFirstOption(airtableId) {
            var optionGroups = this.getWordPressOptions(airtableId);
            for (group in optionGroups) {
                var option = optionGroups[group].options.reduce(function(result, option) {
                    return !result && option.enabled ? option : result;
                }, false);
                if (option) {
                    return option.value;
                }
            }
            return false;
        },
        updateWordpressOption(field) {
            field.wordpress = null;
            field.wordpress = this.getWordpressFirstOption(field.airtable);
        },
        getValidationCssClass(key) {
            if (key === 'post_type_slug') {
                var reservedSlugs = window.airWpSync.reservedCptSlugs || Array();
                if (this.config.hasOwnProperty('post_type_slug') && !this.config.post_type_slug.match(/^[a-z0-9-_]+$/)) {
                    return 'form-invalid form-invalid-character';
                }
                if (this.config.hasOwnProperty('post_type_slug') && this.config.post_type_slug !== this.originalPostTypeSlug && reservedSlugs.indexOf(this.config.post_type_slug) > -1) {
                    return 'form-invalid';
                }
            }
            if (this.validation[key]) {
                if (this.validation[key].valid === true) {
                    return 'dashicons-before dashicons-yes-alt';
                }
                if (this.validation[key].valid === false) {
                    return 'dashicons-before dashicons-dismiss';
                }
            }
            return '';
        },
        configHasChanged() {
            return JSON.stringify(this.config) !== this.originalConfigJson;
        },
        loadAirtableBases() {
            var self = this;
            if (this.config.api_key) {
                this.loadingBases = true;
                this.loadingTables = true;
                var data = {
                    'action': 'air_wp_sync_get_airtable_bases',
                    'nonce': this.nonce,
                    'apiKey': this.config.api_key,
                };
                jQuery.post(window.ajaxurl, data, function(response) {
                    if (response.success) {
                        self.bases = response.data.bases;

                        // Preselect first base and load tables
                        if (!self.config.app_id && self.bases.length > 0) {
                            self.config.app_id = self.bases[0].id;
                        }
                        // Mark api key as valid
                        self.validation.apiKey = {
                            valid: true,
                            message: '',
                        };
                        // Now load tables from base
                        self.loadAirtableTables();
                    }
                    else {
                        // Mark api key as invalid
                        self.validation.apiKey = {
                            valid: false,
                            message: response.data.error,
                        };
                        // Empty bases and tables
                        self.bases = [];
                        self.tables = [];
                    }
                    self.loadingBases = false;
                    self.loadingTables = false;
                });
            }
        },
        loadAirtableTables() {
            var self = this;
            if (this.config.api_key && this.config.app_id) {
                this.loadingTables = true;
                var data = {
                    'action': 'air_wp_sync_get_airtable_tables',
                    'nonce': this.nonce,
                    'apiKey': this.config.api_key,
                    'appId': this.config.app_id,
                };
                jQuery.post(window.ajaxurl, data, function(response) {
                    if (response.success) {
                        self.tables = response.data.tables;
                    }
                    else {
                        self.tables = [];
                    }
                    // check if config.table matches one of the tables
                    var currentTable = null;
                    if (self.config.table && self.tables.length > 0) {
                        var currentTable = self.tables.find(function(table) {
                            return table.id == self.config.table;
                        });
                    }
                    // Preselect first table if no match
                    if (!currentTable && self.tables.length > 0) {
                        self.config.table = self.tables[0].id;
                        self.config.view = null;
                        self.config.mapping = [];
                    }
                    else {
                        // Migrate from before meta API
                        self.config.mapping.forEach(function(mapping, i) {
                            if (self.fields().length > 0) {
                                self.fields().forEach(function(f) {
                                    if (f.name === mapping.airtable) {
                                        self.config.mapping[i].airtable = f.id;
                                    }
                                });
                            }
                        });

                    }
                    self.loadingTables = false;
                    self.checkFormulaFilter();
                });
            }
        },
        onTableChange() {
            this.config.view = null;
            this.config.mapping = [];
            this.checkFormulaFilter();
        },
        checkFormulaFilter() {
            this.validation.formulaFilter = {};

            self = this;
            if (this.config.api_key && this.config.app_id && this.config.table && this.config.formula_filter) {
                var data = {
                    'action': 'air_wp_sync_check_formula_filter',
                    'nonce': this.nonce,
                    'apiKey': this.config.api_key,
                    'appId': this.config.app_id,
                    'table': this.config.table,
                    'view': this.config.view,
                    'formulaFilter': this.config.formula_filter,
                };
                jQuery.post(window.ajaxurl, data, function(response) {
                    if (response.success) {
                        // Mark formula filter as invalid
                        self.validation.formulaFilter = {
                            valid: true,
                        };
                    }
                    else {
                        // Mark formula filter as invalid
                        self.validation.formulaFilter = {
                            valid: false,
                            message: response.data.error,
                        };
                    }
                });
            }
        },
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
    var $importButton;
    var $cancelButton;
    var $feedback;
    var $infos;
    var originalConfigJson;
    var timeout;

    function init() {
        $nonceField = $('#air-wp-sync-trigger-update-nonce');
        $importButton = $('#airwpsync-import-button');
        $cancelButton = $('#airwpsync-cancel-button');
        $feedback = $('#airwpsync-import-feedback');
        $infos = $('#airwpsync-import-stats');

        originalConfigJson = JSON.stringify(airWpSyncGetConfig());

        $importButton.on('click', function() {
            var importerId = $(this).data('importer');
            triggerUpdate(importerId);
        });

        $cancelButton.on('click', function() {
            var importerId = $importButton.data('importer');
            cancelImport(importerId);
        });

        if ($importButton.hasClass('loading')) {
            $importButton.attr('disabled', 'disabled');
            var importerId = $importButton.data('importer');
            getProgress(importerId);
        }

        $(window).on('beforeunload', beforeUnload);

        $('#delete-action').on('click', function() {
            $(window).off('beforeunload', beforeUnload);

            var postType = airWpSyncGetConfig().post_type || '';
            if (postType === 'custom') {
                if (confirm(window.airWpSyncI18n.deleteActionConfirmation || 'You have a Custom Post Type declared using this connection. Are you sure to delete it?')) {
                    return true;
                }
                else {
                    return false;
                }
            }
        })
        $('#post').on('submit', function() {
            $(window).off('beforeunload', beforeUnload);
        })
    }

    function triggerUpdate(importerId) {
        clearTimeout(timeout);
        $importButton.addClass('loading').attr('disabled', 'disabled');
        $feedback.html(window.airWpSyncI18n.startingUpdate || 'In progress...').show();
        var data = {
            'action': 'air_wp_sync_trigger_update',
            'nonce': $nonceField.val(),
            'importer': importerId,
        };
        $.post(window.ajaxurl, data, function(response) {
            $feedback.html(response.data.feedback);
            if (response.success) {
                getProgress(importerId);
            }
            else {
                $importButton.removeClass('loading').removeAttr('disabled');
                $infos.html(response.data.infosHtml);
                timeout = setTimeout(function() {
                    $feedback.fadeOut();
                }, 6000);
            }
        }).fail(function() {
            $importButton.removeClass('loading').removeAttr('disabled');
        });
    }

    function cancelImport(importerId) {
        clearTimeout(timeout);
        $importButton.removeClass('loading').removeAttr('disabled');
        $cancelButton.addClass('loading').attr('disabled', 'disabled');
        $feedback.html(window.airWpSyncI18n.canceling || 'Canceling...').show();
        var data = {
            'action': 'air_wp_sync_cancel_import',
            'nonce': $nonceField.val(),
            'importer': importerId,
        };
        $.post(window.ajaxurl, data, function(response) {
            $feedback.html(response.data.feedback);
            $cancelButton.removeClass('loading').removeAttr('disabled').hide();
            $infos.html(response.data.infosHtml);
            timeout = setTimeout(function() {
                $feedback.fadeOut();
            }, 6000);
        }).fail(function() {
            $cancelButton.removeClass('loading').removeAttr('disabled');
        });
    }

    function getProgress(importerId) {
        if (!$importButton.hasClass('loading')) {
            return;
        }
        $cancelButton.show();
        var data = {
            'action': 'air_wp_sync_get_progress',
            'nonce': $nonceField.val(),
            'importer': importerId,
        };
        $.post(window.ajaxurl, data, function(response) {
            $feedback.html(response.data.feedback);
            if (response.data.infosHtml || !response.success) {
                $importButton.removeClass('loading').removeAttr('disabled');
                $cancelButton.removeClass('loading').removeAttr('disabled').hide();
                $infos.html(response.data.infosHtml);
                timeout = setTimeout(function() {
                    $feedback.fadeOut();
                }, 6000);
            }
            else {
                setTimeout(function() {
                    getProgress(importerId);
                }, 3000);
            }

        }).fail(function() {
            $importButton.removeClass('loading').removeAttr('disabled');
        });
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

        $('#airwpsync-alpine-container').on('focus', '.form-required input, .form-required select', function() {
            $(this).parents('.form-required').removeClass('form-invalid');
        });

        $('#publish').on('click', function(e) {
            var formValid = true;
            $notice.hide();
            var $fields = $('#airwpsync-alpine-container .form-required').find('input, select');
            $fields.parents('.form-required').removeClass('form-invalid');
            $fields.each(function() {
                var inputvalid = this.value !== null && this.value .trim() !== '';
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