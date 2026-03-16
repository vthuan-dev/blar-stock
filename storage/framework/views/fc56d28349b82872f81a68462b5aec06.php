<?php $__env->startPush('page-style'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/video-pricing.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/video-pack-fix.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/subscription-resolution-upgrade.css')); ?>">
<?php $__env->stopPush(); ?>



<?php $__env->startPush('page-style'); ?>
     <link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/download-pack.css')); ?>">
     <link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/layout-v2.css')); ?>">
     <link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/asset-detail-spacing.css')); ?>">
     <style>
          /* ===== MASONRY LAYOUT (COMMENTED OUT) ===== */
          /*
          .asset-card {
               border-radius: 0 !important;
               padding: 0 !important;
               padding-bottom: 0 !important;
          }

          .asset-card__thumb {
               border-radius: 0 !important;
               margin-bottom: 0 !important;
          }

          .collection__card__thumb__inner {
               grid-gap: 0px !important;
          }

          .author-masonry-section {
               padding: 0 !important;
               margin-top: 20px !important;
               margin-bottom: 40px !important;
          }

          .author-masonry-section>div {
               padding: 0 !important;
               margin-top: 0 !important;
               margin-bottom: 0 !important;
               gap: 0 !important;
          }

          .author-masonry-grid {
               display: grid !important;
               grid-template-columns: repeat(3, 1fr) !important;
               grid-auto-rows: 1px !important;
               gap: 8px !important;
               margin: 0 auto !important;
               padding: 0 !important;
               max-width: 900px !important;
          }

          .author-masonry-item {
               display: block !important;
               width: 100% !important;
               padding: 0 !important;
               margin: 0 !important;
               border-radius: 0 !important;
               overflow: hidden;
               position: relative;
               transition: transform 0.2s;
          }

          .author-masonry-item:hover {
               transform: scale(1.02);
               z-index: 10;
          }

          .author-masonry-item__thumb {
               display: block;
               width: 100%;
               position: relative;
               line-height: 0;
          }

          .author-masonry-item__thumb img {
               width: 100%;
               height: auto;
               display: block;
               object-fit: cover;
               vertical-align: top;
               border-radius: 0;
          }

          .author-masonry-item__thumb {
               border-radius: 0 !important;
               margin: 0 !important;
               padding: 0 !important;
          }

          .author-masonry-item__thumb img {
               border-radius: 0 !important;
               display: block !important;
               margin: 0 !important;
          }
          */
          /* ===== END MASONRY LAYOUT ===== */

          /* ===== SIMPLE GRID LAYOUT ===== */
          .author-masonry-section {
               padding: 0 !important;
               margin-top: 20px !important;
               margin-bottom: 40px !important;
          }

          .author-masonry-grid {
               display: grid !important;
               grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
               gap: 12px !important;
               column-gap: 12px !important;
               row-gap: 12px !important;
               margin: 0 !important;
               padding: 0 !important;
               max-width: 1180px !important;
          }

          /* Nới riêng grid bên trong author-masonry sang phải */
          .author-masonry-section .author-masonry-grid {
               max-width: none !important;
               width: calc(100% + 100px) !important;
               margin-left: 12px !important;
               margin-right: -112px !important;
          }

          .author-masonry-item {
               display: block !important;
               width: 100% !important;
               padding: 0 !important;
               margin: 0 !important;
               overflow: hidden;
               position: relative;
               transition: transform 0.2s;
               aspect-ratio: 16 / 9;
          }

          .author-masonry-item:hover {
               transform: scale(1.02);
               z-index: 10;
          }

          .author-masonry-item__thumb {
               display: block;
               width: 100%;
               height: 100%;
               position: relative;
               overflow: hidden;
          }

          .author-masonry-item__thumb img {
               width: 100%;
               height: 100%;
               object-fit: cover;
               display: block;
          }
          /* ===== END SIMPLE GRID LAYOUT ===== */

          .container.py-60 {
               padding-top: 30px !important;
               padding-bottom: 30px !important;
          }

          .product-detail-main-row {
               margin-top: 30px !important;
               margin-bottom: 10px !important;
               padding-bottom: 0 !important;
               justify-content: center !important;
               margin-left: auto !important;
               margin-right: auto !important;
               max-width: 1180px !important;
          }

          /* Restore Bootstrap g-4 gutters for product detail columns
             (overridden globally by masonry-tight.css) */
          .product-detail-main-row > [class*='col-'] {
               padding-left: 0.75rem !important;
               padding-right: 0.75rem !important;
          }

          /* Shift left column slightly to the left */
          .product-detail-main-row > .col-xl-7.col-lg-6 {
               margin-left: -20px !important;
          }

          .related-product {
               padding: 0 !important;
               margin: 0 !important;
          }

          /* Căn 2 section: đẩy sang trái và nới rộng thêm để khung ảnh phủ trái tốt hơn */
          .similar-assets-section,
          .author-masonry-section {
               margin-top: 40px !important;
               max-width: none !important;
               width: calc(1180px + 200px) !important;
               margin-left: calc((100vw - 1180px) / 2 - 200px) !important;
               margin-right: 0 !important;
          }

          /* Similar Assets: kéo sang phải nhẹ để bớt tràn lề trái */
          .similar-assets-section {
               width: calc(1180px + 213px) !important;
               margin-left: calc((100vw - 1180px) / 2 - 165px) !important;
          }

          /* Author masonry section: dịch sang phải nhẹ */
          .author-masonry-section {
               margin-left: calc((100vw - 1180px) / 2 - 165px) !important;
          }

          .related-product.pb-0.border-bottom-0.author-masonry-section,
          .related-product.pb-0.border-bottom-0 {
               padding: 0 !important;
               gap: 0 !important;
          }

          .related-product__title {
               margin-bottom: 20px !important;
               font-size: 24px;
               font-weight: 600;
          }

          .similar-assets-main-title {
               margin-left: 0;
          }

          /* Similar assets: 2 rows layout (3 items top, 3 items bottom) */
          .similar-assets-section .related-product__slider.related-product-scroll {
               margin-bottom: 0 !important;
               overflow: visible !important;
               width: calc(100% + 100px) !important;
               margin-right: -100px !important;
          }

          .similar-assets-section .related-product__slider.related-product-scroll ul {
               width: 100% !important;
               display: grid !important;
               grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
               gap: 12px !important;
               margin: 0 !important;
               margin-bottom: 0 !important;
               padding: 0 !important;
          }

          .similar-assets-section .related-product__slider.related-product-scroll li {
               width: 100% !important;
          }

          .similar-assets-section .related-product__slider.related-product-scroll .product__card {
               width: 100% !important;
               max-width: 100% !important;
               height: 260px !important;
               box-shadow: none !important;
               overflow: hidden !important;
          }

          .similar-assets-section .related-product__slider.related-product-scroll .product__card__thumb {
               width: 100% !important;
               height: 260px !important;
               overflow: hidden !important;
               display: block !important;
          }

          .similar-assets-section .related-product__slider.related-product-scroll .product__card__thumb img {
               width: 100% !important;
               height: 100% !important;
               object-fit: cover !important;
               object-position: center center !important;
               display: block !important;
          }

          /* Higher specificity (0,4,0) to beat main.css .page-wrapper .py-60>div>div (0,2,2) */
          .container.py-60 .similar-assets-section .related-product-wrap {
               padding: 0 !important;
               max-width: 1180px !important;
               margin: 0 !important;
               margin-top: 0 !important;
          }
          /* Same fix for author-masonry-grid */
          .container.py-60 .author-masonry-section .author-masonry-grid {
               margin-top: 0 !important;
          }

          .similar-assets-section .related-product__nav {
               display: none !important;
          }

          @media screen and (max-width: 991px) {
               .similar-assets-section .related-product__slider.related-product-scroll ul {
                    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
               }
          }

          @media screen and (max-width: 575px) {
               .similar-assets-section .related-product__slider.related-product-scroll ul {
                    grid-template-columns: 1fr !important;
               }
          }

          /* Responsive columns */
          @media screen and (max-width: 1199px) {
               .author-masonry-grid {
                    grid-template-columns: repeat(3, 1fr) !important;
               }
          }

          @media screen and (max-width: 991px) {
               .author-masonry-grid {
                    grid-template-columns: repeat(3, 1fr) !important;
               }
          }

          @media screen and (max-width: 767px) {
               .author-masonry-grid {
                    grid-template-columns: repeat(2, 1fr) !important;
               }
          }

          @media screen and (max-width: 575px) {
               .author-masonry-grid {
                    grid-template-columns: repeat(2, 1fr) !important;
               }
          }

          /* Asset Dropdown Menu Styles */
          .asset-menu-wrapper {
               position: relative;
               display: inline-block !important;
          }

          .asset-menu-btn {
               background: rgba(255, 255, 255, 0.9) !important;
               border: none !important;
               cursor: pointer;
               padding: 6px !important;
               border-radius: 50% !important;
               transition: all 0.2s;
               color: #333 !important;
               width: 32px !important;
               height: 32px !important;
               display: flex !important;
               align-items: center;
               justify-content: center;
               box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
          }

          .asset-menu-btn:hover {
               background-color: rgba(255, 255, 255, 1) !important;
               box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2) !important;
          }

          .asset-menu-btn i {
               font-size: 18px !important;
               transform: none !important;
          }

          .asset-dropdown-menu {
               position: absolute;
               right: 0;
               top: 100%;
               background: #fff;
               border: 1px solid #dee2e6;
               border-radius: 8px;
               box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
               min-width: 200px;
               z-index: 1000;
               margin-top: 4px;
               overflow: hidden;
          }

          .asset-dropdown-menu .dropdown-item {
               display: flex;
               align-items: center;
               gap: 10px;
               padding: 12px 16px;
               color: #333;
               text-decoration: none;
               font-size: 14px;
               transition: background-color 0.2s;
               border-bottom: 1px solid #f0f0f0;
          }

          .asset-dropdown-menu .dropdown-item:last-child {
               border-bottom: none;
          }

          .asset-dropdown-menu .dropdown-item:hover {
               background-color: #f8f9fa;
          }

          .asset-dropdown-menu .dropdown-item i {
               font-size: 18px;
               width: 20px;
               text-align: center;
          }

          /* For Related Assets section - ensure menu button is visible */
          .product__card .product__card__action {
               opacity: 1 !important;
               visibility: visible !important;
               display: flex !important;
               flex-direction: column !important;
               gap: 8px !important;
          }

          .product__card__action .asset-menu-wrapper {
               display: inline-flex !important;
               opacity: 1 !important;
               visibility: visible !important;
          }

          /* For More From The Contributor section - HIDE badges and specific action buttons */
          /* Hide badges (format/type labels) */
          .author-masonry-item .author-masonry-item__badges {
               display: none !important;
          }

          /* Hide the entire action buttons container (collection, share, more menu) */
          .author-masonry-item .author-masonry-item__actions .asset-menu-wrapper {
               display: none !important;
          }

          /* Hide Collection button (2nd button - Add to Collection) */
          .author-masonry-item .author-masonry-item__actions .collectionBtn,
          .author-masonry-item .author-masonry-item__actions button:nth-child(2) {
               display: none !important;
          }

          /* Hide Share button (3rd button) */
          .author-masonry-item .author-masonry-item__actions .shareAssetBtn,
          .author-masonry-item .author-masonry-item__actions button:nth-child(3) {
               display: none !important;
          }

          /* Keep like button visible - it's separate from asset-menu-wrapper */
          .author-masonry-item .author-masonry-item__actions {
               display: flex !important;
               flex-direction: column !important;
               gap: 8px !important;
          }

          /* Ensure like button is always visible */
          .author-masonry-item .like-btn,
          .author-masonry-item .likeBtn {
               display: flex !important;
               opacity: 1 !important;
               visibility: visible !important;
          }

          /* For Related Assets section - HIDE by default */
          .product__card .product__card__action {
               opacity: 0 !important;
               visibility: hidden !important;
               transition: opacity 0.3s ease, visibility 0.3s ease;
          }

          /* SHOW buttons on hover */
          .product__card:hover .product__card__action {
               opacity: 1 !important;
               visibility: visible !important;
          }

          /* Hide More Options menu (3 dots) in Similar Assets section */
          .similar-assets-section .product__card .asset-menu-wrapper {
               display: none !important;
          }

          /* ===== IMAGE PLANS MODAL CARDS ===== */
          .plan-pack-card {
               position: relative;
               border: 2px solid #e8e8e8;
               border-radius: 14px;
               padding: 28px 20px 22px;
               text-align: center;
               background: #fff;
               transition: border-color 0.2s, box-shadow 0.2s;
          }
          .plan-pack-card:hover {
               border-color: var(--base-clr, #e84545);
               box-shadow: 0 4px 18px rgba(0,0,0,0.08);
          }
          .plan-pack-card--popular {
               border-color: var(--base-clr, #e84545);
               box-shadow: 0 6px 24px rgba(232,69,69,0.15);
          }
          .plan-pack-card__badge {
               position: absolute;
               top: -14px;
               left: 50%;
               transform: translateX(-50%);
               background: var(--base-clr, #e84545);
               color: #fff;
               font-size: 11px;
               font-weight: 700;
               padding: 3px 14px;
               border-radius: 20px;
               letter-spacing: 0.5px;
               text-transform: uppercase;
               white-space: nowrap;
          }
          .plan-pack-card__qty {
               display: flex;
               align-items: baseline;
               justify-content: center;
               gap: 5px;
               margin-bottom: 10px;
          }
          .plan-pack-card__qty-number {
               font-size: 42px;
               font-weight: 800;
               color: #1a1a2e;
               line-height: 1;
          }
          .plan-pack-card__qty-label {
               font-size: 16px;
               color: #555;
               font-weight: 500;
          }
          .plan-pack-card__price {
               margin-bottom: 6px;
          }
          .plan-pack-card__price-main {
               font-size: 26px;
               font-weight: 700;
               color: var(--base-clr, #e84545);
          }
          .plan-pack-card__per-image {
               font-size: 13px;
               color: #888;
               margin-bottom: 10px;
          }
          .plan-pack-card__enhanced {
               font-size: 12px;
               color: #2ea84d;
               background: #edfff3;
               border-radius: 6px;
               padding: 4px 10px;
               margin-bottom: 14px;
               display: inline-block;
          }
          .plan-pack-select-btn {
               display: block;
               width: 100%;
               padding: 10px 0;
               border-radius: 8px;
               border: 2px solid #e8e8e8;
               background: transparent;
               color: #444;
               font-size: 14px;
               font-weight: 600;
               cursor: pointer;
               transition: all 0.2s;
               margin-top: 10px;
          }
          .plan-pack-select-btn:hover {
               background: var(--base-clr, #e84545);
               border-color: var(--base-clr, #e84545);
               color: #fff;
          }
          .plan-pack-select-btn--popular {
               background: var(--base-clr, #e84545);
               border-color: var(--base-clr, #e84545);
               color: #fff;
          }
          .purchase-option {
               padding: 14px 16px;
               border: 2px solid transparent;
               border-radius: 8px;
               transition: border-color 0.15s ease;
          }
          .purchase-option.selected {
               border-color: var(--base-clr, #e84545);
          }
     </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('frontend'); ?>
     <section class="product-details">
          <div class="header-search hs-v2">
               <div class="container-fluid">
                    <div class="hs-v2__wrap">

                         <form action="<?php echo e(route('all.assets')); ?>" class="hs-v2__bar searchViaForm" method="GET">

                              <!-- Left: type selector -->
                              <div class="hs-v2__type banner-content__select">
                                   <?php
                                        $detailFts = App\Models\FileType::active()->get()->keyBy('slug');
                                        $detailFtMap = [
                                             'photo'          => ['icon' => 'ti ti-library-photo',   'label' => 'Photos'],
                                             'video'          => ['icon' => 'ti ti-video-plus',       'label' => 'Video'],
                                             '3d object'      => ['icon' => 'ti ti-rotate-3d',        'label' => '3D Objects'],
                                             'vector'         => ['icon' => 'ti ti-vector-bezier',    'label' => 'Vector'],
                                             'illustration'   => ['icon' => 'ti ti-photo-pentagon',   'label' => 'Illustrations'],
                                             'ai-generated'   => ['icon' => 'ti ti-sparkles',         'label' => 'AI Generated'],
                                        ];
                                   ?>
                                   <button type="button" class="hs-v2__type-btn banner-content__select__btn">
                                        <span class="hs-v2__type-label banner-content__select__btn__txt">
                                             <i class="ti ti-layout-grid"></i> <span class="btn-txt"><?php echo app('translator')->get('All images'); ?></span>
                                        </span>
                                        <i class="ti ti-chevron-down hs-v2__chevron"></i>
                                   </button>
                                   <ul class="banner-content__select__list">
                                        
                                        <li>
                                             <input data-filter="library" type="radio" id="searchInAsset" name="data_type" value="assets" checked>
                                             <label for="searchInAsset"><i class="ti ti-layout-grid"></i> <?php echo app('translator')->get('All images'); ?></label>
                                        </li>
                                        
                                        <?php $__currentLoopData = $detailFtMap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slug => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                             <?php $detailFt = $detailFts->get($slug) ?>
                                             <?php if($detailFt): ?>
                                                  <li>
                                                       <input data-filter="category" type="checkbox" id="det-ft-<?php echo e($detailFt->id); ?>" name="file_type_id" value="<?php echo e($detailFt->id); ?>">
                                                       <label for="det-ft-<?php echo e($detailFt->id); ?>"><i class="<?php echo e($meta['icon']); ?>"></i> <?php echo e(__($meta['label'])); ?></label>
                                                  </li>
                                             <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                   </ul>
                              </div>

                              <!-- Divider -->
                              <div class="hs-v2__divider"></div>

                              <!-- Centre: search input -->
                              <input type="search" class="hs-v2__input" placeholder="<?php echo app('translator')->get('Search for photos'); ?>" name="search_title" value="<?php echo e(old('search_title')); ?>" autocomplete="off">

                              <!-- Right: red search button -->
                              <button type="submit" class="hs-v2__submit">
                                   <i class="ti ti-search"></i>
                              </button>
                         </form>

                         <!-- Search by image (outside bar) -->
                         <button type="button" class="hs-v2__by-image" onclick="document.getElementById('hs-image-upload').click()">
                              <i class="ti ti-camera"></i>
                              <span><?php echo app('translator')->get('Search by image'); ?></span>
                         </button>
                         <input type="file" id="hs-image-upload" accept="image/*" style="display:none">

                    </div>
               </div>
          </div>
          <div class="container py-60">
               <div class="row g-4 product-detail-main-row">
                    <div class="col-xl-7 col-lg-6">
                         <div class="product-details__inner">
                              <div class="product-details__thumb">
                                   <?php if($asset->video): ?>
                                        <div class="video-player-container" style="position: relative;">
                                             <video id="assetVideo" src="<?php echo e(videoFileUrl($asset->video)); ?>" 
                                                  controls 
                                                  autoplay 
                                                  muted 
                                                  loop 
                                                  playsinline
                                                  controlslist="nodownload"
                                                  oncontextmenu="return false;" 
                                                  style="width: 100%; height: auto; border-radius: 8px;">
                                             </video>
                                        </div>
                                   <?php elseif($asset->image_name): ?>
                                        <?php
                                            $detailNonRasterExts = ['eps', 'ai', 'svg', 'cdr', 'pdf', 'psd'];
                                            $detailAssetExt = strtolower(pathinfo($asset->image_name, PATHINFO_EXTENSION));
                                            $detailIsNonRaster = in_array($detailAssetExt, $detailNonRasterExts);
                                            $detailPreviewUrl = ($detailIsNonRaster && $asset->thumb)
                                                ? smartImageUrl($asset->thumb)
                                                : smartImageUrl($asset->image_name);
                                        ?>
                                        <div class="asset-image-wrapper" style="background-image: url('<?php echo e($detailPreviewUrl); ?>'); 
                                                                                            background-size: contain; 
                                                                                            background-position: center; 
                                                                                            background-repeat: no-repeat;
                                                                                            width: 100%;
                                                                                            padding-bottom: 56.25%;
                                                                                            position: relative;
                                                                                            user-select: none;"
                                             oncontextmenu="return false;" ondragstart="return false;">
                                        </div>
                                   <?php endif; ?>
                              </div>
                              <p class="product-details__inner__caption"><?php echo strip_tags($asset->description); ?></p>

                              <!-- Photo Formats Section -->
                              <?php if($asset->imageFiles()->active()->count() > 0): ?>
                                   <div class="photo-formats-section mt-4">
                                        <h5 class="formats-title">
                                             <?php if($asset->type == 1): ?>
                                                  <?php echo app('translator')->get('Photo Formats'); ?>
                                             <?php elseif($asset->type == 2): ?>
                                                  <?php echo app('translator')->get('Video Formats'); ?>
                                             <?php elseif($asset->type == 3): ?>
                                                  <?php echo app('translator')->get('Vector Formats'); ?>
                                             <?php elseif($asset->type == 4): ?>
                                                  <?php echo app('translator')->get('Illustration Formats'); ?>
                                             <?php elseif($asset->type == 5): ?>
                                                  <?php echo app('translator')->get('3D Formats'); ?>
                                             <?php else: ?>
                                                  <?php echo app('translator')->get('Available Formats'); ?>
                                             <?php endif; ?>
                                        </h5>
                                        <div class="formats-badges">
                                             <?php if($asset->type == 2 && $asset->videoFiles()->active()->count() > 0): ?>
                                                  
                                                  <?php $__currentLoopData = $asset->videoFiles()->active()->orderByDesc('width')->take(3)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $videoFile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                       <span class="format-badge-pill">
                                                            <?php echo e($videoFile->resolution ?? 'HD'); ?> • 
                                                            <?php if($videoFile->width && $videoFile->height): ?>
                                                                 <?php echo e($videoFile->width); ?> × <?php echo e($videoFile->height); ?> pixels • 
                                                            <?php endif; ?>
                                                            <?php
                                                                 $videoExtension = strtoupper(pathinfo($asset->video, PATHINFO_EXTENSION));
                                                            ?>
                                                            <?php echo e($videoExtension); ?>

                                                       </span>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                             <?php elseif($asset->video): ?>
                                                  
                                                  <?php
                                                       $videoExtension = strtoupper(pathinfo($asset->video, PATHINFO_EXTENSION));
                                                       // Create default video formats if no videoFiles exist (Max 3)
                                                       $defaultFormats = [
                                                            ['resolution' => '4K', 'width' => 3840, 'height' => 2160],
                                                            ['resolution' => 'HD', 'width' => 1920, 'height' => 1080],
                                                            ['resolution' => 'SD', 'width' => 1280, 'height' => 720]
                                                       ];
                                                       $defaultFormats = array_slice($defaultFormats, 0, 3); // Limit to 3
                                                  ?>
                                                  <?php $__currentLoopData = $defaultFormats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $format): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                       <span class="format-badge-pill">
                                                            <?php echo e($format['resolution']); ?> • <?php echo e($format['width']); ?> × <?php echo e($format['height']); ?> pixels • <?php echo e($videoExtension); ?>

                                                       </span>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                             <?php else: ?>
                                                  
                                                  <?php $__currentLoopData = $asset->imageFiles()->active()->take(3)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                       <?php if($file->width || $file->height || $file->format): ?>
                                                       <span class="format-badge-pill">
                                                            <?php if($file->width && $file->height): ?>
                                                                 <?php echo e($file->width); ?> × <?php echo e($file->height); ?> px
                                                            <?php endif; ?>
                                                            <?php if($file->format): ?>
                                                                 • <?php echo e(strtoupper($file->format)); ?>

                                                            <?php endif; ?>
                                                            • DPI <?php echo e($file->dpi ?? 72); ?>

                                                       </span>
                                                       <?php endif; ?>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                             <?php endif; ?>
                                        </div>
                                   </div>
                              <?php endif; ?>
                         </div>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                         <div class="product-details__sidebar">
                              <!-- Download Section - Layout V2 (Match Screenshot) -->
                              <div class="download-pack-section custom--card mb-4 border-0">
                                   <div class="download-pack-section__body">

                                        <?php if($isVideoAsset): ?>
                                            <!-- Video On-Demand Option -->
                                            <div class="purchase-option on-demand-option">
                                                <label class="option-radio-label">
                                                    <input type="radio" name="purchase_type" value="video_on_demand" class="option-radio" checked>
                                                    <div class="option-content">
                                                        <div class="option-left">
                                                            <span class="option-title"><?php echo app('translator')->get('On demand Video'); ?> <span class="badge badge--primary"><?php echo app('translator')->get('Recommended'); ?></span></span>
                                                            <span class="option-subtitle"><?php echo app('translator')->get('Choose your resolution'); ?></span>
                                                        </div>
                                                        <div class="option-right">
                                                            <span class="option-price" id="video-on-demand-price"><?php echo e($setting->cur_sym); ?><?php echo e($videoResolutions->first()?->base_price ?? 45); ?></span>
                                                        </div>
                                                    </div>
                                                </label>

                                                <!-- Resolution Selector -->
                                                <div class="pack-selector-v2">
                                                    <p class="pack-selector-label"><?php echo app('translator')->get('Choose your resolution'); ?></p>
                                                    <div class="pack-buttons-row">
                                                        <?php $__currentLoopData = $videoResolutions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resolution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <button type="button"
                                                                    class="pack-btn-v2 video-resolution-btn <?php if($loop->first): ?> active <?php endif; ?>"
                                                                    data-resolution-id="<?php echo e($resolution->id); ?>"
                                                                    data-resolution-name="<?php echo e($resolution->name); ?>"
                                                                    data-base-price="<?php echo e($resolution->base_price); ?>"
                                                                    data-enhanced-price="<?php echo e($resolution->enhanced_license_price); ?>">
                                                                <span class="pack-quantity"><?php echo e($resolution->name); ?></span>
                                                                <span class="pack-unit"><?php echo e($setting->cur_sym); ?><?php echo e($resolution->base_price); ?></span>
                                                            </button>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                </div>

                                                <!-- Enhanced License Checkbox -->
                                                <div class="enhanced-checkbox-wrapper">
                                                    <label class="enhanced-checkbox-label">
                                                        <input type="checkbox" class="enhanced-checkbox" id="video-on-demand-enhanced">
                                                        <span><?php echo app('translator')->get('Upgrade to Enhanced License'); ?></span>
                                                        <span class="enhanced-price-display">+<?php echo e($setting->cur_sym); ?><span id="video-enhanced-fee"><?php echo e($videoResolutions->first()?->enhanced_license_price ?? 60); ?></span></span>
                                                        <i class="ti ti-info-circle"></i>
                                                    </label>
                                                </div>
                                            </div>

                                            <!-- Divider -->
                                            <div class="option-divider"></div>

                                            <!-- Video Subscription Option -->
                                            <div class="purchase-option one-time-option">
                                                <label class="option-radio-label">
                                                    <input type="radio" name="purchase_type" value="video_subscription" class="option-radio">
                                                    <div class="option-content">
                                                        <div class="option-left">
                                                            <span class="option-title"><?php echo app('translator')->get('Subscription monthly Plan'); ?></span>
                                                        </div>
                                                        <div class="option-right">
                                                            <span class="option-price" id="video-subscription-price"><?php echo e($setting->cur_sym); ?><?php echo e($videoPacks->first()?->price ?? 90); ?></span>
                                                        </div>
                                                    </div>
                                                </label>

                                                <!-- Video Pack Selector -->
                                                <div class="pack-selector-v2">
                                                    <p class="pack-selector-label"><?php echo app('translator')->get('Choose your resolution'); ?></p>
                                                    <div class="pack-buttons-row">
                                                        <?php
                                                            // Get unique resolutions from video_pack_resolutions
                                                            $uniqueResolutions = $videoPackResolutions->flatten()->unique('resolution_name')->sortBy('sort_order');
                                                        ?>
                                                        <?php $__currentLoopData = $uniqueResolutions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $packResolution): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <button type="button"
                                                                    class="pack-btn-v2 subscription-resolution-btn <?php if($packResolution->resolution_name == 'SD'): ?> active <?php endif; ?>"
                                                                    data-resolution-name="<?php echo e($packResolution->resolution_name); ?>"
                                                                    data-enhanced-price="<?php echo e($packResolution->enhanced_license_price); ?>">
                                                                <div class="resolution-row">
                                                                    <span class="pack-quantity"><?php echo e($packResolution->resolution_name); ?></span>
                                                                </div>
                                                            </button>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                    
                                                    <p class="pack-selector-label"><?php echo app('translator')->get('Need multiple videos? Save with a video pack.'); ?></p>
                                                    <div class="pack-buttons-row">
                                                        <?php $__currentLoopData = $videoPacks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pack): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php
                                                                // Get SD resolution pricing for this pack (base price)
                                                                $sdPricing = $videoPackResolutions->get($pack->id)?->firstWhere('resolution_name', 'SD');
                                                                $perVideoPrice = $sdPricing ? $sdPricing->price_per_video : ($pack->price / $pack->quantity);
                                                            ?>
                                                            <button type="button"
                                                                    class="pack-btn-v2 video-pack-btn <?php if($loop->first): ?> active <?php endif; ?>"
                                                                    data-pack-id="<?php echo e($pack->id); ?>"
                                                                    data-quantity="<?php echo e($pack->quantity); ?>"
                                                                    data-price="<?php echo e($pack->price); ?>">
                                                                <span class="pack-quantity"><?php echo e($pack->quantity); ?></span>
                                                                <span class="pack-unit" style="color: #6c757d !important;"><?php echo e($pack->quantity == 1 ? 'video' : 'videos'); ?></span>
                                                                <span class="pack-per-unit" style="color: #6c757d !important;">$<?php echo e(number_format($perVideoPrice, 2)); ?>/video</span>
                                                            </button>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                             <?php echo $__env->make('themes.primary.partials.image-pricing-section', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                        <?php endif; ?>

                                        <!-- Download Button -->
                                        <?php
                                             // Check if asset has any active files
                                             if($asset->video) {
                                                  // For video assets, always show download button if video exists
                                                  // TODO: Later we can add proper video file checking
                                                  $hasActiveFiles = !empty($asset->video);
                                             } else {
                                                  // For other assets, check image files
                                                  $hasActiveFiles = $asset->imageFiles()
                                                       ->where('status', 1)
                                                       ->exists();
                                             }
                                        ?>
                                        
                                        <?php if($hasActiveFiles): ?>
                                             <div class="download-action-v2">
                                                  <button class="btn-download-v2" id="downloadButton">
                                                       <?php echo app('translator')->get('Download'); ?>
                                                  </button>
                                             </div>
                                        <?php else: ?>
                                             <div class="download-action-v2">
                                                  <div style="padding: 15px; background: #fff3cd; border-radius: 8px; text-align: center; color: #856404;">
                                                       <i class="las la-exclamation-triangle" style="font-size: 24px;"></i>
                                                       <p style="margin: 10px 0 0 0; font-size: 14px;">
                                                            <?php if($asset->video): ?>
                                                                 <?php echo app('translator')->get('No downloadable video files available for this asset.'); ?>
                                                            <?php else: ?>
                                                                 <?php echo app('translator')->get('No downloadable files available for this asset.'); ?>
                                                            <?php endif; ?>
                                                       </p>
                                                  </div>
                                             </div>
                                        <?php endif; ?>

                                        <!-- See all plans link -->
                                        <div class="see-all-plans">
                                             <a href="#" data-bs-toggle="modal" data-bs-target="#imagePlansModal">
                                                  <?php if($asset->type == 2): ?>
                                                       <?php echo app('translator')->get('See all video plans'); ?>
                                                  <?php elseif($asset->type == 3): ?>
                                                       <?php echo app('translator')->get('See all vector plans'); ?>
                                                  <?php elseif($asset->type == 4): ?>
                                                       <?php echo app('translator')->get('See all illustration plans'); ?>
                                                  <?php elseif($asset->type == 5): ?>
                                                       <?php echo app('translator')->get('See all 3D plans'); ?>
                                                  <?php else: ?>
                                                       <?php echo app('translator')->get('See all image plans'); ?>
                                                  <?php endif; ?>
                                             </a>
                                        </div>

                                   </div>
                              </div>

                              <!-- Asset Details Section -->
                              <div class="custom--card mb-4">
                                   <div class="card-body">
                                        <h5 class="mb-3">
                                             <?php if($asset->type == 2): ?>
                                                  <?php echo app('translator')->get('Video details'); ?>
                                             <?php elseif($asset->type == 3): ?>
                                                  <?php echo app('translator')->get('Vector details'); ?>
                                             <?php elseif($asset->type == 4): ?>
                                                  <?php echo app('translator')->get('Illustration details'); ?>
                                             <?php elseif($asset->type == 5): ?>
                                                  <?php echo app('translator')->get('3D details'); ?>
                                             <?php else: ?>
                                                  <?php echo app('translator')->get('Image details'); ?>
                                             <?php endif; ?>
                                        </h5>

                                        <!-- Asset ID -->
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                             <span class="text-muted"><?php echo app('translator')->get('Asset id'); ?>:</span>
                                             <strong id="asset-id-text"><?php echo e($asset->id); ?></strong>
                                             <button class="btn btn--sm btn--secondary" onclick="copyAssetId()"
                                                  title="<?php echo app('translator')->get('Copy'); ?>">
                                                  <i class="ti ti-copy"></i>
                                             </button>
                                        </div>

                                        <!-- Description -->
                                        <?php if($asset->description): ?>
                                             <div class="mb-2">
                                                  <div class="asset-desc-wrap" style="font-size: 14px; min-width: 0; position: relative;">
                                                       <p class="mb-0 asset-desc-text" style="white-space: nowrap; overflow: hidden; padding-right: 74px;"><?php echo e(strip_tags($asset->description)); ?></p>
                                                       <a href="#" class="asset-desc-toggle" style="position: absolute; right: 0; top: 0; color: #0066ff !important; font-size: 14px; white-space: nowrap; background: #fff; padding-left: 4px;"><?php echo app('translator')->get('See more'); ?></a>
                                                  </div>
                                             </div>
                                        <?php endif; ?>

                                        <!-- Release Information -->
                                        <div class="mb-2 d-flex align-items-center gap-1 flex-wrap">
                                             <span class="text-muted flex-shrink-0"><?php echo app('translator')->get('Release information'); ?>:</span>
                                             <p class="mb-0" style="font-size: 14px;"><?php echo app('translator')->get('Signed model release on file with'); ?> <?php echo e(config('app.name')); ?></p>
                                        </div>

                                        <!-- Upload Date -->
                                        <div class="mb-2 d-flex align-items-center gap-1">
                                             <span class="text-muted flex-shrink-0"><?php echo app('translator')->get('Upload date'); ?>:</span>
                                             <strong><?php echo e($asset->created_at->format('F d, Y')); ?></strong>
                                        </div>

                                        <!-- Categories -->
                                        <div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
                                             <span class="text-muted flex-shrink-0"><?php echo app('translator')->get('Categories'); ?>:</span>
                                             <div class="d-flex flex-wrap gap-2">
                                                  <a href="<?php echo e(route('all.assets', ['category_id' => $asset->category_id])); ?>"
                                                       class="badge badge--primary">
                                                       <?php echo e(__($asset->category->name)); ?>

                                                  </a>
                                                  <?php if($asset->sub_category_id): ?>
                                                       <a href="<?php echo e(route('all.assets', ['sub_category_id' => $asset->sub_category_id])); ?>"
                                                            class="badge badge--info">
                                                            <?php echo e(__($asset->subCategory->name)); ?>

                                                       </a>
                                                  <?php endif; ?>
                                             </div>
                                        </div>

                                        <!-- Author Info -->
                                        <div class="d-flex align-items-center gap-3 pt-3 border-top">
                                             <div class="flex-shrink-0">
                                                  <a
                                                       href="<?php echo e(route('author.profile', [encrypt($asset->user->id), slug($asset->user->author_name)])); ?>">
                                                       <img src="<?php echo e(getImage(getFilePath('userProfile') . '/' . $asset->user->image, getFileSize('userProfile'), true)); ?>"
                                                            alt="<?php echo app('translator')->get('Author'); ?>" class="rounded-circle"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                  </a>
                                             </div>
                                             <div class="flex-grow-1">
                                                  <a href="<?php echo e(route('author.profile', [encrypt($asset->user->id), slug($asset->user->author_name)])); ?>"
                                                       class="d-block fw-bold text-dark mb-1">
                                                       <?php echo e(__($asset->user->author_name)); ?>

                                                  </a>
                                                  <?php if($user && $user->id != $asset->user_id): ?>
                                                       <button class="btn btn--sm btn--outline-base followBtn"
                                                            data-user_id="<?php echo e($user->id); ?>">
                                                            <?php if($isFollowed): ?>
                                                                 <i class="ti ti-user-check"></i> <span
                                                                      class="buttonText"><?php echo app('translator')->get('Following'); ?></span>
                                                            <?php else: ?>
                                                                 <i class="ti ti-user-plus"></i> <span
                                                                      class="buttonText"><?php echo app('translator')->get('Follow'); ?></span>
                                                            <?php endif; ?>
                                                       </button>
                                                  <?php elseif(!$user): ?>
                                                       <button class="btn btn--sm btn--outline-base signInfoBtn"
                                                            data-label_text="<?php echo e(trans('Follow')); ?>">
                                                            <i class="ti ti-user-plus"></i> <?php echo app('translator')->get('Follow'); ?>
                                                       </button>
                                                  <?php endif; ?>
                                             </div>
                                        </div>
                                   </div>
                              </div>

                              <!-- Donation Button (if enabled) -->
                              <div class="row g-3">
                                   <?php if($setting->donation): ?>
                                        <?php if(($user && $user->id != $asset->user_id) || !$user): ?>
                                             <div class="col-12">
                                                  <span role="button"
                                                       class="btn btn--base w-100 donationModalBtn"><?php echo $setting->donation_setting?->icon ?? ''; ?>
                                                       <?php echo app('translator')->get('Buy me'); ?> <?php echo e(__($setting->donation_setting?->subtitle ?? '')); ?></span>
                                             </div>
                                        <?php endif; ?>
                                   <?php endif; ?>
                              </div>
                         </div>
                    </div>
               </div>

               <div class="related-product pb-0 border-bottom-0 similar-assets-section">
                    <?php if($similarAssets->isNotEmpty()): ?>
                         <div class="related-product-wrap">
                              <h3 class="related-product__title similar-assets-main-title"><?php echo app('translator')->get('Similar Assets'); ?></h3>
                              <div class="related-product__nav">
                                   <button class="related-product__btn" id="relatedProductLeft" disabled><i
                                             class="ti ti-arrow-left"></i></button>
                                   <button class="related-product__btn next" id="relatedProductRight"><i
                                             class="ti ti-arrow-right"></i></button>
                              </div>
                              <div class="related-product__slider related-product-scroll">
                                   <ul>
                                        <?php $__currentLoopData = $similarAssets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedAsset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                             <li>
                                                  <div
                                                       class="product__card <?php echo e($relatedAsset->video ? 'product-video' : 'product-image'); ?>">
                                                       <a href="<?php echo e(route('asset.detail', [encrypt($relatedAsset->id), slug($relatedAsset->title)])); ?>"
                                                            <?php if($relatedAsset->video): ?>
                                                            data-video-src="<?php echo e(videoFileUrl($relatedAsset->video)); ?>" <?php endif; ?>
                                                            class="product__card__thumb">
                                                            <img src="<?php echo e(smartImageUrl($relatedAsset->thumb)); ?>"
                                                                 alt="Image">
                                                       </a>
                                                       <div class="product__card__txt">
                                                            <p class="product__card__name"><?php echo e(__($relatedAsset->category->name)); ?></p>
                                                            <a href="<?php echo e(route('all.assets', ['category_id' => $relatedAsset->category_id])); ?>"
                                                                 class="product__card__btn"><i class="ti ti-stack-2"></i>
                                                                 <?php echo app('translator')->get('View Category'); ?></a>
                                                       </div>
                                                       <div class="product__card__badges">
                                                            <?php if($relatedAsset->video): ?>
                                                                 <span class="product__card__badge video"><i class="ti ti-video"></i></span>
                                                            <?php endif; ?>

                                                            <?php if($relatedAsset->imageFiles->isNotEmpty()): ?>
                                                                 <span class="product__card__badge premium"><i
                                                                           class="ti ti-crown"></i></span>
                                                            <?php endif; ?>
                                                       </div>

                                                       
                                                       <?php if($relatedAsset->video && $relatedAsset->videoFiles->isNotEmpty()): ?>
                                                            <?php
                                                                 $firstVideoFile = $relatedAsset->videoFiles->first();
                                                                 $duration = $firstVideoFile ? $firstVideoFile->formatted_duration : null;
                                                            ?>
                                                            <?php if($duration && $duration !== 'N/A'): ?>
                                                                 <div class="product__card__video-duration">
                                                                      <i class="ti ti-video"></i> <?php echo e($duration); ?>

                                                                 </div>
                                                            <?php endif; ?>
                                                       <?php endif; ?>

                                                       <div class="product__card__action">
                                                            <?php if($user): ?>
                                                                 <?php
                                                                      $isLiked = $relatedAsset->likes->isNotEmpty();
                                                                 ?>

                                                                 <button title="<?php echo e($isLiked ? trans('Liked') : trans('Like')); ?>"
                                                                      data-bs-placement="left" class="likeBtn <?php if($isLiked): ?> active <?php endif; ?>"
                                                                      data-asset_id="<?php echo e($relatedAsset->id); ?>"
                                                                      data-user_id="<?php echo e($user->id); ?>">
                                                                      <i class="ti ti-heart"></i>
                                                                 </button>
                                                                 <button class="collectionBtn" title="<?php echo app('translator')->get('Collect'); ?>"
                                                                      data-bs-placement="left" data-user_id="<?php echo e($user->id); ?>"
                                                                      data-asset_id="<?php echo e($relatedAsset->id); ?>">
                                                                      <i class="ti ti-folder-plus"></i>
                                                                 </button>
                                                            <?php else: ?>
                                                                 <button role="button" title="<?php echo app('translator')->get('Like'); ?>" data-bs-placement="left"
                                                                      class="signInfoBtn" data-label_text="<?php echo e(trans('Like')); ?>"><i
                                                                           class="ti ti-heart"></i></button>
                                                                 <button role="button" title="<?php echo app('translator')->get('Collect'); ?>" data-bs-placement="left"
                                                                      class="signInfoBtn"
                                                                      data-label_text="<?php echo e(trans('Add to collection')); ?>"><i
                                                                           class="ti ti-folder-plus"></i></button>
                                                            <?php endif; ?>

                                                            <button title="<?php echo app('translator')->get('Share'); ?>" data-bs-placement="left"
                                                                 class="shareAssetBtn"
                                                                 data-route="<?php echo e(route('asset.detail', [encrypt($relatedAsset->id), slug($relatedAsset->title)])); ?>"
                                                                 data-encoded_route="<?php echo e(urlencode(route('asset.detail', [encrypt($relatedAsset->id), slug($relatedAsset->title)]))); ?>"
                                                                 data-asset_title="<?php echo e($relatedAsset->title); ?>">
                                                                 <i class="ti ti-share-3"></i>
                                                            </button>

                                                            <div class="asset-menu-wrapper" style="position: relative;">
                                                                 <button class="asset-menu-btn" title="<?php echo app('translator')->get('More options'); ?>" data-bs-placement="left">
                                                                      <i class="ti ti-dots-vertical"></i>
                                                                 </button>
                                                                 <div class="asset-dropdown-menu" style="display: none;">
                                                                      <a href="<?php echo e(route('asset.detail', [encrypt($relatedAsset->id), slug($relatedAsset->title)])); ?>" class="dropdown-item">
                                                                           <i class="ti ti-send"></i> <?php echo app('translator')->get('Gửi'); ?>
                                                                      </a>
                                                                      <a href="#" class="dropdown-item delete-asset-btn" data-asset-id="<?php echo e($relatedAsset->id); ?>">
                                                                           <i class="ti ti-trash"></i> <?php echo app('translator')->get('Xóa'); ?>
                                                                      </a>
                                                                      <a href="<?php echo e(smartImageUrl($relatedAsset->image_name)); ?>" target="_blank" class="dropdown-item">
                                                                           <i class="ti ti-eye"></i> <?php echo app('translator')->get('Xem bản xem trước lớn'); ?>
                                                                      </a>
                                                                 </div>
                                                            </div>
                                                       </div>
                                                  </div>
                                             </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                   </ul>
                              </div>
                         </div>
                    <?php else: ?>
                         <h3 class="related-product__title similar-assets-main-title"><?php echo app('translator')->get('Similar Assets'); ?></h3>
                         <div class="no-data-found">
                              <img src="<?php echo e(getImage('assets/universal/images/noData.png')); ?>" alt="No Data Found">
                              <span><?php echo app('translator')->get('No similar assets found'); ?></span>
                         </div>
                    <?php endif; ?>
               </div>
               <div class="related-product pb-0 border-bottom-0 author-masonry-section">
                    <h3 class="related-product__title"><?php echo app('translator')->get('More like this contributor'); ?></h3>
                    <?php if($authorAssets->isNotEmpty()): ?>
                         <div class="author-masonry-grid">
                              <?php $__currentLoopData = $authorAssets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $authorAsset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                   <?php echo $__env->make('themes.primary.partials.author-asset-item', ['authorAsset' => $authorAsset, 'user' => $user], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                         </div>
                    <?php else: ?>
                         <div class="no-data-found">
                              <img src="<?php echo e(getImage('assets/universal/images/noData.png')); ?>" alt="No Data Found">
                              <span><?php echo app('translator')->get('No more assets of available for'); ?>
                                   <strong><?php echo e(__($asset->user->author_name)); ?></strong></span>
                         </div>
                    <?php endif; ?>
               </div>
          </div>

          <?php echo $__env->make($activeTheme . 'partials.ads', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
     </section>

     <!-- Modal -->
     <div class="modal custom--modal fade" id="buyCoffeeModal" tabindex="-1" aria-labelledby="buyCoffeeModalLabel"
          aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
               <div class="modal-content">
                    <div class="modal-header">
                         <h2 class="modal-title fs-5" id="buyCoffeeModalLabel"><?php echo app('translator')->get('Buy'); ?>
                              <em><?php echo e(__($asset->user->author_name)); ?></em>
                              <?php echo e(__($setting->donation_setting?->subtitle ?? '')); ?>

                         </h2>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                         <form action="<?php echo e(route('donation.insert', $asset->id)); ?>" method="POST"
                              class="row g-3 align-items-center">
                              <?php echo csrf_field(); ?>

                              <input type="hidden" name="currency" required>
                              <input type="hidden" name="quantity"
                                   value="<?php echo e(isset($setting->donation_setting->unit) ? collect($setting->donation_setting->unit)->first() : 0); ?>"
                                   class="quantity-field">

                              <div class="col-12">
                                   <div class="custom--card overflow-hidden">
                                        <div class="card-header buy-coffee-calculator">
                                             <span><?php echo $setting->donation_setting?->icon ?? ''; ?></span>
                                             <small><i class="ti ti-x"></i></small>
                                             <select class="buy-coffee-amount form--control form--select"
                                                  data-coffee-price="<?php echo e($setting->donation_setting?->amount ?? 0); ?>">
                                                  <?php if(isset($setting->donation_setting->unit)): ?>
                                                       <?php $__currentLoopData = $setting->donation_setting?->unit ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($unit); ?>"><?php echo e($unit); ?>

                                                                 <?php echo e($loop->first ? trans('Cup') : trans('Cups')); ?>

                                                            </option>
                                                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                  <?php endif; ?>
                                                  <option value="custom"><?php echo app('translator')->get('Custom'); ?></option>
                                             </select>
                                             <span class="custom-buy-coffee-amount">
                                                  <small><i class="ti ti-plus"></i></small>
                                                  <input type="number" value="0" min="0" class="form--control">
                                             </span>
                                             <small><i class="ti ti-equal"></i></small>
                                             <span class="total-buy-coffee-amount"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount((isset($setting->donation_setting->unit) ? collect($setting->donation_setting->unit)->first() : 1) * ($setting->donation_setting?->amount ?? 0))); ?>

                                             </span>
                                        </div>
                                   </div>
                              </div>
                              <div class="col-sm-4">
                                   <label class="col-form--label"><?php echo app('translator')->get('Total Amount'); ?></label>
                              </div>
                              <div class="col-sm-8">
                                   <div class="input--group">
                                        <input type="number" class="form--control form--control--sm amount" name="amount"
                                             value="<?php echo e(getAmount((isset($setting->donation_setting->unit) ? collect($setting->donation_setting->unit)->first() : 1) * ($setting->donation_setting?->amount ?? 0))); ?>"
                                             required readonly>
                                        <span class="input-group-text"><?php echo e(__($setting->site_cur)); ?></span>
                                   </div>
                              </div>
                              <div class="col-sm-4">
                                   <label class="col-form--label"><?php echo app('translator')->get('Full Name'); ?></label>
                              </div>
                              <div class="col-sm-8">
                                   <input type="text" class="form--control form--control--sm" name="name"
                                        value="<?php echo e(old('name', $user?->fullname)); ?>" required>
                              </div>
                              <div class="col-sm-4">
                                   <label class="col-form--label"><?php echo app('translator')->get('Email Address'); ?></label>
                              </div>
                              <div class="col-sm-8">
                                   <input type="email" class="form--control form--control--sm" name="email"
                                        value="<?php echo e(old('email', $user?->email)); ?>" required>
                              </div>
                              <div class="col-sm-4">
                                   <label class="col-form--label"><?php echo app('translator')->get('Mobile Number'); ?></label>
                              </div>
                              <div class="col-sm-8">
                                   <input type="tel" class="form--control form--control--sm" name="mobile"
                                        value="<?php echo e(old('mobile', $user?->mobile)); ?>" required>
                              </div>
                              <div class="col-sm-4">
                                   <label class="col-form--label"><?php echo app('translator')->get('Select Payment Option'); ?></label>
                              </div>
                              <div class="col-sm-8">
                                   <select class="form--control form--control--sm form-select" name="gateway" required>
                                        <option value="" selected disabled><?php echo app('translator')->get('Select One'); ?></option>
                                        <?php if($user): ?>
                                             <option value="balance"><?php echo app('translator')->get('Account Balance'); ?>
                                                  (<?php echo e($setting->cur_sym); ?><?php echo e(showAmount($user->balance)); ?>)</option>
                                        <?php endif; ?>
                                        <?php $__currentLoopData = $gatewayCurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                             <option value="<?php echo e($data->method_code); ?>"
                                                  <?php if(old('gateway') == $data->method_code): echo 'selected'; endif; ?> data-gateway="<?php echo e($data); ?>">
                                                  <?php echo e(__($data->name)); ?>

                                             </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                   </select>
                              </div>
                              <div class="col-12 preview-details d-none">
                                   <table class="table table-borderless table-light">
                                        <tbody>
                                             <tr>
                                                  <td><?php echo app('translator')->get('Limit'); ?></td>
                                                  <td><span class="min fw-semibold">0</span> <?php echo e(__($setting->site_cur)); ?> -
                                                       <span class="max fw-semibold">0</span> <?php echo e(__($setting->site_cur)); ?>

                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td><?php echo app('translator')->get('Processing Charge'); ?> <span><i class="ti ti-help"></i></span></td>
                                                  <td><span class="charge fw-semibold">0</span> <?php echo e(__($setting->site_cur)); ?>

                                                  </td>
                                             </tr>
                                             <tr>
                                                  <td><strong><?php echo app('translator')->get('Total'); ?></strong></td>
                                                  <td><strong><span class="payable fw-semibold"></span>
                                                            <?php echo e(__($setting->site_cur)); ?></strong></td>
                                             </tr>
                                             <tr class="in-site-cur d-none">
                                                  <td><strong><?php echo app('translator')->get('In'); ?> <span class="method_currency"></span></strong></td>
                                                  <td><strong><span class="final_amo fw-semibold">0</span>
                                                            <?php echo e(__($setting->site_cur)); ?></strong></td>
                                             </tr>
                                        </tbody>
                                   </table>
                              </div>

                              <div class="col-12 rate-element">

                              </div>

                              <div class="col-12 crypto-currency d-none">
                                   <p class="small fw-semibold text-center"><?php echo app('translator')->get('Conversion with'); ?> <span
                                             class="method_currency"></span> <?php echo app('translator')->get('and final value will show on next step'); ?>
                                   </p>
                              </div>

                              <div class="col-12">
                                   <button class="btn btn--sm btn--base w-100"><?php echo app('translator')->get('Confirm Donation'); ?></button>
                              </div>
                              <div class="col-12">
                                   <p class="small fw-semibold text-center">
                                        <?php echo app('translator')->get('Grow Your Funds Securely with Our Trusted Donation Process and Premium Payment Options'); ?>
                                   </p>
                              </div>
                         </form>
                    </div>
               </div>
          </div>
     </div>

     <!-- Loading Overlay -->
     <div id="purchaseLoadingOverlay"
          style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center;">
          <div class="text-center">
               <div class="spinner-border text-light" role="status" style="width: 4rem; height: 4rem;">
                    <span class="visually-hidden">Loading...</span>
               </div>
               <p class="text-white mt-3" style="font-size: 1.2rem;"><?php echo app('translator')->get('Processing your purchase...'); ?></p>
          </div>
     </div>

     <!-- Image Plans Modal -->
     <div class="modal custom--modal fade" id="imagePlansModal" tabindex="-1" aria-labelledby="imagePlansModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-xl">
               <div class="modal-content">
                    <div class="modal-header">
                         <h5 class="modal-title" id="imagePlansModalLabel">
                              <?php if($asset->type == 2): ?>
                                   <i class="ti ti-video me-2"></i><?php echo app('translator')->get('Video Pack Plans'); ?>
                              <?php elseif($asset->type == 3): ?>
                                   <i class="ti ti-vector-bezier me-2"></i><?php echo app('translator')->get('Vector Pack Plans'); ?>
                              <?php elseif($asset->type == 4): ?>
                                   <i class="ti ti-photo-pentagon me-2"></i><?php echo app('translator')->get('Illustration Pack Plans'); ?>
                              <?php elseif($asset->type == 5): ?>
                                   <i class="ti ti-rotate-3d me-2"></i><?php echo app('translator')->get('3D Pack Plans'); ?>
                              <?php else: ?>
                                   <i class="ti ti-photo me-2"></i><?php echo app('translator')->get('Image Pack Plans'); ?>
                              <?php endif; ?>
                         </h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                         <p class="text-muted mb-4">
                              <?php if($asset->type == 2): ?>
                                   <?php echo app('translator')->get('Buy video credits in bulk and save. Credits are added to your account and can be used to download any video.'); ?>
                              <?php elseif($asset->type == 3): ?>
                                   <?php echo app('translator')->get('Buy vector credits in bulk and save. Credits are added to your account and can be used to download any vector.'); ?>
                              <?php elseif($asset->type == 4): ?>
                                   <?php echo app('translator')->get('Buy illustration credits in bulk and save. Credits are added to your account and can be used to download any illustration.'); ?>
                              <?php elseif($asset->type == 5): ?>
                                   <?php echo app('translator')->get('Buy 3D credits in bulk and save. Credits are added to your account and can be used to download any 3D asset.'); ?>
                              <?php else: ?>
                                   <?php echo app('translator')->get('Buy image credits in bulk and save. Credits are added to your account and can be used to download any image.'); ?>
                              <?php endif; ?>
                         </p>
                         <div class="row g-3">
                              <?php $__currentLoopData = $imagePacks->where('is_active', true)->sortBy('sort_order'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $planPack): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                   <?php
                                        $perImage = $planPack->quantity > 0 ? round($planPack->price / $planPack->quantity, 2) : 0;
                                        $hasEnhanced = (float)($planPack->enhanced_license_price ?? 0) > 0;
                                        $isPopular = $planPack->quantity == 5;
                                   ?>
                                   <div class="col-lg-4 col-md-6">
                                        <div class="plan-pack-card <?php echo e($isPopular ? 'plan-pack-card--popular' : ''); ?>" data-pack-id="<?php echo e($planPack->id); ?>" data-pack-qty="<?php echo e($planPack->quantity); ?>">
                                             <?php if($isPopular): ?>
                                                  <div class="plan-pack-card__badge"><?php echo app('translator')->get('Most Popular'); ?></div>
                                             <?php endif; ?>
                                             <div class="plan-pack-card__qty">
                                                  <span class="plan-pack-card__qty-number"><?php echo e($planPack->quantity); ?></span>
                                                  <span class="plan-pack-card__qty-label">
                                                       <?php if($asset->type == 2): ?>
                                                            <?php echo e($planPack->quantity == 1 ? __('video') : __('videos')); ?>

                                                       <?php elseif($asset->type == 3): ?>
                                                            <?php echo e($planPack->quantity == 1 ? __('vector') : __('vectors')); ?>

                                                       <?php elseif($asset->type == 4): ?>
                                                            <?php echo e($planPack->quantity == 1 ? __('illustration') : __('illustrations')); ?>

                                                       <?php elseif($asset->type == 5): ?>
                                                            <?php echo e($planPack->quantity == 1 ? __('3D asset') : __('3D assets')); ?>

                                                       <?php else: ?>
                                                            <?php echo e($planPack->quantity == 1 ? __('image') : __('images')); ?>

                                                       <?php endif; ?>
                                                  </span>
                                             </div>
                                             <div class="plan-pack-card__price">
                                                  <span class="plan-pack-card__price-main"><?php echo e($setting->cur_sym); ?><?php echo e(number_format($planPack->price, 2)); ?></span>
                                             </div>
                                             <div class="plan-pack-card__per-image">
                                                  <?php echo e($setting->cur_sym); ?><?php echo e(number_format($perImage, 2)); ?> 
                                                  <?php if($asset->type == 2): ?>
                                                       <?php echo app('translator')->get('per video'); ?>
                                                  <?php elseif($asset->type == 3): ?>
                                                       <?php echo app('translator')->get('per vector'); ?>
                                                  <?php elseif($asset->type == 4): ?>
                                                       <?php echo app('translator')->get('per illustration'); ?>
                                                  <?php elseif($asset->type == 5): ?>
                                                       <?php echo app('translator')->get('per 3D asset'); ?>
                                                  <?php else: ?>
                                                       <?php echo app('translator')->get('per image'); ?>
                                                  <?php endif; ?>
                                             </div>
                                             <?php if($hasEnhanced): ?>
                                                  <div class="plan-pack-card__enhanced">
                                                       <i class="ti ti-shield-check"></i>
                                                       <?php echo app('translator')->get('Enhanced License'); ?> +<?php echo e($setting->cur_sym); ?><?php echo e(number_format($planPack->enhanced_license_price, 2)); ?>

                                                  </div>
                                             <?php endif; ?>
                                             <button type="button" class="plan-pack-select-btn <?php echo e($isPopular ? 'plan-pack-select-btn--popular' : ''); ?>"
                                                  data-pack-id="<?php echo e($planPack->id); ?>"
                                                  data-bs-dismiss="modal">
                                                  <?php echo app('translator')->get('Select'); ?>
                                             </button>
                                        </div>
                                   </div>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                         </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                         <a href="<?php echo e(route('plan')); ?>" class="text-muted small" target="_blank"><?php echo app('translator')->get('View subscription plans'); ?> <i class="ti ti-external-link"></i></a>
                    </div>
               </div>
          </div>
     </div>

     <!-- Balance Confirmation Modal -->
     <div class="modal fade" id="balanceConfirmModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
               <div class="modal-content">
                    <div class="modal-header">
                         <h5 class="modal-title"><?php echo app('translator')->get('Use Balance to Download?'); ?></h5>
                         <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                         <div class="alert alert-warning">
                              <i class="ti ti-alert-circle"></i>
                              <?php echo app('translator')->get('You have no credits available.'); ?>
                         </div>

                         <p class="mb-3">
                              <?php if($asset->type == 2): ?>
                                   <?php echo app('translator')->get('Would you like to use your account balance to download this video?'); ?>
                              <?php elseif($asset->type == 3): ?>
                                   <?php echo app('translator')->get('Would you like to use your account balance to download this vector?'); ?>
                              <?php elseif($asset->type == 4): ?>
                                   <?php echo app('translator')->get('Would you like to use your account balance to download this illustration?'); ?>
                              <?php elseif($asset->type == 5): ?>
                                   <?php echo app('translator')->get('Would you like to use your account balance to download this 3D asset?'); ?>
                              <?php else: ?>
                                   <?php echo app('translator')->get('Would you like to use your account balance to download this image?'); ?>
                              <?php endif; ?>
                         </p>

                         <div class="custom--card mb-3">
                              <div class="card-body">
                                   <div class="d-flex justify-content-between mb-2">
                                        <span><?php echo app('translator')->get('Your Balance'); ?>:</span>
                                        <strong id="balance-modal-user-balance">$0.00</strong>
                                   </div>
                                   <div class="d-flex justify-content-between mb-2">
                                        <span><?php echo app('translator')->get('Download Cost'); ?>:</span>
                                        <strong id="balance-modal-file-price">$0.00</strong>
                                   </div>
                                   <hr>
                                   <div class="d-flex justify-content-between">
                                        <span><strong><?php echo app('translator')->get('Balance After'); ?>:</strong></span>
                                        <strong class="text--base" id="balance-modal-after">$0.00</strong>
                                   </div>
                              </div>
                         </div>

                         <p class="text-muted small">
                              <i class="ti ti-info-circle"></i>
                              <?php if($asset->type == 2): ?>
                                   <?php echo app('translator')->get('Tip: Purchase a video pack to get credits and save money on downloads!'); ?>
                              <?php elseif($asset->type == 3): ?>
                                   <?php echo app('translator')->get('Tip: Purchase a vector pack to get credits and save money on downloads!'); ?>
                              <?php elseif($asset->type == 4): ?>
                                   <?php echo app('translator')->get('Tip: Purchase an illustration pack to get credits and save money on downloads!'); ?>
                              <?php elseif($asset->type == 5): ?>
                                   <?php echo app('translator')->get('Tip: Purchase a 3D pack to get credits and save money on downloads!'); ?>
                              <?php else: ?>
                                   <?php echo app('translator')->get('Tip: Purchase an image pack to get credits and save money on downloads!'); ?>
                              <?php endif; ?>
                         </p>
                    </div>
                    <div class="modal-footer">
                         <button type="button" class="btn btn--secondary" data-bs-dismiss="modal"><?php echo app('translator')->get('Cancel'); ?></button>
                         <a href="#" class="btn btn--warning" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#imagePlansModal">
                              <i class="ti ti-shopping-cart"></i> <?php echo app('translator')->get('Buy Pack Instead'); ?>
                         </a>
                         <button type="button" class="btn btn--base" id="confirmBalanceDownload">
                              <i class="ti ti-download"></i> <?php echo app('translator')->get('Use Balance'); ?>
                         </button>
                    </div>
               </div>
          </div>
     </div>
     </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-script'); ?>
     <script>
          // Pass video asset status to JavaScript
          window.isVideoAsset = <?php echo e($isVideoAsset ? 'true' : 'false'); ?>;
     </script>
     <script src="<?php echo e(asset('assets/themes/primary/js/layout-v2.js')); ?>"></script>
     <script src="<?php echo e(asset('assets/themes/primary/js/enhanced-license-pricing.js')); ?>"></script>
     <script>
          (function ($) {
               'use strict';

               // ===== Video Pricing Data from Database =====
               const packIdMapping = {
                    3: <?php echo e($videoPacks->where('quantity', 3)->first()?->id ?? 5); ?>,
                    5: <?php echo e($videoPacks->where('quantity', 5)->first()?->id ?? 6); ?>,
                    10: <?php echo e($videoPacks->where('quantity', 10)->first()?->id ?? 7); ?>,
                    25: <?php echo e($videoPacks->where('quantity', 25)->first()?->id ?? 8); ?>

               };
               
               const resolutionIdMapping = {
                    'SD': <?php echo e($videoResolutions->where('name', 'SD')->first()?->id ?? 7); ?>,
                    'HD': <?php echo e($videoResolutions->where('name', 'HD')->first()?->id ?? 8); ?>,
                    '4K': <?php echo e($videoResolutions->where('name', '4K')->first()?->id ?? 9); ?>

               };
               
               // Video pack pricing data from database - with safe fallback
               const videoPricingData = <?php if(isset($videoPackResolutionsJS) && $videoPackResolutionsJS->isNotEmpty()): ?>
                    <?php echo json_encode($videoPackResolutionsJS, 15, 512) ?>
               <?php else: ?>
                    {
                         "5": {
                              "SD": {"price_per_video": 30, "total_price": 90, "enhanced_license_price": 60},
                              "HD": {"price_per_video": 45, "total_price": 135, "enhanced_license_price": 80},
                              "4K": {"price_per_video": 90, "total_price": 270, "enhanced_license_price": 110}
                         },
                         "6": {
                              "SD": {"price_per_video": 25, "total_price": 125, "enhanced_license_price": 60},
                              "HD": {"price_per_video": 40, "total_price": 200, "enhanced_license_price": 80},
                              "4K": {"price_per_video": 75, "total_price": 375, "enhanced_license_price": 110}
                         },
                         "7": {
                              "SD": {"price_per_video": 21, "total_price": 210, "enhanced_license_price": 60},
                              "HD": {"price_per_video": 35, "total_price": 350, "enhanced_license_price": 80},
                              "4K": {"price_per_video": 70, "total_price": 700, "enhanced_license_price": 110}
                         },
                         "8": {
                              "SD": {"price_per_video": 18, "total_price": 450, "enhanced_license_price": 60},
                              "HD": {"price_per_video": 32, "total_price": 800, "enhanced_license_price": 80},
                              "4K": {"price_per_video": 59, "total_price": 1475, "enhanced_license_price": 110}
                         }
                    }
               <?php endif; ?>;
               
               // On demand pricing
               const onDemandPricing = <?php echo json_encode($videoResolutions->keyBy('name')->map(function($item) {
                    return [
                         'base_price' => (float) $item->base_price, 'enhanced_license_price' => (float) $item->enhanced_license_price
                    ];
               }), 512) ?>;

               // ===== Subscription Resolution Upgrade Handler =====
               let subscriptionData = {
                    packId: <?php echo e($videoPacks->first()?->id ?? 5); ?>,
                    packPrice: <?php echo e($videoPacks->first()?->price ?? 90); ?>,
                    packQuantity: <?php echo e($videoPacks->first()?->quantity ?? 3); ?>,
                    resolutionId: <?php echo e($videoResolutions->where('name', 'SD')->first()?->id ?? 7); ?>,
                    resolutionPrice: 0, // SD is included
                    enhancedLicense: false,
                    enhancedPrice: 60
               };

               // Initialize: Ensure both resolution and pack buttons are active on page load
               $(document).ready(function() {
                    // Ensure SD resolution is active
                    if ($('.subscription-resolution-btn.active').length === 0) {
                         $('.subscription-resolution-btn').first().addClass('active');
                    }
                    
                    // Ensure first pack is active
                    if ($('.video-pack-btn.active').length === 0) {
                         $('.video-pack-btn').first().addClass('active');
                    }
                    
                    // CRITICAL FIX: Initialize selectedData with default video resolution
                    if (typeof window.getSelectedPricingData === 'function') {
                         let videoData = window.getSelectedPricingData();
                         let firstResolutionBtn = $('.video-resolution-btn.active').first();
                         
                         if (firstResolutionBtn.length > 0) {
                              videoData.videoResolutionId = parseInt(firstResolutionBtn.data('resolution-id'));
                              videoData.basePrice = parseFloat(firstResolutionBtn.data('base-price')) || 0;
                              videoData.enhancedPrice = parseFloat(firstResolutionBtn.data('enhanced-price')) || 60;
                              videoData.videoResolutionName = firstResolutionBtn.data('resolution-name');
                              videoData.purchaseOption = 'video_on_demand';
                              
                              console.log('✅ Initialized selectedData with default resolution:', {
                                   videoResolutionId: videoData.videoResolutionId,
                                   resolutionName: videoData.videoResolutionName,
                                   basePrice: videoData.basePrice
                              });
                         }
                    }
                    
                    // CRITICAL: Remove any existing handlers and attach new ones directly
                    $('.subscription-resolution-btn').off('click').on('click', function(e) {
                         e.preventDefault();
                         e.stopPropagation();
                         e.stopImmediatePropagation();
                         
                         console.log('🔘 Subscription resolution button clicked:', $(this).data('resolution-name'));
                         
                         // AUTO-SELECT SUBSCRIPTION PLAN when user clicks subscription resolution button
                         $('input[name="purchase_type"][value="video_subscription"]').prop('checked', true).trigger('change');
                         console.log('✅ Auto-selected SUBSCRIPTION plan');
                         
                         // Store current pack state
                         const currentActivePack = $('.video-pack-btn.active');
                         const currentPackId = currentActivePack.data('pack-id');
                         const currentPackPrice = parseFloat(currentActivePack.data('price')) || 0;
                         const currentPackQuantity = parseInt(currentActivePack.data('quantity')) || 0;
                         
                         // Update resolution
                         $('.subscription-resolution-btn').removeClass('active');
                         $(this).addClass('active');
                         
                         subscriptionData.resolutionId = $(this).data('resolution-id');
                         subscriptionData.resolutionPrice = parseFloat($(this).data('base-price')) || 0;
                         
                         // Restore pack state
                         currentActivePack.addClass('active');
                         subscriptionData.packId = currentPackId;
                         subscriptionData.packPrice = currentPackPrice;
                         subscriptionData.packQuantity = currentPackQuantity;
                         
                         updateSubscriptionPrice();
                         return false;
                    });
                    
                    $('.video-pack-btn').off('click').on('click', function(e) {
                         e.preventDefault();
                         e.stopPropagation();
                         e.stopImmediatePropagation();
                         
                         console.log('📦 Video pack button clicked:', $(this).data('quantity'), 'videos');
                         
                         // AUTO-SELECT SUBSCRIPTION PLAN when user clicks pack button
                         $('input[name="purchase_type"][value="video_subscription"]').prop('checked', true).trigger('change');
                         console.log('✅ Auto-selected SUBSCRIPTION plan');
                         
                         // Store current resolution state
                         const currentActiveResolution = $('.subscription-resolution-btn.active');
                         const currentResolutionId = currentActiveResolution.data('resolution-id');
                         const currentResolutionPrice = parseFloat(currentActiveResolution.data('base-price')) || 0;
                         
                         // Update pack
                         $('.video-pack-btn').removeClass('active');
                         $(this).addClass('active');
                         
                         subscriptionData.packId = $(this).data('pack-id');
                         subscriptionData.packPrice = parseFloat($(this).data('price')) || 0;
                         subscriptionData.packQuantity = parseInt($(this).data('quantity')) || 0;
                         
                         // Restore resolution state
                         currentActiveResolution.addClass('active');
                         subscriptionData.resolutionId = currentResolutionId;
                         subscriptionData.resolutionPrice = currentResolutionPrice;
                         
                         updateSubscriptionPrice();
                         return false;
                    });
                    
                    // CRITICAL: Initialize price display on page load
                    console.log('🚀 Initializing video pricing on page load');
                    updateSubscriptionPrice();
               });

               // Handle subscription enhanced license checkbox
               $(document).on('change', '.subscription-enhanced-checkbox', function() {
                    subscriptionData.enhancedLicense = $(this).is(':checked');
                    updateSubscriptionPrice();
               });
               
               // AUTO-SELECT ON-DEMAND when user clicks resolution buttons in on-demand section
               $('.video-resolution-btn').off('click').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    
                    console.log('🔘 On-demand resolution button clicked:', $(this).data('resolution-name'));
                    
                    // AUTO-SELECT ON-DEMAND PLAN when user clicks on-demand resolution button
                    $('input[name="purchase_type"][value="video_on_demand"]').prop('checked', true).trigger('change');
                    console.log('✅ Auto-selected ON-DEMAND plan');
                    
                    // Update active state
                    $('.video-resolution-btn').removeClass('active');
                    $(this).addClass('active');
                    
                    // CRITICAL FIX: Update selectedData for download button
                    if (typeof window.getSelectedPricingData === 'function') {
                         // Get the selectedData object and update it
                         let videoData = window.getSelectedPricingData();
                         videoData.videoResolutionId = parseInt($(this).data('resolution-id'));
                         videoData.basePrice = parseFloat($(this).data('base-price')) || 0;
                         videoData.enhancedPrice = parseFloat($(this).data('enhanced-price')) || 60;
                         videoData.videoResolutionName = $(this).data('resolution-name');
                         videoData.purchaseOption = 'video_on_demand';
                         
                         console.log('✅ Updated selectedData:', {
                              videoResolutionId: videoData.videoResolutionId,
                              resolutionName: videoData.videoResolutionName,
                              basePrice: videoData.basePrice
                         });
                    }
                    
                    // Update price display
                    const basePrice = parseFloat($(this).data('base-price')) || 0;
                    const enhancedPrice = parseFloat($(this).data('enhanced-price')) || 60;
                    $('#video-on-demand-price').text('$' + basePrice.toFixed(2));
                    $('#video-enhanced-fee').text(enhancedPrice.toFixed(0));
                    
                    return false;
               });
               
               // AUTO-SELECT ON-DEMAND when user clicks enhanced license checkbox in on-demand section
               $('#video-on-demand-enhanced').off('change').on('change', function() {
                    console.log('✅ Enhanced license checkbox clicked in On-demand section');
                    $('input[name="purchase_type"][value="video_on_demand"]').prop('checked', true).trigger('change');
                    console.log('✅ Auto-selected ON-DEMAND plan');
                    
                    // CRITICAL FIX: Update selectedData for download button
                    if (typeof window.getSelectedPricingData === 'function') {
                         let videoData = window.getSelectedPricingData();
                         videoData.videoOnDemandEnhanced = $(this).is(':checked');
                         videoData.purchaseOption = 'video_on_demand';
                         
                         console.log('✅ Updated enhanced license in selectedData:', {
                              videoOnDemandEnhanced: videoData.videoOnDemandEnhanced,
                              purchaseOption: videoData.purchaseOption
                         });
                    }
               });

               function updateSubscriptionPrice() {
                    // Get current selected resolution and pack
                    const activeResolution = $('.subscription-resolution-btn.active');
                    const activePack = $('.video-pack-btn.active');
                    
                    if (!activeResolution.length || !activePack.length) {
                         return; // Exit if either is not selected
                    }
                    
                    // Get resolution name and pack quantity
                    const resolutionName = activeResolution.data('resolution-name');
                    const packQuantity = parseInt(activePack.data('quantity')) || 0;
                    const basePackPrice = parseFloat(activePack.data('price')) || 0;
                    
                    // Validate data
                    if (!resolutionName || packQuantity <= 0) {
                         console.warn('Invalid video pack data:', { resolutionName, packQuantity });
                         return;
                    }
                    
                    // NEW LOGIC: Price per video based on pack size and resolution (theo yêu cầu ảnh 1)
                    const pricePerVideo = {
                         3: { 'SD': 30, 'HD': 45, '4K': 90 },     // 3 videos: SD $30/video, HD $45/video, 4K $90/video
                         5: { 'SD': 25, 'HD': 40, '4K': 75 },     // 5 videos: SD $25/video, HD $40/video, 4K $75/video
                         10: { 'SD': 21, 'HD': 35, '4K': 70 },    // 10 videos: SD $21/video, HD $35/video, 4K $70/video
                         25: { 'SD': 18, 'HD': 32, '4K': 59 }     // 25 videos: SD $18/video, HD $32/video, 4K $59/video
                    };
                    
                    // Get price per video for this combination
                    const perVideo = pricePerVideo[packQuantity]?.[resolutionName] || 0;
                    
                    // Calculate total: price_per_video × quantity
                    let totalPrice = perVideo * packQuantity;
                    
                    // Enhanced license price per video (fixed for all resolutions)
                    const enhancedPricePerVideo = {
                         'SD': 60,
                         'HD': 80, 
                         '4K': 110
                    };
                    
                    // Add enhanced license cost if checked: enhanced_per_video × quantity
                    if (subscriptionData.enhancedLicense) {
                         const enhancedPerVideo = enhancedPricePerVideo[resolutionName] || 60;
                         totalPrice += (enhancedPerVideo * packQuantity);
                    }
                    
                    // Validate final price
                    if (isNaN(totalPrice) || totalPrice < 0) {
                         console.error('Invalid total price calculated:', totalPrice);
                         totalPrice = perVideo * packQuantity; // Fallback to base calculation
                    }
                    
                    // Update subscriptionData
                    subscriptionData.resolutionId = activeResolution.data('resolution-id');
                    subscriptionData.resolutionPrice = perVideo;
                    subscriptionData.packId = activePack.data('pack-id');
                    subscriptionData.packPrice = perVideo * packQuantity;
                    subscriptionData.packQuantity = packQuantity;
                    
                    // Update price display
                    $('#video-subscription-price').text('<?php echo e($setting->cur_sym); ?>' + Math.round(totalPrice));
                    
                    // Update enhanced price display based on selected resolution
                    const enhancedPricePerVideoDisplay = enhancedPricePerVideo[resolutionName] || 60;
                    $('#subscription-enhanced-price').text('+<?php echo e($setting->cur_sym); ?>' + enhancedPricePerVideoDisplay);
               }

               // ===== Search bar type-selector dropdown =====
               $(document).on('click', '.hs-v2__type .banner-content__select__list > li', function(e) {
                    if ($(this).hasClass('dropdown-divider')) return;
                    e.preventDefault();
                    var $li    = $(this);
                    var $input = $li.find('input');
                    if (!$input.length) return;
                    // Single-select: uncheck everything else
                    $('.hs-v2__type .banner-content__select__list input').prop('checked', false);
                    $input.prop('checked', true);
                    // Update button label/icon
                    var $label   = $li.find('label');
                    var iconCls  = $label.find('i:first').attr('class') || 'ti ti-layout-grid';
                    var labelTxt = $label.clone().find('i').remove().end().text().trim();
                    $('.hs-v2__type .banner-content__select__btn__txt')
                         .html('<i class="' + iconCls + '"></i> <span class="btn-txt">' + labelTxt + '</span>');
                    // Close dropdown
                    $('.hs-v2__type .banner-content__select__list').removeClass('show');
               });
               $(document).on('change', '.hs-v2__type .banner-content__select__list input', function(e) {
                    e.stopImmediatePropagation();
               });
               // ===== End type-selector =====

               // Initialize Enhanced License Pricing System
               <?php if(isset($availableResolutions) && $availableResolutions->isNotEmpty()): ?>
                    EnhancedLicensePricing.init({
                         resolutionPrices: <?php echo json_encode($resolutionPrices, 15, 512) ?>,
                         enhancedLicenseFee: <?php echo e($enhancedLicenseFee); ?>,
                         currencySymbol: '<?php echo e($setting->cur_sym); ?>'
                    });

                    // Handle download button click for Enhanced Pricing
                    $('#downloadWithEnhancedPricing').on('click', function () {
                         const purchaseData = EnhancedLicensePricing.getPurchaseData();

                         if (!purchaseData.resolution_id) {
                              alert('<?php echo app('translator')->get("Please select a resolution"); ?>');
                              return;
                         }

                         // Store purchase data in session storage for checkout page
                         sessionStorage.setItem('enhancedPricingPurchase', JSON.stringify(purchaseData));

                         // Redirect to checkout with enhanced pricing data
                         const checkoutUrl = '<?php echo e(route("user.pack.checkout")); ?>' +
                              '?enhanced_pricing=1' +
                              '&resolution_id=' + purchaseData.resolution_id +
                              '&license_type=' + purchaseData.license_type +
                              '&total_price=' + purchaseData.total_price +
                              '&asset_id=<?php echo e($asset->id); ?>';

                         window.location.href = checkoutUrl;
                    });
               <?php endif; ?>

               $('.followBtn').off('click').on('click', function (event) {
                    event.preventDefault();

                    let button = $(this);
                    let userId = button.data('user_id');
                    let authorId = '<?php echo e($asset->user_id); ?>';

                    let data = {
                         user_id: userId,
                         author_id: authorId
                    };

                    $.ajax({
                         type: "GET",
                         url: "<?php echo e(route('user.follow')); ?>",
                         data: data,
                         success: function (response) {
                              if (response.success) {
                                   button.find('.buttonText').text(`<?php echo app('translator')->get('Following'); ?>`);
                                   button.find('i').removeClass('ti-user-plus').addClass('ti-user-check');

                                   showToasts('success', response.message);
                              } else if (response.warning) {
                                   button.find('.buttonText').text(`<?php echo app('translator')->get('Follow'); ?>`);
                                   button.find('i').removeClass('ti-user-check').addClass('ti-user-plus');

                                   showToasts('success', response.message);

                              } else {
                                   showToasts('error', response.message);
                              }
                         },
                         error: function () {
                              showToasts('error', 'Something went wrong while following');
                         }
                    });

               });

               // Simple masonry grid init
               function authorMasonry() {
                    let container = $('.author-masonry-grid');
                    if (!container.length) return;
                    container.find('.author-masonry-item').css('grid-row-end', '');
                    container.find('.author-masonry-item').css('display', 'block');
               }

               $(document).ready(function () { authorMasonry(); });
               $(window).on('load', function () {
                    setTimeout(authorMasonry, 100);
                    setTimeout(authorMasonry, 500);
               });
               let resizeTimer;
               $(window).on('resize', function () {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(authorMasonry, 250);
               });

               $('.donationModalBtn').on('click', function () {
                    let modal = $('#buyCoffeeModal');


                    modal.off('hidden.bs.modal');
                    modal.find('select[name="gateway"]').off('change.payment');
                    modal.find('[name=amount]').off('input.amount');
                    modal.find('.buy-coffee-amount').off('change.coffee');
                    modal.find('.custom-buy-coffee-amount input').off('input.custom');


                    const updatePaymentDetails = function () {
                         let gateway = modal.find('select[name="gateway"]');
                         if (!gateway.val()) {
                              modal.find('.preview-details').addClass('d-none');
                              return;
                         }

                         let resource = gateway.find('option:selected').data('gateway');

                         if (!resource) {
                              modal.find('.preview-details').addClass('d-none');
                              modal.find('.rate-element').addClass('d-none');
                              modal.find('.crypto-currency').addClass('d-none');

                              return;
                         }

                         let amount = parseFloat(modal.find('[name=amount]').val()) || 0;
                         let fixedCharge = parseFloat(resource.fixed_charge);
                         let percentCharge = parseFloat(resource.percent_charge);
                         let rate = parseFloat(resource.rate);
                         let toFixedDigit = resource.method.crypto == 1 ? 8 : 2;


                         modal.find('.crypto-currency').toggleClass('d-none', resource.method.crypto != 1);
                         modal.find('.min').text(parseFloat(resource.min_amount).toFixed(2));
                         modal.find('.max').text(parseFloat(resource.max_amount).toFixed(2));

                         if (amount <= 0) {
                              modal.find('.preview-details').addClass('d-none');
                              return;
                         }

                         modal.find('.preview-details').removeClass('d-none');


                         let charge = parseFloat(fixedCharge + (amount * percentCharge / 100)).toFixed(2);
                         let payable = parseFloat(amount + parseFloat(charge)).toFixed(2);
                         let finalAmount = (payable * rate).toFixed(toFixedDigit);


                         modal.find('.charge').text(charge);
                         modal.find('.payable').text(payable);
                         modal.find('.final_amo').text(finalAmount);


                         if (resource.currency != '<?php echo e($setting->site_cur); ?>') {
                              let rateElement = `<p class="small fw-semibold text-center"><?php echo app('translator')->get('Conversion rate'); ?> <span class="fw-semibold">1 <?php echo e(__($setting->site_cur)); ?> = <span class="rate">${rate}</span> <span class="method_currency">${resource.currency}</span></span></p>`;
                              modal.find('.rate-element').html(rateElement).removeClass('d-none');
                              modal.find('.in-site-cur').removeClass('d-none');
                         } else {
                              modal.find('.rate-element').html('').addClass('d-none');
                              modal.find('.in-site-cur').addClass('d-none');
                         }

                         modal.find('.method_currency').text(resource.currency);
                         modal.find('[name=currency]').val(resource.currency);
                    };


                    modal.find('[name=amount]').on('input.amount', function () {
                         let val = parseFloat($(this).val()) || 0;
                         modal.find('.amount').text(val.toFixed(2));
                         updatePaymentDetails();
                    });


                    modal.find('.buy-coffee-amount').on('change.coffee', function () {
                         let coffeePrice = $(this).data('coffee-price');
                         let selectedAmount = $(this).find('option:selected').val();
                         let amountInput = modal.find('[name=amount]');
                         let quantityInput = modal.find('.quantity-field');

                         if (selectedAmount == 'custom') {
                              modal.find('.custom-buy-coffee-amount').addClass('active');
                              let customInput = modal.find('.custom-buy-coffee-amount input');

                              let inputVal = customInput.val() || 0;
                              let totalCoffeePrice = inputVal * coffeePrice;

                              modal.find('.total-buy-coffee-amount').text('<?php echo e($setting->cur_sym); ?>' + totalCoffeePrice.toFixed(2));
                              amountInput.val(totalCoffeePrice).trigger('input.amount');

                              customInput.off('input.custom').on('input.custom', function () {
                                   let inputVal = $(this).val() || 0;
                                   quantityInput.val(inputVal);

                                   let totalCoffeePrice = inputVal * coffeePrice;
                                   modal.find('.total-buy-coffee-amount').text('<?php echo e($setting->cur_sym); ?>' + totalCoffeePrice.toFixed(2));
                                   amountInput.val(totalCoffeePrice).trigger('input.amount');
                              });
                         } else {
                              modal.find('.custom-buy-coffee-amount').removeClass('active');
                              let totalCoffeePrice = selectedAmount * coffeePrice;
                              modal.find('.total-buy-coffee-amount').text('<?php echo e($setting->cur_sym); ?>' + totalCoffeePrice.toFixed(2));
                              amountInput.val(totalCoffeePrice).trigger('input.amount');
                              quantityInput.val(selectedAmount);
                         }
                    });


                    modal.find('select[name="gateway"]').on('change.payment', updatePaymentDetails);


                    modal.on('hidden.bs.modal', function () {
                         modal.find('select[name="gateway"]').off('change.payment');
                         modal.find('[name=amount]').off('input.amount');
                         modal.find('.buy-coffee-amount').off('change.coffee');
                         modal.find('.custom-buy-coffee-amount input').off('input.custom');
                    });

                    modal.modal('show');
               });

               // Image Pack Selection Handler - Both Options Always Visible
               let selectedPackData = {
                    purchaseOption: 'one_time',
                    packId: <?php echo e($imagePacks->firstWhere('quantity', 1)->id ?? $imagePacks->first()->id ?? 0); ?>,
                    quantity: 1,
                    basePrice: <?php echo e($imagePacks->firstWhere('quantity', 1)->price ?? $imagePacks->first()->price ?? 20); ?>,
                    enhancedPrice: <?php echo e($imagePacks->firstWhere('quantity', 1)->enhanced_license_price ?? 0); ?>

               };

               function updateOneTimeInfo() {
                    let sym = '<?php echo e($setting->cur_sym); ?>';
                    let price = selectedPackData.basePrice;
                    let isEnhanced = $('#one-time-enhanced').is(':checked');
                    let enhancedPrice = selectedPackData.enhancedPrice || 0;
                    let total = isEnhanced ? price + enhancedPrice : price;
                    $('#one-time-price').text(sym + total.toFixed(2));
               }

               // Purchase Option Radio Button Handler
               $('input[name="purchase_type"]').on('change', function () {
                    let radio = $(this);
                    let val = radio.val();
                    selectedPackData.purchaseOption = val;

                    // Visual selected border
                    $('.purchase-option').removeClass('selected');
                    radio.closest('.purchase-option').addClass('selected');

                    // When on-demand is selected, sync pack data from the radio's data attributes
                    if (val === 'on_demand') {
                         selectedPackData.packId       = parseInt(radio.data('pack-id'))   || selectedPackData.packId;
                         selectedPackData.quantity     = parseInt(radio.data('quantity'))   || selectedPackData.quantity;
                         selectedPackData.basePrice    = parseFloat(radio.data('price'))    || selectedPackData.basePrice;
                         selectedPackData.enhancedPrice = 0;
                    } else {
                         // Restore one-time pack data from the active pack button
                         let activeBtn = $('.pack-btn-v2.active');
                         if (activeBtn.length) {
                              selectedPackData.packId       = parseInt(activeBtn.data('pack-id'));
                              selectedPackData.quantity     = parseInt(activeBtn.data('quantity'));
                              selectedPackData.basePrice    = parseFloat(activeBtn.data('price'));
                              selectedPackData.enhancedPrice = parseFloat(activeBtn.data('enhanced-price'));
                         }
                         updateOneTimeInfo();
                    }
               });

               // Enhanced license toggle → update displayed price
               $('#one-time-enhanced').on('change', function () {
                    updateOneTimeInfo();
               });

               // On-demand enhanced license toggle → update displayed price
               $('#on-demand-enhanced').on('change', function () {
                    let radio        = $('input[name="purchase_type"][value="on_demand"]');
                    let basePrice    = parseFloat(radio.data('price'))    || 0;
                    let enhancedPrice = parseFloat(radio.data('enhanced-price')) || 0;
                    let qty          = parseInt(radio.data('quantity'))   || 1;
                    let sym          = '<?php echo e($setting->cur_sym); ?>';
                    let isEnhanced   = $(this).is(':checked');
                    let total        = isEnhanced ? basePrice + enhancedPrice : basePrice;
                    let perImage     = qty > 0 ? total / qty : total;

                    $('#on-demand-price').text(sym + perImage.toFixed(2));
                    $('#on-demand-subtitle').text(sym + total.toFixed(2) + ' <?php echo app('translator')->get("no commitment"); ?>');

                    // Keep selectedPackData in sync
                    if (selectedPackData.purchaseOption === 'on_demand') {
                         selectedPackData.basePrice     = total;
                         selectedPackData.enhancedPrice = 0; // already folded in
                    }
               });

               // Pack Button Handler (Only affects One Time Purchase)
               $('.pack-btn-v2').on('click', function () {
                    // Remove active from all pack buttons
                    $('.pack-btn-v2').removeClass('active');
                    // Add active to clicked button
                    $(this).addClass('active');

                    // Update selected pack data
                    selectedPackData.packId = parseInt($(this).data('pack-id'));
                    selectedPackData.quantity = parseInt($(this).data('quantity'));
                    selectedPackData.basePrice = parseFloat($(this).data('price'));
                    selectedPackData.enhancedPrice = parseFloat($(this).data('enhanced-price'));

                    // Update one-time purchase display
                    updateOneTimeInfo();
               });

               // Image Plans Modal - Select pack handler
               $(document).on('click', '.plan-pack-select-btn', function () {
                    let packId = parseInt($(this).data('pack-id'));
                    let matchingBtn = $('.pack-btn-v2[data-pack-id="' + packId + '"]');
                    if (matchingBtn.length) {
                         matchingBtn.trigger('click');
                    } else {
                         // Pack not in current buttons row — update selectedPackData directly
                         let card = $(this).closest('.plan-pack-card');
                         let qty = parseInt(card.data('pack-qty'));
                         let qtyBtn = $('.pack-btn-v2[data-quantity="' + qty + '"]');
                         if (qtyBtn.length) qtyBtn.trigger('click');
                    }
                    // Scroll the download section into view
                    setTimeout(function() {
                         $('.download-pack-section')[0]?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 350);
               });

               // Download Button Handler - always go to checkout (payment gateway)
               $('#downloadButton').on('click', function () {
                    <?php
                         // Check if asset has downloadable files
                         if($asset->video) {
                              // For video assets, if video exists, allow download
                              $hasDownloadableFiles = !empty($asset->video);
                         } else {
                              $hasDownloadableFiles = $asset->imageFiles()->where('status', 1)->exists();
                         }
                    ?>
                    <?php if($hasDownloadableFiles): ?>
                         <?php if($isVideoAsset): ?>
                              // Video asset logic - use selectedData from layout-v2.js
                              let packId = 0;
                              let licenseType = 'standard';
                              let resolutionId = 0;
                              
                              if (typeof window.getSelectedPricingData === 'function') {
                                   let videoData = window.getSelectedPricingData();
                                   
                                   // DEBUG: Log video data
                                   console.log('Video Data:', videoData);
                                   
                                   if (videoData.purchaseOption === 'video_on_demand') {
                                        // For on-demand, we need resolution ID, not pack ID
                                        resolutionId = videoData.videoResolutionId || 0;
                                        licenseType = videoData.videoOnDemandEnhanced ? 'enhanced' : 'standard';
                                        
                                        // CRITICAL FIX: Multiple fallback methods for resolution ID
                                        if (resolutionId === 0) {
                                             // Method 1: Try active resolution button
                                             let activeResolutionBtn = $('.video-resolution-btn.active').first();
                                             if (activeResolutionBtn.length > 0) {
                                                  resolutionId = parseInt(activeResolutionBtn.data('resolution-id')) || 0;
                                                  console.log('🔧 Fallback 1: Using active resolution button ID:', resolutionId);
                                             }
                                        }
                                        
                                        if (resolutionId === 0) {
                                             // Method 2: Try selected resolution from pricing section
                                             let selectedResolution = $('input[name="video_resolution"]:checked').val();
                                             if (selectedResolution) {
                                                  resolutionId = parseInt(selectedResolution) || 0;
                                                  console.log('🔧 Fallback 2: Using checked resolution input:', resolutionId);
                                             }
                                        }
                                        
                                        if (resolutionId === 0) {
                                             // Method 3: Use first available resolution button
                                             let firstResolutionBtn = $('.video-resolution-btn').first();
                                             if (firstResolutionBtn.length > 0) {
                                                  resolutionId = parseInt(firstResolutionBtn.data('resolution-id')) || 0;
                                                  console.log('🔧 Fallback 3: Using first resolution button ID:', resolutionId);
                                             }
                                        }
                                        
                                        if (resolutionId === 0) {
                                             // Method 4: Default to HD resolution (common case)
                                             resolutionId = 2; // Assuming 2 is HD resolution ID
                                             console.log('🔧 Fallback 4: Using default HD resolution ID:', resolutionId);
                                        }
                                        
                                        // Final validation - if still no resolution, use default
                                        if (resolutionId === 0) {
                                             console.log('⚠️ No resolution found, using default HD resolution');
                                             resolutionId = 2; // Default to HD
                                        }
                                        
                                        console.log('✅ Final resolution ID:', resolutionId);
                                        
                                        if (resolutionId === 0) {
                                             alert('Please select a video resolution first.');
                                             return;
                                        }
                                        
                                        console.log('On-demand checkout:', {
                                             resolutionId: resolutionId,
                                             licenseType: licenseType
                                        });
                                        
                                        let checkoutUrl = '<?php echo e(route("user.pack.checkout")); ?>'
                                             + '?resolution_id=' + resolutionId
                                             + '&asset_id=<?php echo e($asset->id); ?>'
                                             + '&license_type=' + licenseType
                                             + '&asset_type=video'
                                             + '&purchase_type=on_demand';
                                        window.location.href = checkoutUrl;
                                   } else {
                                        // For subscription, use pack ID
                                        packId = videoData.packId || 0;
                                        
                                        let checkoutUrl = '<?php echo e(route("user.pack.checkout")); ?>'
                                             + '?pack_id=' + packId
                                             + '&asset_id=<?php echo e($asset->id); ?>'
                                             + '&license_type=standard'
                                             + '&asset_type=video'
                                             + '&purchase_type=pack';
                                        window.location.href = checkoutUrl;
                                   }
                              }
                         <?php else: ?>
                              // Image asset logic - use selectedPackData
                              let packId      = selectedPackData.packId   || 0;
                              let isOnDemand  = selectedPackData.purchaseOption === 'on_demand';
                              let isEnhanced  = isOnDemand ? $('#on-demand-enhanced').is(':checked') : $('#one-time-enhanced').is(':checked');
                              let licenseType = isEnhanced ? 'enhanced' : 'standard';

                              let checkoutUrl = '<?php echo e(route("user.pack.checkout")); ?>'
                                   + '?pack_id=' + packId
                                   + '&asset_id=<?php echo e($asset->id); ?>'
                                   + '&license_type=' + licenseType;
                              window.location.href = checkoutUrl;
                         <?php endif; ?>
                    <?php else: ?>
                         alert('No downloadable files available for this asset.');
                    <?php endif; ?>
               });

               // NEW: Handle download links in modal - SIMPLIFIED (skip availability check)
               $(document).on('click', '.download-resolution-link', function (e) {
                    e.preventDefault();
                    let downloadUrl = $(this).attr('href');
                    
                    // Download directly without checking availability
                    console.log('Downloading:', downloadUrl);
                    window.location.href = downloadUrl;
               });

               // Show balance confirmation modal
               function showBalanceConfirmModal(fileId, downloadUrl, availabilityData) {
                    let modal = $('#balanceConfirmModal');
                    let userBalance = availabilityData.user_balance;
                    let filePrice = availabilityData.file_price;
                    let balanceAfter = userBalance - filePrice;

                    // Update modal content
                    modal.find('#balance-modal-user-balance').text('<?php echo e($setting->cur_sym); ?>' + userBalance.toFixed(2));
                    modal.find('#balance-modal-file-price').text('<?php echo e($setting->cur_sym); ?>' + filePrice.toFixed(2));
                    modal.find('#balance-modal-after').text('<?php echo e($setting->cur_sym); ?>' + balanceAfter.toFixed(2));

                    // Store download URL for confirmation
                    modal.data('download-url', downloadUrl);
                    modal.data('file-id', fileId);

                    // Show modal
                    modal.modal('show');
               }

               // Handle balance confirmation
               $('#confirmBalanceDownload').on('click', function () {
                    let modal = $('#balanceConfirmModal');
                    let downloadUrl = modal.data('download-url');
                    let fileId = modal.data('file-id');

                    // Close modal
                    modal.modal('hide');

                    // Redirect to download (will use balance)
                    // Change URL from with-credits to regular download
                    let regularDownloadUrl = downloadUrl.replace('/with-credits/', '/file/');
                    window.location.href = regularDownloadUrl;
               });

               // Initialize on page load
               $(document).ready(function () {
                    // Initialize with first pack data
                    let firstPack = $('.pack-btn-v2').first();
                    if (firstPack.length) {
                         selectedPackData.packId = parseInt(firstPack.data('pack-id'));
                         selectedPackData.quantity = parseInt(firstPack.data('quantity'));
                         selectedPackData.basePrice = parseFloat(firstPack.data('price'));
                         selectedPackData.enhancedPrice = parseFloat(firstPack.data('enhanced-price'));
                         updateOneTimeInfo();
                    }

                    // Mark the currently checked radio's option as selected
                    $('input[name="purchase_type"]:checked').closest('.purchase-option').addClass('selected');
               });

               // Copy Asset ID function
               window.copyAssetId = function () {
                    let assetId = document.getElementById('asset-id-text').textContent;

                    // Create temporary textarea
                    let tempInput = document.createElement('textarea');
                    tempInput.value = assetId;
                    document.body.appendChild(tempInput);
                    tempInput.select();

                    try {
                         document.execCommand('copy');
                         showToasts('success', '<?php echo app('translator')->get("Asset ID copied to clipboard!"); ?>');
                    } catch (err) {
                         showToasts('error', '<?php echo app('translator')->get("Failed to copy"); ?>');
                    }

                    document.body.removeChild(tempInput);
               }

               // Asset Dropdown Menu Toggle
               $(document).on('click', '.asset-menu-btn', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const $wrapper = $(this).closest('.asset-menu-wrapper');
                    const $dropdown = $wrapper.find('.asset-dropdown-menu');
                    
                    // Close all other dropdowns
                    $('.asset-dropdown-menu').not($dropdown).hide();
                    
                    // Toggle current dropdown
                    $dropdown.toggle();
               });

               // Close dropdown when clicking outside
               $(document).on('click', function(e) {
                    if (!$(e.target).closest('.asset-menu-wrapper').length) {
                         $('.asset-dropdown-menu').hide();
                    }
               });

               // Delete asset button
               $(document).on('click', '.delete-asset-btn', function(e) {
                    e.preventDefault();
                    const assetId = $(this).data('asset-id');
                    
                    if (confirm('<?php echo app('translator')->get("Are you sure you want to delete this asset?"); ?>')) {
                         // Add your delete logic here
                         console.log('Delete asset:', assetId);
                         showToasts('info', '<?php echo app('translator')->get("Delete functionality will be implemented"); ?>');
                    }
               });

          })(jQuery);
     </script>

     <!-- Description toggle -->
     <script>
          document.addEventListener('DOMContentLoaded', function () {
               document.querySelectorAll('.asset-desc-wrap').forEach(function (wrap) {
                    var p    = wrap.querySelector('.asset-desc-text');
                    var link = wrap.querySelector('.asset-desc-toggle');
                    var expanded = false;

                    // Check if text actually overflows (needs toggle)
                    // Temporarily remove padding to measure natural text width
                    p.style.paddingRight = '0';
                    p.style.overflow = 'visible';
                    var overflows = p.scrollWidth > wrap.clientWidth;
                    p.style.overflow = 'hidden';

                    if (!overflows) {
                         // Text fits in one line — hide the toggle
                         link.style.display = 'none';
                    } else {
                         p.style.paddingRight = '74px';
                    }

                    link.addEventListener('click', function (e) {
                         e.preventDefault();
                         expanded = !expanded;
                         if (expanded) {
                              p.style.whiteSpace  = 'normal';
                              p.style.overflow    = 'visible';
                              p.style.paddingRight = '0';
                              link.style.position  = 'static';
                              link.style.background = 'transparent';
                              link.style.paddingLeft = '0';
                              link.style.display   = 'block';
                              link.style.textAlign = 'right';
                              link.textContent = '<?php echo e(__("See less")); ?>';
                         } else {
                              p.style.whiteSpace   = 'nowrap';
                              p.style.overflow     = 'hidden';
                              p.style.paddingRight = '74px';
                              link.style.position  = 'absolute';
                              link.style.right     = '0';
                              link.style.top       = '0';
                              link.style.background = '#fff';
                              link.style.paddingLeft = '4px';
                              link.style.display   = 'inline';
                              link.style.textAlign = '';
                              link.textContent = '<?php echo e(__("See more")); ?>';
                         }
                    });
               });
          });
     </script>

     <!-- Layout V2 JS -->
     <script src="<?php echo e(asset('assets/themes/primary/js/layout-v2.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make($activeTheme . 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/page/assetDetail.blade.php ENDPATH**/ ?>