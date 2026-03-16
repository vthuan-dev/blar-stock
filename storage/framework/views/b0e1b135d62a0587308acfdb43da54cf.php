<?php
    $callToActionContent = getSiteData('call_to_action.content', true);
?>
<!-- ========== Call To Action Section Start ========== -->
<section class="call-to-action py-120">
     <div class="container" style="max-width: 75%; margin: 0 auto;">
          <div class="call-to-action__bg bg-img" data-background-image="<?php echo e(getImage($activeThemeTrue . 'images/site/call_to_action/' . $callToActionContent?->data_info?->bg_image, '1920x1080')); ?>">
               <div class="row justify-content-end align-items-center g-4">
                    <div class="col-lg-6">
                         <div class="call-to-action__txt fade-bottom">
                              <div class="section-heading section-heading-light">
                                   <h6 class="section-heading__subtitle slide-to-left"><?php echo e(__($callToActionContent?->data_info?->heading)); ?></h6>
                                   <h2 class="section-heading__title slide-to-left"><?php echo e(__($callToActionContent?->data_info?->subheading)); ?></h2>
                              </div>
                              <p><?php echo e(__($callToActionContent?->data_info?->description)); ?></p>
                              <a href="<?php echo e(route('user.register')); ?>" class="btn btn--base"><?php echo e(__($callToActionContent?->data_info?->link_text)); ?></a>
                         </div>
                    </div>
               </div>
          </div>
     </div>
</section>
<!-- ========== Call To Action Section End ========== --><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/sections/callToAction.blade.php ENDPATH**/ ?>