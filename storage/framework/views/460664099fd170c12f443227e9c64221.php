<?php
    $popularCollectionContent = getSiteData('popular_collection.content', true);
    $userExcludedColumn = ['image', 'cover_image', 'firstname', 'lastname', 'email', 'country_code', 'country_name', 'mobile', 'author_data', 'reason', 'joined_at', 'ref_by', 'balance', 'password', 'address', 'status', 'kyc_data', 'kc', 'ec', 'sc', 'ver_code', 'ver_code_send_at', 'ts', 'tc', 'tsc', 'ban_reason', 'remember_token'];
        
     $collections = App\Models\Collection::active()->public()->whereHas('images')
                    ->with([
                        'user' => fn($query) => $query->select(getSelectedColumns('users', $userExcludedColumn)),
                        'images' => fn($query) => $query->select('images.id', 'images.image_name', 'images.status', 'images.tags')])
                    ->latest()->limit(8)->get();
?>

<!-- ========== Popular Collection Section Start ========== -->
<section class="collection py-120">
    <div class="container">
         <div class="row justify-content-center">
              <div class="col-xl-6 col-md-7">
                   <div class="section-heading text-center">
                        <h6 class="section-heading__subtitle slide-to-left"><?php echo e(__($popularCollectionContent?->data_info?->title)); ?></h6>
                        <h2 class="section-heading__title slide-to-left"><?php echo e(__($popularCollectionContent?->data_info?->subtitle)); ?></h2>
                   </div>
              </div>
         </div>

         <?php if($collections->isNotEmpty()): ?>
               <div class="row g-4 justify-content-center">
                    <?php
                         $defaultCollectionContent = getSiteData('default_collection.content', true);

                         $defaultImages = [
                              getImage($activeThemeTrue . 'images/site/default_collection/' . $defaultCollectionContent?->data_info?->first_image, null),
                              getImage($activeThemeTrue . 'images/site/default_collection/' . $defaultCollectionContent?->data_info?->second_image, null),
                              getImage($activeThemeTrue . 'images/site/default_collection/' . $defaultCollectionContent?->data_info?->third_image, null),
                         ];
                    ?>
                    <?php $__currentLoopData = $collections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $collection): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                         <?php
                              $assets = $collection->images->pluck('tags')->toArray();
                              $tags   = !empty($assets) ? array_slice(array_unique(array_merge(...array_filter($assets))), 0, 6) : [];

                              $finalImages = [];

                              $collectionImages = $collection->images->shuffle();

                              foreach ($collectionImages as $img) {
                                   $finalImages[] = imageUrl(getFilePath('stockImage'), $img->image_name);
                              }

                              if (count($finalImages) < 3) {
                                   $remaining = 3 - count($finalImages);
                                   $finalImages = array_merge($finalImages, array_slice($defaultImages, 0, $remaining));
                              }

                              shuffle($finalImages);
                              $finalImages = array_slice($finalImages, 0, 3);
                         ?>

                         <div class="col-xl-3 col-lg-4 col-sm-6 col-xsm-6 fade-bottom">
                              <div class="collection__card">
                                   <a href="<?php echo e(route('collection.detail', [encrypt($collection->id), slug($collection->title)])); ?>" class="collection__card__thumb">
                                        <span class="collection__card__thumb__badge"><?php echo e(formatNumber($collection->images->count())); ?> <?php echo app('translator')->get('Assets'); ?></span>
                                        <div class="collection__card__thumb__inner">
                                             <?php $__currentLoopData = $finalImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgSrc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                  <div class="collection__card__thumb__img">
                                                       <img src="<?php echo e($imgSrc); ?>" alt="Image">
                                                  </div>
                                             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                   </a>
                                   <div class="collection__card__txt">
                                        <h3 class="collection__card__name"><a href="<?php echo e(route('collection.detail', [encrypt($collection->id), slug($collection->title)])); ?>"><?php echo e(__($collection->title)); ?></a></h3>
                                        <span class="collection__card__info"><?php echo app('translator')->get('Created by'); ?> <a href="<?php echo e($collection->user->author_status == ManageStatus::AUTHOR_APPROVED ? route('author.profile', [encrypt($collection->user_id), slug($collection->user->author_name)]) : route('member.user.profile', [encrypt($collection->user_id), slug($collection->user->username)])); ?>"><?php echo e(__($collection->user->username)); ?></a></span>
                                        <?php if(count($tags)): ?>
                                             <div class="collection__card__tags">
                                                  <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                  <a href="<?php echo e(route('all.assets', ['tag' => $tag])); ?>" class="collection__card__tag"><?php echo e((ucfirst($tag))); ?></a>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                             </div>
                                        <?php endif; ?>
                                   </div>
                              </div>
                         </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </div>
          <?php else: ?>
               <div class="product__row product__row-empty">
                   <div class="no-data-found">
                       <img src="<?php echo e(getImage('assets/universal/images/noData.png')); ?>" alt="No Data Found">
                       <span><?php echo app('translator')->get('No Trending Collection Found'); ?></span>
                   </div>
               </div>
           <?php endif; ?>
    </div>
</section>
<!-- ========== Popular Collection Section End ========== --><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/sections/popularCollection.blade.php ENDPATH**/ ?>