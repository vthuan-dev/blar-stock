/**
 * Enhanced License Pricing System
 * Handles resolution selection, Enhanced License toggle, and price calculation
 */

(function($) {
    'use strict';

    // Pricing state
    window.EnhancedLicensePricing = {
        selectedResolution: null,
        hasEnhancedLicense: false,
        resolutionPrices: {},
        enhancedLicenseFee: 145.00,
        currencySymbol: '$',
        
        /**
         * Initialize the pricing system
         */
        init: function(config) {
            this.resolutionPrices = config.resolutionPrices || {};
            this.enhancedLicenseFee = parseFloat(config.enhancedLicenseFee) || 145.00;
            this.currencySymbol = config.currencySymbol || '$';
            
            // Select first resolution by default
            const firstResolutionBtn = $('.resolution-btn').first();
            if (firstResolutionBtn.length) {
                this.selectedResolution = {
                    id: firstResolutionBtn.data('resolution-id'),
                    name: firstResolutionBtn.data('resolution-name'),
                    price: parseFloat(firstResolutionBtn.data('resolution-price'))
                };
                firstResolutionBtn.addClass('active');
            }
            
            this.bindEvents();
            this.updatePriceDisplay();
        },
        
        /**
         * Bind event handlers
         */
        bindEvents: function() {
            const self = this;
            
            // Resolution button click
            $('.resolution-btn').on('click', function() {
                $('.resolution-btn').removeClass('active');
                $(this).addClass('active');
                
                self.selectedResolution = {
                    id: $(this).data('resolution-id'),
                    name: $(this).data('resolution-name'),
                    price: parseFloat($(this).data('resolution-price'))
                };
                
                self.updatePriceDisplay();
            });
            
            // Enhanced License checkbox
            $('#enhanced-license-checkbox').on('change', function() {
                self.hasEnhancedLicense = $(this).is(':checked');
                
                // Toggle benefits display
                if (self.hasEnhancedLicense) {
                    $('.enhanced-license-benefits').addClass('show');
                } else {
                    $('.enhanced-license-benefits').removeClass('show');
                }
                
                self.updatePriceDisplay();
            });
            
            // Enhanced License section click (toggle checkbox)
            $('.enhanced-license-toggle').on('click', function(e) {
                if (e.target.type !== 'checkbox') {
                    const checkbox = $('#enhanced-license-checkbox');
                    checkbox.prop('checked', !checkbox.is(':checked')).trigger('change');
                }
            });
        },
        
        /**
         * Calculate total price
         */
        calculatePrice: function() {
            if (!this.selectedResolution) {
                return {
                    basePrice: 0,
                    enhancedFee: 0,
                    total: 0
                };
            }
            
            const basePrice = this.selectedResolution.price;
            const enhancedFee = this.hasEnhancedLicense ? this.enhancedLicenseFee : 0;
            const total = basePrice + enhancedFee;
            
            return {
                basePrice: basePrice,
                enhancedFee: enhancedFee,
                total: total
            };
        },
        
        /**
         * Update price display
         */
        updatePriceDisplay: function() {
            const prices = this.calculatePrice();
            
            // Update base price
            $('#price-base-value').text(this.currencySymbol + prices.basePrice.toFixed(2));
            
            // Update enhanced fee row
            if (this.hasEnhancedLicense) {
                $('#price-enhanced-row').show();
                $('#price-enhanced-value').text('+' + this.currencySymbol + prices.enhancedFee.toFixed(2));
            } else {
                $('#price-enhanced-row').hide();
            }
            
            // Update total
            $('#price-total-value').text(this.currencySymbol + prices.total.toFixed(2));
        },
        
        /**
         * Get current purchase data
         */
        getPurchaseData: function() {
            const prices = this.calculatePrice();
            
            return {
                resolution_id: this.selectedResolution ? this.selectedResolution.id : null,
                resolution_name: this.selectedResolution ? this.selectedResolution.name : null,
                has_enhanced_license: this.hasEnhancedLicense,
                license_type: this.hasEnhancedLicense ? 'enhanced' : 'standard',
                base_price: prices.basePrice,
                enhanced_license_fee: prices.enhancedFee,
                total_price: prices.total
            };
        }
    };
    
})(jQuery);
