    <?php $__env->startSection('master'); ?>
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
                            <th><?php echo app('translator')->get('Name'); ?></th>
                            <th><?php echo app('translator')->get('Category'); ?> | <?php echo app('translator')->get('Filetype'); ?></th>
                            <th><?php echo app('translator')->get('Author'); ?></th>
                            <th><?php echo app('translator')->get('Likes'); ?></th>
                            <th><?php echo app('translator')->get('Views'); ?></th>
                            <th><?php echo app('translator')->get('Downloads'); ?></th>
                            <th><?php echo app('translator')->get('Status'); ?></th>
                            <th><?php echo app('translator')->get('Action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="asset-row" data-asset-id="<?php echo e($asset->id); ?>">
                                <td>
                                    <input type="checkbox" class="form-check-input asset-checkbox" value="<?php echo e($asset->id); ?>" data-status="<?php echo e($asset->status); ?>">
                                </td>
                                <td>
                                    <div class="table-card-with-image">
                                        <div class="table-card-with-image__img">
                                            <img src="<?php echo e(smartImageUrl($asset->thumb ?: $asset->image_name)); ?>" alt="Image">
                                        </div>
                                        <div class="table-card-with-image__content">
                                            <p class="fw-semibold" title="<?php echo e(__($asset->title)); ?>"><?php echo e(__(strLimit($asset->title, 15))); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td title="<?php echo e(__($asset->category->name ?? 'N/A')); ?>">
                                    <div>
                                        <p class="fw-semibold"><?php echo e(__(strLimit($asset->category->name ?? 'N/A', 15))); ?></p>
                                        <p><?php echo e(__($asset->fileType->name ?? 'N/A')); ?></p>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <p class="fw-semibold"><?php echo e(__($asset->user->author_name)); ?></p>
                                        <p class="fw-semibold">
                                            <a href="<?php echo e(route('admin.user.details', $asset->user->id)); ?>"> <small>@</small><?php echo e($asset->user->username); ?></a>
                                        </p>
                                    </div>
                                </td>
                                <td><?php echo e(__($asset->total_like)); ?></td>
                                <td><?php echo e(__($asset->total_view)); ?></td>
                                <td><?php echo e(__($asset->total_download)); ?></td>
                                <td><?php echo $asset->statusBadge; ?></td>
                                <td>
                                    <div>
                                        <a href="<?php echo e(route('admin.asset.detail', $asset->id)); ?>" class="btn btn--sm btn-outline--base editBtn">
                                            <i class="ti ti-info-square-rounded"></i> <?php echo app('translator')->get('Details'); ?>
                                        </a>

                                        <?php if($asset->is_featured): ?>
                                            <button type="button" class="btn btn--sm btn--warning decisionBtn <?php echo e($asset->status != ManageStatus::IMAGE_APPROVED ? 'disabled' : ''); ?>"
                                                data-question="<?php echo app('translator')->get('Are you confirming to unfeature of this asset'); ?>?"
                                                data-action="<?php echo e(route('admin.asset.featured', $asset->id)); ?>"
                                                <?php if($asset->status != ManageStatus::IMAGE_APPROVED): ?> disabled <?php endif; ?>>
                                                <i class="ti ti-pinned-off"></i> <?php echo app('translator')->get('Unfeature'); ?>
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="btn btn--sm btn--base decisionBtn <?php echo e($asset->status != ManageStatus::IMAGE_APPROVED ? 'disabled' : ''); ?>"
                                                data-question="<?php echo app('translator')->get('Are you confirming to feature of this asset'); ?>?"
                                                data-action="<?php echo e(route('admin.asset.featured', $asset->id)); ?>"
                                                <?php if($asset->status != ManageStatus::IMAGE_APPROVED): ?> disabled <?php endif; ?>>
                                                <i class="ti ti-flame"></i> <?php echo app('translator')->get('Featur'); ?>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <?php echo $__env->make('partials.noData', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($assets->hasPages()): ?>
                <?php echo e(paginateLinks($assets)); ?>

            <?php endif; ?>
        </div>

        <?php if (isset($component)) { $__componentOriginal951fd3b0438967d6de05c34ae029981f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal951fd3b0438967d6de05c34ae029981f = $attributes; } ?>
<?php $component = App\View\Components\DecisionModal::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('decisionModal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\DecisionModal::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal951fd3b0438967d6de05c34ae029981f)): ?>
<?php $attributes = $__attributesOriginal951fd3b0438967d6de05c34ae029981f; ?>
<?php unset($__attributesOriginal951fd3b0438967d6de05c34ae029981f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal951fd3b0438967d6de05c34ae029981f)): ?>
<?php $component = $__componentOriginal951fd3b0438967d6de05c34ae029981f; ?>
<?php unset($__componentOriginal951fd3b0438967d6de05c34ae029981f); ?>
<?php endif; ?>
    <?php $__env->stopSection(); ?>

    <?php $__env->startPush('breadcrumb'); ?>
        <?php if (isset($component)) { $__componentOriginal544536d57896589479704f53a6577b7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal544536d57896589479704f53a6577b7c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.searchForm','data' => ['placeholder' => 'Search']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('searchForm'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['placeholder' => 'Search']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal544536d57896589479704f53a6577b7c)): ?>
<?php $attributes = $__attributesOriginal544536d57896589479704f53a6577b7c; ?>
<?php unset($__attributesOriginal544536d57896589479704f53a6577b7c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal544536d57896589479704f53a6577b7c)): ?>
<?php $component = $__componentOriginal544536d57896589479704f53a6577b7c; ?>
<?php unset($__componentOriginal544536d57896589479704f53a6577b7c); ?>
<?php endif; ?>
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('page-style'); ?>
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
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('page-script'); ?>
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
                    url: '<?php echo e(route("admin.asset.bulk.approve")); ?>',
                    method: 'POST',
                    data: {
                        _token: '<?php echo e(csrf_token()); ?>',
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
    <?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/admin/asset/index.blade.php ENDPATH**/ ?>