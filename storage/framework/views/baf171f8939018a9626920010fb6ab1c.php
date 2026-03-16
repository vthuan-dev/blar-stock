<?php $__env->startPush('page-style'); ?>
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/category-compact.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('frontend'); ?>
    <?php echo $__env->make($activeTheme . 'sections.banner', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make($activeTheme . 'sections.category', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make($activeTheme . 'sections.product', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
    <?php echo $__env->make($activeTheme . 'sections.whyChooseUs', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make($activeTheme . 'sections.popularCollection', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make($activeTheme . 'sections.bundleOffer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make($activeTheme . 'sections.callToAction', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make($activeTheme . 'sections.contributor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make($activeTheme . 'sections.callToSell', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make($activeTheme. 'layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/page/home.blade.php ENDPATH**/ ?>