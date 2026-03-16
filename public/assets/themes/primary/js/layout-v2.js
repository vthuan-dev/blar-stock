/**
 * Layout V2 - Simple Download Section JavaScript
 * Handles pack selection, enhanced license, and price updates
 */

(function($) {
    'use strict';

    // State management
    let selectedData = {
        purchaseOption: 'one_time', // 'on_demand', 'one_time', 'video_on_demand', 'video_subscription'
        packId: null,
        quantity: 1,
        basePrice: 16,
        enhancedPrice: 0,
        onDemandEnhanced: false,
        oneTimeEnhanced: false,
        // Video specific
        videoResolutionId: null,
        videoResolutionName: 'SD',
        videoOnDemandEnhanced: false,
        isVideoAsset: false
    };

    // Initialize on page load
    $(document).ready(function() {
        // Check if this is a video asset
        selectedData.isVideoAsset = window.isVideoAsset || false;
        
        if (selectedData.isVideoAsset) {
            initializeVideoHandlers();
        } else {
            initializeImageHandlers();
        }
    });

    /**
     * Initialize video asset handlers
     */
    function initializeVideoHandlers() {
        // Set first resolution as active by default
        let firstResolution = $('.video-resolution-btn').first();
        if (firstResolution.length) {
            firstResolution.addClass('active');
            selectedData.videoResolutionId = parseInt(firstResolution.data('resolution-id'));
            selectedData.basePrice = parseFloat(firstResolution.data('base-price'));
            selectedData.enhancedPrice = parseFloat(firstResolution.data('enhanced-price'));
            updateVideoOnDemandPrice();
            updateEnhancedFeeDisplay();
        }

        // Set first video pack as active and update selectedData.packId
        let firstPack = $('.video-pack-btn').first();
        if (firstPack.length) {
            firstPack.addClass('active');
            selectedData.packId = parseInt(firstPack.data('pack-id'));
            selectedData.quantity = parseInt(firstPack.data('quantity'));
            selectedData.basePrice = parseFloat(firstPack.data('price'));
            updateVideoSubscriptionPrice();
        }

        // Set default purchase option for video
        selectedData.purchaseOption = 'video_on_demand';

        // Handle resolution selection - Keep pack selected (for video on-demand only)
        $(document).on('click', '.video-resolution-btn:not(.subscription-resolution-btn)', function() {
            // Only remove active from video-resolution-btn that are NOT subscription buttons
            $('.video-resolution-btn:not(.subscription-resolution-btn)').removeClass('active');
            $(this).addClass('active');
            
            selectedData.videoResolutionId = parseInt($(this).data('resolution-id'));
            selectedData.basePrice = parseFloat($(this).data('base-price'));
            selectedData.enhancedPrice = parseFloat($(this).data('enhanced-price'));
            
            // Keep pack selection active - don't clear it
            updateVideoOnDemandPrice();
            updateEnhancedFeeDisplay();
        });

        // NOTE: .video-pack-btn handler is now in assetDetail.blade.php inline JavaScript
        // to properly handle subscription resolution + pack selection logic

        // Handle purchase type change
        $('input[name="purchase_type"]').on('change', function() {
            selectedData.purchaseOption = $(this).val();
            
            if (selectedData.purchaseOption === 'video_on_demand') {
                updateVideoOnDemandPrice();
            } else if (selectedData.purchaseOption === 'video_subscription') {
                updateVideoSubscriptionPrice();
            }
        });

        // Handle enhanced license for video
        $('#video-on-demand-enhanced').on('change', function() {
            selectedData.videoOnDemandEnhanced = $(this).is(':checked');
            updateVideoOnDemandPrice();
        });
    }

    /**
     * Initialize image asset handlers (existing functionality)
     */
    function initializeImageHandlers() {
        initializePackSelection();
        initializePurchaseOptions();
        initializeEnhancedLicense();
    }

    /**
     * Initialize pack button selection
     */
    function initializePackSelection() {
        // Set first pack as active by default (only for image packs, not video subscription buttons)
        let firstPack = $('.pack-btn-v2:not(.subscription-resolution-btn):not(.video-pack-btn)').first();
        if (firstPack.length) {
            firstPack.addClass('active');
            selectedData.packId = parseInt(firstPack.data('pack-id'));
            selectedData.quantity = parseInt(firstPack.data('quantity'));
            selectedData.basePrice = parseFloat(firstPack.data('price'));
            selectedData.enhancedPrice = parseFloat(firstPack.data('enhanced-price')) || 0;
            updateOneTimePrice();
        }

        // Handle pack button clicks (only for image packs, not video subscription buttons)
        $('.pack-btn-v2:not(.subscription-resolution-btn):not(.video-pack-btn)').on('click', function() {
            // Remove active from all IMAGE pack buttons only
            $('.pack-btn-v2:not(.subscription-resolution-btn):not(.video-pack-btn)').removeClass('active');
            // Add active to clicked
            $(this).addClass('active');
            
            // Update selected data
            selectedData.packId = parseInt($(this).data('pack-id'));
            selectedData.quantity = parseInt($(this).data('quantity'));
            selectedData.basePrice = parseFloat($(this).data('price'));
            selectedData.enhancedPrice = parseFloat($(this).data('enhanced-price')) || 0;
            
            // Update display
            updateOneTimePrice();
        });
    }

    /**
     * Initialize purchase option radio buttons
     */
    function initializePurchaseOptions() {
        $('input[name="purchase_type"]').on('change', function() {
            selectedData.purchaseOption = $(this).val();
            
            // If switching to on_demand, use pack 2 (quantity=2)
            if (selectedData.purchaseOption === 'on_demand') {
                let pack2 = $('.pack-btn-v2').filter(function() {
                    return $(this).data('quantity') == 2;
                });
                
                if (pack2.length) {
                    selectedData.packId = parseInt(pack2.data('pack-id'));
                    selectedData.quantity = 2;
                    selectedData.basePrice = 29; // Fixed price for on-demand
                    selectedData.enhancedPrice = parseFloat(pack2.data('enhanced-price')) || 0;
                }
            } else {
                // Use currently selected pack button (only image packs, not video subscription buttons)
                let activePack = $('.pack-btn-v2:not(.subscription-resolution-btn):not(.video-pack-btn).active');
                if (activePack.length) {
                    selectedData.packId = parseInt(activePack.data('pack-id'));
                    selectedData.quantity = parseInt(activePack.data('quantity'));
                    selectedData.basePrice = parseFloat(activePack.data('price'));
                    selectedData.enhancedPrice = parseFloat(activePack.data('enhanced-price')) || 0;
                }
            }
            
            // Update price display when switching options
            updateOneTimePrice();
        });
    }

    /**
     * Initialize enhanced license checkboxes
     */
    function initializeEnhancedLicense() {
        // Handle on-demand enhanced checkbox separately
        $('#on-demand-enhanced').on('change', function() {
            selectedData.onDemandEnhanced = $(this).is(':checked');
            // Only update price if on-demand is selected
            if (selectedData.purchaseOption === 'on_demand') {
                updateOneTimePrice();
            }
        });
        
        // Handle one-time enhanced checkbox separately
        $('#one-time-enhanced').on('change', function() {
            selectedData.oneTimeEnhanced = $(this).is(':checked');
            // Only update price if one-time is selected
            if (selectedData.purchaseOption === 'one_time') {
                updateOneTimePrice();
            }
        });
    }

    /**
     * Update one-time purchase price display
     */
    function updateOneTimePrice() {
        let totalPrice = parseFloat(selectedData.basePrice) || 0;
        
        // Add enhanced license fee based on current purchase option
        let isEnhanced = false;
        if (selectedData.purchaseOption === 'on_demand') {
            isEnhanced = selectedData.onDemandEnhanced;
        } else if (selectedData.purchaseOption === 'one_time') {
            isEnhanced = selectedData.oneTimeEnhanced;
        }
        
        if (isEnhanced && selectedData.enhancedPrice > 0) {
            totalPrice += parseFloat(selectedData.enhancedPrice) || 0;
        }
        
        $('#one-time-price').text('$' + Math.round(totalPrice));
    }

    /**
     * Update video on-demand price display
     */
    function updateVideoOnDemandPrice() {
        let totalPrice = parseFloat(selectedData.basePrice) || 0;
        
        if (selectedData.videoOnDemandEnhanced && selectedData.enhancedPrice > 0) {
            totalPrice += parseFloat(selectedData.enhancedPrice) || 0;
        }
        
        $('#video-on-demand-price').text('$' + Math.round(totalPrice));
    }

    /**
     * Update video subscription price display
     */
    function updateVideoSubscriptionPrice() {
        let totalPrice = parseFloat(selectedData.basePrice) || 0;
        $('#video-subscription-price').text('$' + Math.round(totalPrice));
    }

    /**
     * Update enhanced fee display
     */
    function updateEnhancedFeeDisplay() {
        $('#video-enhanced-fee').text(Math.round(selectedData.enhancedPrice || 0));
    }

    // ===== GLOBAL FUNCTIONS =====
    
    /**
     * Get current selected data for checkout
     */
    window.getSelectedPricingData = function() {
        return selectedData;
    };

})(jQuery);
