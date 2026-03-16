

<div class="main-sidebar">
    <form class="header__search d-md-none">
         <span class="header__search__icon">
             <i class="ti ti-search"></i>
         </span>

         <input type="search" class="header__search__input" placeholder="<?php echo app('translator')->get('Search'); ?>..." id="searchInput" autocomplete="off">
          <ul class="search-list d-none"></ul>
    </form>
    <ul class="sidebar-menu scroll">
         <li class="sidebar-item">
               <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.dashboard', 2)); ?>">
                    <span class="nav-icon"><i class="ti ti-layout-dashboard"></i></span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Dashboard'); ?></span>
               </a>
         </li>
        <li class="sidebar-item">
              <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.gateway*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-credit-card"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Payment Methods'); ?></span>
              </a>
              <ul class="sidebar-dropdown-menu">
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.gateway.automated.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.gateway.automated*', 1)); ?>">
                              <?php echo app('translator')->get('Automated'); ?>
                         </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.gateway.manual.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.gateway.manual*', 1)); ?>">
                              <?php echo app('translator')->get('Manual'); ?>
                         </a>
                    </li>
              </ul>
         </li>
                   <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.reviewer*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-user-check"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Reviewers'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.reviewer.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.reviewer.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.reviewer.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.reviewer.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.reviewer.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.reviewer.inactive', 1)); ?>">
                              <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
              <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.user*', 2)); ?>">
                   <span class="nav-icon">
                        <i class="ti ti-users"></i>
                        <?php if($bannedUsersCount || $emailUnconfirmedUsersCount || $mobileUnconfirmedUsersCount || $kycUnconfirmedUsersCount || $kycPendingUsersCount): ?>
                            <span class="badge bg--danger py-1 px-1"></span>
                        <?php endif; ?>
                    </span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Users'); ?></span>
              </a>
              <ul class="sidebar-dropdown-menu">
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.user.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.user.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.user.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.user.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.user.banned')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.user.banned', 1)); ?>">
                            <?php echo app('translator')->get('Banned'); ?>
                            <?php if($bannedUsersCount): ?>
                                <span class="badge badge--danger rounded-1"><?php echo e($bannedUsersCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.user.kyc.pending')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.user.kyc.pending', 1)); ?>">
                            <?php echo app('translator')->get('KYC Pending'); ?>
                            <?php if($kycPendingUsersCount): ?>
                                <span class="badge badge--danger rounded-1"><?php echo e($kycPendingUsersCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.user.kyc.unconfirmed')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.user.kyc.unconfirmed', 1)); ?>">
                            <?php echo app('translator')->get('KYC Unconfirmed'); ?>
                            <?php if($kycUnconfirmedUsersCount): ?>
                                <span class="badge badge--danger rounded-1"><?php echo e($kycUnconfirmedUsersCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.user.email.unconfirmed')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.user.email.unconfirmed', 1)); ?>">
                            <?php echo app('translator')->get('Email Unconfirmed'); ?>
                            <?php if($emailUnconfirmedUsersCount): ?>
                                <span class="badge badge--danger rounded-1"><?php echo e($emailUnconfirmedUsersCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.user.mobile.unconfirmed')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.user.mobile.unconfirmed', 1)); ?>">
                            <?php echo app('translator')->get('Mobile Unconfirmed'); ?>
                            <?php if($mobileUnconfirmedUsersCount): ?>
                                <span class="badge badge--danger rounded-1"><?php echo e($mobileUnconfirmedUsersCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
              </ul>
         </li>
         <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.author*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-user-heart"></i>
                         <?php if($pendingAuthorsCount): ?>
                              <span class="badge bg--danger py-1 px-1"></span>
                         <?php endif; ?>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Authors'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.author.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.author.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.author.approved')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.author.approved', 1)); ?>">
                              <?php echo app('translator')->get('Approved'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.author.pending')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.author.pending', 1)); ?>">
                              <?php echo app('translator')->get('Pending'); ?>
                              <?php if($pendingAuthorsCount): ?>
                                   <span class="badge badge--danger rounded-1"><?php echo e($pendingAuthorsCount); ?></span>
                              <?php endif; ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.author.rejected')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.author.rejected', 1)); ?>">
                              <?php echo app('translator')->get('Rejected'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.author.banned')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.author.banned', 1)); ?>">
                              <?php echo app('translator')->get('Banned'); ?>
                         </a>
                    </li>
               </ul>
          </li>
         <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.category*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-category"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Categories'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.category.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.category.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.category.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.category.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.category.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.category.inactive', 1)); ?>">
                              <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.filetype*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-photo-video"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('File Types'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.filetype.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.filetype.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.filetype.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.filetype.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.filetype.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.filetype.inactive', 1)); ?>">
                              <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.archive*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-archive"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Archive Managers'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.archive.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.archive.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.archive.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.archive.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.archive.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.archive.inactive', 1)); ?>">
                              <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.resolution*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-aspect-ratio"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Resolutions'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.resolution.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.resolution.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.resolution.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.resolution.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.resolution.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.resolution.inactive', 1)); ?>">
                              <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
               <a href="<?php echo e(route('admin.pricing.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.pricing*', 2)); ?>">
                    <span class="nav-icon"><i class="ti ti-currency-dollar"></i></span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('License Pricing'); ?></span>
               </a>
          </li>
          <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.color*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-palette"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Colors'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.color.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.color.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.color.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.color.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.color.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.color.inactive', 1)); ?>">
                              <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.asset*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-asset"></i>
                         <?php if($pendingAssetCount): ?>
                              <span class="badge bg--danger py-1 px-1"></span>
                         <?php endif; ?>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Assets'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.asset.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.asset.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.asset.pending')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.asset.pending', 1)); ?>">
                              <?php echo app('translator')->get('Pending'); ?>
                              <?php if($pendingAssetCount): ?>
                                   <span class="badge badge--danger rounded-1"><?php echo e($pendingAssetCount); ?></span>
                              <?php endif; ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.asset.approved')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.plan.approved', 1)); ?>">
                              <?php echo app('translator')->get('Approved'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.asset.rejected')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.plan.rejected', 1)); ?>">
                              <?php echo app('translator')->get('Rejected'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.reason*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-clipboard-list"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Reasons'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.reason.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.reason.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.reason.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.reason.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.reason.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.reason.inactive', 1)); ?>">
                              <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.plan*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-box-multiple"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Plans'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.plan.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.plan.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.plan.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.plan.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.plan.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.plan.inactive', 1)); ?>">
                              <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
         <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.advertisement*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-badge-ad"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Advertisements'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.advertisement.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.advertisement.index', 1)); ?>">
                              <?php echo app('translator')->get('All'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.advertisement.active')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.advertisement.active', 1)); ?>">
                              <?php echo app('translator')->get('Active'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.advertisement.inactive')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.advertisement.inactive', 1)); ?>">
                         <?php echo app('translator')->get('Inactive'); ?>
                         </a>
                    </li>
               </ul>
          </li>
          <li class="sidebar-item">
              <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.deposit*', 2)); ?>">
                   <span class="nav-icon">
                        <i class="ti ti-wallet"></i>
                        <?php if($pendingDepositsCount): ?>
                            <span class="badge bg--danger py-1 px-1"></span>
                        <?php endif; ?>
                    </span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Deposits'); ?></span>
              </a>
              <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.deposit.pending')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.deposit.pending', 1)); ?>">
                            <?php echo app('translator')->get('Pending'); ?>
                            <?php if($pendingDepositsCount): ?>
                                <span class="badge badge--danger rounded-1"><?php echo e($pendingDepositsCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.deposit.done')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.deposit.done', 1)); ?>"><?php echo app('translator')->get('Done'); ?></a>
                    </li>
                    <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.deposit.canceled')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.deposit.canceled', 1)); ?>"><?php echo app('translator')->get('Canceled'); ?></a>
                    </li>
                    <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.deposit.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.deposit.index*', 1)); ?>"><?php echo app('translator')->get('All'); ?></a>
                    </li>
              </ul>
         </li>
          <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.donation*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-heart-handshake"></i>
                         <?php if($pendingDonationsCount): ?>
                             <span class="badge bg--danger py-1 px-1"></span>
                         <?php endif; ?>
                     </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Donations'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                     <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.donation.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.donation.index', 1)); ?>"><?php echo app('translator')->get('All'); ?></a>
                     </li>
                     <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.donation.initiated')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.donation.initiated', 1)); ?>"><?php echo app('translator')->get('Initiated'); ?></a>
                     </li>
                     <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.donation.pending')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.donation.pending', 1)); ?>">
                             <?php echo app('translator')->get('Pending'); ?>
                             <?php if($pendingDonationsCount): ?>
                                 <span class="badge badge--danger rounded-1"><?php echo e($pendingDonationsCount); ?></span>
                             <?php endif; ?>
                         </a>
                     </li>
                     <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.donation.done')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.donation.done*', 1)); ?>"><?php echo app('translator')->get('Done'); ?></a>
                     </li>
                     <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.donation.rejected')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.donation.rejected*', 1)); ?>"><?php echo app('translator')->get('Rejected'); ?></a>
                     </li>
               </ul>
          </li>
         <li class="sidebar-item">
          <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.payment*', 2)); ?>">
               <span class="nav-icon">
                    <i class="ti ti-credit-card-pay"></i>
                    <?php if($pendingPaymentsCount): ?>
                        <span class="badge bg--danger py-1 px-1"></span>
                    <?php endif; ?>
                </span>
               <span class="sidebar-txt"><?php echo app('translator')->get('Payments'); ?></span>
          </a>
          <ul class="sidebar-dropdown-menu">
                <li class="sidebar-dropdown-item">
                    <a href="<?php echo e(route('admin.payment.pending')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.payment.pending', 1)); ?>">
                        <?php echo app('translator')->get('Pending'); ?>
                        <?php if($pendingPaymentsCount): ?>
                            <span class="badge badge--danger rounded-1"><?php echo e($pendingPaymentsCount); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="sidebar-dropdown-item">
                    <a href="<?php echo e(route('admin.payment.done')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.payment.done', 1)); ?>"><?php echo app('translator')->get('Done'); ?></a>
                </li>
                <li class="sidebar-dropdown-item">
                    <a href="<?php echo e(route('admin.payment.canceled')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.payment.canceled', 1)); ?>"><?php echo app('translator')->get('Canceled'); ?></a>
                </li>
                <li class="sidebar-dropdown-item">
                    <a href="<?php echo e(route('admin.payment.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.payment.index*', 1)); ?>"><?php echo app('translator')->get('All'); ?></a>
                </li>
          </ul>
     </li>
         <li class="sidebar-item">
              <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.withdraw*', 2)); ?>">
                   <span class="nav-icon">
                        <i class="ti ti-building-bank"></i>
                        <?php if($pendingWithdrawCount): ?>
                            <span class="badge bg--danger py-1 px-1"></span>
                        <?php endif; ?>
                    </span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Withdrawals'); ?></span>
              </a>
              <ul class="sidebar-dropdown-menu">
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.withdraw.method.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.withdraw.method*', 1)); ?>"><?php echo app('translator')->get('Methods'); ?></a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.withdraw.pending')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.withdraw.pending', 1)); ?>">
                            <?php echo app('translator')->get('Pending'); ?>
                            <?php if($pendingWithdrawCount): ?>
                                <span class="badge badge--danger rounded-1"><?php echo e($pendingWithdrawCount); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.withdraw.done')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.withdraw.done', 1)); ?>"><?php echo app('translator')->get('Done'); ?></a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.withdraw.canceled')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.withdraw.canceled', 1)); ?>"><?php echo app('translator')->get('Canceled'); ?></a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.withdraw.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.withdraw.index', 1)); ?>"><?php echo app('translator')->get('All'); ?></a>
                    </li>
              </ul>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.transaction.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.transaction*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-arrows-left-right"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Transactions'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.contact.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.contact*', 2)); ?>">
                   <span class="nav-icon">
                        <i class="ti ti-id"></i>
                        <?php if($unansweredContactsCount): ?>
                             <span class="badge bg--danger py-1 px-1"></span>
                         <?php endif; ?>
                    </span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Contacts'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.subscriber.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.subscriber*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-heartbeat"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Subscribers'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
               <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.basic*', 2)); ?>">
                    <span class="nav-icon">
                         <i class="ti ti-settings"></i>
                    </span>
                    <span class="sidebar-txt"><?php echo app('translator')->get('Setting'); ?></span>
               </a>
               <ul class="sidebar-dropdown-menu">
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.basic.setting')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.basic.setting', 1)); ?>">
                              <?php echo app('translator')->get('Basic'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.basic.system.preference')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.basic.system.preference', 1)); ?>">
                              <?php echo app('translator')->get('System Preference'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.basic.donation.setting')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.basic.donation.setting', 1)); ?>">
                              <?php echo app('translator')->get('Donation'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.basic.referral.configuration')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.basic.referral.configuration', 1)); ?>">
                              <?php echo app('translator')->get('Referral Configuration'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.basic.author.guideline')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.basic.author.guideline', 1)); ?>">
                              <?php echo app('translator')->get('Author Guideline'); ?>
                         </a>
                    </li>
                    <li class="sidebar-dropdown-item">
                         <a href="<?php echo e(route('admin.basic.storage.config')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.basic.storage.config', 1)); ?>">
                              <?php echo app('translator')->get('Storage Configuration'); ?>
                         </a>
                    </li>
               </ul>
          </li>
         <li class="sidebar-item">
              <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.notification*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-mail"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Email & SMS'); ?></span>
              </a>
              <ul class="sidebar-dropdown-menu">
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.notification.universal')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.notification.universal', 1)); ?>">
                              <?php echo app('translator')->get('Universal Template'); ?>
                         </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.notification.email')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.notification.email', 1)); ?>">
                              <?php echo app('translator')->get('Email Config'); ?>
                         </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.notification.sms')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.notification.sms', 1)); ?>">
                              <?php echo app('translator')->get('SMS Config'); ?>
                         </a>
                    </li>
                   <li class="sidebar-dropdown-item">
                        <a href="<?php echo e(route('admin.notification.templates')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.notification.templates', 1)); ?>">
                              <?php echo app('translator')->get('All Templates'); ?>
                         </a>
                    </li>
              </ul>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.plugin.setting')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.plugin*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-plug"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Plugins'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.language.index')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.language*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-language"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Language'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.seo.setting')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.seo*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-seo"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('SEO'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.kyc.setting')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.kyc.setting', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-user-check"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('KYC'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.site.themes')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.site.themes*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-template"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Themes'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a role="button" class="sidebar-link has-sub <?php echo e(navigationActive('admin.site.sections*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-layout-grid-add"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Site Content'); ?></span>
              </a>
              <ul class="sidebar-dropdown-menu">
                    <?php $lastSegment =  collect(request()->segments())->last(); ?>

                    <?php $__currentLoopData = getPageSections(true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="sidebar-dropdown-item">
                            <a href="<?php echo e(route('admin.site.sections', $key)); ?>" class="sidebar-link <?php if($lastSegment == $key): ?> active <?php endif; ?>"><?php echo e(__($section['name'])); ?></a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.cookie.setting')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.cookie*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-cookie"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('GDPR Cookie'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="<?php echo e(route('admin.maintenance.setting')); ?>" class="sidebar-link <?php echo e(navigationActive('admin.maintenance*', 2)); ?>">
                   <span class="nav-icon"><i class="ti ti-tool"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Maintenance'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="#cacheClearModal" class="sidebar-link" data-bs-toggle="modal">
                   <span class="nav-icon"><i class="ti ti-wash-dry-dip"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('Cache Clear'); ?></span>
              </a>
         </li>
         <li class="sidebar-item">
              <a href="#systemInfoModal" class="sidebar-link" data-bs-toggle="modal">
                   <span class="nav-icon"><i class="ti ti-info-square-rounded"></i></span>
                   <span class="sidebar-txt"><?php echo app('translator')->get('System Info'); ?></span>
              </a>
         </li>
    </ul>
</div>

<div class="custom--modal modal fade" id="cacheClearModal" tabindex="-1" aria-labelledby="cacheClearModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
          <div class="modal-content">
               <div class="modal-header">
                    <h2 class="modal-title" id="cacheClearModalLabel"><?php echo app('translator')->get('Flush System Cache'); ?></h2>
                    <button type="button" class="btn btn--sm btn--icon btn-outline--secondary modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
               </div>
               <form method="GET" action="<?php echo e(route('admin.cache.clear')); ?>">
                    <div class="modal-body">
                         <ul class="cache-clear-list">
                              <li><?php echo app('translator')->get('The cache containing compiled views will be removed'); ?></li>
                              <li><?php echo app('translator')->get('The cache containing application will be removed'); ?></li>
                              <li><?php echo app('translator')->get('The cache containing route will be removed'); ?></li>
                              <li><?php echo app('translator')->get('The cache containing configuration will be removed'); ?></li>
                              <li><?php echo app('translator')->get('Clearing out the compiled service and package files'); ?></li>
                              <li><?php echo app('translator')->get('The cache containing system will be removed'); ?></li>
                         </ul>
                    </div>
                    <div class="modal-footer gap-2">
                         <button type="button" class="btn btn--sm btn-outline--base" data-bs-dismiss="modal"><?php echo app('translator')->get('Close'); ?></button>
                         <button type="submit" class="btn btn--sm btn--base"><?php echo app('translator')->get('Clear'); ?></button>
                    </div>
               </form>
          </div>
     </div>
</div>

<div class="custom--modal modal fade" id="systemInfoModal" tabindex="-1" aria-labelledby="systemInfoModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
               <div class="modal-header">
                    <h2 class="modal-title" id="systemInfoModalLabel"><?php echo app('translator')->get('System Information'); ?></h2>
                    <button type="button" class="btn btn--sm btn--icon btn-outline--secondary modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
               </div>
               <div class="modal-body">
                    <nav>
                         <div class="custom--tab nav nav-tabs flex-nowrap mb-3" role="tablist">
                              <button class="nav-link w-100 active" id="nav-application-tab" data-bs-toggle="tab" data-bs-target="#nav-application" type="button" role="tab" aria-controls="nav-application" aria-selected="true"><?php echo app('translator')->get('Application'); ?></button>
                              <button class="nav-link w-100" id="nav-server-tab" data-bs-toggle="tab" data-bs-target="#nav-server" type="button" role="tab" aria-controls="nav-server" aria-selected="false"><?php echo app('translator')->get('Server'); ?></button>
                         </div>
                    </nav>
                    <div class="tab-content">
                         <div class="tab-pane fade show active" id="nav-application" role="tabpanel" aria-labelledby="nav-application-tab" tabindex="0">
                              <table class="table table-borderless">
                                   <tbody>
                                        <tr>
                                             <td class="fw-semibold"><?php echo e(systemDetails()['name']); ?> <?php echo app('translator')->get('Version'); ?></td>
                                             <td><?php echo e(systemDetails()['version']); ?></td>
                                         </tr>
                                         <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('Build Version'); ?></td>
                                             <td><?php echo e(systemDetails()['build_version']); ?></td>
                                         </tr>
                                         <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('Laravel Version'); ?></td>
                                             <td><?php echo e(app()->version()); ?></td>
                                         </tr>
                                         <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('Timezone'); ?></td>
                                             <td><?php echo e(config('app.timezone')); ?></td>
                                         </tr>
                                   </tbody>
                              </table>
                         </div>
                         <div class="tab-pane fade" id="nav-server" role="tabpanel" aria-labelledby="nav-server-tab" tabindex="0">
                              <table class="table table-borderless">
                                   <tbody>
                                        <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('PHP Version'); ?></td>
                                             <td><?php echo e(phpversion()); ?></td>
                                         </tr>
                                         <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('Server Software'); ?></td>
                                             <td><?php echo e($_SERVER['SERVER_SOFTWARE']); ?></td>
                                         </tr>
                                         <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('Server IP Address'); ?></td>
                                             <td><?php echo e($_SERVER['SERVER_ADDR'] ?? '127.0.0.1'); ?></td>
                                         </tr>
                                         <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('Server Protocol'); ?></td>
                                             <td><?php echo e($_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1'); ?></td>
                                         </tr>
                                         <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('HTTP Host'); ?></td>
                                             <td><?php echo e($_SERVER['HTTP_HOST']); ?></td>
                                         </tr>
                                         <tr>
                                             <td class="fw-semibold"><?php echo app('translator')->get('Server Port'); ?></td>
                                             <td><?php echo e($_SERVER['SERVER_PORT']); ?></td>
                                         </tr>
                                   </tbody>
                              </table>
                         </div>
                    </div>
               </div>
          </div>
     </div>
</div><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/admin/partials/sidebar.blade.php ENDPATH**/ ?>