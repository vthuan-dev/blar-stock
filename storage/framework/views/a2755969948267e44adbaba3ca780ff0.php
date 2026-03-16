<!-- ========== Product Section Start ========== -->
<?php
    $excludedColumns = ['user_id', 'image_name', 'track_id', 'uploaded_date', 'image_width', 'image_height', 'extensions', 'description', 'tags', 'colors', 'total_like', 'is_featured', 'attribution', 'total_view', 'reason', 'admin_id', 'reviewer_id', 'total_earning'];
        
    $topAssets =  App\Models\Image::activeCheck()->with(['category', 'imageFiles' => fn($query) => $query->active()->premium(), 'videoFiles' => fn($query) => $query->active(), 'likes' => fn($query) => $query->when(auth()->id(), fn($q) => $q->where('user_id', auth()->id()))])->select(getSelectedColumns('images', $excludedColumns))->latest()->limit(30)->get();
?>

<div class="product pb-120">
    <div class="container" style="max-width: 75%; margin: 0 auto; padding-left: 0; padding-right: 0;">
        <div class="section-heading-2">
            <div class="row align-items-end">
                <div class="col-sm-6">
                    <h2 class="section-heading-2__title" style="margin-left: 40px;"><?php echo app('translator')->get('A Few Picks You’ll Enjoy'); ?></h2>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex justify-content-sm-end justify-content-center">
                        <a href="<?php echo e(route('all.assets')); ?>" class="section-heading-2__link"><?php echo app('translator')->get('View More'); ?> <i class="ti ti-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <?php if($topAssets->isNotEmpty()): ?>
            <div class="product__row tiles-wrap">
                <?php $__currentLoopData = $topAssets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="product__card <?php echo e($asset->video ? 'product-video' : 'product-image'); ?>" data-title="<?php echo e(__($asset->title)); ?>">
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

                        
                        <?php if($asset->video && $asset->videoFiles->isNotEmpty()): ?>
                            <?php
                                $firstVideoFile = $asset->videoFiles->first();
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
                    <img src="<?php echo e(asset('assets/universal/images/noData.png')); ?>" alt="<?php echo app('translator')->get('No Top Contributor Found'); ?>">
                    <span><?php echo app('translator')->get('No Assets Found'); ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<!-- ========== Product Section End ========== -->




<?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/sections/product.blade.php ENDPATH**/ ?>