

<?php $__env->startSection('frontend'); ?>
<section class="py-60" style="padding-top: 100px !important;">
    <div class="checkout-container">
        <!-- Back Button and Progress Steps Container -->
        <div class="checkout-header-wrapper mb-5">
            <!-- Back Button -->
            <a href="javascript:history.back()" class="back-to-asset-btn">
                <i class="ti ti-arrow-left"></i>
            </a>
            
            <!-- Progress Steps -->
            <div class="checkout-steps">
            <div class="step-item completed">
                <div class="step-icon">
                    <i class="ti ti-check"></i>
                </div>
                <span class="step-text"><?php echo app('translator')->get('Account information'); ?></span>
            </div>
            <div class="step-connector completed"></div>
            <div class="step-item active">
                <div class="step-icon">
                    <span class="step-num">2</span>
                </div>
                <span class="step-text"><?php echo app('translator')->get('Payment method'); ?></span>
            </div>
            <div class="step-connector"></div>
            <div class="step-item">
                <div class="step-icon">
                    <span class="step-num">3</span>
                </div>
                <span class="step-text"><?php echo app('translator')->get('Download assets'); ?></span>
            </div>
        </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Payment Form -->
            <div class="col-lg-7">
                <div class="checkout-card">
                    <h5 class="checkout-title mb-4"><?php echo app('translator')->get('Add payment method'); ?></h5>
                    
                    <!-- Payment Method Tabs -->
                    <div class="payment-tabs mb-4">
                        <label class="payment-tab active" data-method="card">
                            <input type="radio" name="payment_method_ui" value="card" checked style="accent-color:#000;">
                            <img src="https://js.stripe.com/v3/fingerprinted/img/visa-729c05c240c4bdb47b03ac81d9945bfe.svg" alt="Visa" height="22">
                            <img src="https://js.stripe.com/v3/fingerprinted/img/mastercard-4d8844094130711885b5e41b28c9848f.svg" alt="MC" height="22">
                            <img src="https://js.stripe.com/v3/fingerprinted/img/amex-a49b82f46c5cd6a96a6e418a6ca1717c.svg" alt="Amex" height="22">
                            <img src="https://js.stripe.com/v3/fingerprinted/img/discover-ac52cd46f89fa40a29a0bfb954e33173.svg" alt="Discover" height="22">
                        </label>
                        <label class="payment-tab" data-method="paypal">
                            <input type="radio" name="payment_method_ui" value="paypal" style="accent-color:#000;">
                            <img src="<?php echo e(asset('assets/images/payment/paypal.png')); ?>" alt="PayPal" class="payment-icon">
                        </label>
                    </div>

                    <!-- Security Notice -->
                    <div class="security-notice mb-4">
                        <i class="ti ti-lock"></i>
                        <?php echo app('translator')->get('All card information is fully encrypted, secure and protected.'); ?>
                        <a href="#" class="learn-more"><?php echo app('translator')->get('Learn more'); ?></a>
                    </div>

                    <form id="checkout-form">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="pack_id" value="<?php echo e($pack->id); ?>">
                        <input type="hidden" name="license_type" value="<?php echo e($licenseType); ?>">
                        <input type="hidden" name="payment_method" id="payment_method" value="card">

                        <!-- Card Payment Section -->
                        <div id="card-payment-section" class="payment-section">
                            <h6 class="section-title mb-3"><?php echo app('translator')->get('Card Information'); ?></h6>
                            
                            <!-- Name on Card -->
                            <div class="form-group mb-3">
                                <label><?php echo app('translator')->get('Name on Card'); ?> <span class="text-danger">*</span></label>
                                <input type="text" name="billing_name" class="form-control" required>
                            </div>

                            <!-- Card Number with Stripe -->
                            <div class="form-group mb-3">
                                <label><?php echo app('translator')->get('Credit / Debit Card Number'); ?> <span class="text-danger">*</span></label>
                                <div id="card-element" class="stripe-card-element"></div>
                                <div id="card-errors" class="text-danger mt-2"></div>
                                <div class="card-brands mt-2">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/visa-729c05c240c4bdb47b03ac81d9945bfe.svg" alt="Visa" height="20">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/mastercard-4d8844094130711885b5e41b28c9848f.svg" alt="Mastercard" height="20">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/amex-a49b82f46c5cd6a96a6e418a6ca1717c.svg" alt="Amex" height="20">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/discover-ac52cd46f89fa40a29a0bfb954e33173.svg" alt="Discover" height="20">
                                </div>
                            </div>



                            <!-- Save Card -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="save-card" name="save_card">
                                <label class="form-check-label" for="save-card">
                                    <?php echo app('translator')->get('Continue to billing address'); ?>
                                </label>
                            </div>

                            <!-- Billing Address -->
                            <div class="billing-address-section">
                                <div class="billing-header">
                                    <span><?php echo app('translator')->get('Billing address'); ?></span>
                                </div>
                                <div class="billing-content" id="billing-content">
                                    <div class="row mt-3">
                                        <div class="col-12 mb-3">
                                            <label><?php echo app('translator')->get('Address'); ?> <span class="text-danger">*</span></label>
                                            <input type="text" name="billing_address" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label><?php echo app('translator')->get('City'); ?> <span class="text-danger">*</span></label>
                                            <input type="text" name="billing_city" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label><?php echo app('translator')->get('State / Province'); ?></label>
                                            <input type="text" name="billing_state" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label><?php echo app('translator')->get('Postal Code'); ?> <span class="text-danger">*</span></label>
                                            <input type="text" name="billing_postal_code" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label><?php echo app('translator')->get('Country'); ?> <span class="text-danger">*</span></label>
                                            <select name="billing_country" class="form-control">
                                                <option value=""><?php echo app('translator')->get('Select Country'); ?></option>
                                                <option value="US"><?php echo app('translator')->get('United States'); ?></option>
                                                <option value="GB"><?php echo app('translator')->get('United Kingdom'); ?></option>
                                                <option value="CA"><?php echo app('translator')->get('Canada'); ?></option>
                                                <option value="AU"><?php echo app('translator')->get('Australia'); ?></option>
                                                <option value="VN"><?php echo app('translator')->get('Vietnam'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PayPal Payment Section -->
                        <div id="paypal-payment-section" class="payment-section" style="display: none;">
                            <div class="text-center py-4">
                                <div id="paypal-button-container"></div>
                                <p class="text-muted mt-3">
                                    <?php echo app('translator')->get('You will be redirected to PayPal to complete your purchase'); ?>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="col-lg-5">
                <div class="order-summary-card">
                    <h5 class="summary-title mb-4"><?php echo app('translator')->get('Order summary'); ?></h5>
                    
                    <div class="summary-content">
                        <div class="summary-item">
                            <div class="item-details">
                                <div class="item-name"><?php echo e($pack->name); ?></div>
                                <div class="item-description text-muted">
                                    <?php echo app('translator')->get('1 credit will be immediately deducted from the plan'); ?>
                                </div>
                            </div>
                            <div class="item-price"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($calculation['base_price'], 2)); ?></div>
                        </div>

                        <?php if($calculation['license_upgrade_price'] > 0): ?>
                        <div class="summary-item">
                            <div class="item-details">
                                <div class="item-name"><?php echo app('translator')->get('Enhanced License'); ?></div>
                            </div>
                            <div class="item-price"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($calculation['license_upgrade_price'], 2)); ?></div>
                        </div>
                        <?php endif; ?>

                        <div class="summary-divider"></div>

                        <div class="summary-item">
                            <div class="item-name"><?php echo app('translator')->get('Taxes to be calculated'); ?></div>
                            <div class="item-price">-</div>
                        </div>

                        <div class="summary-item" id="discount-row" style="display: none;">
                            <div class="item-name text-success"><?php echo app('translator')->get('Discount'); ?></div>
                            <div class="item-price text-success">-<?php echo e($setting->cur_sym); ?><span id="discount-amount">0.00</span></div>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-total">
                            <div class="total-label"><?php echo app('translator')->get('Amount due today'); ?></div>
                            <div class="total-amount"><?php echo e($setting->cur_sym); ?><span id="final-total"><?php echo e(showAmount($calculation['total_price'], 2)); ?></span></div>
                        </div>

                        <div class="subscription-note">
                            <?php if($assetType === 'video' && isset($calculation['resolution_name'])): ?>
                                <strong><?php echo e($pack->name); ?> (<?php echo e($calculation['resolution_name']); ?>)</strong> - <?php echo e($calculation['credits_to_grant']); ?> <?php echo e($calculation['credits_to_grant'] == 1 ? trans('Download') : trans('Downloads')); ?> <?php echo app('translator')->get('Per Month'); ?>
                                <div class="text-muted small mt-1">
                                    <?php echo e(isset($calculation['license_type']) && $calculation['license_type'] === 'enhanced' ? trans('Enhanced License') : trans('Standard License')); ?>

                                </div>
                            <?php else: ?>
                                <strong><?php echo e($pack->name); ?></strong> - <?php echo e($calculation['credits_to_grant']); ?> <?php echo e($calculation['credits_to_grant'] == 1 ? trans('Download') : trans('Downloads')); ?> <?php echo app('translator')->get('Per Month'); ?>
                                <div class="text-muted small mt-1">
                                    <?php echo app('translator')->get('Standard License'); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="renewal-info">
                            <p class="small text-muted mb-2">
                                <?php echo app('translator')->get('You are purchasing an annual subscription plan billed at $29 per month for 12 months. Your payment method will automatically renew for another 12-month term, unless you turn off automatic renewal at least 24 hours before the end of the current 12-month term, at the then-current plan rate.'); ?>
                            </p>
                            <p class="small text-muted mb-0">
                                <?php echo app('translator')->get('If you cancel before the end of the 12-month term, you will be charged a cancellation fee of 50% of your remaining year\'s balance and will have access to the service for half of the remaining commitment term, with no refunds required thereafter.'); ?>
                            </p>
                        </div>

                        <div class="coupon-section mb-3">
                            <div class="input-group coupon-input-group">
                                <input type="text" class="form-control" id="discount-code" placeholder="<?php echo app('translator')->get('Coupon code'); ?>">
                                <button class="btn btn-coupon-apply" type="button" id="apply-discount"><?php echo app('translator')->get('Apply coupon'); ?></button>
                            </div>
                            <div id="discount-message" class="mt-2"></div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submit-button" class="btn-complete-checkout" form="checkout-form" disabled>
                            <i class="ti ti-lock" style="margin-right:8px;"></i>
                            <span id="button-text"><?php echo app('translator')->get('Complete secure checkout'); ?></span>
                            <span id="button-spinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>

                        <div class="checkout-legal mt-3">
                            <small class="text-muted">
                                <?php echo app('translator')->get('By purchasing you agree to the'); ?>
                                <a href="#"><?php echo app('translator')->get('License Agreement'); ?></a>.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stripe JS -->
