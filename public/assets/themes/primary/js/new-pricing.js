/**
 * New Pricing System JavaScript
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Tab Switching
        $('.tab-btn').on('click', function() {
            const tab = $(this).data('tab');
            
            $('.tab-btn').removeClass('active');
            $(this).addClass('active');
            
            $('.tab-content').removeClass('active');
            $(`#${tab}-tab`).addClass('active');
        });

        // Pack Selection (One-time)
        $('.pack-btn-new').on('click', function() {
            $('.pack-btn-new').removeClass('active');
            $(this).addClass('active');
            
            const quantity = $(this).data('quantity');
            const price = parseFloat($(this).data('price'));
            const perImage = $(this).data('per-image');
            const enhancedPrice = parseFloat($(this).data('enhanced-price'));
            const hasEnhanced = $(this).data('has-enhanced') === 'true';
            
            // Update pack price display
            $('#pack-price-display').text('$' + price.toFixed(2));
            
            // Show/hide enhanced license section
            if (hasEnhanced) {
                $('#enhanced-license-section').slideDown();
                $('#enhanced-price-display').text('+$' + enhancedPrice.toFixed(2));
                
                // Store enhanced price for calculation
                $('#enhanced-license-checkbox').data('enhanced-price', enhancedPrice);
            } else {
                $('#enhanced-license-section').slideUp();
                $('#enhanced-license-checkbox').prop('checked', false);
                $('#enhanced-price-row').hide();
            }
            
            // Update total
            updateTotal();
        });

        // Enhanced License Checkbox
        $('#enhanced-license-checkbox').on('change', function() {
            updateTotal();
        });

        // Subscription Plan Selection
        $('input[name="subscription_plan"]').on('change', function() {
            const price = $(this).data('price');
            $('#subscription-price-display').text('$' + price);
        });

        // Update Total Price
        function updateTotal() {
            const packPrice = parseFloat($('#pack-price-display').text().replace('$', ''));
            const isEnhancedChecked = $('#enhanced-license-checkbox').is(':checked');
            const enhancedPrice = parseFloat($('#enhanced-license-checkbox').data('enhanced-price') || 0);
            
            let total = packPrice;
            
            if (isEnhancedChecked && enhancedPrice > 0) {
                total += enhancedPrice;
                $('#enhanced-price-value').text('+$' + enhancedPrice.toFixed(2));
                $('#enhanced-price-row').show();
            } else {
                $('#enhanced-price-row').hide();
            }
            
            $('#total-price-display').text('$' + total.toFixed(2));
        }

        // Initialize first pack
        if ($('.pack-btn-new.active').length > 0) {
            $('.pack-btn-new.active').trigger('click');
        }

    });

})(jQuery);
