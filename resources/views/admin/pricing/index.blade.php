@extends('admin.layouts.master')

@section('master')
<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Image Resolution Base Prices</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.pricing.resolutions.update') }}" method="POST">
                @csrf
                <div class="row g-3">
                    @foreach($resolutions as $resolution)
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">{{ $resolution->name }} Resolution Price ($)</label>
                            <input type="number" 
                                   name="prices[{{ $resolution->id }}]" 
                                   class="form-control" 
                                   value="{{ old('prices.'.$resolution->id, $resolution->base_price) }}" 
                                   step="0.01" 
                                   min="0.01" 
                                   required>
                            @error('prices.'.$resolution->id)
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn--primary">
                        <i class="ti ti-device-floppy"></i> Update Image Resolution Prices
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Video Resolution Prices</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.pricing.video-resolutions.update') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Resolution</th>
                                <th>Base Price ($)</th>
                                <th>Enhanced License Price ($)</th>
                                <th>Total with Enhanced ($)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($videoResolutions as $resolution)
                            <tr>
                                <td><strong>{{ $resolution->name }}</strong></td>
                                <td>
                                    <input type="number"
                                           name="video_resolutions[{{ $resolution->id }}][base_price]"
                                           class="form-control form-control-sm video-base-price"
                                           value="{{ old('video_resolutions.'.$resolution->id.'.base_price', $resolution->base_price) }}"
                                           step="0.01" min="0.01" required
                                           data-resolution-id="{{ $resolution->id }}"
                                           style="width:120px">
                                </td>
                                <td>
                                    <input type="number"
                                           name="video_resolutions[{{ $resolution->id }}][enhanced_license_price]"
                                           class="form-control form-control-sm video-enhanced-price"
                                           value="{{ old('video_resolutions.'.$resolution->id.'.enhanced_license_price', $resolution->enhanced_license_price) }}"
                                           step="0.01" min="0" required
                                           data-resolution-id="{{ $resolution->id }}"
                                           style="width:120px">
                                </td>
                                <td>
                                    <span class="video-total-{{ $resolution->id }} text-success fw-bold">
                                        ${{ number_format($resolution->base_price + $resolution->enhanced_license_price, 2) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn--primary">
                        <i class="ti ti-device-floppy"></i> Update Video Resolution Prices
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Enhanced License Fee</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.pricing.enhanced-fee.update') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Enhanced License Fee ($)</label>
                            <input type="number" 
                                   name="enhanced_license_fee" 
                                   class="form-control" 
                                   value="{{ old('enhanced_license_fee', $enhancedLicenseFee) }}" 
                                   step="0.01" 
                                   min="0.01" 
                                   required>
                            <small class="form-text text-muted">
                                This fee is added to the base price when customers select Enhanced License
                            </small>
                            @error('enhanced_license_fee')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn--primary">
                        <i class="ti ti-device-floppy"></i> Update Enhanced License Fee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Video Pack Pricing</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.pricing.video-packs.update') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pack</th>
                                <th>Qty</th>
                                <th>Price ($)</th>
                                <th>Per Video</th>
                                <th class="text-center">Active</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($videoPacks as $pack)
                            <tr>
                                <td><strong>{{ $pack->name }}</strong></td>
                                <td>{{ $pack->quantity }}</td>
                                <td>
                                    <input type="number"
                                           name="video_packs[{{ $pack->id }}][price]"
                                           class="form-control form-control-sm video-pack-price"
                                           value="{{ old('video_packs.'.$pack->id.'.price', $pack->price) }}"
                                           step="0.01" min="0.01" required
                                           data-qty="{{ $pack->quantity }}"
                                           style="width:100px">
                                </td>
                                <td>
                                    <span class="per-video-{{ $pack->id }} text-muted">
                                        ${{ number_format($pack->price / $pack->quantity, 2) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <input type="hidden"   name="video_packs[{{ $pack->id }}][is_active]" value="0">
                                    <input type="checkbox" name="video_packs[{{ $pack->id }}][is_active]" value="1"
                                           {{ $pack->is_active ? 'checked' : '' }}>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn--primary">
                        <i class="ti ti-device-floppy"></i> Update Video Pack Prices
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Image Pack Pricing</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.pricing.packs.update') }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pack</th>
                                <th>Qty</th>
                                <th>Price ($)</th>
                                <th>Per Image</th>
                                <th>Enhanced License Price ($) <small class="text-muted">(0 = no enhanced)</small></th>
                                <th class="text-center">Active</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($imagePacks as $pack)
                            <tr>
                                <td><strong>{{ $pack->name }}</strong></td>
                                <td>{{ $pack->quantity }}</td>
                                <td>
                                    <input type="number"
                                           name="packs[{{ $pack->id }}][price]"
                                           class="form-control form-control-sm pack-price"
                                           value="{{ old('packs.'.$pack->id.'.price', $pack->price) }}"
                                           step="0.01" min="0.01" required
                                           data-qty="{{ $pack->quantity }}"
                                           style="width:100px">
                                </td>
                                <td>
                                    <span class="per-image-{{ $pack->id }} text-muted">
                                        ${{ number_format($pack->price / $pack->quantity, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <input type="number"
                                           name="packs[{{ $pack->id }}][enhanced_license_price]"
                                           class="form-control form-control-sm"
                                           value="{{ old('packs.'.$pack->id.'.enhanced_license_price', $pack->enhanced_license_price) }}"
                                           step="0.01" min="0" required
                                           style="width:100px">
                                </td>
                                <td class="text-center">
                                    <input type="hidden"   name="packs[{{ $pack->id }}][is_active]" value="0">
                                    <input type="checkbox" name="packs[{{ $pack->id }}][is_active]" value="1"
                                           {{ $pack->is_active ? 'checked' : '' }}>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn--primary">
                        <i class="ti ti-device-floppy"></i> Update Pack Prices
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Pricing Information</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <h6 class="alert-heading">How Pricing Works:</h6>
                <ul class="mb-0">
                    <li><strong>Base Price:</strong> Each resolution (SD, HD, 4K) has its own base price</li>
                    <li><strong>Standard License:</strong> Included in the base price</li>
                    <li><strong>Enhanced License:</strong> Optional upgrade that adds ${{ number_format($enhancedLicenseFee, 2) }} to any resolution</li>
                    <li><strong>Total Price:</strong> Base Price + Enhanced License Fee (if selected)</li>
                </ul>
            </div>
            
            <h6 class="mt-3">Example Calculations:</h6>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Resolution</th>
                        <th>Base Price</th>
                        <th>With Enhanced License</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($resolutions as $resolution)
                    <tr>
                        <td>{{ $resolution->name }}</td>
                        <td>${{ number_format($resolution->base_price, 2) }}</td>
                        <td>${{ number_format($resolution->base_price + $enhancedLicenseFee, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('page-script')
<script>
    // Image pack price calculation
    document.querySelectorAll('.pack-price').forEach(function(input) {
        input.addEventListener('input', function() {
            var qty  = parseFloat(this.dataset.qty) || 1;
            var price = parseFloat(this.value) || 0;
            var row  = this.closest('tr');
            var span = row.querySelector('[class^="per-image-"]');
            if (span) span.textContent = '$' + (price / qty).toFixed(2);
        });
    });

    // Video pack price calculation
    document.querySelectorAll('.video-pack-price').forEach(function(input) {
        input.addEventListener('input', function() {
            var qty  = parseFloat(this.dataset.qty) || 1;
            var price = parseFloat(this.value) || 0;
            var row  = this.closest('tr');
            var span = row.querySelector('[class^="per-video-"]');
            if (span) span.textContent = '$' + (price / qty).toFixed(2);
        });
    });

    // Video resolution total calculation
    document.querySelectorAll('.video-base-price, .video-enhanced-price').forEach(function(input) {
        input.addEventListener('input', function() {
            var resolutionId = this.dataset.resolutionId;
            var row = this.closest('tr');
            var basePrice = parseFloat(row.querySelector('.video-base-price').value) || 0;
            var enhancedPrice = parseFloat(row.querySelector('.video-enhanced-price').value) || 0;
            var totalSpan = row.querySelector('.video-total-' + resolutionId);
            if (totalSpan) {
                totalSpan.textContent = '$' + (basePrice + enhancedPrice).toFixed(2);
            }
        });
    });
</script>
@endpush
