/**
 * WCFM Vendor Categories - Admin Scripts
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Copier les shortcodes dans le presse-papier
        $('.wcfm-copy-btn').on('click', function(e) {
            e.preventDefault();
            
            var $btn = $(this);
            var targetId = $btn.data('clipboard-target');
            var $target = $(targetId);
            
            if ($target.length) {
                var textToCopy = $target.text();
                
                // Créer un élément temporaire pour copier le texte
                var $temp = $('<textarea>');
                $('body').append($temp);
                $temp.val(textToCopy).select();
                document.execCommand('copy');
                $temp.remove();
                
                // Feedback visuel
                var originalText = $btn.html();
                $btn.addClass('copied');
                $btn.html('<span class="dashicons dashicons-yes"></span> ' + wcfmVendorCategoriesAdmin.copiedText);
                
                setTimeout(function() {
                    $btn.removeClass('copied');
                    $btn.html(originalText);
                }, 2000);
            }
        });
        
        // Initialiser le color picker si WordPress Color Picker est disponible
        if ($.fn.wpColorPicker) {
            $('.wcfm-vc-color-picker').wpColorPicker();
        }
        
        // Réinitialiser les styles aux valeurs par défaut
        $('#wcfm-vc-reset-styles').on('click', function(e) {
            e.preventDefault();
            
            if (confirm('Êtes-vous sûr de vouloir réinitialiser tous les styles aux valeurs par défaut ?')) {
                var defaults = {
                    'category_bg_color': '#ffffff',
                    'category_text_color': '#1a1a1a',
                    'category_hover_color': '#2196f3',
                    'category_border_color': '#e8eaed',
                    'category_badge_bg': '#667eea',
                    'category_card_padding': '32px 24px',
                    'category_grid_gap': '24px',
                    'store_card_bg': '#ffffff',
                    'store_card_border': '#e8eaed',
                    'store_button_bg': '#667eea',
                    'store_button_text': '#ffffff'
                };
                
                $.each(defaults, function(key, value) {
                    var $field = $('[name="' + key + '"]');
                    if ($field.hasClass('wcfm-vc-color-picker')) {
                        $field.wpColorPicker('color', value);
                    } else {
                        $field.val(value);
                    }
                });
                
                alert('Les valeurs par défaut ont été restaurées. N\'oubliez pas d\'enregistrer !');
            }
        });
        
        // Confirmation avant de désactiver le plugin
        var $pluginEnabledCheckbox = $('input[name="plugin_enabled"]');
        var initialPluginState = $pluginEnabledCheckbox.is(':checked');
        
        $('form.wcfm-vc-form').on('submit', function(e) {
            var currentState = $pluginEnabledCheckbox.is(':checked');
            
            if (initialPluginState && !currentState) {
                if (!confirm('Attention : Vous êtes sur le point de désactiver la fonctionnalité. Les redirections automatiques seront désactivées. Continuer ?')) {
                    e.preventDefault();
                    return false;
                }
            }
        });
    });
    
})(jQuery);
