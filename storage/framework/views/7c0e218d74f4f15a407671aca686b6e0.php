<?php
    $callToSellContent = getSiteData('call_to_sell.content', true);
?>
<!-- ========== Call To Sell Section Start ========== -->
<div class="call-to-sell py-120">
    <div class="container">
         <div class="call-to-action__card">
              <div class="row g-4 align-items-center justify-content-between">
                   <div class="col-lg-6 col-md-6">
                        <div class="call-to-sell__txt fade-bottom">
                             <div class="section-heading">
                                  <h6 class="section-heading__subtitle slide-to-left"><?php echo e(__($callToSellContent?->data_info?->heading)); ?></h6>
                                  <h2 class="section-heading__title slide-to-left"><?php echo e(__($callToSellContent?->data_info?->subheading)); ?></h2>
                             </div>
                             <p class="call-to-sell__desc"><?php echo e(__($callToSellContent?->data_info?->description)); ?></p>
                             <a href="<?php echo e(route('user.asset.add')); ?>" class="btn btn--base"><?php echo e(__($callToSellContent?->data_info?->link_text)); ?></a>
                        </div>
                   </div>
                   <div class="col-lg-5 col-md-6">
                        <div class="call-to-sell__img fade-bottom">
                             <img src="<?php echo e(getImage($activeThemeTrue . 'images/site/call_to_sell/' . $callToSellContent?->data_info?->image, '726x662')); ?>" alt="Image">
                        </div>
                   </div>
              </div>
         </div>
    </div>
</div>
<!-- ========== Call To Sell Section End ========== --><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/sections/callToSell.blade.php ENDPATH**/ ?>