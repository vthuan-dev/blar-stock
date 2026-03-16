@extends($activeTheme . 'layouts.frontend')

@section('frontend')
<section class="py-60">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="custom--card text-center">
                    <div class="card-body py-5">
                        <!-- Success Icon -->
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px; background: #d4edda; border-radius: 50%;">
                                <i class="ti ti-check" style="font-size: 48px; color: #28a745;"></i>
                            </div>
                        </div>

                        <!-- Success Message -->
                        <h2 class="mb-3">@lang('Purchase Successful!')</h2>
                        <p class="text-muted mb-4">@lang('Your credits have been added to your account')</p>

                        <!-- Purchase Details -->
                        <div class="custom--card mb-4">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="text-start">
                                            <small class="text-muted d-block mb-1">@lang('Pack Purchased')</small>
                                            <strong>{{ $purchase->pack->name }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-start">
                                            <small class="text-muted d-block mb-1">@lang('License Type')</small>
                                            <span class="badge badge--{{ $purchase->license_type == 'enhanced' ? 'warning' : 'success' }}">
                                                {{ ucfirst($purchase->license_type) }} @lang('License')
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-start">
                                            <small class="text-muted d-block mb-1">@lang('Amount Paid')</small>
                                            <strong>{{ $setting->cur_sym }}{{ showAmount($purchase->total_price) }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-start">
                                            <small class="text-muted d-block mb-1">@lang('Credits Received')</small>
                                            <strong class="text--base">{{ $purchase->credits_granted }} {{ $purchase->credits_granted == 1 ? trans('credit') : trans('credits') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Current Balance -->
                        <div class="alert alert-info mb-4">
                            <i class="ti ti-wallet"></i>
                            @lang('Your current credit balance'): <strong>{{ $userCredits->available_credits ?? 0 }} {{ ($userCredits->available_credits ?? 0) == 1 ? trans('credit') : trans('credits') }}</strong>
                        </div>

                        <!-- Transaction ID -->
                        <p class="text-muted small mb-4">
                            @lang('Transaction ID'): <code>{{ $purchase->transaction_id }}</code>
                        </p>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="{{ route('user.pack.history') }}" class="btn btn--secondary">
                                <i class="ti ti-history"></i> @lang('View History')
                            </a>
                            @if(isset($asset) && $asset)
                                <button type="button" class="btn btn--base" id="downloadAssetBtn" 
                                    data-asset-id="{{ $asset->id }}"
                                    data-asset-title="{{ $asset->title }}">
                                    <i class="ti ti-download"></i> @lang('Download Asset Now')
                                </button>
                            @else
                                <a href="{{ route('all.assets') }}" class="btn btn--base">
                                    <i class="ti ti-download"></i> @lang('Start Downloading')
                                </a>
                            @endif
                        </div>

                        @if(isset($asset) && $asset)
                            <!-- Download Modal -->
                            <div class="modal fade" id="downloadModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">@lang('Select Resolution')</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-3">@lang('Choose the resolution you want to download'):</p>
                                            <div class="list-group" id="resolutionList">
                                                @foreach($asset->imageFiles()->active()->get() as $file)
                                                    <a href="{{ route('user.download.with.credits', [encrypt($file->id), $purchase->id]) }}" 
                                                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <strong>{{ $file->resolution }}</strong>
                                                            @if($file->is_free == 0)
                                                                <span class="badge badge--success ms-2">@lang('Free')</span>
                                                            @else
                                                                <span class="badge badge--warning ms-2">@lang('Premium')</span>
                                                            @endif
                                                        </div>
                                                        <i class="ti ti-download"></i>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('page-script')
<script>
    (function($) {
        'use strict';

        // Handle download button click
        $('#downloadAssetBtn').on('click', function() {
            $('#downloadModal').modal('show');
        });

    })(jQuery);
</script>
@endpush
