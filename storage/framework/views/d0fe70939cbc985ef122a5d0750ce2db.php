<!-- ==================== Header Start Here ==================== -->
<?php if($setting->language): ?>
    <?php $languages   = App\Models\Language::active()->get(); ?>
<?php endif; ?>

<?php
    $user           = auth()->user();
    $fileTypesQuery = App\Models\FileType::active()->withWhereHas('categories')->approvedImageCount();
    $fileTypesCount = (clone $fileTypesQuery)->count();
    $fileTypes      = (clone $fileTypesQuery)->get();
?>

<?php if(request()->routeIs('home')): ?>
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/home-header.css')); ?>?v=<?php echo e(time()); ?>">
<?php endif; ?>

<header class="header <?php if(request()->routeIs('home')): ?> home-header <?php endif; ?> <?php if(request()->routeIs(['all.assets', 'asset.detail'])): ?> header-2 <?php endif; ?>" id="header">
    <nav class="navbar navbar-expand-xxl navbar-light">
        <button class="navbar-toggler header-button" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span id="hiddenNav"><i class="ti ti-menu-2"></i></span>
        </button>
        <a class="navbar-brand logo" href="<?php echo e(route('home')); ?>"><img src="<?php echo e(getImage(getFilePath('logoFavicon').'/logo_light.png')); ?>" alt="logo"></a>
        <div class="d-xxl-none">
            <div class="user-dropdown custom--dropdown">
                <?php if(auth()->guard()->check()): ?>
                    <span class="user-dropdown__btn" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?php echo e(getImage(getFilePath('userProfile') . '/' . $user->image, getFileSize('userProfile'), true)); ?>" alt="User">
                    </span>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="dropdown-menu__list"><a class="dropdown-menu__link" href="<?php echo e(route('user.home')); ?>"><i class="ti ti-home"></i> <?php echo app('translator')->get('Dashboard'); ?></a></li>
                        <li class="dropdown-menu__list"><a class="dropdown-menu__link" href="<?php echo e(route('user.collection.index')); ?>"><i class="ti ti-copy-plus"></i> <?php echo app('translator')->get('My Collections'); ?></a></li>
                        <li class="dropdown-menu__list"><a class="dropdown-menu__link" href="<?php echo e(route('user.profile')); ?>"><i class="ti ti-user"></i> <?php echo app('translator')->get('My Profile'); ?></a></li>
                        <li class="dropdown-menu__list"><a class="dropdown-menu__link" href="<?php echo e(route('user.logout')); ?>"><i class="ti ti-logout"></i> <?php echo app('translator')->get('Logout'); ?></a></li>
                    </ul>
                <?php else: ?>
                    <a href="<?php echo e(route('user.home')); ?>" class="user-dropdown__btn">
                        <i class="ti ti-user-plus"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav nav-menu ms-auto align-items-xxl-center">
                <li class="nav-item d-block d-xxl-none">
                    <div class="top-button d-flex flex-wrap justify-content-between align-items-center">
                        <?php if($setting->language): ?>
                            <div class="language-box">
                                <select class="select form--control form-select langSel">
                                    <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($lang->code); ?>" <?php if(session('lang') == $lang->code): ?> selected <?php endif; ?>><?php echo e(trim(__($lang->name))); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <?php if(auth()->guard()->check()): ?>
                            <?php if($user->author_status == ManageStatus::AUTHOR_APPROVED): ?>
                                <a class="btn btn--sm <?php if(request()->routeIs('home')): ?> btn--base <?php else: ?> btn-outline--light <?php endif; ?>" href="<?php echo e(route('user.asset.add')); ?>"><?php echo app('translator')->get('Upload'); ?></a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </li>
                <li class="nav-item d-xxl-block d-none">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if($user->author_status == ManageStatus::AUTHOR_APPROVED): ?>
                            <a class="btn btn--sm btn--base" href="<?php echo e(route('user.asset.add')); ?>"><?php echo app('translator')->get('Upload'); ?></a>
                        <?php endif; ?>
                    <?php endif; ?>
                </li>
                <li class="nav-item custom--dropdown">
                    <a class="nav-link" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo app('translator')->get('Explore'); ?> <i class="ti ti-chevron-down nav-item__icon"></i></a>
                    <ul class="dropdown-menu">
                        <li class="dropdown-menu__list">
                            <a class="dropdown-menu__link" href="<?php echo e(route('author.index')); ?>"><i class="ti ti-users-group"></i> <?php echo app('translator')->get('Contributors'); ?></a>
                        </li>
                        <li class="dropdown-menu__list">
                            <a class="dropdown-menu__link" href="<?php echo e(route('all.assets')); ?>"><i class="ti ti-triangle-square-circle"></i> <?php echo app('translator')->get('Assets'); ?></a>
                        </li>
                        <li class="dropdown-menu__list">
                            <a class="dropdown-menu__link" href="<?php echo e(route('collection.index')); ?>"><i class="ti ti-copy-plus"></i> <?php echo app('translator')->get('Collections'); ?></a>
                        </li>
                    </ul>
                </li>
                
                <?php if($fileTypes->count() <= 4): ?>
                    <?php $__currentLoopData = $fileTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fileType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="nav-item custom--dropdown">
                            <a class="nav-link" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo e(__($fileType->name)); ?> <i class="ti ti-chevron-down nav-item__icon"></i></a>
                            <ul class="dropdown-menu">
                                <?php $__currentLoopData = $fileType->categories->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="dropdown-menu__list">
                                        <a class="dropdown-menu__link" href="<?php echo e(route('all.assets', ['category_id' => $category->id])); ?>"><?php echo e(__($category->name)); ?></a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>    
                <?php else: ?>
                    <?php $__currentLoopData = $fileTypes->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fileType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="nav-item custom--dropdown">
                            <a class="nav-link" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo e(__($fileType->name)); ?> <i class="ti ti-chevron-down nav-item__icon"></i></a>
                            <ul class="dropdown-menu">
                                <?php $__currentLoopData = $fileType->categories->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="dropdown-menu__list">
                                        <a class="dropdown-menu__link" href="<?php echo e(route('all.assets', ['category_id' => $category->id])); ?>"><?php echo e(__($category->name)); ?></a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    
                    <li class="nav-item custom--dropdown">
                        <a class="nav-link" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo app('translator')->get('More'); ?> <i class="ti ti-chevron-down nav-item__icon"></i></a>
                        <ul class="dropdown-menu">
                            <?php $__currentLoopData = $fileTypes->slice(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fileType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="dropdown-menu__list">
                                    <a class="dropdown-menu__link" href="<?php echo e(route('all.assets', ['file_type_id' => $fileType->id])); ?>"><?php echo e(__($fileType->name)); ?></a>
                                </li>    
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('plan')); ?>"><?php echo app('translator')->get('Pricing'); ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('contact')); ?>"><?php echo app('translator')->get('Contact'); ?></a>
                </li>
                <li class="nav-item d-xxl-block d-none">
                    <div class="d-flex align-items-center gap-2">
                        <?php if($setting->language): ?>
                            <div class="language-box">
                                <select class="select form--control form-select langSel">
                                    <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($lang->code); ?>" <?php if(session('lang') == $lang->code): ?>selected <?php endif; ?>><?php echo e(trim(__($lang->name))); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="user-dropdown custom--dropdown">
                            <?php if(auth()->guard()->check()): ?>
                                <span class="user-dropdown__btn" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="<?php echo e(getImage(getFilePath('userProfile') .'/' . $user->image, getFileSize('userProfile'), true)); ?>" alt="User">
                                </span>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li class="dropdown-menu__list"><a class="dropdown-menu__link" href="<?php echo e(route('user.home')); ?>"><i class="ti ti-home"></i> <?php echo app('translator')->get('Dashboard'); ?></a></li>
                                    <li class="dropdown-menu__list"><a class="dropdown-menu__link" href="<?php echo e(route('user.collection.index')); ?>"><i class="ti ti-copy-plus"></i> <?php echo app('translator')->get('My Collections'); ?></a></li>
                                    <li class="dropdown-menu__list"><a class="dropdown-menu__link" href="<?php echo e(route('user.profile')); ?>"><i class="ti ti-user"></i> <?php echo app('translator')->get('My Profile'); ?></a></li>
                                    <li class="dropdown-menu__list"><a class="dropdown-menu__link" href="<?php echo e(route('user.logout')); ?>"><i class="ti ti-logout"></i> <?php echo app('translator')->get('Logout'); ?></a></li>
                                </ul>
                            <?php else: ?>
                                <a href="<?php echo e(route('user.home')); ?>" class="user-dropdown__btn">
                                    <i class="ti ti-user-plus"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>
<!-- ==================== Header End Here ==================== --><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/partials/header.blade.php ENDPATH**/ ?>