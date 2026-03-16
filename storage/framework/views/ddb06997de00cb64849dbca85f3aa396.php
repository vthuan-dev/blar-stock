<!DOCTYPE html>
<html lang="<?php echo e(config('app.locale')); ?>" itemscope itemtype="http://schema.org/WebPage">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> <?php echo e($setting->siteName(__($pageTitle))); ?></title>

    <?php echo $__env->make('partials.seo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <link rel="stylesheet" href="<?php echo e(asset('assets/universal/css/bootstrap.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/universal/css/tabler.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset($activeThemeTrue . 'css/jquery.bxslider.min.css')); ?>">

    <?php echo $__env->yieldPushContent('page-style-lib'); ?>

    <link rel="stylesheet" href="<?php echo e(asset($activeThemeTrue . 'css/main.css')); ?>?v=<?php echo e(time()); ?>">
    
    <link rel="stylesheet" href="<?php echo e(asset($activeThemeTrue . 'css/header-dropdown-fix.css')); ?>?v=<?php echo e(time()); ?>">

    <?php echo $__env->yieldPushContent('page-style'); ?>

    <link rel="stylesheet"
        href="<?php echo e(asset($activeThemeTrue . 'css/color.php?color1=' . $setting->first_color . '&color2=' . $setting->second_color)); ?>">
</head>

<body>
    <style>
        /* Ensure footer always stays at bottom */
        html {
            height: 100%;
        }

        body {
            min-height: 100%;
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .main-content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .content-area {
            flex: 1;
        }

        .footer-area {
            margin-top: auto;
        }
    </style>
    <!--==================== Preloader Start ====================-->
    <div class="preloader">
        <div class="loader">
            <img src="<?php echo e(asset($activeThemeTrue . 'images/preloader.gif')); ?>" alt="loading...">
        </div>
    </div>
    <!--==================== Preloader End ====================-->

    <!--==================== Overlay Start ====================-->
    <div class="body-overlay"></div>
    <!--==================== Overlay End ====================-->

    <!-- ==================== Scroll to Top End Here ==================== -->
    <a class="scroll-top"><i class="ti ti-arrow-move-up"></i></a>
    <!-- ==================== Scroll to Top End Here ==================== -->

    <div class="page-wrapper">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <?php
        $cookie = App\Models\SiteData::where('data_key', 'cookie.data')->first();
    ?>

    <?php if(($cookie->data_info->status == ManageStatus::ACTIVE) && !\Cookie::get('gdpr_cookie')): ?>
        <!-- cookies dark version start -->
        <div class="cookies-card text-center hide">
            <div class="cookies-card__icon">
                <img src="<?php echo e(getImage('assets/universal/images/cookie.png')); ?>" alt="cookies">
            </div>

            <p class="mt-4 cookies-card__content"><?php echo e($cookie->data_info->short_details); ?></p>

            <div class="cookies-card__btn mt-4">
                <button type="button" class="btn btn--base px-5 policy"><?php echo app('translator')->get('Allow'); ?></button>
                <a href="<?php echo e(route('cookie.policy')); ?>" target="_blank" type="button"
                    class="text--base px-5 pt-3"><?php echo app('translator')->get('Learn more'); ?></a>
            </div>
        </div>
        <!-- cookies dark version end -->
    <?php endif; ?>

    <script src="<?php echo e(asset('assets/universal/js/jquery-3.7.1.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/universal/js/bootstrap.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('page-script-lib'); ?>

    <?php echo $__env->make('partials.plugins', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('partials.toasts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script src="<?php echo e(asset($activeThemeTrue . 'js/main.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('page-script'); ?>

    <script>
        (function ($) {
            "use strict";

            $('.policy').on('click', function () {
                $.get('<?php echo e(route('cookie.accept')); ?>', function (response) {
                    $('.cookies-card').addClass('d-none');
                });
            });

            setTimeout(function () {
                $('.cookies-card').removeClass('hide');
            }, 2000);

            Array.from(document.querySelectorAll('table')).forEach(table => {
                let heading = table.querySelectorAll('thead tr th');
                Array.from(table.querySelectorAll('tbody tr')).forEach((row) => {
                    Array.from(row.querySelectorAll('td')).forEach((column, i) => {
                        if (heading[i]) {
                            column.setAttribute('data-label', heading[i].innerText);
                        }
                    });
                });
            });

        })(jQuery);
    </script>
</body>

</html><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/layouts/app.blade.php ENDPATH**/ ?>