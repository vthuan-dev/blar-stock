<!-- Checkout Modal Content (No Layout) -->
<section class="py-60">
    <div class="container" style="max-width: 1200px;">
        <!-- Progress Steps -->
        <div class="checkout-header-wrapper mb-5">
            <!-- Progress Steps -->
            <div class="checkout-steps">
            <div class="step-item completed">
                <div class="step-icon">
                    <i class="ti ti-check"></i>
                </div>
                <span class="step-text">@lang('Account information')</span>
            </div>
            <div class="step-connector completed"></div>
            <div class="step-item active">
                <div class="step-icon">
                    <span class="step-num">2</span>
                </div>
                <span class="step-text">@lang('Payment method')</span>
            </div>
            <div class="step-connector"></div>
            <div class="step-item">
                <div class="step-icon">
                    <span class="step-num">3</span>
                </div>
                <span class="step-text">@lang('Download assets')</span>
            </div>
        </div>
        </div>

        <div class="row">
            <!-- Left Column: Payment Form -->
            <div class="col-lg-7">
                <div class="checkout-card">
                    <h5 class="checkout-title mb-4">@lang('Add payment method')</h5>
                    
                    <!-- Payment Method Tabs -->
                    <div class="payment-tabs mb-4">
                        <button type="button" class="payment-tab active" data-method="card">
                            <img src="{{ asset('assets/images/payment/credit-card.png') }}" alt="Credit Card" class="payment-icon"> @lang('CREDIT / DEBIT CARD')
                        </button>
                        <button type="button" class="payment-tab" data-method="paypal">
                            <img src="{{ asset('assets/images/payment/paypal.png') }}" alt="PayPal" class="payment-icon"> @lang('PayPal')
                        </button>
                    </div>

                    <!-- Security Notice -->
                    <div class="security-notice mb-4">
                        <i class="ti ti-lock"></i>
                        @lang('All card information is fully encrypted, secure and protected.')
                        <a href="#" class="learn-more">@lang('Learn more')</a>
                    </div>

                    <form id="checkout-form">
                        @csrf
                        <input type="hidden" name="pack_id" value="{{ $pack->id }}">
                        <input type="hidden" name="license_type" value="{{ $licenseType }}">
                        <input type="hidden" name="payment_method" id="payment_method" value="card">

                        <!-- Card Payment Section -->
                        <div id="card-payment-section" class="payment-section">
                            <h6 class="section-title mb-3">@lang('Card Information')</h6>
                            
                            <!-- Name on Card -->
                            <div class="form-group mb-3">
                                <label>@lang('Name on Card') <span class="text-danger">*</span></label>
                                <input type="text" name="billing_name" class="form-control" required>
                            </div>

                            <!-- Card Number with Stripe -->
                            <div class="form-group mb-3">
                                <label>@lang('Credit / Debit Card Number') <span class="text-danger">*</span></label>
                                <div id="card-element" class="stripe-card-element"></div>
                                <div id="card-errors" class="text-danger mt-2"></div>
                                <div class="card-brands mt-2">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/visa-729c05c240c4bdb47b03ac81d9945bfe.svg" alt="Visa" height="20">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/mastercard-4d8844094130711885b5e41b28c9848f.svg" alt="Mastercard" height="20">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/amex-a49b82f46c5cd6a96a6e418a6ca1717c.svg" alt="Amex" height="20">
                                    <img src="https://js.stripe.com/v3/fingerprinted/img/discover-ac52cd46f89fa40a29a0bfb954e33173.svg" alt="Discover" height="20">
                                </div>
                            </div>

                            <!-- Expiration and CVV -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>@lang('Expiration Date') <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="MM/YY" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>@lang('CVV') <span class="text-danger">*</span></label>
                                    <div class="cvv-input-wrapper">
                                        <input type="text" class="form-control" placeholder="•••" disabled>
                                        <i class="ti ti-credit-card cvv-icon"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Save Card -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="save-card" name="save_card">
                                <label class="form-check-label" for="save-card">
                                    @lang('Continue to billing address')
                                </label>
                            </div>

                            <!-- Billing Address Collapsible -->
                            <div class="billing-address-section">
                                <div class="billing-header" id="billing-toggle">
                                    <span>@lang('Billing address')</span>
                                    <i class="ti ti-chevron-down"></i>
                                </div>
                                <div class="billing-content" id="billing-content" style="display: none;">
                                    <div class="row mt-3">
                                        <div class="col-12 mb-3">
                                            <label>@lang('Address') <span class="text-danger">*</span></label>
                                            <input type="text" name="billing_address" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>@lang('City') <span class="text-danger">*</span></label>
                                            <input type="text" name="billing_city" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>@lang('State / Province')</label>
                                            <input type="text" name="billing_state" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>@lang('Postal Code') <span class="text-danger">*</span></label>
                                            <input type="text" name="billing_postal_code" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>@lang('Country') <span class="text-danger">*</span></label>
                                            <select name="billing_country" class="form-control">
                                                <option value="">@lang('Select Country')</option>
                                                <option value="US">@lang('United States')</option>
                                                <option value="GB">@lang('United Kingdom')</option>
                                                <option value="CA">@lang('Canada')</option>
                                                <option value="AU">@lang('Australia')</option>
                                                <option value="VN">@lang('Vietnam')</option>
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
                                    @lang('You will be redirected to PayPal to complete your purchase')
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="col-lg-5">
                <div class="order-summary-card">
                    <h5 class="summary-title mb-4">@lang('Order summary')</h5>
                    
                    <div class="summary-content">
                        <div class="summary-item">
                            <div class="item-details">
                                <div class="item-name">{{ $pack->name }}</div>
                                <div class="item-description text-muted">
                                    @lang('1 credit will be immediately deducted from the plan')
                                </div>
                            </div>
                            <div class="item-price">{{ $setting->cur_sym }}{{ showAmount($calculation['base_price']) }}</div>
                        </div>

                        @if($calculation['license_upgrade_price'] > 0)
                        <div class="summary-item">
                            <div class="item-details">
                                <div class="item-name">@lang('Enhanced License')</div>
                            </div>
                            <div class="item-price">{{ $setting->cur_sym }}{{ showAmount($calculation['license_upgrade_price']) }}</div>
                        </div>
                        @endif

                        <div class="summary-divider"></div>

                        <div class="summary-item">
                            <div class="item-name">@lang('Taxes to be calculated')</div>
                            <div class="item-price">-</div>
                        </div>

                        <div class="summary-item" id="discount-row" style="display: none;">
                            <div class="item-name text-success">@lang('Discount')</div>
                            <div class="item-price text-success">-{{ $setting->cur_sym }}<span id="discount-amount">0.00</span></div>
                        </div>

                        <div class="summary-divider"></div>

                        <div class="summary-total">
                            <div class="total-label">@lang('Amount due today')</div>
                            <div class="total-amount">{{ $setting->cur_sym }}<span id="final-total">{{ showAmount($calculation['total_price']) }}</span></div>
                        </div>

                        <div class="subscription-note">
                            <strong>{{ $pack->name }}</strong> - {{ $calculation['credits_to_grant'] }} {{ $calculation['credits_to_grant'] == 1 ? trans('Download') : trans('Downloads') }} @lang('Per Month')
                            <div class="text-muted small mt-1">
                                @lang('Standard License')
                            </div>
                        </div>

                        <div class="renewal-info">
                            <p class="small text-muted mb-2">
                                @lang('You are purchasing an annual subscription plan billed at $29 per month for 12 months. Your payment method will automatically renew for another 12-month term, unless you turn off automatic renewal at least 24 hours before the end of the current 12-month term, at the then-current plan rate.')
                            </p>
                            <p class="small text-muted mb-0">
                                @lang('If you cancel before the end of the 12-month term, you will be charged a cancellation fee of 50% of your remaining year\'s balance and will have access to the service for half of the remaining commitment term, with no refunds required thereafter.')
                            </p>
                        </div>

                        <div class="coupon-section mb-3">
                            <div class="coupon-link text-center" id="coupon-link-wrapper">
                                <a href="#" id="show-coupon">@lang('Do you have a coupon code?')</a>
                            </div>
                            <div class="coupon-input-wrapper" id="coupon-input-wrapper" style="display: none;">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="discount-code" placeholder="@lang('Enter coupon code')">
                                    <button class="btn btn-outline-secondary" type="button" id="apply-discount">@lang('Apply')</button>
                                </div>
                                <div id="discount-message" class="mt-2"></div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submit-button" class="btn-complete-checkout" form="checkout-form">
                            <span id="button-text">@lang('Complete checkout')</span>
                            <span id="button-spinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>

                        <div class="help-text text-center mt-3">
                            <small class="text-muted">
                                @lang('Have any questions? Call us at') <a href="tel:1-888-498-4452">1-888-498-4452</a>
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
<script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=USD"></script>

