<!--========================== Banner Section Start ==========================-->
<?php
    $bannerContent = getSiteData('banner.content', true);
    $bannerFts     = App\Models\FileType::active()->get()->keyBy('slug');
    $bannerFtMap   = [
        'photo'        => ['icon' => 'ti ti-library-photo',  'label' => 'Photos'],
        'video'        => ['icon' => 'ti ti-video-plus',      'label' => 'Video'],
        '3d object'    => ['icon' => 'ti ti-rotate-3d',       'label' => '3D Objects'],
        'vector'       => ['icon' => 'ti ti-vector-bezier',   'label' => 'Vector'],
        'illustration' => ['icon' => 'ti ti-photo-pentagon',  'label' => 'Illustrations'],
        'ai-generated' => ['icon' => 'ti ti-sparkles',        'label' => 'AI Generated'],
    ];
    $imageTags  = App\Models\Image::approved()->orderByDesc('total_view')->take(10)->pluck('tags')->toArray();
    $bannerTags = !empty($imageTags) ? array_slice(array_unique(array_merge(...array_filter($imageTags))), 0,5) : [];
?>

<section class="banner-section">
    <style>
        .banner-section__bg { opacity: 1 !important; filter: brightness(1.3); }
        .banner-section__bg::after { display: none !important; }
        .banner-section { padding-bottom: 150px !important; }

        /* Banner form redesign */
        .banner-content__form {
            border-radius: 0 !important;
            border: none !important;
            overflow: visible !important;
            background: transparent !important;
            gap: 0 !important;
        }
        .banner-content__form:focus-within {
            border-color: transparent !important;
        }
        /* Type selector button */
        .banner-content__form .banner-content__select__btn {
            height: 48px;
            padding: 0 14px;
            font-size: 14px;
            font-weight: 500;
            color: #1a1a1a;
            background: #fff;
            border: none;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            flex-shrink: 0;
            margin-left: -8px;
        }
        /* Search input wrapper box */
        .banner-content__form .search-input-wrap {
            display: flex;
            align-items: center;
            border: none;
            border-radius: 6px;
            background: #fff;
            flex: 1.3;
            overflow: hidden;
            margin-left: -8px;
        }
        /* Search input */
        .banner-content__form .search-input {
            font-size: 15px !important;
            padding: 0 14px !important;
            height: 48px !important;
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            color: #1a1a1a;
        }
        /* Search button - red circle */
        .banner-content__form .search-btn {
            width: auto;
            height: 48px;
            min-width: 100px;
            padding: 0 20px !important;
            background: #e0291d !important;
            color: #fff !important;
            border-radius: 0 4px 4px 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem !important;
            flex-shrink: 0;
            gap: 8px;
        }
        .banner-content__form .search-btn:hover {
            background: #c0201a !important;
        }
        /* Search-by-image button */
        .banner-by-image-btn {
            display: none !important;
        }
        .banner-by-image-btn:hover {
            background: rgba(255,255,255,0.28);
        }
        /* Form wrapper flex row */
        .banner-form-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            max-width: 780px;
            margin: 0 auto;
        }
        .banner-form-wrap .banner-content__form {
            flex: 1;
        }
    </style>
    <div class="banner-section__bg bg-img" data-background-image="<?php echo e(getImage($activeThemeTrue . 'images/site/banner/' . $bannerContent?->data_info?->background_image, '1920x1280')); ?>"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxl-6 col-md-7">
                <div class="banner-content">
                    <h1 class="banner-content__title slide-to-left"><?php echo e(__($bannerContent?->data_info?->title)); ?></h1>
                    <div class="banner-form-wrap">
                        <form action="<?php echo e(route('all.assets')); ?>" class="banner-content__form searchViaForm" method="GET">
                            <div class="banner-content__select">
                                <button type="button" class="banner-content__select__btn">
                                    <span class="banner-content__select__btn__txt">
                                        <i class="ti ti-layout-grid"></i> <span class="btn-txt"><?php echo app('translator')->get('All images'); ?></span>
                                    </span>
                                    <i class="ti ti-chevron-down"></i>
                                </button>
                                <ul class="banner-content__select__list">
                                    
                                    <li>
                                        <input data-filter="library" type="radio" id="searchInAsset" name="data_type" value="assets" checked>
                                        <label for="searchInAsset"><i class="ti ti-layout-grid"></i> <?php echo app('translator')->get('All images'); ?></label>
                                    </li>
                                    
                                    <?php $__currentLoopData = $bannerFtMap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slug => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $bft = $bannerFts->get($slug) ?>
                                        <?php if($bft): ?>
                                            <li>
                                                <input data-filter="category" type="checkbox" id="bft-<?php echo e($bft->id); ?>" name="file_type_id" value="<?php echo e($bft->id); ?>">
                                                <label for="bft-<?php echo e($bft->id); ?>"><i class="<?php echo e($meta['icon']); ?>"></i> <?php echo e(__($meta['label'])); ?></label>
                                            </li>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                            <div class="search-input-wrap">
                                <input type="search" class="search-input" placeholder="<?php echo e(__($bannerContent?->data_info?->placeholder_text)); ?>" name="search_title" value="<?php echo e(old('search_title')); ?>">
                                <button class="search-btn" type="submit"><i class="ti ti-search"></i> <span class="btn-txt"><?php echo e(__($bannerContent?->data_info?->search_button_name)); ?></span></button>
                            </div>
                        </form>
                        <button type="button" class="banner-by-image-btn" onclick="document.getElementById('banner-image-upload').click()">
                            <i class="ti ti-camera"></i> <span><?php echo app('translator')->get('Search by image'); ?></span>
                        </button>
                        <input type="file" id="banner-image-upload" accept="image/*" style="display:none">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--========================== Banner Section End ==========================-->

<?php $__env->startPush('page-script'); ?>
<script>
(function($) {
    'use strict';

    // ===== Homepage banner dropdown: single-select, no navigation =====
    $(document).on('click', '.banner-content__select .banner-content__select__list > li', function(e) {
        if ($(this).hasClass('dropdown-divider')) return;
        e.preventDefault();

        var $li    = $(this);
        var $input = $li.find('input');
        if (!$input.length) return;

        // Uncheck all, check selected (single-select)
        $('.banner-content__select .banner-content__select__list input').prop('checked', false);
        $input.prop('checked', true);

        // Update button label/icon
        var $label  = $li.find('label');
        var iconCls = $label.find('i:first').attr('class') || 'ti ti-layout-grid';
        var txt     = $label.clone().find('i').remove().end().text().trim();
        $('.banner-content__select .banner-content__select__btn__txt')
            .html('<i class="' + iconCls + '"></i> <span class="btn-txt">' + txt + '</span>');

        // Close dropdown
        $('.banner-content__select .banner-content__select__list').removeClass('show');
    });

    // Stop main.js change handler from duplicating label update
    $(document).on('change', '.banner-content__select .banner-content__select__list input', function(e) {
        e.stopImmediatePropagation();
    });
    // ===== End banner dropdown =====
})(jQuery);
</script>
<?php $__env->stopPush(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/sections/banner.blade.php ENDPATH**/ ?>