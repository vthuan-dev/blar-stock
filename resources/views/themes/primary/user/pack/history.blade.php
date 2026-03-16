@extends($activeTheme . 'layouts.frontend')

@section('frontend')
<section class="py-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="mb-1">@lang('Purchase History')</h3>
                        <p class="text-muted mb-0">@lang('View all your credit pack purchases')</p>
                    </div>
                    <a href="{{ route('all.assets') }}" class="btn btn--base">
                        <i class="ti ti-shopping-cart"></i> @lang('Buy More Credits')
                    </a>
                </div>

                <!-- Credits Balance Card -->
                <div class="credits-balance-card mb-4">
                    <div class="credits-balance-content">
                        <div class="credits-icon">
                            <i class="ti ti-wallet"></i>
                        </div>
                        <div class="credits-info">
                            <p class="credits-label">@lang('Available Credits')</p>
                            <h2 class="credits-amount">{{ $userCredits->available_credits ?? 0 }}</h2>
                            <p class="credits-text">{{ ($userCredits->available_credits ?? 0) == 1 ? trans('credit') : trans('credits') }} @lang('ready to use')</p>
                        </div>
                    </div>
                </div>

                <!-- Purchase History Cards -->
                @forelse($purchases as $purchase)
                    <div class="purchase-card mb-3">
                        <div class="purchase-card-header">
                            <div class="purchase-date">
                                <i class="ti ti-calendar"></i>
                                <span>{{ showDateTime($purchase->created_at, 'M d, Y') }}</span>
                                <span class="purchase-time">{{ showDateTime($purchase->created_at, 'h:i A') }}</span>
                            </div>
                            <div class="purchase-status">
                                @if($purchase->payment_status == 'completed')
                                    <span class="status-badge status-success">
                                        <i class="ti ti-check-circle"></i> @lang('Completed')
                                    </span>
                                @elseif($purchase->payment_status == 'pending')
                                    <span class="status-badge status-pending">
                                        <i class="ti ti-clock"></i> @lang('Pending')
                                    </span>
                                @else
                                    <span class="status-badge status-failed">
                                        <i class="ti ti-x-circle"></i> @lang('Failed')
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="purchase-card-body">
                            <div class="row align-items-center">
                                <div class="col-lg-5">
                                    <div class="purchase-pack-info">
                                        <h5 class="pack-name">{{ $purchase->pack->name }}</h5>
                                        <p class="pack-quantity">
                                            <i class="ti ti-photo"></i>
                                            {{ $purchase->pack->quantity }} {{ $purchase->pack->quantity == 1 ? trans('image') : trans('images') }}
                                        </p>
                                        <span class="license-badge license-{{ $purchase->license_type }}">
                                            <i class="ti ti-shield-check"></i>
                                            {{ ucfirst($purchase->license_type) }} @lang('License')
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="col-lg-7">
                                    <div class="purchase-details">
                                        <div class="detail-item">
                                            <span class="detail-label">@lang('Amount Paid')</span>
                                            <span class="detail-value amount">{{ $setting->cur_sym }}{{ showAmount($purchase->total_price) }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">@lang('Credits Received')</span>
                                            <span class="detail-value credits">+{{ $purchase->credits_granted }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">@lang('Payment Method')</span>
                                            <span class="detail-value">
                                                @if($purchase->payment_method == 'balance')
                                                    <i class="ti ti-wallet"></i> @lang('Balance')
                                                @elseif($purchase->payment_method == 'card')
                                                    <i class="ti ti-credit-card"></i> @lang('Card')
                                                @elseif($purchase->payment_method == 'paypal')
                                                    <i class="ti ti-brand-paypal"></i> @lang('PayPal')
                                                @else
                                                    {{ ucfirst($purchase->payment_method) }}
                                                @endif
                                            </span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">@lang('Transaction ID')</span>
                                            <span class="detail-value transaction-id">{{ $purchase->transaction_id ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="ti ti-shopping-cart-off"></i>
                        </div>
                        <h4>@lang('No Purchase History')</h4>
                        <p class="text-muted">@lang('You haven\'t made any purchases yet. Start by browsing our asset packs!')</p>
                        <a href="{{ route('all.assets') }}" class="btn btn--base mt-3">
                            <i class="ti ti-shopping-cart"></i> @lang('Browse Asset Packs')
                        </a>
                    </div>
                @endforelse

                <!-- Pagination -->
                @if($purchases->hasPages())
                    <div class="mt-4">
                        {{ paginateLinks($purchases) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('page-style')
<style>
    /* Credits Balance Card */
    .credits-balance-card {
        background: #1a1a1a;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #2a2a2a;
        position: relative;
        overflow: hidden;
    }

    .credits-balance-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #dc3545 0%, #ff4757 100%);
    }

    .credits-balance-content {
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .credits-icon {
        width: 70px;
        height: 70px;
        background: rgba(220, 53, 69, 0.1);
        border: 2px solid rgba(220, 53, 69, 0.3);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        flex-shrink: 0;
        color: #dc3545;
    }

    .credits-info {
        flex: 1;
    }

    .credits-label {
        font-size: 13px;
        color: #999;
        margin-bottom: 8px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .credits-amount {
        font-size: 42px;
        font-weight: 700;
        margin: 0;
        line-height: 1;
        color: #fff;
    }

    .credits-text {
        font-size: 14px;
        color: #999;
        margin: 8px 0 0;
    }

    /* Purchase Card */
    .purchase-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .purchase-card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .purchase-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 25px;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }

    .purchase-date {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #495057;
        font-weight: 500;
    }

    .purchase-date i {
        font-size: 18px;
        color: #6c757d;
    }

    .purchase-time {
        color: #6c757d;
        font-size: 14px;
        margin-left: 8px;
    }

    .purchase-card-body {
        padding: 25px;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .status-success {
        background: #d4edda;
        color: #155724;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-failed {
        background: #f8d7da;
        color: #721c24;
    }

    /* Pack Info */
    .purchase-pack-info {
        padding-right: 20px;
    }

    .pack-name {
        font-size: 20px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 8px;
    }

    .pack-quantity {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #6c757d;
        margin-bottom: 12px;
        font-size: 14px;
    }

    .pack-quantity i {
        font-size: 16px;
    }

    .license-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .license-standard {
        background: #d1ecf1;
        color: #0c5460;
    }

    .license-enhanced {
        background: #fff3cd;
        color: #856404;
    }

    /* Purchase Details */
    .purchase-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .detail-label {
        font-size: 13px;
        color: #6c757d;
        font-weight: 500;
    }

    .detail-value {
        font-size: 16px;
        color: #212529;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .detail-value.amount {
        color: #28a745;
        font-size: 20px;
    }

    .detail-value.credits {
        color: #667eea;
        font-size: 20px;
    }

    .transaction-id {
        font-family: 'Courier New', monospace;
        font-size: 13px !important;
        color: #6c757d !important;
        font-weight: 500 !important;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .empty-state-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 20px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: #adb5bd;
    }

    .empty-state h4 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #212529;
    }

    .empty-state p {
        font-size: 16px;
        max-width: 500px;
        margin: 0 auto;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .purchase-details {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .purchase-pack-info {
            padding-right: 0;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 767px) {
        .credits-balance-card {
            padding: 25px 20px;
        }

        .credits-balance-content {
            gap: 20px;
        }

        .credits-icon {
            width: 60px;
            height: 60px;
            font-size: 28px;
        }

        .credits-amount {
            font-size: 36px;
        }

        .purchase-card-header {
            flex-direction: column;
            gap: 12px;
            align-items: flex-start;
        }

        .pack-name {
            font-size: 18px;
        }

        .detail-value.amount,
        .detail-value.credits {
            font-size: 18px;
        }
    }
</style>
@endpush
