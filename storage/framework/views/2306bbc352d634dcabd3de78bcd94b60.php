<?php $__env->startSection('content'); ?>
    <section class="account">
        <div class="account__form">
            <div class="account__form__bg bg-img" data-background-image="<?php echo e(getImage($activeThemeTrue . 'images/site/login/' . $siteData?->data_info?->image, '1920x1280')); ?>"></div>
            <div class="account__form__container">
                <div class="account__top d-flex justify-content-between align-items-center">
                    <div class="logo">
                        <a href="<?php echo e(route('home')); ?>"><img src="<?php echo e(getImage(getFilePath('logoFavicon').'/logo_dark.png')); ?>" alt="Logo"></a>
                    </div>
                    <a href="<?php echo e(route('home')); ?>" class="back-to-home"><i class="ti ti-home"></i></a>
                </div>
                <div class="account__form__content">
                    <h3 class="account__form__title"><?php echo e(__($siteData?->data_info?->heading)); ?></h3>
                    <p><?php echo e(__($siteData?->data_info?->subheading)); ?></p>
                </div>
                <form method="POST" class="verify-gcaptcha">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label for="email" class="form--label"><?php echo app('translator')->get('Email Address'); ?></label>
                            <input type="text" class="form--control" id="email" name="username" value="<?php echo e(old('username')); ?>" required>
                        </div>

                        <div class="col-sm-12 form-group">
                            <label for="your-password" class="form--label"><?php echo app('translator')->get('Password'); ?></label>
                            <div class="position-relative">
                                <input id="your-password" type="password" class="form-control form--control" name="password" required>
                                <span class="password-show-hide ti ti-eye toggle-password" id="#your-password"></span>
                            </div>
                        </div>

                        <?php if (isset($component)) { $__componentOriginalff0a9fdc5428085522b49c68070c11d6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff0a9fdc5428085522b49c68070c11d6 = $attributes; } ?>
<?php $component = App\View\Components\Captcha::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('captcha'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Captcha::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalff0a9fdc5428085522b49c68070c11d6)): ?>
<?php $attributes = $__attributesOriginalff0a9fdc5428085522b49c68070c11d6; ?>
<?php unset($__attributesOriginalff0a9fdc5428085522b49c68070c11d6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalff0a9fdc5428085522b49c68070c11d6)): ?>
<?php $component = $__componentOriginalff0a9fdc5428085522b49c68070c11d6; ?>
<?php unset($__componentOriginalff0a9fdc5428085522b49c68070c11d6); ?>
<?php endif; ?>

                        <div class="col-sm-12 form-group">
                            <div class="d-flex flex-wrap justify-content-between">
                                <div class="form--check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="remember"><?php echo app('translator')->get('Remember me'); ?> </label>
                                </div>
                                <a href="<?php echo e(route('user.password.request.form')); ?>" class="forgot-password text--base"><?php echo app('translator')->get('Forgot Your Password'); ?>?</a>
                            </div>
                        </div>
                        
                        <div class="col-sm-12 form-group">
                            <button type="submit" class="btn btn--base w-100"><?php echo e(__($siteData?->data_info?->submit_button_text)); ?></button>
                        </div>

                        <div class="col-sm-12">
                            <div class="have-account text-center">
                                <p class="have-account__text"><?php echo app('translator')->get('Don\'t Have An Account'); ?>? <a href="<?php echo e(route('user.register')); ?>" class="have-account__link text--base fw-semibold"><?php echo app('translator')->get('Create Account'); ?></a></p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="account__img bg-img" data-background-image="<?php echo e(getImage($activeThemeTrue . 'images/site/login/' . $siteData?->data_info?->bg_image, '1920x1280')); ?>"></div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make($activeTheme. 'layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/user/auth/login.blade.php ENDPATH**/ ?>