<script src="https://js.stripe.com/v3/"></script>

<!-- PayPal JS -->
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo e(config('services.paypal.client_id')); ?>&currency=USD"></script>

<script>
    const stripe = Stripe('<?php echo e($stripeKey); ?>');
    const elements = stripe.elements();
    const cardElement = elements.create('card', {
        style: {
            base: {
                fontSize: '16px',
                color: '#32325d',
                fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
                '::placeholder': {
                    color: '#aab7c4'
                }
            },
            invalid: {
                color: '#fa755a',
                iconColor: '#fa755a'
            }
        }
    });
    cardElement.mount('#card-element');

    let isCardComplete = false;

    // Handle card errors
    cardElement.on('change', function(event) {
        const displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
        isCardComplete = event.complete;
        validateCheckoutForm();
    });

    const formSubmitBtn = document.getElementById('submit-button');

    function validateCheckoutForm() {
        if (document.getElementById('payment_method').value !== 'card') {
            formSubmitBtn.disabled = false; // Let internal logic or specific payment method handle it
            return;
        }
        
        let isValid = true;
        
        // 1. Name on Card
        const nameOnCard = document.querySelector('[name="billing_name"]').value.trim();
        if (!nameOnCard) isValid = false;
        
        // 2. Stripe Card Validation
        if (!isCardComplete) isValid = false;

        // 3. Billing Address if checked
        const saveCardChecked = document.getElementById('save-card') ? document.getElementById('save-card').checked : false;
        
        const line1 = document.querySelector('[name="billing_address"]').value.trim();
        const city = document.querySelector('[name="billing_city"]').value.trim();
        const postalCode = document.querySelector('[name="billing_postal_code"]').value.trim();
        const country = document.querySelector('[name="billing_country"]').value.trim();
            
        // If billing opens or needs to be typed, validate
        if (document.getElementById('billing-content') && document.getElementById('billing-content').style.display !== 'none') {
            if (!line1 || !city || !postalCode || !country) {
                isValid = false;
            }
        }

        formSubmitBtn.disabled = !isValid;
    }

    // Attach listeners
    document.querySelectorAll('[name="billing_name"], [name="billing_address"], [name="billing_city"], [name="billing_postal_code"]').forEach(el => {
        el.addEventListener('input', validateCheckoutForm);
    });
    document.querySelectorAll('[name="billing_country"]').forEach(el => {
        el.addEventListener('change', validateCheckoutForm);
    });
    
    // Initial disable
    validateCheckoutForm();

    const billingToggle = document.getElementById('billing-toggle');
    const billingContent = document.getElementById('billing-content');
    const saveCardCb = document.getElementById('save-card');
    
    function toggleBillingForm() {
        const isVisible = billingContent.style.display === 'block';
        billingContent.style.display = isVisible ? 'none' : 'block';
        if (billingToggle) billingToggle.classList.toggle('active');
        validateCheckoutForm();
    }

    if (billingToggle) {
        billingToggle.addEventListener('click', toggleBillingForm);
    }
    
    // Connect "Continue to billing address" checkbox
    if (saveCardCb) {
        saveCardCb.addEventListener('change', function() {
            if(saveCardCb.checked) {
                billingContent.style.display = 'block';
                if (billingToggle) billingToggle.classList.add('active');
            } else {
                billingContent.style.display = 'none';
                if (billingToggle) billingToggle.classList.remove('active');
            }
            validateCheckoutForm();
        });
    }
    // Payment method tabs
    document.querySelectorAll('.payment-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const method = this.dataset.method;
            
            // Update active tab
            document.querySelectorAll('.payment-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Update payment method
            document.getElementById('payment_method').value = method;
            
            // Show/hide sections
            document.querySelectorAll('.payment-section').forEach(section => {
                section.style.display = 'none';
            });
            
            if (method === 'card') {
                document.getElementById('card-payment-section').style.display = 'block';
            } else if (method === 'paypal') {
                document.getElementById('paypal-payment-section').style.display = 'block';
            }
        });
    });

    // Form submission
    const form = document.getElementById('checkout-form');
    const submitButton = document.getElementById('submit-button');
    const buttonText = document.getElementById('button-text');
    const buttonSpinner = document.getElementById('button-spinner');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const paymentMethod = document.getElementById('payment_method').value;
        
        if (paymentMethod === 'card') {
            await handleCardPayment();
        }
        // PayPal handles its own flow
    });

    async function handleCardPayment() {
        setLoading(true);
        
        console.log('Starting card payment...');

        // Build billing address - only include non-empty fields
        // Stripe rejects empty strings for address fields (especially country)
        const billingAddress = {};
        const line1 = document.querySelector('[name="billing_address"]').value.trim();
        const city = document.querySelector('[name="billing_city"]').value.trim();
        const state = document.querySelector('[name="billing_state"]').value.trim();
        const postalCode = document.querySelector('[name="billing_postal_code"]').value.trim();
        const country = document.querySelector('[name="billing_country"]').value.trim();

        if (line1) billingAddress.line1 = line1;
        if (city) billingAddress.city = city;
        if (state) billingAddress.state = state;
        if (postalCode) billingAddress.postal_code = postalCode;
        if (country) billingAddress.country = country;

        const billingDetails = {
            name: document.querySelector('[name="billing_name"]').value.trim()
        };
        // Only include address if at least country is provided
        if (Object.keys(billingAddress).length > 0) {
            billingDetails.address = billingAddress;
        }
        
        const {paymentMethod, error} = await stripe.createPaymentMethod({
            type: 'card',
            card: cardElement,
            billing_details: billingDetails
        });

        if (error) {
            console.error('Stripe payment method creation error:', error);
            document.getElementById('card-errors').textContent = error.message;
            setLoading(false);
            return;
        }

        console.log('Payment method created:', paymentMethod.id);

        // Send to backend
        const formData = new FormData(form);
        formData.append('payment_method_id', paymentMethod.id);

        console.log('Sending request to backend...');

        try {
            const response = await fetch('<?php echo e(route("user.pack.purchase")); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                }
            });

            console.log('Response status:', response.status);
            
            const result = await response.json();
            console.log('Response data:', result);

            if (result.requires_action) {
                console.log('3D Secure required');
                // Handle 3D Secure
                const {error: confirmError} = await stripe.confirmCardPayment(result.client_secret);
                
                if (confirmError) {
                    console.error('3D Secure confirmation error:', confirmError);
                    showError(confirmError.message);
                    setLoading(false);
                } else {
                    console.log('3D Secure confirmed, redirecting...');
                    window.location.href = result.redirect_url;
                }
            } else if (result.success) {
                console.log('Payment succeeded, redirecting...');
                window.location.href = result.redirect_url;
            } else {
                console.error('Payment failed:', result.message);
                showError(result.message || 'Payment failed');
                setLoading(false);
            }
        } catch (error) {
            console.error('Request error:', error);
            showError('An error occurred. Please try again.');
            setLoading(false);
        }
    }

    async function handleBalancePayment() {
        setLoading(true);
        
        console.log('Starting balance payment...');
        
        const formData = new FormData(form);

        try {
            const response = await fetch('<?php echo e(route("user.pack.purchase")); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            });

            console.log('Response status:', response.status);
            
            const result = await response.json();
            console.log('Response data:', result);

            if (result.success) {
                console.log('Payment succeeded, redirecting...');
                window.location.href = result.redirect_url;
            } else {
                console.error('Payment failed:', result.message);
                showError(result.message || 'Payment failed');
                setLoading(false);
            }
        } catch (error) {
            console.error('Request error:', error);
            showError('An error occurred. Please try again.');
            setLoading(false);
        }
    }

    async function handleBalancePayment() {
        setLoading(true);
        
        console.log('Starting balance payment...');
        
        const formData = new FormData(form);

        try {
            const response = await fetch('<?php echo e(route("user.pack.purchase")); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            });

            console.log('Response status:', response.status);
            
            const result = await response.json();
            console.log('Response data:', result);

            if (result.success) {
                console.log('Payment succeeded, redirecting...');
                window.location.href = result.redirect_url;
            } else {
                console.error('Payment failed:', result.message);
                showError(result.message || 'Payment failed');
                setLoading(false);
            }
        } catch (error) {
            console.error('Request error:', error);
            showError('An error occurred. Please try again.');
            setLoading(false);
        }
    }

    // PayPal Button
    let purchaseId = null; // Store purchase_id globally for onApprove callback
    
    paypal.Buttons({
        style: {
            layout: 'vertical',
            color: 'gold',
            shape: 'rect',
            label: 'paypal',
            height: 45
        },
        fundingSource: paypal.FUNDING.PAYPAL,
        createOrder: function() {
            console.log('PayPal createOrder called');
            return fetch('<?php echo e(route("user.pack.paypal.create.order")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    pack_id: <?php echo e($pack->id); ?>,
                    license_type: '<?php echo e($licenseType); ?>',
                    discount_code: document.getElementById('discount-code') ? document.getElementById('discount-code').value : ''
                })
            })
            .then(res => {
                console.log('Response status:', res.status);
                return res.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (!data.success || !data.order_id) {
                    throw new Error(data.message || 'Failed to create order');
                }
                // Store purchase_id for later use in onApprove
                purchaseId = data.purchase_id;
                console.log('Stored purchase_id:', purchaseId);
                return data.order_id;
            })
            .catch(error => {
                console.error('Create order error:', error);
                showError('Failed to create PayPal order: ' + error.message);
                throw error;
            });
        },
        onApprove: function(data) {
            console.log('PayPal onApprove called', data);
            console.log('Using purchase_id:', purchaseId);
            
            if (!purchaseId) {
                console.error('purchase_id not found!');
                showError('Payment session error. Please try again.');
                return;
            }
            
            return fetch('<?php echo e(route("user.pack.paypal.capture.order")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    order_id: data.orderID,
                    purchase_id: purchaseId
                })
            })
            .then(res => {
                console.log('Capture response status:', res.status);
                return res.json();
            })
            .then(result => {
                console.log('Capture result:', result);
                if (result.success) {
                    console.log('Payment successful, redirecting...');
                    window.location.href = result.redirect_url;
                } else {
                    console.error('Capture failed:', result.message);
                    showError(result.message || 'Payment capture failed');
                }
            })
            .catch(error => {
                console.error('Capture error:', error);
                showError('Payment capture failed: ' + error.message);
            });
        },
        onCancel: function(data) {
            console.log('PayPal payment cancelled', data);
            showError('Payment was cancelled. Please try again.');
        },
        onError: function(err) {
            console.error('PayPal error:', err);
            showError('PayPal payment failed. Please try again.');
        }
    }).render('#paypal-button-container');

    // Discount code
    document.getElementById('apply-discount').addEventListener('click', async function() {
        const code = document.getElementById('discount-code').value;
        
        if (!code) {
            showError('Please enter a discount code');
            return;
        }

        try {
            const response = await fetch('<?php echo e(route("user.pack.validate.discount")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    code: code,
                    pack_id: <?php echo e($pack->id); ?>,
                    license_type: '<?php echo e($licenseType); ?>'
                })
            });

            const result = await response.json();

            if (result.valid) {
                document.getElementById('discount-row').style.display = 'flex';
                document.getElementById('discount-amount').textContent = result.discount_amount.toFixed(2);
                document.getElementById('final-total').textContent = result.final_total.toFixed(2);
                document.getElementById('discount-message').innerHTML = '<span class="text-success"><i class="las la-check-circle"></i> Discount applied!</span>';
            } else {
                document.getElementById('discount-message').innerHTML = '<span class="text-danger"><i class="las la-times-circle"></i> ' + result.message + '</span>';
            }
        } catch (error) {
            showError('Failed to validate discount code');
        }
    });

    function setLoading(loading) {
        submitButton.disabled = loading;
        buttonText.classList.toggle('d-none', loading);
        buttonSpinner.classList.toggle('d-none', !loading);
    }

    function showError(message) {
        alert(message); // You can replace with a better notification system
    }
