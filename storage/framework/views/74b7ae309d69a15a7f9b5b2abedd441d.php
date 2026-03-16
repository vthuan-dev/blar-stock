<?php if($assets->isNotEmpty()): ?>
     <div class="product__row">
          <?php $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
               <div class="product__card <?php echo e($asset->video ? 'product-video' : 'product-image'); ?>">
                    <a href="<?php echo e(route('asset.detail', [encrypt($asset->id), slug($asset->title)])); ?>" <?php if($asset->video): ?> data-video-src="<?php echo e(videoFileUrl($asset->video)); ?>" <?php endif; ?> class="product__card__thumb">
                         <img src="<?php echo e(smartImageUrl($asset->thumb)); ?>" alt="Image"
                              onerror="this.closest('.product__card').style.display='none'">
                    </a>
                    <div class="product__card__txt">
                         <p class="product__card__name"><?php echo e(__($asset->category->name)); ?></p>
                         <a href="<?php echo e(route('all.assets', ['category_id' => $asset->category_id])); ?>" class="product__card__btn"><i class="ti ti-stack-2"></i> <?php echo app('translator')->get('View Category'); ?></a>
                    </div>
                    <div class="product__card__badges">
                         <?php if($asset->video): ?> 
                              <span class="product__card__badge video"><i class="ti ti-video"></i></span>
                         <?php endif; ?>

                         <?php if($asset->imageFiles->isNotEmpty()): ?>
                              <span class="product__card__badge premium"><i class="ti ti-crown"></i></span>
                         <?php endif; ?>
                    </div>

                    
                    <?php if($asset->fileType): ?>
                         <?php
                              $typeSlug = strtolower($asset->fileType->slug ?? $asset->fileType->name ?? '');
                              $isVideo = ($typeSlug === 'video' || $asset->video);
                         ?>
                         <div class="product__card__asset-type <?php echo e($isVideo ? 'has-text' : ''); ?>">
                              <?php if($isVideo): ?>
                                   
                                   <svg width="20" height="16" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 1px 3px rgba(0, 0, 0, 0.8));">
                                        <path id="frame" d="M2.667 6v21.333H24c2.933 0 5.333-2.4 5.333-5.333V6H2.666zm24 16c0 1.467-1.2 2.667-2.667 2.667H5.333v-16h21.333V22z" fill="white"/>
                                        <path id="triangle" d="M12 11.867v9.6l9.6-4.8-9.6-4.8z" fill="white"/>
                                   </svg>
                                   <?php
                                        $duration = null;
                                        $availableResolutions = [];
                                        
                                        // ✅ PRIORITY 1: Lấy duration từ database (đã lưu từ frontend)
                                        if ($asset->duration) {
                                             $duration = $asset->duration;
                                        }
                                        
                                        // PRIORITY 2: Lấy từ videoFiles nếu chưa có
                                        if (!$duration && $asset->videoFiles && $asset->videoFiles->isNotEmpty()) {
                                             $firstVideoFile = $asset->videoFiles->first();
                                             if ($firstVideoFile && $firstVideoFile->duration) {
                                                  $duration = $firstVideoFile->formatted_duration;
                                             }
                                             
                                             // Lấy tất cả độ phân giải có sẵn
                                             $resolutions = $asset->videoFiles->pluck('resolution')->unique()->toArray();
                                             $resolutionOrder = ['4K', 'HD', 'SD'];
                                             
                                             foreach ($resolutionOrder as $res) {
                                                  if (in_array($res, $resolutions)) {
                                                       $availableResolutions[] = $res;
                                                  }
                                             }
                                        }
                                        
                                        // Final fallback
                                        if (!$duration || $duration === 'N/A') {
                                             $duration = '0:30';
                                        }
                                        
                                        // Tạo chuỗi hiển thị độ phân giải
                                        if (!empty($availableResolutions)) {
                                             $resolutionText = implode(' ', $availableResolutions);
                                        } else {
                                             // Fallback: Hiển thị tất cả độ phân giải mặc định
                                             $resolutionText = '4K HD SD';
                                        }
                                   ?>
                                   <span class="badge-text"><?php echo e($resolutionText); ?> <?php echo e($duration); ?></span>
                              <?php else: ?>
                                   <?php
                                        $typeMap = [
                                             'photo' => ['icon' => 'ti-photo'],
                                             'vector' => ['icon' => 'ti-vector'],
                                             'illustration' => ['icon' => 'ti-palette'],
                                             '3d object' => ['icon' => 'ti-box'],
                                             'ai-generated' => ['icon' => 'ti-sparkles']
                                        ];
                                        $typeInfo = $typeMap[$typeSlug] ?? ['icon' => 'ti-file'];
                                   ?>
                                   <i class="ti <?php echo e($typeInfo['icon']); ?>"></i>
                              <?php endif; ?>
                         </div>
                    <?php endif; ?>

                    <div class="product__card__action">
                         <?php if($user): ?>
                              <?php
                                   $isLiked = $asset->likes->isNotEmpty();
                              ?>
          
                              <button title="<?php echo e($isLiked ? trans('Liked') : trans('Like')); ?>" data-bs-placement="left" class="likeBtn <?php if($isLiked): ?> active <?php endif; ?>"
                                   data-asset_id="<?php echo e($asset->id); ?>"
                                   data-user_id="<?php echo e($user->id); ?>">
                                   <i class="ti ti-heart"></i>
                              </button>
                              <button class="collectionBtn" title="<?php echo app('translator')->get('Collect'); ?>" 
                                   data-bs-placement="left"
                                   data-user_id="<?php echo e($user->id); ?>"
                                   data-asset_id="<?php echo e($asset->id); ?>">
                                   <i class="ti ti-folder-plus"></i>
                              </button>                    
                         <?php else: ?>
                              <button role="button" title="<?php echo app('translator')->get('Like'); ?>" data-bs-placement="left" class="signInfoBtn" data-label_text="<?php echo e(trans('Like')); ?>"><i class="ti ti-heart"></i></button>
                              <button role="button" title="<?php echo app('translator')->get('Collect'); ?>" data-bs-placement="left" class="signInfoBtn" data-label_text="<?php echo e(trans('Add to collection')); ?>"><i class="ti ti-folder-plus"></i></button>
                         <?php endif; ?>
          
                         <button title="<?php echo app('translator')->get('Share'); ?>" data-bs-placement="left" class="shareAssetBtn"
                              data-route="<?php echo e(route('asset.detail', [encrypt($asset->id), slug($asset->title)])); ?>"
                              data-encoded_route="<?php echo e(urlencode(route('asset.detail', [encrypt($asset->id), slug($asset->title)]))); ?>"
                              data-asset_title="<?php echo e($asset->title); ?>">
                              <i class="ti ti-share-3"></i>
                         </button>
                    </div>
               </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
     </div>
