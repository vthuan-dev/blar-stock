@php
    $onDemandPack = $imagePacks->firstWhere('quantity', 2);
@endphp

@if($onDemandPack)
<!-- Option 1: On demand images (DB) -->
<div class="purchase-option on-demand-option">
    <label class="option-radio-label">
        <input type="radio" name="purchase_type" value="on_demand"
               class="option-radio"
               data-pack-id="{{ $onDemandPack->id }}"
               data-quantity="{{ $onDemandPack->quantity }}"
               data-price="{{ $onDemandPack->price }}"
               data-enhanced-price="{{ $onDemandPack->enhanced_license_price ?? 0 }}">
        <div class="option-content">
            <div class="option-left">
                <span class="option-title">{{ $onDemandPack->quantity }} @lang('on demand images')</span>
                <span class="option-subtitle" id="on-demand-subtitle">{{ $setting->cur_sym }}{{ $onDemandPack->price }} @lang('no commitment')</span>
            </div>
            <div class="option-right">
                <span class="option-price" id="on-demand-price">{{ $setting->cur_sym }}{{ number_format($onDemandPack->price / $onDemandPack->quantity, 2) }}</span>
                <span class="option-unit">@lang('per image')</span>
            </div>
        </div>
    </label>

    <!-- Enhanced License Checkbox -->
    <div class="enhanced-checkbox-wrapper">
        <label class="enhanced-checkbox-label">
            <input type="checkbox" class="enhanced-checkbox" id="on-demand-enhanced">
            <span>@lang('Upgrade to Enhanced License')</span>
            <i class="ti ti-info-circle"></i>
        </label>
    </div>
</div>

<!-- Divider -->
<div class="option-divider"></div>
@endif

<!-- Option 2: One time purchase -->
<div class="purchase-option one-time-option">
    <label class="option-radio-label">
        <input type="radio" name="purchase_type" value="one_time" class="option-radio" checked>
        <div class="option-content">
            <div class="option-left">
                <span class="option-title">@lang('One time purchase')</span>
            </div>
            <div class="option-right">
                <span class="option-price" id="one-time-price">{{ $setting->cur_sym }}{{ $imagePacks->firstWhere('quantity', 1)?->price ?? $imagePacks->first()?->price ?? 0 }}</span>
            </div>
        </div>
    </label>

    <!-- Enhanced License Checkbox -->
    <div class="enhanced-checkbox-wrapper">
        <label class="enhanced-checkbox-label">
            <input type="checkbox" class="enhanced-checkbox" id="one-time-enhanced">
            <span>@lang('Upgrade to Enhanced License')</span>
            <i class="ti ti-info-circle"></i>
        </label>
    </div>

    <!-- Pack Selector -->
    <div class="pack-selector-v2">
        <p class="pack-selector-label">
            @lang('Need multiple images? Save with an image pack.')
        </p>
        <div class="pack-buttons-row">
            @if($imagePacks->isNotEmpty())
                @foreach($imagePacks->whereIn('quantity', [1, 3, 5, 10, 25]) as $pack)
                    <button type="button"
                            class="pack-btn-v2 @if($pack->quantity == 1) active @endif"
                            data-pack-id="{{ $pack->id }}"
                            data-quantity="{{ $pack->quantity }}"
                            data-price="{{ $pack->price }}"
                            data-enhanced-price="{{ $pack->enhanced_license_price ?? 0 }}">
                        {{ $pack->quantity }} {{ $pack->quantity == 1 ? 'image' : '' }}
                    </button>
                @endforeach
            @endif
        </div>
    </div>
</div>