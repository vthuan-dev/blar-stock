<div class="author-masonry-item <?php echo e($authorAsset->video ? 'product-video' : 'product-image'); ?>">
     <a href="<?php echo e(route('asset.detail', [encrypt($authorAsset->id), slug($authorAsset->title)])); ?>"
          <?php if($authorAsset->video): ?> data-video-src="<?php echo e(videoFileUrl($authorAsset->video)); ?>" <?php endif; ?>
          class="author-masonry-item__thumb">
          <img src="<?php echo e(smartImageUrl($authorAsset->thumb)); ?>"
               alt="<?php echo e(__($authorAsset->title)); ?>">
          <div class="author-masonry-item__overlay">
               <span class="author-masonry-item__title"><?php echo e(__($authorAsset->title)); ?></span>
          </div>
     </a>

     <div class="author-masonry-item__badges">
          <?php if($authorAsset->video): ?>
               <span class="product__card__badge video"><i class="ti ti-video"></i></span>
          <?php endif; ?>
          <?php if($authorAsset->imageFiles->isNotEmpty()): ?>
               <span class="product__card__badge premium"><i class="ti ti-crown"></i></span>
          <?php endif; ?>
     </div>

     
     <?php if($authorAsset->video && $authorAsset->videoFiles->isNotEmpty()): ?>
          <?php
               $firstVideoFile = $authorAsset->videoFiles->first();
               $duration = $firstVideoFile ? $firstVideoFile->formatted_duration : null;
          ?>
          <?php if($duration && $duration !== 'N/A'): ?>
               <div class="product__card__video-duration">
                    <i class="ti ti-video"></i> <?php echo e($duration); ?>

               </div>
          <?php endif; ?>
     <?php endif; ?>

     <div class="author-masonry-item__actions">
          <?php if($user): ?>
               <?php
                    $isLiked = $authorAsset->likes->isNotEmpty();
               ?>
               <button title="<?php echo e($isLiked ? trans('Liked') : trans('Like')); ?>"
                    class="action-btn likeBtn <?php if($isLiked): ?> active <?php endif; ?>"
                    data-asset_id="<?php echo e($authorAsset->id); ?>" data-user_id="<?php echo e($user->id); ?>">
                    <i class="ti ti-heart"></i>
               </button>
               <button class="action-btn collectionBtn" title="<?php echo app('translator')->get('Collect'); ?>"
                    data-user_id="<?php echo e($user->id); ?>" data-asset_id="<?php echo e($authorAsset->id); ?>">
                    <i class="ti ti-folder-plus"></i>
               </button>
          <?php else: ?>
               <button role="button" title="<?php echo app('translator')->get('Like'); ?>" class="action-btn signInfoBtn"
                    data-label_text="<?php echo e(trans('Like')); ?>"><i class="ti ti-heart"></i></button>
               <button role="button" title="<?php echo app('translator')->get('Collect'); ?>" class="action-btn signInfoBtn"
                    data-label_text="<?php echo e(trans('Add to collection')); ?>"><i
                         class="ti ti-folder-plus"></i></button>
          <?php endif; ?>
          <button title="<?php echo app('translator')->get('Share'); ?>" class="action-btn shareAssetBtn"
               data-route="<?php echo e(route('asset.detail', [encrypt($authorAsset->id), slug($authorAsset->id), slug($authorAsset->title)])); ?>"
               data-encoded_route="<?php echo e(urlencode(route('asset.detail', [encrypt($authorAsset->id), slug($authorAsset->title)]))); ?>"
               data-asset_title="<?php echo e($authorAsset->title); ?>">
               <i class="ti ti-share-3"></i>
          </button>

          <div class="asset-menu-wrapper" style="position: relative;">
               <button class="action-btn asset-menu-btn" title="<?php echo app('translator')->get('More options'); ?>">
                    <i class="ti ti-dots-vertical"></i>
               </button>
               <div class="asset-dropdown-menu" style="display: none;">
                    <a href="<?php echo e(route('asset.detail', [encrypt($authorAsset->id), slug($authorAsset->title)])); ?>" class="dropdown-item">
                         <i class="ti ti-send"></i> <?php echo app('translator')->get('Gửi'); ?>
                    </a>
                    <a href="#" class="dropdown-item delete-asset-btn" data-asset-id="<?php echo e($authorAsset->id); ?>">
                         <i class="ti ti-trash"></i> <?php echo app('translator')->get('Xóa'); ?>
                    </a>
                    <a href="<?php echo e(smartImageUrl($authorAsset->image_name)); ?>" target="_blank" class="dropdown-item">
                         <i class="ti ti-eye"></i> <?php echo app('translator')->get('Xem bản xem trước lớn'); ?>
                    </a>
               </div>
          </div>
     </div>
</div>
<?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/partials/author-asset-item.blade.php ENDPATH**/ ?>