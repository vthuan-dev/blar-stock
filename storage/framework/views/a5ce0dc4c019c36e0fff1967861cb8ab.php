<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo e($setting->siteName($pageTitle ?? '')); ?></title>
        <link rel="shortcut icon" type="image/png" href="<?php echo e(getImage(getFilePath('logoFavicon').'/favicon.png')); ?>">

        <link rel="stylesheet" href="<?php echo e(asset('assets/universal/css/bootstrap.css')); ?>">
        <link rel="stylesheet" href="<?php echo e(asset('assets/universal/css/tabler.css')); ?>">
        <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/select2.min.css')); ?>">

        <?php echo $__env->yieldPushContent('page-style-lib'); ?>
        
        <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/main.css')); ?>">

        <?php echo $__env->yieldPushContent('page-style'); ?>
    </head>

    <body>
        <?php echo $__env->yieldContent('content'); ?>

        <script src="<?php echo e(asset('assets/universal/js/jquery-3.7.1.min.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/universal/js/bootstrap.js')); ?>"></script>
        <script src="<?php echo e(asset('assets/admin/js/select2.min.js')); ?>"></script>

        <?php echo $__env->yieldPushContent('page-script-lib'); ?>
        
        <script src="<?php echo e(asset('assets/admin/js/main.js')); ?>"></script>
        
        <?php echo $__env->yieldPushContent('page-script'); ?>
        <?php echo $__env->make('partials.toasts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </body>
</html>
<?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>