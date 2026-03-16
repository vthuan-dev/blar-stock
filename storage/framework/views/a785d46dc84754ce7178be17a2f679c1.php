<?php $__env->startSection('master'); ?>
    <div class="col-12">
        <div class="row g-lg-4 g-3">
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo e(route('admin.user.index')); ?>" class="dashboard-widget-1">
                    <div class="dashboard-widget-1__icon">
                        <i class="ti ti-users"></i>
                    </div>
                    <div class="dashboard-widget-1__content">
                        <h3 class="dashboard-widget-1__number"><?php echo e($widget['totalUsers']); ?></h3>
                        <p class="dashboard-widget-1__txt"><?php echo app('translator')->get('Total Users'); ?></p>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo e(route('admin.user.active')); ?>" class="dashboard-widget-1 dashboard-widget-1__success">
                    <div class="dashboard-widget-1__icon">
                        <i class="ti ti-user-check"></i>
                    </div>
                    <div class="dashboard-widget-1__content">
                        <h3 class="dashboard-widget-1__number"><?php echo e($widget['activeUsers']); ?></h3>
                        <p class="dashboard-widget-1__txt"><?php echo app('translator')->get('Active Users'); ?></p>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo e(route('admin.user.email.unconfirmed')); ?>" class="dashboard-widget-1 dashboard-widget-1__warning">
                    <div class="dashboard-widget-1__icon">
                        <i class="ti ti-at"></i>
                    </div>
                    <div class="dashboard-widget-1__content">
                        <h3 class="dashboard-widget-1__number"><?php echo e($widget['emailUnconfirmedUsers']); ?></h3>
                        <p class="dashboard-widget-1__txt"><?php echo app('translator')->get('Email Unconfirmed Users'); ?></p>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo e(route('admin.user.mobile.unconfirmed')); ?>" class="dashboard-widget-1 dashboard-widget-1__danger">
                    <div class="dashboard-widget-1__icon">
                        <i class="ti ti-message-off"></i>
                    </div>
                    <div class="dashboard-widget-1__content">
                        <h3 class="dashboard-widget-1__number"><?php echo e($widget['mobileUnconfirmedUsers']); ?></h3>
                        <p class="dashboard-widget-1__txt"><?php echo app('translator')->get('Mobile Unconfirmed Users'); ?></p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="row g-lg-4 g-3">
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo e(route('admin.earning.record')); ?>" class="dashboard-widget-1 dashboard-widget-1__info">
                    <div class="dashboard-widget-1__icon">
                        <i class="ti ti-cash"></i>
                    </div>
                    <div class="dashboard-widget-1__content">
                        <h3 class="dashboard-widget-1__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['totalEarning'])); ?></h3>
                        <p class="dashboard-widget-1__txt"><?php echo app('translator')->get('Author Earnings'); ?></p>
                    </div>
                </a>
            </div>
            
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo e(route('admin.donation.done')); ?>" class="dashboard-widget-1 dashboard-widget-1__primary">
                    <div class="dashboard-widget-1__icon">
                        <i class="ti ti-heart-handshake"></i>
                    </div>
                    <div class="dashboard-widget-1__content">
                        <h3 class="dashboard-widget-1__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['donationDone'])); ?></h3>
                        <p class="dashboard-widget-1__txt"><?php echo app('translator')->get('Donated Amount'); ?></p>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo e(route('admin.donation.pending')); ?>" class="dashboard-widget-1 dashboard-widget-1__warning">
                    <div class="dashboard-widget-1__icon">
                        <i class="ti ti-clock-pause"></i>
                    </div>
                    <div class="dashboard-widget-1__content">
                        <h3 class="dashboard-widget-1__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['donationPending'])); ?></h3>
                        <p class="dashboard-widget-1__txt"><?php echo app('translator')->get('Pending Donation'); ?></p>
                    </div>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6">
                <a href="<?php echo e(route('admin.donation.index')); ?>" class="dashboard-widget-1 dashboard-widget-1__danger">
                    <div class="dashboard-widget-1__icon">
                        <i class="ti ti-receipt-2"></i>
                    </div>
                    <div class="dashboard-widget-1__content">
                        <h3 class="dashboard-widget-1__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['donationCharge'])); ?></h3>
                        <p class="dashboard-widget-1__txt"><?php echo app('translator')->get('Donation Charge'); ?></p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="dashboard-widget-row">
            <a href="<?php echo e(route('admin.deposit.done')); ?>" class="dashboard-widget-2 dashboard-widget-2__success">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['depositDone'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-wallet"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Deposited Amount'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.deposit.pending')); ?>" class="dashboard-widget-2 dashboard-widget-2__warning">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['depositPending'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-rotate-clockwise-2"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Pending Deposit'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.deposit.canceled')); ?>" class="dashboard-widget-2 dashboard-widget-2__danger">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['depositCanceled'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-x"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Cancelled Deposit'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.deposit.index')); ?>" class="dashboard-widget-2 dashboard-widget-2__info">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['depositCharge'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-percentage"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Deposit Charge'); ?></p>
            </a>
        </div>
    </div>

    <div class="col-12">
        <div class="dashboard-widget-row">
            <a href="<?php echo e(route('admin.withdraw.done')); ?>" class="dashboard-widget-2">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['withdrawDone'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-cash-banknote"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Withdrawn Amount'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.withdraw.index')); ?>" class="dashboard-widget-2 dashboard-widget-2__info">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['withdrawCharge'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-percentage"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Withdral Charge'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.withdraw.pending')); ?>" class="dashboard-widget-2 dashboard-widget-2__warning">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['withdrawPending'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-rotate-dot"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Pending Withdrawal'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.withdraw.canceled')); ?>" class="dashboard-widget-2 dashboard-widget-2__danger">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['withdrawCanceled'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-ban"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Cancelled Withdrawal'); ?></p>
            </a>
        </div>
    </div>

    <div class="col-12">
        <div class="dashboard-widget-row">
            <a href="<?php echo e(route('admin.payment.done')); ?>" class="dashboard-widget-2 dashboard-widget-2__primary">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['paymentDone'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-credit-card"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Payment Amount'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.payment.pending')); ?>" class="dashboard-widget-2 dashboard-widget-2__warning">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['paymentPending'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-clock-dollar"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Pending Payment'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.payment.canceled')); ?>" class="dashboard-widget-2 dashboard-widget-2__danger">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['paymentCanceled'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-credit-card-off"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Cancelled Payment'); ?></p>
            </a>
            <a href="<?php echo e(route('admin.payment.index')); ?>" class="dashboard-widget-2">
                <div class="dashboard-widget-2__top">
                    <h3 class="dashboard-widget-2__number"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($widget['paymentCharge'])); ?></h3>
                    <div class="dashboard-widget-2__icon">
                        <i class="ti ti-receipt-tax"></i>
                    </div>
                </div>
                <p class="dashboard-widget-2__txt"><?php echo app('translator')->get('Payment Charge'); ?></p>
            </a>
        </div>
    </div>

    <div class="col-12">
        <div class="row g-4">
            <div class="col-xxl-3">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="dashboard-widget-6">
                            <div class="dashboard-widget-6__content">
                                <h3 class="dashboard-widget-6__number">6</h3>
                                <p class="dashboard-widget-6__txt"><?php echo app('translator')->get('Pending Info'); ?></p>
                            </div>
                            <div class="dashboard-widget-6__icon bg--warning">
                                <i class="ti ti-rotate-clockwise-2 transform-2"></i>
                            </div>
                            <div class="dashboard-widget-6__list">
                                <ul>
                                    <li class="dashboard-widget-6__list__item list-base">
                                        <a href="<?php echo e(route('admin.author.pending')); ?>">
                                            <span><?php echo app('translator')->get('Pending Authors'); ?></span>
                                        </a> <span><?php echo e($widget['pendingAuthor']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-danger">
                                        <a href="<?php echo e(route('admin.asset.pending')); ?>">
                                            <span><?php echo app('translator')->get('Pending Assets'); ?></span>
                                        </a> <span><?php echo e($widget['pendingAsset']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-info">
                                        <a href="<?php echo e(route('admin.deposit.pending')); ?>">
                                            <span><?php echo app('translator')->get('Deposit Request'); ?></span>
                                        </a> <span><?php echo e($widget['pendingDepositCount']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-warning">
                                        <a href="<?php echo e(route('admin.withdraw.pending')); ?>">
                                            <span><?php echo app('translator')->get('Withdraw Request'); ?></span>
                                        </a> <span><?php echo e($widget['pendingWithdrawCount']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-success">
                                        <a href="<?php echo e(route('admin.donation.pending')); ?>">
                                            <span><?php echo app('translator')->get('Donation Request'); ?></span>
                                        </a> <span><?php echo e($widget['pendingDonationCount']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-success">
                                        <a href="<?php echo e(route('admin.payment.pending')); ?>">
                                            <span><?php echo app('translator')->get('Payment Rquest'); ?></span>
                                        </a> <span><?php echo e($widget['pendingPaymentCount']); ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="dashboard-widget-6">
                            <div class="dashboard-widget-6__content">
                                <h3 class="dashboard-widget-6__number">5</h3>
                                <p class="dashboard-widget-6__txt"><?php echo app('translator')->get('Rejected Info'); ?></p>
                            </div>
                            <div class="dashboard-widget-6__icon bg-danger">
                                <i class="ti ti-calendar-exclamation transform-2"></i>
                            </div>
                            <div class="dashboard-widget-6__list">
                                <ul>
                                    <li class="dashboard-widget-6__list__item list-base">
                                        <a href="<?php echo e(route('admin.author.rejected')); ?>">
                                            <span><?php echo app('translator')->get('Rejected Authors'); ?></span>
                                        </a> <span><?php echo e($widget['rejectedAuthor']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-info">
                                        <a href="<?php echo e(route('admin.asset.rejected')); ?>">
                                            <span><?php echo app('translator')->get('Rejected Asset'); ?></span>
                                        </a> <span><?php echo e($widget['rejectedAuthor']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-base">
                                        <a href="<?php echo e(route('admin.deposit.canceled')); ?>">
                                            <span><?php echo app('translator')->get('Rejected Deposit'); ?></span>
                                        </a> <span><?php echo e($widget['canceledDepositCount']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-info">
                                        <a href="<?php echo e(route('admin.withdraw.canceled')); ?>">
                                            <span><?php echo app('translator')->get('Rejected Withdrawal'); ?></span>
                                        </a> <span><?php echo e($widget['canceledWithdrawCount']); ?></span>
                                    </li>
                                    <li class="dashboard-widget-6__list__item list-base">
                                        <a href="<?php echo e(route('admin.payment.canceled')); ?>">
                                            <span><?php echo app('translator')->get('Rejected Payment'); ?></span>
                                        </a> <span><?php echo e($widget['cancelePaymentCount']); ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-md-6">
                <div class="dashboard-widget-6 dashboard-widget-6-lite">
                    <div class="dashboard-widget-6__list-2">
                        <ul>
                            <li class="dashboard-widget-6__list-2__item">
                                <a href="<?php echo e(route('admin.author.index')); ?>">
                                    <span class="left"><i class="ti ti-user-heart"></i> <?php echo app('translator')->get('Total Authors'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['allAuthor']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-success">
                                <a href="<?php echo e(route('admin.author.approved')); ?>">
                                    <span class="left"><i class="ti ti-user-star"></i> <?php echo app('translator')->get('Approved Authors'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['approvedAuthor']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-warning">
                                <a href="<?php echo e(route('admin.author.banned')); ?>">
                                    <span class="left"><i class="ti ti-user-off"></i> <?php echo app('translator')->get('Banned Authors'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['bannedAuthor']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-info">
                                <a href="<?php echo e(route('admin.category.index')); ?>">
                                    <span class="left"><i class="ti ti-category"></i> <?php echo app('translator')->get('Total Categories'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['totalCategories']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-primary">
                                <a href="<?php echo e(route('admin.transaction.index')); ?>">
                                    <span class="left"><i class="ti ti-cash-register"></i> <?php echo app('translator')->get('Total Transactions'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['totalTrx']); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-md-6">
                <div class="dashboard-widget-6 dashboard-widget-6-lite">
                    <div class="dashboard-widget-6__list-2">
                        <ul>
                            <li class="dashboard-widget-6__list-2__item list-info">
                                <a href="<?php echo e(route('admin.asset.index')); ?>">
                                    <span class="left"><i class="ti ti-photo"></i> <?php echo app('translator')->get('Total Assets'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['allAsset']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-success">
                                <a href="<?php echo e(route('admin.asset.approved')); ?>">
                                    <span class="left"><i class="ti ti-photo-check"></i> <?php echo app('translator')->get('Approved Assets'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['approvedAsset']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-primary">
                                <a href="<?php echo e(route('admin.reviewer.index')); ?>">
                                    <span class="left"><i class="ti ti-user-edit"></i> <?php echo app('translator')->get('All Reviewers'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['allReviewer']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-info">
                                <a href="<?php echo e(route('admin.reviewer.active')); ?>">
                                    <span class="left"><i class="ti ti-user-up"></i> <?php echo app('translator')->get('Active Reviewers'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['activeReviewer']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-danger">
                                <a href="<?php echo e(route('admin.reviewer.inactive')); ?>">
                                    <span class="left"><i class="ti ti-user-down"></i> <?php echo app('translator')->get('Inactive Reviewers'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['inactiveReviewer']); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-md-6">
                <div class="dashboard-widget-6 dashboard-widget-6-lite">
                    <div class="dashboard-widget-6__list-2">
                        <ul>
                            <li class="dashboard-widget-6__list-2__item">
                                <a href="<?php echo e(route('admin.download.record')); ?>">
                                    <span class="left"><i class="ti ti-file-download"></i> <?php echo app('translator')->get('Total Downloads'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['totalDownload']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-primary">
                                <a href="<?php echo e(route('admin.collections')); ?>">
                                    <span class="left"><i class="ti ti-folder-plus"></i> <?php echo app('translator')->get('Total Collections'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['totalCollection']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-info">
                                <a href="<?php echo e(route('admin.filetype.index')); ?>">
                                    <span class="left"><i class="ti ti-photo-video"></i> <?php echo app('translator')->get('Total File Types'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['totalFileType']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-base">
                                <a href="<?php echo e(route('admin.plan.index')); ?>">
                                    <span class="left"><i class="ti ti-box-multiple"></i> <?php echo app('translator')->get('Total Plans'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['totalPlan']); ?></span>
                            </li>
                            <li class="dashboard-widget-6__list-2__item list-success">
                                <a href="<?php echo e(route('admin.advertisement.index')); ?>">
                                    <span class="left"><i class="ti ti-badge-ad"></i> <?php echo app('translator')->get('Total Advertisements'); ?></span>
                                </a>
                                <span class="right"><?php echo e($widget['totalAds']); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="mb-3">
            <h6 class="mb-0"><?php echo app('translator')->get('Deposit'); ?> & <?php echo app('translator')->get('Withdraw'); ?></h6>
        </div>
        <div class="custom--card h-auto">
             <div class="card-header">
                  <small><?php echo app('translator')->get('Progress report for this year'); ?></small>
             </div>
             <div class="card-body px-0 pb-0">
                  <div id="chart"></div>
             </div>
        </div>
   </div>
   
   <div class="col-xl-6">
        <div class="mb-3">
            <h6 class="mb-0"><?php echo app('translator')->get('Latest Transactions'); ?></h6>
        </div>
        <div class="custom--card border-0 h-auto table-responsive">
            <table class="table table-borderless table--striped table--responsive--md">
                <thead>
                    <tr>
                        <th><?php echo app('translator')->get('User'); ?></th>
                        <th><?php echo app('translator')->get('TRX'); ?></th>
                        <th><?php echo app('translator')->get('Initiated'); ?></th>
                        <th><?php echo app('translator')->get('Amount'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $latestTrx; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a href="<?php echo e(route('admin.user.details', $trx->user->id)); ?>">
                                    <?php echo e($trx->user->fullname); ?>

                                </a>
                            </td>
                            <td>
                                <span class="fw-semibold"><?php echo e($trx->trx); ?></span>
                            </td>
                            <td>
                                <p><?php echo e(showDateTime($trx->created_at)); ?></p>
                            </td>
                            <td>
                                <span class="<?php if($trx->trx_type == '+'): ?> text--success <?php else: ?> text--danger <?php endif; ?>">
                                    <?php echo e($trx->trx_type . ' ' . showAmount($trx->amount) . ' ' . __($setting->site_cur)); ?>

                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <?php echo $__env->make('partials.noData', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-12">
        <div class="change-password-modal">
            <div class="change-password-modal__body">
                <button class="btn btn--sm btn--icon btn-outline--secondary change-password-modal__close modal-close"><i class="ti ti-x"></i></button>
                <div class="change-password-modal__img">
                    <img src="<?php echo e(asset('assets/admin/images/light.png')); ?>" alt="Image">
                </div>
                <h3 class="change-password-modal__title"><?php echo app('translator')->get('Security Advisory'); ?></h3>
                <p class="change-password-modal__desc"><?php echo app('translator')->get('Immediate Default Password and Username Change Required'); ?></p>
                <div class="change-password-modal__btn">
                    <a href="<?php echo e(route('admin.profile')); ?>" class="btn btn--sm btn--base"><?php echo app('translator')->get('Go For Change'); ?></a>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-script-lib'); ?>
    <script src="<?php echo e(asset('assets/admin/js/page/apexcharts.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('page-script'); ?>
    <script>
        "use strict";
        
        <?php if($passwordAlert): ?>
            (function($) {
                $('.change-password-modal').addClass('active');
            })(jQuery);
        <?php endif; ?>

        let months = [
            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                '<?php echo e($month); ?>',
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ];

        let totalDeposits = [
            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e(getAmount($depositsMonth->where('months', $month)->first()?->depositAmount) ?? 0); ?>,
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ];

        let totalWithdrawals = [
            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e(getAmount($withdrawalMonth->where('months', $month)->first()?->withdrawAmount ?? 0)); ?>,
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        ];

        var options = {
            series: [{
                name: 'Total Deposit',
                data: totalDeposits
            }, {
                name: 'Total Withdraw',
                data: totalWithdrawals
            }],
            chart: {
                type: 'bar',
                height: 392,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '50%',
                    endingShape: 'rounded'
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: months,
            },
            yaxis: {
                title: {
                    text: "<?php echo e(__($setting->cur_sym)); ?>",
                    style: {
                        color: '#7c97bb'
                    }
                }
            },
            grid: {
                xaxis: {
                    lines: {
                        show: false
                    }
                },
                yaxis: {
                    lines: {
                        show: false
                    }
                },
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "<?php echo e(__($setting->cur_sym)); ?>" + val + " "
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/admin/page/dashboard.blade.php ENDPATH**/ ?>