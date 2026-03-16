@extends('admin.layouts.master')

    @section('master')
        <div class="col-12">
            <!-- Bulk Action Toolbar (Hidden by default) -->
            <div id="bulkActionToolbar" class="bulk-action-toolbar" style="display: none;">
                <div class="bulk-action-content">
                    <span id="selectedCount">0</span> asset(s) selected
                    <button type="button" id="bulkApproveBtn" class="btn btn--sm btn--success">
                        <i class="ti ti-check"></i> Approve Selected
                    </button>
                    <button type="button" id="clearSelectionBtn" class="btn btn--sm btn-outline--secondary">
                        <i class="ti ti-x"></i> Clear
                    </button>
                </div>
            </div>

            <div class="table-responsive scroll">
                <table class="table table--striped table-borderless table--responsive--sm">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>@lang('Name')</th>
                            <th>@lang('Category') | @lang('Filetype')</th>
                            <th>@lang('Author')</th>
                            <th>@lang('Likes')</th>
                            <th>@lang('Views')</th>
                            <th>@lang('Downloads')</th>
                            <th>@lang('Status')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assets as $asset)
                            <tr class="asset-row" data-asset-id="{{ $asset->id }}">
                                <td>
                                    <input type="checkbox" class="form-check-input asset-checkbox" value="{{ $asset->id }}" data-status="{{ $asset->status }}">
                                </td>
                                <td>
                                    <div class="table-card-with-image">
                                        <div class="table-card-with-image__img">
                                            <img src="{{ smartImageUrl($asset->thumb ?: $asset->image_name) }}" alt="Image">
                                        </div>
                                        <div class="table-card-with-image__content">
                                            <p class="fw-semibold" title="{{ __($asset->title) }}">{{ __(strLimit($asset->title, 15)) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td title="{{ __($asset->category->name ?? 'N/A') }}">
                                    <div>
                                        <p class="fw-semibold">{{ __(strLimit($asset->category->name ?? 'N/A', 15)) }}</p>
                                        <p>{{ __($asset->fileType->name ?? 'N/A') }}</p>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <p class="fw-semibold">{{ __($asset->user->author_name) }}</p>
                                        <p class="fw-semibold">
                                            <a href="{{ route('admin.user.details', $asset->user->id) }}"> <small>@</small>{{ $asset->user->username }}</a>
                                        </p>
                                    </div>
                                </td>
                                <td>{{ __($asset->total_like) }}</td>
                                <td>{{ __($asset->total_view) }}</td>
                                <td>{{ __($asset->total_download) }}</td>
                                <td>@php echo $asset->statusBadge; @endphp</td>
                                <td>
                                    <div>
                                        <a href="{{ route('admin.asset.detail', $asset->id) }}" class="btn btn--sm btn-outline--base editBtn">
                                            <i class="ti ti-info-square-rounded"></i> @lang('Details')
                                        </a>

                                        @if ($asset->is_featured)
                                            <button type="button" class="btn btn--sm btn--warning decisionBtn {{ $asset->status != ManageStatus::IMAGE_APPROVED ? 'disabled' : ''}}"
                                                data-question="@lang('Are you confirming to unfeature of this asset')?"
                                                data-action="{{ route('admin.asset.featured', $asset->id) }}"
                                                @if ($asset->status != ManageStatus::IMAGE_APPROVED) disabled @endif>
                                                <i class="ti ti-pinned-off"></i> @lang('Unfeature')
                                            </button>
                                        @else
                                            <button type="button" class="btn btn--sm btn--base decisionBtn {{ $asset->status != ManageStatus::IMAGE_APPROVED ? 'disabled' : ''}}"
                                                data-question="@lang('Are you confirming to feature of this asset')?"
                                                data-action="{{ route('admin.asset.featured', $asset->id) }}"
                                                @if ($asset->status != ManageStatus::IMAGE_APPROVED) disabled @endif>
                                                <i class="ti ti-flame"></i> @lang('Featur')
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            @include('partials.noData')
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($assets->hasPages())
                {{ paginateLinks($assets) }}
            @endif
        </div>

        <x-decisionModal />
    @endsection

    @push('breadcrumb')
        <x-searchForm placeholder="Search" />
    @endpush

    @push('page-style')
    <style>
        .bulk-action-toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #fff;
            padding: 12px 20px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bulk-action-content {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #374151;
            font-weight: 500;
            font-size: 14px;
        }

        .bulk-action-content #selectedCount {
            font-size: 16px;
            font-weight: 700;
            color: var(--base-color, #6366f1);
        }

        .asset-row.selected {
            background-color: #f0f9ff !important;
        }

        .form-check-input {
            cursor: pointer;
            width: 18px;
            height: 18px;
        }

        #selectAll {
            width: 20px;
            height: 20px;
        }
    </style>
    @endpush

    @push('page-script')
    <script>
        (function($) {
            'use strict';

            let selectedAssets = [];

            // Update toolbar visibility and count
            function updateToolbar() {
                const count = selectedAssets.length;
                $('#selectedCount').text(count);
                
                if (count > 0) {
                    $('#bulkActionToolbar').slideDown(200);
                } else {
                    $('#bulkActionToolbar').slideUp(200);
                }

                // Update "Select All" checkbox state
                const totalCheckboxes = $('.asset-checkbox').length;
                const checkedCheckboxes = $('.asset-checkbox:checked').length;
                $('#selectAll').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
            }

            // Handle individual checkbox change
            $(document).on('change', '.asset-checkbox', function() {
                const assetId = parseInt($(this).val());
                const row = $(this).closest('tr');

                if ($(this).is(':checked')) {
                    if (!selectedAssets.includes(assetId)) {
                        selectedAssets.push(assetId);
                    }
                    row.addClass('selected');
                } else {
                    selectedAssets = selectedAssets.filter(id => id !== assetId);
                    row.removeClass('selected');
                }

                updateToolbar();
            });

            // Handle "Select All" checkbox
            $(document).on('change', '#selectAll', function() {
                const isChecked = $(this).is(':checked');
                
                $('.asset-checkbox').each(function() {
                    const assetId = parseInt($(this).val());
                    const row = $(this).closest('tr');

                    $(this).prop('checked', isChecked);

                    if (isChecked) {
                        if (!selectedAssets.includes(assetId)) {
                            selectedAssets.push(assetId);
                        }
                        row.addClass('selected');
                    } else {
                        selectedAssets = selectedAssets.filter(id => id !== assetId);
                        row.removeClass('selected');
                    }
                });

                updateToolbar();
            });

            // Handle Clear Selection
            $(document).on('click', '#clearSelectionBtn', function() {
                selectedAssets = [];
                $('.asset-checkbox').prop('checked', false);
                $('.asset-row').removeClass('selected');
                $('#selectAll').prop('checked', false);
                updateToolbar();
            });

            // Handle Bulk Approve
            $(document).on('click', '#bulkApproveBtn', function() {
                if (selectedAssets.length === 0) {
                    alert('Please select at least one asset');
                    return;
                }

                if (!confirm(`Are you sure you want to approve ${selectedAssets.length} asset(s)?`)) {
                    return;
                }

                const btn = $(this);
                btn.prop('disabled', true).html('<i class="ti ti-loader"></i> Processing...');

                $.ajax({
                    url: '{{ route("admin.asset.bulk.approve") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        asset_ids: selectedAssets
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html('<i class="ti ti-check"></i> Approve Selected');
                        
                        let errorMsg = 'An error occurred';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        alert(errorMsg);
                    }
                });
            });

        })(jQuery);
    </script>
    @endpush
