<?php $__env->startSection('content'); ?>
    <a class="scroll-top"><i class="ti ti-arrow-bar-up"></i></a>

    <?php echo $__env->make('admin.partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('admin.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">
        <div class="row g-4">
            <div class="col-12">
                <div class="dashboard-top-bar">
                     <h2 class="dashboard-top-bar__title"><?php echo e(__($pageTitle)); ?></h2>
                     <div class="dashboard-top-bar__action">
                        <?php echo $__env->yieldPushContent('breadcrumb'); ?>
                     </div>
                </div>
           </div>

            <?php echo $__env->yieldContent('master'); ?>
        </div>
    </div>

    <footer>
        <p>
            <span class="fw-semibold text--base"><?php echo e(__(systemDetails()['name'])); ?></span> , <?php echo e(systemDetails()['version']); ?> , © <script>document.write(new Date().getFullYear())</script>
        </p>
   </footer>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-style-lib'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/OverlayScrollbars.min.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('page-script-lib'); ?>
    <script src="<?php echo e(asset('assets/admin/js/overlayScrollbars.min.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/admin/layouts/master.blade.php ENDPATH**/ ?>