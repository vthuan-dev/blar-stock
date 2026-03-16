<header class="header" id="header">
    <div class="header__container">
        <div class="header__logo">
            <div class="header__logo__big">
                <a href="<?php echo e(route('admin.dashboard')); ?>"><img src="<?php echo e(getImage(getFilePath('logoFavicon').'/logo_dark.png')); ?>" alt="Logo"></a>
            </div>
            <div class="header__logo__small">
                <a href="<?php echo e(route('admin.dashboard')); ?>"><img src="<?php echo e(getImage(getFilePath('logoFavicon').'/favicon.png')); ?>" alt="Logo"></a>
            </div>
        </div>
        <div class="header__nav">
            <div class="header__nav__left">
                <button class="header__nav__btn sidebar-toggler"><i class="ti ti-menu-2"></i></button>
                <form class="header__search d-md-flex d-none">
                    <span class="header__search__icon">
                        <i class="ti ti-search"></i>
                    </span>
                    <input type="search" class="header__search__input" placeholder="<?php echo app('translator')->get('Search'); ?>..." id="searchInput" autocomplete="off">

                    <ul class="search-list d-none"></ul>
                </form>
            </div>
            <div class="header__nav__right">
                <a href="<?php echo e(route('home')); ?>" target="_blank" class="header__nav__btn" title="<?php echo app('translator')->get('Visit Website'); ?>"><i class="ti ti-world"></i></a>

                <div class="dropdown custom--dropdown">
                    <button class="header__nav__btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-category-2"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end shortcut-dropdown">
                        <li class="dropdown-title"><?php echo app('translator')->get('Shortcuts'); ?></li>
                        <li class="scroll">
                            <div class="shortcut-dropdown__item">
                                <a href="<?php echo e(route('admin.deposit.pending')); ?>" class="shortcut-dropdown__link" title="<?php echo app('translator')->get('Pending Deposit'); ?>">
                                    <i class="ti ti-pig-money"></i>
                                </a>
                                <a href="<?php echo e(route('admin.withdraw.pending')); ?>" class="shortcut-dropdown__link" title="<?php echo app('translator')->get('Pending Withdrawals'); ?>">
                                    <i class="ti ti-building-bank"></i>
                                </a>
                                <a href="<?php echo e(route('admin.user.kyc.pending')); ?>" class="shortcut-dropdown__link" title="<?php echo app('translator')->get('Pending KYC'); ?>">
                                    <i class="ti ti-user-check"></i>
                                </a>
                                <a href="<?php echo e(route('admin.basic.setting')); ?>" class="shortcut-dropdown__link" title="<?php echo app('translator')->get('Basic Settings'); ?>">
                                    <i class="ti ti-settings-cog"></i>
                                </a>
                                <a href="<?php echo e(route('admin.gateway.automated.index')); ?>" class="shortcut-dropdown__link" title="<?php echo app('translator')->get('Automated Payment Gateways'); ?>">
                                    <i class="ti ti-credit-card"></i>
                                </a>
                                <a href="<?php echo e(route('admin.gateway.manual.index')); ?>" class="shortcut-dropdown__link" title="<?php echo app('translator')->get('Manual Payment Gateways'); ?>">
                                    <i class="ti ti-credit-card"></i>
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="dropdown custom--dropdown">
                    <button class="header__nav__btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-bell"></i><span class="badge"><?php echo e($adminNotificationCount); ?>+</span></button>
                    <ul class="dropdown-menu notification-dropdown">
                        <li class="dropdown-item scroll rounded-0">
                            <?php $__empty_1 = true; $__currentLoopData = $adminNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <a href="<?php echo e(route('admin.system.notification.read', $notification->id)); ?>">
                                    <span class="notification-dropdown__title"><?php echo e(__($notification->title)); ?></span>
                                    <span class="notification-dropdown__time"><?php echo e($notification->created_at->diffForHumans()); ?></span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <span class="notification-dropdown__title"><?php echo app('translator')->get('No notifications left to read'); ?></span>
                            <?php endif; ?>
                        </li>
                        <li class="dropdown-btn">
                            <a href="<?php echo e(route('admin.system.notification.all')); ?>" class="btn btn--base w-100"><?php echo app('translator')->get('See All Notification'); ?></a>
                        </li>
                    </ul>
                </div>
                <div class="header__nav__admin dropdown custom--dropdown">
                    <button type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?php echo e(getImage(getFilePath('adminProfile').'/'.auth('admin')->user()->image, getFileSize('adminProfile'), true)); ?>" alt="image">
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="<?php echo e(route('admin.profile')); ?>" class="dropdown-item">
                                <span class="dropdown-icon"><i class="ti ti-user text--info"></i></span> <?php echo app('translator')->get('Profile'); ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.basic.setting')); ?>" class="dropdown-item">
                                <span class="dropdown-icon"><i class="ti ti-settings-cog text--base"></i></span> <?php echo app('translator')->get('Settings'); ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.logout')); ?>" class="dropdown-item text--danger">
                                <span class="dropdown-icon"><i class="ti ti-power"></i></span> <?php echo app('translator')->get('Logout'); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/admin/partials/topbar.blade.php ENDPATH**/ ?>