</script>

<style>
/* Back Button */
.checkout-header-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin-bottom: 40px;
}

.back-to-asset-btn {
    position: absolute;
    left: 0;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #fff;
    border: 2px solid #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #333;
    font-size: 20px;
    transition: all 0.3s ease;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

.back-to-asset-btn:hover {
    background: #000;
    border-color: #000;
    color: #fff;
    transform: translateX(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.back-to-asset-btn i {
    transition: transform 0.3s ease;
}

.back-to-asset-btn:hover i {
    transform: translateX(-2px);
}

/* Progress Steps - New Design */
.checkout-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 700px;
}

.step-item {
    display: flex;
    align-items: center;
    gap: 12px;
    position: relative;
}

.step-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e8e8e8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 16px;
    color: #999;
    transition: all 0.3s;
    flex-shrink: 0;
}

.step-item.completed .step-icon {
    background: #00c853;
    color: #fff;
}

.step-item.active .step-icon {
    background: #000;
    color: #fff;
}

.step-icon i {
    font-size: 20px;
}

.step-num {
    font-size: 16px;
}

.step-text {
    font-size: 14px;
    color: #999;
    font-weight: 500;
    white-space: nowrap;
}

.step-item.completed .step-text {
    color: #666;
}

.step-item.active .step-text {
    color: #000;
    font-weight: 600;
}

.step-connector {
    width: 80px;
    height: 2px;
    background: #e8e8e8;
    margin: 0 15px;
    transition: all 0.3s;
}

.step-connector.completed {
    background: #00c853;
}

/* Checkout Card */
.checkout-card {
    background: #fff;
    border-radius: 8px;
    padding: 30px 40px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.checkout-title {
    font-size: 18px;
    font-weight: 600;
    color: #000;
    margin-bottom: 20px;
}

/* Payment Tabs */
.payment-tabs {
    display: flex;
    gap: 12px;
    margin-bottom: 25px;
}

.payment-tab {
    flex: 1;
    padding: 14px 18px;
    border: 2px solid #e0e0e0;
    background: #fff;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #333;
}

.payment-tab:hover {
    border-color: #999;
}

.payment-tab.active {
    border-color: #000;
    background: #fff;
}

.payment-tab input[type="radio"] {
    flex-shrink: 0;
    width: 16px;
    height: 16px;
}

.payment-tab .payment-icon {
    height: 24px;
    object-fit: contain;
}

/* Security Notice */
.security-notice {
    background: #f0f8ff;
    border: 1px solid #d0e8ff;
    border-radius: 6px;
    padding: 12px 15px;
    font-size: 13px;
    color: #0066cc;
}

.security-notice i {
    margin-right: 8px;
}

.security-notice .learn-more {
    color: #0066cc;
    text-decoration: underline;
    margin-left: 5px;
}

/* Form Styling */
.section-title {
    font-size: 14px;
    font-weight: 600;
    color: #000;
    margin-bottom: 15px;
}

.form-control {
    border: 1px solid #d0d0d0;
    border-radius: 4px;
    padding: 12px 15px;
    font-size: 14px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #000;
    box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
}

label {
    font-size: 13px;
    font-weight: 500;
    color: #333;
    margin-bottom: 6px;
    display: block;
}

/* Stripe Card Element */
.stripe-card-element {
    border: 1px solid #d0d0d0;
    border-radius: 4px;
    padding: 12px 15px;
    background: #fff;
    transition: all 0.3s;
}

.stripe-card-element:focus-within {
    border-color: #000;
    box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
}

.card-brands {
    display: flex;
    gap: 8px;
    align-items: center;
}

.card-brands img {
    opacity: 0.6;
}

.cvv-input-wrapper {
    position: relative;
}

.cvv-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 20px;
    color: #999;
}

/* Billing Address */
.billing-address-section {
    margin-top: 24px;
    border-top: 1px solid #e0e0e0;
    padding-top: 20px;
}

.billing-header {
    font-size: 16px;
    font-weight: 600;
    color: #000;
    margin-bottom: 16px;
}

.billing-content {
    display: block;
}

/* Order Summary Card */
.order-summary-card {
    background: #fff;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    position: sticky;
    top: 100px;
}

.summary-title {
    font-size: 18px;
    font-weight: 600;
    color: #000;
    margin-bottom: 20px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 15px 0;
}

.item-details {
    flex: 1;
}

.item-name {
    font-weight: 500;
    color: #000;
    margin-bottom: 4px;
}

.item-description {
    font-size: 12px;
    color: #666;
    line-height: 1.4;
}

.item-price {
    font-weight: 600;
    color: #000;
    white-space: nowrap;
    margin-left: 15px;
}

.summary-divider {
    height: 1px;
    background: #e0e0e0;
    margin: 10px 0;
}

.summary-total {
    padding: 20px 0;
}

.total-label {
    font-size: 14px;
    color: #666;
    margin-bottom: 8px;
}

.total-amount {
    font-size: 28px;
    font-weight: 700;
    color: #000;
}

.subscription-note {
    background: #f8f8f8;
    border-radius: 6px;
    padding: 15px;
    margin: 20px 0;
    font-size: 13px;
    line-height: 1.6;
}

.renewal-info {
    font-size: 12px;
    color: #666;
    line-height: 1.6;
    margin: 20px 0;
}

.coupon-link {
    margin: 20px 0;
}

.coupon-link a {
    color: #0066cc;
    text-decoration: none;
    font-size: 14px;
}

.coupon-link a:hover {
    text-decoration: underline;
}

.coupon-section {
    margin: 20px 0;
}

.coupon-input-wrapper .input-group {
    margin-bottom: 10px;
}

.coupon-input-wrapper .btn {
    border-color: #d0d0d0;
    color: #333;
}

.coupon-input-wrapper .btn:hover {
    background: #000;
    color: #fff;
    border-color: #000;
}

/* Coupon input */
.coupon-input-group .form-control {
    border-right: none;
    border-radius: 4px 0 0 4px;
}

.btn-coupon-apply {
    background: #fff;
    border: 1px solid #d0d0d0;
    border-left: none;
    border-radius: 0 4px 4px 0;
    padding: 0 18px;
    font-size: 13px;
    font-weight: 600;
    color: #333;
    white-space: nowrap;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-coupon-apply:hover {
    background: #f5f5f5;
}

/* Complete Checkout Button */
.btn-complete-checkout {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%); /* Modern Green */
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.btn-complete-checkout:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(16, 185, 129, 0.5);
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
}

.btn-complete-checkout:disabled {
    background: #a3a3a3; /* Explicit grey when disabled */
    box-shadow: none;
    cursor: not-allowed;
    transform: none;
    color: #e5e5e5;
}

.checkout-legal {
    text-align: center;
    font-size: 12px;
}

.checkout-legal a {
    color: #0066cc;
    text-decoration: underline;
}

.help-text {
    margin-top: 15px;
}

.help-text a {
    color: #0066cc;
    text-decoration: none;
}

.help-text a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 991px) {
    .checkout-header-wrapper {
        margin-bottom: 30px;
    }
    
    .back-to-asset-btn {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }
    
    .checkout-steps {
        margin-bottom: 30px;
    }
    
    .step-connector {
        width: 50px;
        margin: 0 10px;
    }
    
    .order-summary-card {
        position: static;
        margin-top: 30px;
    }
}

@media (max-width: 576px) {
    .checkout-header-wrapper {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }
    
    .back-to-asset-btn {
        position: static;
        width: 36px;
        height: 36px;
        font-size: 16px;
    }
    
    .checkout-steps {
        width: 100%;
    }
    
    .payment-tabs {
        flex-direction: column;
    }
    
    .checkout-card,
    .order-summary-card {
        padding: 20px;
    }
    
    .checkout-steps {
        max-width: 100%;
    }
    
    .step-text {
        font-size: 12px;
    }
    
    .step-icon {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }
    
    .step-connector {
        width: 30px;
        margin: 0 8px;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($activeTheme . 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/user/pack/checkout.blade.php ENDPATH**/ ?>