<?php else: ?>
     <div class="product__row product__row-empty">
          <div class="no-data-found">
          <img src="<?php echo e(getImage('assets/universal/images/noData.png')); ?>" alt="No Data Found">
          <span><?php echo app('translator')->get('No Assets Found'); ?></span>
          </div>
     </div>
<?php endif; ?>

<?php if($assets->hasPages()): ?>
     <div class="search-result__pagination d-flex allAssetsPagination" id="allAssetsPagination">
          <?php if($assets->onFirstPage()): ?>
              <a class="search-result__pagination__page-1 disabled"><i class="ti ti-arrow-bar-to-left"></i> <?php echo app('translator')->get('Go to page 1'); ?></a>
          <?php else: ?>
              <a href="<?php echo e($assets->url(1)); ?>" class="search-result__pagination__page-1"><i class="ti ti-arrow-bar-to-left"></i> <?php echo app('translator')->get('Go to page 1'); ?></a>
          <?php endif; ?>
          
          <div class="d-flex gap-2">
               <?php if($assets->previousPageUrl()): ?>
                    <a href="<?php echo e($assets->previousPageUrl()); ?>" class="btn btn-outline--base py-2 px-3"><i class="ti ti-arrow-left"></i></a>                   
               <?php endif; ?>

               <?php if($assets->nextPageUrl()): ?>
                    <a href="<?php echo e($assets->nextPageUrl()); ?>" class="btn btn--base py-2 px-4"><?php echo app('translator')->get('Next Page'); ?> <i class="ti ti-arrow-right"></i></a>                   
               <?php endif; ?>
          </div>
          <div class="search-result__pagination__input">
               <form class="allAssetsPaginationForm">
                    <span><?php echo app('translator')->get('Page'); ?> <input type="number" class="form--control form--control--sm d-inline" id="pageNumberInput" value="<?php echo e($assets->currentPage()); ?>" min="1" max="<?php echo e($assets->lastPage()); ?>"> <?php echo app('translator')->get('of'); ?> <?php echo e($assets->lastPage()); ?></span>
               </form>
          </div>
     </div> 
<?php endif; ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/ajax/assets.blade.php ENDPATH**/ ?>