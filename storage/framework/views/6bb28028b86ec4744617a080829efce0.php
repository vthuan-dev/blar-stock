<!-- ==================== Footer Start Here ==================== -->
<?php
    $content     = getSiteData('footer.content', true);
    $elements    = getSiteData('footer.element');
    $contactInfo = getSiteData('contact_us.content', true);
    $policyPages = getSiteData('policy_pages.element', false, null, true);
?>
<footer class="footer-area">
    <div class="footer-area__bg bg-img" data-background-image="<?php echo e(getImage($activeThemeTrue . 'images/site/footer/' . $content?->data_info?->bg_image, '1920x1280')); ?>"></div>
    <div class="container">
        <div class="footer-area__wrap">
            <div class="py-60">
                <div class="row gy-5">
                    <div class="col-xl-4 col-md-3 col-sm-3 col-3" style="position: relative; left: -20px;">
                        <div class="footer-item">
                            <div class="footer-item__logo">
                                <a href="<?php echo e(route('home')); ?>"> <img src="<?php echo e(getImage(getFilePath('logoFavicon').'/logo_light.png')); ?>" alt="logo"></a>
                            </div>
                            <p class="footer-item__desc"><?php echo e(__($content?->data_info?->description)); ?></p>
                            <ul class="social-list">
                                <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="social-list__item"><a href="<?php echo e($element?->data_info?->social_site_link); ?>" class="social-list__link flex-center"><?php echo $element?->data_info?->social_site_icon; ?></a> </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-xl-2 col-md-2 col-sm-2 col-2 ps-xl-5" style="position: relative; left: -10px;">
                        <div class="footer-item">
                            <h5 class="footer-item__title"><?php echo app('translator')->get('Useful Link'); ?></h5>
                            <ul class="footer-menu">
                                <li class="footer-menu__item"><a href="<?php echo e(route('home')); ?>" class="footer-menu__link"><?php echo app('translator')->get('Home'); ?></a></li>
                                <li class="footer-menu__item"><a href="<?php echo e(route('author.index')); ?>" class="footer-menu__link"><?php echo app('translator')->get('Contributors'); ?> </a></li>
                                <li class="footer-menu__item"><a href="<?php echo e(route('contact')); ?>" class="footer-menu__link"><?php echo app('translator')->get('Contact Us'); ?> </a></li>
                                <li class="footer-menu__item"><a href="<?php echo e(route('user.author.form')); ?>" class="footer-menu__link"><?php echo app('translator')->get('Apply to Contributor'); ?></a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-3 col-sm-3 col-3" style="position: relative; left: -15px;">
                        <div class="footer-item">
                            <h5 class="footer-item__title"><?php echo app('translator')->get('Policies'); ?></h5>
                            <ul class="footer-menu">
                                <li class="footer-menu__item"><a href="<?php echo e(route('cookie.policy')); ?>" class="footer-menu__link"><?php echo app('translator')->get('Cookie Policy'); ?></a></li>

                                <?php $__currentLoopData = $policyPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $policy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="footer-menu__item"><a href="<?php echo e(route('policy.pages', [slug($policy->data_info->title), $policy->id])); ?>" class="footer-menu__link"><?php echo e(__($policy->data_info->title)); ?> </a></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-4 col-sm-4 col-4" style="position: relative; left: -20px;">
                        <div class="footer-item">
                            <h5 class="footer-item__title"><?php echo app('translator')->get('Contact With Us'); ?></h5>
                            <ul class="footer-contact-menu">
                                <li class="footer-contact-menu__item"> 
                                    <div class="footer-contact-menu__item-icon">
                                        <i class="ti ti-map-pin"></i>
                                    </div>
                                    <div class="footer-contact-menu__item-content" title="<?php echo e(__($contactInfo?->data_info?->address)); ?>">
                                        <p><?php echo e(__(strLimit($contactInfo?->data_info?->address, 70))); ?></p>
                                    </div>
                                </li>
                                <li class="footer-contact-menu__item"> 
                                    <div class="footer-contact-menu__item-icon">
                                        <i class="ti ti-mail"></i>
                                    </div>
                                    <div class="footer-contact-menu__item-content" title="<?php echo e($contactInfo?->data_info?->email); ?>">
                                        <p><?php echo e(strLimit($contactInfo?->data_info?->email, 30)); ?></p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Top End-->
        
            <!-- bottom Footer -->
            <div class="bottom-footer" style="padding-top: 8px; padding-bottom: 22px; margin-top: 0;">
                <div class="text-center">
                    <p class="bottom-footer__text mb-0" style="position: relative; top: -5px;"><?php echo e(__($content?->data_info?->copyright_text)); ?></p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- ==================== Footer End Here ==================== -->

<style>
    .footer-area {
        margin-bottom: 0 !important;
        background-color: #1c1c1c; /* Fallback matching the dark footer */
        overflow: hidden;
    }
    .bottom-footer {
        padding-top: 10px;
        margin-top: -10px;
    }
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    .page-wrapper {
        display: flex;
        flex-direction: column;
        flex: 1 0 auto;
    }
    .main-content-wrapper {
        display: flex;
        flex-direction: column;
        flex: 1 0 auto;
    }
    .content-area,
    .page-wrapper > .main-content-wrapper > div:first-child {
        flex: 1 0 auto;
    }
    .footer-area {
        margin-top: auto;
    }
</style><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/partials/footer.blade.php ENDPATH**/ ?>