<script>
    const stripe = Stripe('{{ $stripeKey }}');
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

    // Handle card errors
    cardElement.on('change', function(event) {
        const displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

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

    // Billing address toggle
    const billingToggle = document.getElementById('billing-toggle');
    const billingContent = document.getElementById('billing-content');
    
    if (billingToggle) {
        billingToggle.addEventListener('click', function() {
            const isVisible = billingContent.style.display === 'block';
            billingContent.style.display = isVisible ? 'none' : 'block';
            this.classList.toggle('active');
        });
    }

    // Show coupon code input
    const showCouponLink = document.getElementById('show-coupon');
    const couponLinkWrapper = document.getElementById('coupon-link-wrapper');
    const couponInputWrapper = document.getElementById('coupon-input-wrapper');
    
    if (showCouponLink) {
        showCouponLink.addEventListener('click', function(e) {
            e.preventDefault();
            couponLinkWrapper.style.display = 'none';
            couponInputWrapper.style.display = 'block';
        });
    }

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
        
        const {paymentMethod, error} = await stripe.createPaymentMethod({
            type: 'card',
            card: cardElement,
            billing_details: {
                name: document.querySelector('[name="billing_name"]').value,
                address: {
                    line1: document.querySelector('[name="billing_address"]').value,
                    city: document.querySelector('[name="billing_city"]').value,
                    state: document.querySelector('[name="billing_state"]').value,
                    postal_code: document.querySelector('[name="billing_postal_code"]').value,
                    country: document.querySelector('[name="billing_country"]').value
                }
            }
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
            const response = await fetch('{{ route("user.pack.purchase") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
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

    // PayPal Button
    let purchaseId = null;
    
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
            return fetch('{{ route("user.pack.paypal.create.order") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    pack_id: {{ $pack->id }},
                    license_type: '{{ $licenseType }}',
                    discount_code: document.getElementById('discount-code') ? document.getElementById('discount-code').value : ''
                })
            })
            .then(res => res.json())
            .then(data => {
                if (!data.success || !data.order_id) {
                    throw new Error(data.message || 'Failed to create order');
                }
                purchaseId = data.purchase_id;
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
            
            if (!purchaseId) {
                console.error('purchase_id not found!');
                showError('Payment session error. Please try again.');
                return;
            }
            
            return fetch('{{ route("user.pack.paypal.capture.order") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    order_id: data.orderID,
                    purchase_id: purchaseId
                })
            })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    window.location.href = result.redirect_url;
                } else {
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
            const response = await fetch('{{ route("user.pack.validate.discount") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    code: code,
                    pack_id: {{ $pack->id }},
                    license_type: '{{ $licenseType }}'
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
        alert(message);
    }
</script>
