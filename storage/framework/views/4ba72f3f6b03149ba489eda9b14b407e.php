<?php $__env->startPush('page-style'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/asset-detail-spacing.css')); ?>">
<style>
/* Masonry Layout - Pinterest Style */
.product__row {
    position: relative;
}

.product__card {
    margin-bottom: 0 !important;
    position: relative;
}

.product__card__thumb {
    display: block;
    width: 100%;
}

.product__card__thumb img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 8px;
}

/* Video Duration Badge - Top Left Corner */
.product__card__video-duration {
    position: absolute;
    top: 8px;
    left: 8px;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    z-index: 10;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.product__card__video-duration i {
    font-size: 14px;
}

/* Ensure video duration badge is visible on hover */
.product__card:hover .product__card__video-duration {
    background: rgba(0, 0, 0, 0.9);
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('frontend'); ?>
    <div class="header-search hs-v2">
            <div class="container-fluid">
                <div class="hs-v2__wrap">

                    <!-- Filter toggle (unique to allAssets) -->
                    <button class="btn btn--sm btn-outline--secondary search-result__sidebar-toggler" style="flex-shrink:0">
                        <i class="ti ti-adjustments-horizontal"></i> <span class="btn-txt"><?php echo app('translator')->get('Filter'); ?></span>
                    </button>

                    <form class="hs-v2__bar searchForm" method="GET" action="<?php echo e(route('all.assets')); ?>">

                        <!-- Left: type selector -->
                        <div class="hs-v2__type banner-content__select">
                            <?php
                                $allFts2 = App\Models\FileType::active()->get()->keyBy('slug');
                                $ftMap2  = [
                                    'photo'          => ['icon' => 'ti ti-library-photo',   'label' => 'Photos'],
                                    'video'          => ['icon' => 'ti ti-video-plus',       'label' => 'Video'],
                                    '3d object'      => ['icon' => 'ti ti-rotate-3d',        'label' => '3D Objects'],
                                    'vector'         => ['icon' => 'ti ti-vector-bezier',    'label' => 'Vector'],
                                    'illustration'   => ['icon' => 'ti ti-photo-pentagon',   'label' => 'Illustrations'],
                                    'ai-generated'   => ['icon' => 'ti ti-sparkles',         'label' => 'AI Generated'],
                                ];
                                // Determine initial button label/icon
                                $activeBtnLabel = __('All images');
                                $activeBtnIcon  = 'ti ti-layout-grid';
                                if (request('file_type_id')) {
                                    foreach ($ftMap2 as $slug => $meta) {
                                        $ftCheck = $allFts2->get($slug);
                                        if ($ftCheck && $ftCheck->id == request('file_type_id')) {
                                            $activeBtnLabel = __($meta['label']);
                                            $activeBtnIcon  = $meta['icon'];
                                            break;
                                        }
                                    }
                                }
                            ?>
                            <button type="button" class="hs-v2__type-btn banner-content__select__btn">
                                <span class="hs-v2__type-label banner-content__select__btn__txt">
                                    <i class="<?php echo e($activeBtnIcon); ?>"></i> <span class="btn-txt"><?php echo e($activeBtnLabel); ?></span>
                                </span>
                                <i class="ti ti-chevron-down hs-v2__chevron"></i>
                            </button>
                            <ul class="banner-content__select__list">
                                
                                <li>
                                    <input data-filter="library" type="radio" id="searchInAsset2" name="data_type" value="assets"
                                        <?php echo e(!request('file_type_id') ? 'checked' : ''); ?>>
                                    <label for="searchInAsset2"><i class="ti ti-layout-grid"></i> <?php echo app('translator')->get('All images'); ?></label>
                                </li>

                                
                                <?php $__currentLoopData = $ftMap2; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slug => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $ft2 = $allFts2->get($slug) ?>
                                    <?php if($ft2): ?>
                                        <li>
                                            <input data-filter="category" type="checkbox" id="ft2-<?php echo e($ft2->id); ?>" name="file_type_id" value="<?php echo e($ft2->id); ?>"
                                                <?php echo e(request('file_type_id') == $ft2->id ? 'checked' : ''); ?>>
                                            <label for="ft2-<?php echo e($ft2->id); ?>"><i class="<?php echo e($meta['icon']); ?>"></i> <?php echo e(__($meta['label'])); ?></label>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                            </ul>
                        </div>

                        <!-- Divider -->
                        <div class="hs-v2__divider"></div>

                        <!-- Centre: search input -->
                        <input type="search" class="hs-v2__input" name="search_by_title" value="<?php echo e(request('search_title') ?? ''); ?>" placeholder="<?php echo app('translator')->get('Search for photos'); ?>" autocomplete="off">

                        <!-- Right: red search button -->
                        <button type="submit" class="hs-v2__submit">
                            <i class="ti ti-search"></i>
                        </button>
                    </form>

                    <!-- Search by image -->
                    <button type="button" class="hs-v2__by-image" onclick="document.getElementById('hs-image-upload2').click()">
                        <i class="ti ti-camera"></i>
                        <span><?php echo app('translator')->get('Search by image'); ?></span>
                    </button>
                    <input type="file" id="hs-image-upload2" accept="image/*" style="display:none">

                </div>
            </div>
        </div>
    <section class="search-result">
        <div class="search-result__sidebar">
            <button class="search-result__sidebar__close"></button>
            <div class="search-result__sidebar__inner">
                <div class="search-result__sidebar__header">
                    <h3 class="search-result__sidebar__title"><i class="ti ti-adjustments-horizontal"></i> <?php echo app('translator')->get('Filters'); ?></h3>
                    <button class="clear-filter clearFilterBtn"><i class="ti ti-x"></i> <?php echo app('translator')->get('Clear'); ?></button>
                </div>
                <?php if($assetTypes->isNotEmpty()): ?>
                    <div class="search-result__card">
                        <a role="button" class="search-result__card__header opened"><i class="ti ti-triangle-square-circle"></i> <?php echo app('translator')->get('Asset type'); ?></a>
                        <div class="search-result__card__body">
                            <div class="btn-box d-flex flex-wrap gap-2">
                                <span role="button" class="search-result__filter-btn searchByFileType d-flex align-items-center justify-content-center <?php if(!request('file_type_id')): ?> active <?php endif; ?>" style="white-space: nowrap;">
                                    <i class="ti ti-triangle-square-circle" style="margin-right: 4px;"></i> <?php echo app('translator')->get('All Assets'); ?>
                                </span>

                                <?php $__currentLoopData = $assetTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assetType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span role="button" class="search-result__filter-btn searchByFileType d-flex align-items-center justify-content-center <?php if(request('file_type_id') == $assetType->id): ?> active <?php endif; ?>"
                                        data-file_type_id="<?php echo e($assetType->id); ?>"
                                        data-extensions='<?php echo json_encode($assetType->supported_file_extension ?? [], 15, 512) ?>' style="white-space: nowrap;">
                                        <?php echo str_replace('<i', '<i style="margin-right: 4px;"', $assetType->icon); ?> <?php echo e(__(ucfirst($assetType->name))); ?>

                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>    
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="search-result__card">
                    <a role="button" class="search-result__card__header opened"><i class="ti ti-menu-order"></i> <?php echo app('translator')->get('Sort by'); ?></a>
                    <div class="search-result__card__body">
                        <div class="btn-box d-flex flex-wrap gap-2">
                            <span role="button" class="search-result__filter-btn searchBySort d-flex align-items-center justify-content-center <?php if(!request()->sort): ?> active <?php endif; ?>" style="white-space: nowrap;"><i class="ti ti-new-section" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Recent'); ?></span>
                            <span role="button" class="search-result__filter-btn searchBySort d-flex align-items-center justify-content-center <?php if(request()->sort == 'old'): ?> active <?php endif; ?>" data-sort="old" style="white-space: nowrap;"><i class="ti ti-old" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Old'); ?></span>
                            <span role="button" class="search-result__filter-btn searchBySort d-flex align-items-center justify-content-center <?php if(request()->sort == 'popular'): ?> active <?php endif; ?>" data-sort="popular" style="white-space: nowrap;"><i class="ti ti-trending-up" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Popular'); ?></span>
                            <span role="button" class="search-result__filter-btn searchBySort d-flex align-items-center justify-content-center <?php if(request()->sort == 'featured'): ?> active <?php endif; ?>" data-sort="featured" style="white-space: nowrap;"><i class="ti ti-sun-high" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Featured'); ?></span>
                            <span role="button" class="search-result__filter-btn searchBySort d-flex align-items-center justify-content-center <?php if(request()->sort == 'download'): ?> active <?php endif; ?>" data-sort="download" style="white-space: nowrap;"><i class="ti ti-file-download" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Most Download'); ?></span>
                        </div>
                    </div>
                </div>
                <?php if($colors->isNotEmpty()): ?>
                    <div class="search-result__card">
                        <a role="button" class="search-result__card__header opened"><i class="ti ti-palette"></i> <?php echo app('translator')->get('Colors'); ?></a>
                        <div class="search-result__card__body">
                            <div class="btn-box d-flex flex-wrap gap-2">
                                <span role="button" class="search-result__color-filter-btn deselect-color searchByColor" title="<?php echo app('translator')->get('All'); ?>"></span>
                                <?php $__currentLoopData = $colors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span role="button" class="search-result__color-filter-btn searchByColor" data-filter-color="<?php echo e($color->code); ?>" title="<?php echo e(__($color->name)); ?>"></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="search-result__card">
                    <a role="button" class="search-result__card__header opened"><i class="ti ti-crown"></i> <?php echo app('translator')->get('License'); ?></a>
                    <div class="search-result__card__body">
                        <div class="btn-box d-flex flex-wrap gap-2">
                            <span role="button" class="search-result__filter-btn searchByLicense d-flex align-items-center justify-content-center <?php if(!request()->license): ?> active <?php endif; ?>" style="white-space: nowrap;"><i class="ti ti-menu-2" style="margin-right: 4px;"></i> <?php echo app('translator')->get('All'); ?></span>
                            <span role="button" class="search-result__filter-btn searchByLicense d-flex align-items-center justify-content-center <?php if(request()->license == 'premium'): ?> active <?php endif; ?>" data-license="premium" style="white-space: nowrap;"><i class="ti ti-crown text--warning" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Premium'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="search-result__card">
                    <a role="button" class="search-result__card__header opened"><i class="ti ti-calendar-month"></i> <?php echo app('translator')->get('Publish date'); ?></a>
                    <div class="search-result__card__body">
                        <div class="btn-box d-flex flex-wrap gap-2">
                            <span role="button" class="search-result__filter-btn searchByPublish d-flex align-items-center justify-content-center <?php if(!request()->publish): ?> active <?php endif; ?>" style="white-space: nowrap;"><?php echo app('translator')->get('All Time'); ?></span>
                            <span role="button" class="search-result__filter-btn searchByPublish d-flex align-items-center justify-content-center" data-publish="3" style="white-space: nowrap;"><?php echo app('translator')->get('Last 3 months'); ?></span>
                            <span role="button" class="search-result__filter-btn searchByPublish d-flex align-items-center justify-content-center" data-publish="6" style="white-space: nowrap;"><?php echo app('translator')->get('Last 6 months'); ?></span>
                            <span role="button" class="search-result__filter-btn searchByPublish d-flex align-items-center justify-content-center" data-publish="1" style="white-space: nowrap;"><?php echo app('translator')->get('Last year'); ?></span>
                        </div>
                    </div>
                </div>
                <?php if(!empty($fileTypes)): ?>
                    <div class="search-result__card">
                        <a role="button" class="search-result__card__header opened"><i class="ti ti-file"></i> <?php echo app('translator')->get('Extentions'); ?></a>
                        <div class="search-result__card__body">
                            <div class="btn-box d-flex flex-wrap gap-2">
                                <span role="button" class="search-result__filter-btn searchByExtension d-flex align-items-center justify-content-center <?php if(!request()->extension): ?> active <?php endif; ?>" style="white-space: nowrap;"><?php echo app('translator')->get('All'); ?></span> 

                                <?php $__currentLoopData = $fileTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fileType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span role="button" class="search-result__filter-btn searchByExtension d-flex align-items-center justify-content-center" data-file_type="<?php echo e($fileType); ?>" style="white-space: nowrap;"><?php echo e(strtoupper($fileType)); ?></span>                                
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="search-result__card">
                    <a role="button" class="search-result__card__header opened"><i class="ti ti-rotate-rectangle"></i> <?php echo app('translator')->get('Orientation'); ?></a>
                    <div class="search-result__card__body">
                        <div class="btn-box d-flex flex-wrap gap-2">
                            <span role="button" class="search-result__filter-btn searchByOrientation d-flex align-items-center justify-content-center <?php if(!request()->shape): ?> active <?php endif; ?>" data-shape="horizontal" style="white-space: nowrap;"><i class="ti ti-menu-2" style="margin-right: 4px;"></i> <?php echo app('translator')->get('All'); ?></span>
                            <span role="button" class="search-result__filter-btn searchByOrientation d-flex align-items-center justify-content-center" data-shape="horizontal" style="white-space: nowrap;"><i class="ti ti-crop-landscape" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Horizontal'); ?></span>
                            <span role="button" class="search-result__filter-btn searchByOrientation d-flex align-items-center justify-content-center" data-shape="vertical" style="white-space: nowrap;"><i class="ti ti-crop-portrait" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Vertical'); ?></span>
                            <span role="button" class="search-result__filter-btn searchByOrientation d-flex align-items-center justify-content-center" data-shape="square" style="white-space: nowrap;"><i class="ti ti-crop-1-1" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Square'); ?></span>
                            <span role="button" class="search-result__filter-btn searchByOrientation d-flex align-items-center justify-content-center" data-shape="panoramic" style="white-space: nowrap;"><i class="ti ti-crop-16-9" style="margin-right: 4px;"></i> <?php echo app('translator')->get('Panoramic'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="search-result__items">
            <div class="search-result__guide">
                <div class="search-result__guide__nav">
                    <button class="search-result__guide__nav__btn" id="searchGuideLeftArrow" disabled><i class="ti ti-chevron-left"></i></button>
                    <button class="search-result__guide__nav__btn" id="searchGuideRightArrow"><i class="ti ti-chevron-right"></i></button>
                </div>
                <div class="search-result__guide__list">
                    <ul>
                        <li><a role="button" class="searchByCategory <?php if(!request('category_id')): ?> search-result__guide__type <?php endif; ?>">
                            <i class="ti ti-search"></i> <?php echo app('translator')->get('All Categories'); ?></a>
                        </li>

                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a role="button" class="searchByCategory <?php if(request('category_id') && request('category_id') == $category->id): ?> search-result__guide__type <?php else: ?> search-result__guide__search <?php endif; ?>" data-category_id="<?php echo e($category->id); ?>"><i class="ti ti-search"></i> <?php echo e(__(ucfirst($category->name))); ?></a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>

            <div class="product">
                <div class="product__nav">
                    <span role="button" class="product__nav__link searchByDataType <?php if( (!request('data_type')) || (request('data_type') == 'assets')): ?> active <?php endif; ?>" data-data_type="assets"><i class="ti ti-library-photo"></i> <?php echo app('translator')->get('Assets'); ?> <span class="assetsCount"><?php if($isAssetOrCollectionAssets == 'allAssets'): ?>(<?php echo e(formatNumber($assetsCount)); ?>) <?php endif; ?></span></span>

                    <span role="button" class="product__nav__link searchByDataType <?php if(request('data_type') == 'collections'): ?> active <?php endif; ?>" data-data_type="collections"><i class="ti ti-copy-plus"></i> <?php echo app('translator')->get('Collections'); ?> <span class="collectedAssetsCount"><?php if($isAssetOrCollectionAssets == 'collectedAssets'): ?>(<?php echo e(formatNumber($assetsCount)); ?>) <?php endif; ?></span></span>
                </div>
                <div id="allAssetsDiv">
                    <?php echo $__env->make($activeTheme . 'ajax.assets', ['assets' => $assets, 'user' => $user], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

            <?php echo $__env->make($activeTheme . 'partials.ads', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-script'); ?>
    <script>
        (function($) {
            'use strict';

            $('.clearFilterBtn').on('click', function() {
                let url = '<?php echo e(route('all.assets')); ?>';
                window.location.href = `${url}`;
            });

            // ===== Filter extensions by selected file type =====
            function filterExtensionsByFileType(extensions) {
                var $extSection = $('.searchByExtension');
                if (!extensions || !extensions.length) {
                    // Show all
                    $extSection.show();
                    return;
                }
                // Normalize: strip leading dot, lowercase
                var normalised = extensions.map(function(e) { return e.replace(/^\./, '').toLowerCase(); });
                $extSection.each(function() {
                    var ext = ($(this).data('file_type') || '').toLowerCase();
                    if (!ext) {
                        // The "All" button — always visible
                        $(this).show();
                    } else {
                        $(this).toggle(normalised.indexOf(ext) !== -1);
                    }
                });
            }

            // ===== Type-selector dropdown: single-select + AJAX filter =====
            $(document).on('click', '.hs-v2__type .banner-content__select__list > li', function(e) {
                // Skip dividers
                if ($(this).hasClass('dropdown-divider')) return;

                // Prevent label from toggling input natively
                e.preventDefault();

                var $li    = $(this);
                var $input = $li.find('input');
                if (!$input.length) return;

                // --- Single-select: uncheck everything else ---
                $('.hs-v2__type .banner-content__select__list input').prop('checked', false);
                $input.prop('checked', true);

                // --- Update button label/icon ---
                var $label   = $li.find('label');
                var iconCls  = $label.find('i:first').attr('class') || 'ti ti-layout-grid';
                var labelTxt = $label.clone().find('i').remove().end().text().trim();
                $('.hs-v2__type .banner-content__select__btn__txt')
                    .html('<i class="' + iconCls + '"></i> <span class="btn-txt">' + labelTxt + '</span>');

                // --- Close dropdown ---
                $('.hs-v2__type .banner-content__select__list').removeClass('show');

                // --- Trigger AJAX via matching sidebar button ---
                var filterType = $input.data('filter');
                if (filterType === 'library') {
                    // "All images" → clear file_type filter
                    filterExtensionsByFileType([]);
                    $('.searchByFileType:not([data-file_type_id])').first().trigger('click');
                } else {
                    var ftId = $input.val();
                    var $sb  = $('.searchByFileType[data-file_type_id="' + ftId + '"]');
                    if ($sb.length) {
                        var exts = $sb.data('extensions') || [];
                        filterExtensionsByFileType(exts);
                        $sb.trigger('click');
                    }
                }
            });

            // Also filter extensions when sidebar file type button is clicked directly
            $(document).on('click', '.searchByFileType', function() {
                var exts = $(this).data('extensions') || [];
                filterExtensionsByFileType(exts);
            });

            // Stop native change event from main.js running on these inputs
            // (we handle everything via the click handler above)
            $(document).on('change', '.hs-v2__type .banner-content__select__list input', function(e) {
                e.stopImmediatePropagation();
            });
            // ===== End type-selector =====

        })(jQuery);
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make($activeTheme . 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/page/allAssets.blade.php ENDPATH**/ ?>