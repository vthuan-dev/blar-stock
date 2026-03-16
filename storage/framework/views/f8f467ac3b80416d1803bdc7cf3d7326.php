<?php $__env->startPush('page-style'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/themes/primary/css/dashboard-fix.css')); ?>?v=<?php echo e(time()); ?>">
<style>
/* ===== COMPACT STATISTICS CARDS DESIGN ===== */
.stats-card-compact {
    transition: all 0.25s ease;
    border: 1px solid transparent;
}

.stats-card-compact:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
}

/* Icon hover effect */
.stats-card-compact:hover i {
    transform: scale(1.08);
}

.stats-card-compact i {
    transition: transform 0.25s ease;
}

/* Timeframe Selector - Compact */
#stats-timeframe {
    cursor: pointer;
    transition: all 0.2s ease;
    background-color: #fff;
}

#stats-timeframe:hover {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.08) !important;
}

#stats-timeframe:focus {
    outline: none !important;
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.08) !important;
}

/* Hide Withdrawals and Referral Bonus cards */
.dashboard-card__title:has-text("Withdrawals"),
.dashboard-card__title:has-text("Referral Bonus") {
    display: none !important;
}

/* Alternative: Hide parent containers of Withdrawals and Referral Bonus */
.dashboard-card:has(.dashboard-card__title:contains("Withdrawals")),
.dashboard-card:has(.dashboard-card__title:contains("Referral Bonus")) {
    display: none !important;
}

/* Fallback: Hide by checking alt text of images */
.dashboard-card:has(img[alt="Withdrawals"]),
.dashboard-card:has(img[alt="Referral Bonus"]) {
    display: none !important;
}

/* Hide the column containers */
.col-xxxl-3:has(.dashboard-card img[alt="Withdrawals"]),
.col-xxxl-3:has(.dashboard-card img[alt="Referral Bonus"]) {
    display: none !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .stats-card-compact {
        padding: 0.875rem !important;
    }
    
    .stats-card-compact div[style*="font-size: 1.5rem"] {
        font-size: 1.25rem !important;
    }
    
    .stats-card-compact div[style*="width: 40px"] {
        width: 36px !important;
        height: 36px !important;
    }
    
    .stats-card-compact i {
        font-size: 18px !important;
    }
    
    .stats-card-compact div[style*="font-size: 0.6875rem"] {
        font-size: 0.625rem !important;
    }
}

/* Additional inline styles for specific adjustments */
/* Parent div - transparent (no duplicate black background) */
.dashboard .custom--card.border-0 {
    margin-top: 0.5rem !important;
    margin-bottom: 1.5rem;
    background: transparent !important;
}

/* Child div - only this has black background */
.dashboard .custom--card.border-0 .card-header {
    background: #ffffffff !important;
    /* border-bottom: none; */
    border-radius: 8px !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    padding: 10px 20px !important;
    display: flex;
    align-items: center;
}

/* Reset line-height for better vertical centering */
.dashboard .custom--card.border-0 .card-header .row {
    align-items: center !important;
    width: 100%;
    padding-top: 1rem;
}

.dashboard .custom--card.border-0 .card-header .d-flex {
    align-items: center !important;
}

.dashboard .custom--card.border-0 .card-header p,
.dashboard .custom--card.border-0 .card-header span {
    line-height: 1.5 !important;
    margin: 0 !important;
}

.dashboard .custom--card.border-0 .card-header p,
.dashboard .custom--card.border-0 .card-header span {
    color: #ffffff !important;
}

.dashboard .custom--card.border-0 .card-header .fw-semibold {
    color: #ffffff !important;
    font-weight: 600 !important;
}

.portfolio-item {
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    overflow: hidden;
    transition: all 0.3s;
    background: #fff;
}
.portfolio-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.portfolio-item__thumb {
    position: relative;
    overflow: hidden;
    aspect-ratio: 16/10;
    background: #f5f5f5;
}
.portfolio-item__thumb img,
.portfolio-item__thumb video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.portfolio-item__thumb video {
    position: relative;
    z-index: 1;
}
.portfolio-item__overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
}
.portfolio-item:hover .portfolio-item__overlay {
    opacity: 1;
}
.portfolio-item__info {
    padding: 0.35rem 0.5rem;
}

.portfolio-item__type-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(4px);
    color: #fff;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    transition: all 0.2s ease;
}

.portfolio-item__video-duration {
    position: absolute;
    top: 8px;
    left: 8px;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    z-index: 10;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    white-space: nowrap;
}

.portfolio-item__video-duration i {
    font-size: 14px;
}

.portfolio-item:hover .portfolio-item__type-badge {
    background: rgba(0, 0, 0, 0.85);
    transform: scale(1.05);
}

.portfolio-item__type-badge i {
    font-size: 1rem;
    line-height: 1;
}

.portfolio-masonry {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 0.25rem;
}

@media (max-width: 1400px) {
    .portfolio-masonry { grid-template-columns: repeat(6, 1fr); }
}

@media (max-width: 1200px) {
    .portfolio-masonry { grid-template-columns: repeat(5, 1fr); }
}

@media (max-width: 992px) {
    .portfolio-masonry { grid-template-columns: repeat(4, 1fr); }
}

@media (max-width: 768px) {
    .portfolio-masonry { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 576px) {
    .portfolio-masonry { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 400px) {
    .portfolio-masonry { grid-template-columns: repeat(1, 1fr); }
}

.portfolio-masonry > div[data-type] {
    width: 100%;
}

.btn-outline-dark {
    color: #212529 !important;
    border-color: #212529 !important;
    background-color: #fff !important;
}
.btn-outline-dark:hover {
    color: #fff !important;
    background-color: #212529 !important;
    border-color: #212529 !important;
}
.btn-outline-dark.active {
    color: #fff !important;
    background-color: #212529 !important;
    border-color: #212529 !important;
}

/* Responsive Statistics Row */
@media (max-width: 768px) {
    .custom--card .row.g-0 > div[class*="col-md"] {
        border-right: none !important;
        border-bottom: 1px solid #e0e0e0;
    }
    .custom--card .row.g-0 > div[class*="col-md"]:last-child {
        border-bottom: none !important;
    }
}

</style>
<?php $__env->stopPush(); ?>


<?php $__env->startSection('auth'); ?>
    <div class="py-30">
        <div class="row gy-4">
            <?php if(auth()->user()->kc == ManageStatus::UNVERIFIED): ?>
                <div class="col-12">
                    <div class="alert alert--info" role="alert">
                        <h4 class="alert__title"><?php echo e(__($kycContent?->data_info?->Verification_required_heading ?? '')); ?></h4>
                        <hr>
                        <p class="mb-0"><?php echo e(__($kycContent?->data_info?->Verification_required_details ?? '')); ?>  <a href="<?php echo e(route('user.kyc.form')); ?>"><?php echo app('translator')->get('Click Here to Verify'); ?></a></p>
                    </div>
                </div>
            <?php elseif(auth()->user()->kc == ManageStatus::PENDING): ?>
                <div class="col-12">
                    <div class="alert alert--warning" role="alert">
                        <h4 class="alert__title"><?php echo e(__($kycContent?->data_info?->Verification_pending_heading ?? '')); ?></h4>
                        <hr>
                        <p class="mb-0"><?php echo e(__($kycContent?->data_info?->Verification_pending_details ?? '')); ?>  <a href="<?php echo e(route('user.kyc.data')); ?>"><?php echo app('translator')->get('See KYC Data'); ?></a></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($user->author_status == ManageStatus::AUTHOR_APPROVED): ?>
                <!-- Compact Statistics Cards Design -->
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0" style="font-size: 0.8125rem; color: #6b7280; font-weight: 500;">Preview</h6>
                        <select class="form-select form-select-sm" id="stats-timeframe" style="width: auto; font-size: 0.8125rem; padding: 0.25rem 1.75rem 0.25rem 0.625rem; border: 1px solid #e5e7eb; border-radius: 6px;">
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                            <option value="lifetime">Lifetime</option>
                        </select>
                    </div>
                    
                    <div class="row g-2">
                        <!-- Downloads Card -->
                        <div class="col-md-4">
                            <div class="stats-card-compact" style="background: #eff6ff; padding: 1rem; position: relative; overflow: hidden; border: 1px solid #dbeafe;">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 40px; height: 40px; background: rgba(29, 78, 216, 0.12); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="ti ti-download" style="font-size: 20px; color: #035fcfff;"></i>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-size: 0.6875rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 0.375rem; font-weight: 600;">DOWNLOADS</div>
                                        <div style="font-size: 1.5rem; font-weight: 700; color: #111827; line-height: 1;" id="stats-downloads">11</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Earnings Card -->
                        <div class="col-md-4">
                            <div class="stats-card-compact" style="background: #f0fdf4; padding: 1rem; position: relative; overflow: hidden; border: 1px solid #dcfce7;">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 40px; height: 40px; background: rgba(34, 197, 94, 0.12); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="ti ti-currency-dollar" style="font-size: 20px; color: #22c55e;"></i>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-size: 0.6875rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 0.375rem; font-weight: 600;">EARNINGS</div>
                                        <div style="font-size: 1.5rem; font-weight: 700; color: #111827; line-height: 1;" id="stats-earnings"><?php echo e($setting->cur_sym); ?>36.30</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Available Balance Card -->
                        <div class="col-md-4">
                            <div class="stats-card-compact" style="background: #f0fdfa; padding: 1rem; position: relative; overflow: hidden; border: 1px solid #ccfbf1;">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 40px; height: 40px; background: rgba(20, 184, 166, 0.12); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="ti ti-wallet" style="font-size: 20px; color: #14b8a6;"></i>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-size: 0.6875rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 0.375rem; font-weight: 600;">AVAILABLE BALANCE</div>
                                        <div style="font-size: 1.5rem; font-weight: 700; color: #111827; line-height: 1;" id="stats-balance"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($user->balance)); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="chart-card" style="background: #fff !important; border-radius: 8px !important; box-shadow: 0 1px 3px rgba(0,0,0,0.1) !important; margin-bottom: 1.5rem !important;">
                        <div class="chart-header" style="background: #fff !important; border-bottom: 1px solid #e0e0e0 !important; padding: 1.5rem !important; color: #000 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="mb-0" style="color: #000; font-size: 1.25rem; font-weight: 600;" id="chart-title">12-Week Trend</h3>
                                <div class="d-flex gap-2 align-items-center">
                                    <a href="<?php echo e(route('user.asset.index')); ?>" class="text-primary" style="font-size: 0.875rem;">View My Statistics</a>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center align-items-center gap-5">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 12px; height: 12px; background: #ff4560; border-radius: 50%;"></div>
                                    <span style="font-size: 0.875rem; color: #666;">Earnings:</span>
                                    <span class="fw-bold" style="color: #000; font-size: 0.875rem;" id="chart-earnings-total"><?php echo e($setting->cur_sym); ?>0.00</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width: 12px; height: 12px; background: #1d4ed8; border-radius: 50%;"></div>
                                    <span style="font-size: 0.875rem; color: #666;">Downloads:</span>
                                    <span class="fw-bold" style="color: #000; font-size: 0.875rem;" id="chart-downloads-total">0</span>
                                </div>
                            </div>
                        </div>
                        <div id="downloads__chart" style="padding: 1.5rem; min-height: 350px;"></div>
                    </div>
                </div>
                
                <!-- Portfolio Section -->
                <div class="col-12">
                    <div class="portfolio-card">
                        <div class="card-header" style="background: #fff; border-bottom: 1px solid #e0e0e0; padding: 1rem;">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="ti ti-folder" style="font-size: 1.5rem;"></i>
                                    <h5 class="mb-0" style="font-size: 1.25rem; font-weight: 600;">My Portfolio</h5>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Tabs and Controls -->
                        <div class="card-body" style="padding: 1rem; border-bottom: 1px solid #e0e0e0;">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <!-- Tabs -->
                                <ul class="nav nav-tabs border-0" id="portfolioTabs" style="gap: 0.5rem;">
                                    <li class="nav-item">
                                        <button class="nav-link active px-3 py-2" id="tab-all" data-filter="all" type="button" style="border: none; border-bottom: 2px solid transparent; background: none; color: #666;">
                                            All <span class="badge bg-light text-dark ms-1" id="count-all">0</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link px-3 py-2" id="tab-images" data-filter="1" type="button" style="border: none; border-bottom: 2px solid transparent; background: none; color: #666;">
                                            Photos <span class="badge bg-light text-dark ms-1" id="count-images">0</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link px-3 py-2" id="tab-videos" data-filter="2" type="button" style="border: none; border-bottom: 2px solid transparent; background: none; color: #666;">
                                            Videos <span class="badge bg-light text-dark ms-1" id="count-videos">0</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link px-3 py-2" id="tab-vectors" data-filter="3" type="button" style="border: none; border-bottom: 2px solid transparent; background: none; color: #666;">
                                            Vectors <span class="badge bg-light text-dark ms-1" id="count-vectors">0</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link px-3 py-2" id="tab-illustrations" data-filter="4" type="button" style="border: none; border-bottom: 2px solid transparent; background: none; color: #666;">
                                            Illustrations <span class="badge bg-light text-dark ms-1" id="count-illustrations">0</span>
                                        </button>
                                    </li>
                                </ul>
                                
                                <!-- Search and Sort -->
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="input-group" style="width: 250px;">
                                        <span class="input-group-text bg-white"><i class="ti ti-search"></i></span>
                                        <input type="text" class="form-control border-start-0" id="portfolioSearch" placeholder="Search...">
                                    </div>
                                    <select class="form-select" id="portfolioSort" style="width: 180px;">
                                        <option value="downloads">Sort by Downloads</option>
                                        <option value="title">Sort by Title</option>
                                        <option value="newest">Sort by Newest</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-body" style="padding: 0.75rem;">
                            <div id="portfolio-loading" class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-2">Loading portfolio...</p>
                            </div>
                            <div id="portfolio-content" style="display: none;">
                                <div class="portfolio-masonry" id="portfolio-grid"></div>
                                
                                <!-- Pagination Controls -->
                                <div id="portfolio-pagination" class="d-flex justify-content-center align-items-center mt-4 mb-2" style="display: none; gap: 1rem;">
                                    <!-- Pagination buttons will be inserted here by JavaScript -->
                                </div>
                            </div>
                            <div id="portfolio-empty" class="text-center py-4" style="display: none;">
                                <p>No images found</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <style>
                .nav-tabs .nav-link.active {
                    color: #0066ff !important;
                    border-bottom: 2px solid #0066ff !important;
                    font-weight: 600;
                }
                .nav-tabs .nav-link:hover {
                    color: #0066ff !important;
                }
                .portfolio-item-link {
                    display: block;
                    transition: transform 0.2s ease;
                }
                .portfolio-item-link:hover {
                    transform: translateY(-4px);
                }
                .portfolio-item-link:hover .portfolio-item {
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                }
                .portfolio-item {
                    transition: box-shadow 0.2s ease;
                    cursor: pointer;
                }
                </style>

                <script>
                // Portfolio data storage
                let allPortfolioImages = [];
                let currentFilter = 'all';
                let currentSort = 'downloads';
                let currentPage = 1;
                let paginationData = null;
                
                // Load portfolio via AJAX
                document.addEventListener('DOMContentLoaded', function() {
                    loadPortfolio(1);
                    
                    // Tab functionality
                    document.querySelectorAll('#portfolioTabs button').forEach(tab => {
                        tab.addEventListener('click', function() {
                            // Remove active class from all tabs
                            document.querySelectorAll('#portfolioTabs button').forEach(t => t.classList.remove('active'));
                            // Add active class to clicked tab
                            this.classList.add('active');
                            // Update filter and re-render
                            currentFilter = this.getAttribute('data-filter');
                            renderPortfolio();
                        });
                    });
                    
                    // Search functionality
                    document.getElementById('portfolioSearch').addEventListener('input', function() {
                        renderPortfolio();
                    });
                    
                    // Sort functionality
                    document.getElementById('portfolioSort').addEventListener('change', function() {
                        currentSort = this.value;
                        renderPortfolio();
                    });
                });
                
                function loadPortfolio(page) {
                    document.getElementById('portfolio-loading').style.display = 'block';
                    document.getElementById('portfolio-content').style.display = 'none';
                    document.getElementById('portfolio-empty').style.display = 'none';
                    
                    fetch('<?php echo e(route("user.api.portfolio")); ?>?page=' + page)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('portfolio-loading').style.display = 'none';
                            
                            if (data.success && data.images.length > 0) {
                                allPortfolioImages = data.images;
                                paginationData = data.pagination;
                                currentPage = data.pagination.current_page;
                                
                                updateCounts();
                                renderPortfolio();
                                renderPagination();
                                
                                document.getElementById('portfolio-content').style.display = 'block';
                            } else {
                                document.getElementById('portfolio-empty').style.display = 'block';
                            }
                        })
                        .catch(error => {
                            console.error('Portfolio load error:', error);
                            document.getElementById('portfolio-loading').style.display = 'none';
                            document.getElementById('portfolio-empty').style.display = 'block';
                        });
                }
                
                function updateCounts() {
                    // Note: Counts are for current page only
                    const counts = {
                        all: allPortfolioImages.length,
                        images: allPortfolioImages.filter(img => img.type == 1).length,
                        videos: allPortfolioImages.filter(img => img.type == 2).length,
                        vectors: allPortfolioImages.filter(img => img.type == 3).length,
                        illustrations: allPortfolioImages.filter(img => img.type == 4).length
                    };
                    
                    // Show total count if available
                    if (paginationData) {
                        document.getElementById('count-all').textContent = paginationData.total;
                    } else {
                        document.getElementById('count-all').textContent = counts.all;
                    }
                    
                    document.getElementById('count-images').textContent = counts.images;
                    document.getElementById('count-videos').textContent = counts.videos;
                    document.getElementById('count-vectors').textContent = counts.vectors;
                    document.getElementById('count-illustrations').textContent = counts.illustrations;
                }
                
                function renderPagination() {
                    const paginationContainer = document.getElementById('portfolio-pagination');
                    
                    if (!paginationData || paginationData.total_pages <= 1) {
                        paginationContainer.style.display = 'none';
                        return;
                    }
                    
                    paginationContainer.style.display = 'flex';
                    
                    let html = '<div class="d-flex justify-content-between align-items-center w-100">';
                    
                    // Previous button
                    if (currentPage > 1) {
                        html += `<button class="btn btn-outline-primary" onclick="loadPortfolio(${currentPage - 1})">
                            <i class="ti ti-arrow-left"></i> Previous
                        </button>`;
                    } else {
                        html += '<button class="btn btn-outline-secondary" disabled><i class="ti ti-arrow-left"></i> Previous</button>';
                    }
                    
                    // Page info
                    html += `<span class="text-muted">
                        Page ${currentPage} of ${paginationData.total_pages} 
                        (${paginationData.total} total assets)
                    </span>`;
                    
                    // Next button
                    if (paginationData.has_more) {
                        html += `<button class="btn btn-outline-primary" onclick="loadPortfolio(${currentPage + 1})">
                            Next <i class="ti ti-arrow-right"></i>
                        </button>`;
                    } else {
                        html += '<button class="btn btn-outline-secondary" disabled>Next <i class="ti ti-arrow-right"></i></button>';
                    }
                    
                    html += '</div>';
                    paginationContainer.innerHTML = html;
                }
                
                function renderPortfolio() {
                    const searchTerm = document.getElementById('portfolioSearch').value.toLowerCase();
                    let filtered = allPortfolioImages;
                    
                    // Filter by type
                    if (currentFilter !== 'all') {
                        filtered = filtered.filter(img => img.type == currentFilter);
                    }
                    
                    // Filter by search term
                    if (searchTerm) {
                        filtered = filtered.filter(img => 
                            img.title.toLowerCase().includes(searchTerm)
                        );
                    }
                    
                    // Sort
                    filtered = [...filtered].sort((a, b) => {
                        if (currentSort === 'downloads') {
                            return b.download_count - a.download_count;
                        } else if (currentSort === 'title') {
                            return a.title.localeCompare(b.title);
                        } else if (currentSort === 'newest') {
                            return b.id - a.id;
                        }
                        return 0;
                    });
                    
                    const grid = document.getElementById('portfolio-grid');
                    const emptyDiv = document.getElementById('portfolio-empty');
                    const contentDiv = document.getElementById('portfolio-content');
                    
                    if (filtered.length === 0) {
                        contentDiv.style.display = 'none';
                        emptyDiv.style.display = 'block';
                        return;
                    }
                    
                    contentDiv.style.display = 'block';
                    emptyDiv.style.display = 'none';
                    
                    // Type mapping
                    const typeMap = {
                        1: { label: 'Photo', icon: 'ti-photo' },
                        2: { label: 'Video', icon: 'ti-video' },
                        3: { label: 'Vector', icon: 'ti-vector' },
                        4: { label: 'Illustration', icon: 'ti-palette' },
                        5: { label: '3D', icon: 'ti-box' }
                    };
                    
                    let html = '';
                    filtered.forEach(function(image) {
                        // Create simple slug from title
                        const slug = image.title.toLowerCase()
                            .replace(/[^a-z0-9\s-]/g, '') // Remove special chars
                            .replace(/\s+/g, '-')          // Replace spaces with -
                            .replace(/-+/g, '-')           // Replace multiple - with single -
                            .trim();
                        const detailUrl = `/asset/details/${image.encrypted_id}/${slug || 'asset'}`;
                        
                        // Get type info
                        const typeInfo = typeMap[image.type] || { label: 'Asset', icon: 'ti-file' };
                        
                        const itemId = `portfolio-item-${image.id}`;
                        html += `
                            <div data-item-id="${image.id}">
                                <a href="${detailUrl}" class="portfolio-item-link" style="text-decoration: none; color: inherit;">
                                    <div class="portfolio-item">
                                        <div class="portfolio-item__thumb">
                                            ${image.type == 2 && image.video_url ? 
                                                `<video 
                                                     id="${itemId}"
                                                     src="${image.video_url}" 
                                                     muted 
                                                     loop 
                                                     playsinline
                                                     preload="auto"
                                                     class="w-100"
                                                     style="object-fit: cover; display: block;"
                                                     oncontextmenu="return false;"
                                                     onerror="console.error('Video load error:', this.src); this.style.display='none'; this.nextElementSibling.style.display='block';">
                                                 </video>
                                                 <img src="${image.thumb_url}" 
                                                     alt="${image.title}" 
                                                     class="w-100"
                                                     style="display: none; object-fit: cover;"
                                                     onerror="this.onerror=null;this.src='<?php echo e(asset('assets/images/video-placeholder.png')); ?>';this.style.display='block';">` :
                                                `<img src="${image.thumb_url}" 
                                                     alt="${image.title}" 
                                                     class="w-100"
                                                     style="object-fit: cover;"
                                                     onerror="this.onerror=null;this.src='<?php echo e(asset('assets/images/video-placeholder.png')); ?>';">`
                                            }
                                            <div class="portfolio-item__type-badge">
                                                <i class="ti ${typeInfo.icon}"></i>
                                            </div>
                                            ${image.type == 2 && image.video_duration && image.video_duration !== 'N/A' ? 
                                                `<div class="portfolio-item__video-duration">
                                                    <i class="ti ti-video"></i> ${image.video_duration}
                                                 </div>` : ''
                                            }
                                        </div>
                                        <div class="portfolio-item__info">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">DOWNLOADS</small>
                                                <small class="fw-bold" style="color: #000;">${image.download_count}</small>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        `;
                    });
                    
                    grid.innerHTML = html;
                    
                    // Auto-play all videos after rendering
                    setTimeout(() => {
                        const videos = grid.querySelectorAll('video');
                        videos.forEach(video => {
                            video.play().catch(err => {
                                console.log('Video autoplay prevented:', err);
                            });
                        });
                    }, 100);
                }
                </script>
                    </div>
                </div>

            <?php else: ?>
                
                <div class="col-12" style="margin-bottom: 5rem;">
                    <div class="row g-2">
                        
                        <div class="col-md-4">
                            <div class="stats-card-compact" style="background: #f0f9ff; padding: 1.5rem 1rem; position: relative; overflow: hidden; border: 1px solid #e0f2fe; text-align: center;">
                                <div style="font-size: 1.75rem; font-weight: 700; color: #111827; line-height: 1; margin-bottom: 0.5rem;"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($user->balance)); ?></div>
                                <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">BALANCE</div>
                            </div>
                        </div>
                        
                        
                        <div class="col-md-4">
                            <div class="stats-card-compact" style="background: #fef3c7; padding: 1.5rem 1rem; position: relative; overflow: hidden; border: 1px solid #fde68a; text-align: center;">
                                <div style="font-size: 1.75rem; font-weight: 700; color: #111827; line-height: 1; margin-bottom: 0.5rem;"><?php echo e($setting->cur_sym); ?><?php echo e(showAmount($user->deposits->sum('amount'))); ?></div>
                                <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">DEPOSIT</div>
                            </div>
                        </div>
                        
                        
                        <div class="col-md-4">
                            <a href="<?php echo e(route('user.pack.history')); ?>" style="text-decoration: none; display: block; width: 100%;">
                                <div class="stats-card-compact" style="background: #f0fdfa; padding: 1.5rem 1rem; position: relative; overflow: hidden; border: 1px solid #ccfbf1; text-align: center;">
                                    <div style="font-size: 1.75rem; font-weight: 700; color: #111827; line-height: 1; margin-bottom: 0.5rem;"><?php echo e($userCredits->available_credits ?? 0); ?></div>
                                    <div style="font-size: 0.75rem; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">AVAILABLE CREDITS</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Credits Info Banner -->
                <?php if(($userCredits->available_credits ?? 0) == 0): ?>
                <div class="col-12">
                    <div class="alert alert-info d-flex align-items-center justify-content-between">
                        <div>
                            <i class="ti ti-info-circle"></i>
                            <strong><?php echo app('translator')->get('No credits available.'); ?></strong>
                            <?php echo app('translator')->get('Purchase image packs to download premium content.'); ?>
                        </div>
                        <a href="<?php echo e(route('all.assets')); ?>" class="btn btn--base btn-sm">
                            <i class="ti ti-shopping-cart"></i> <?php echo app('translator')->get('Buy Credits'); ?>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                <div class="col-xl-12">
                    <div class="custom--card border-0">
                        <div class="card-header">
                            <h3 class="title"><?php echo app('translator')->get('Latest Transactions'); ?></h3>
                        </div>
                        <table class="table table-borderless table--striped top-rounded-0 table--responsive--md">
                            <thead>
                                <tr>
                                    <th><?php echo app('translator')->get('TRX'); ?></th>
                                    <th><?php echo app('translator')->get('Transacted'); ?></th>
                                    <th><?php echo app('translator')->get('Amount'); ?></th>
                                    <th><?php echo app('translator')->get('Post Balance'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($transaction->trx); ?></td>
                                        <td>
                                            <div>
                                                <p><?php echo e(showDateTime($transaction->created_at, 'M d, Y')); ?></p>
                                                <p><?php echo e(diffForHumans($transaction->created_at)); ?></p>
                                            </div>
                                        </td>
                                        <td><span class="text--success"><?php echo e($transaction->trx_type); ?> <?php echo e(showAmount($transaction->amount)); ?> <?php echo e(__($setting->site_cur)); ?></span></td>
                                        <td><?php echo e(showAmount($user->balance)); ?> <?php echo e(__($setting->site_cur)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <?php echo $__env->make($activeTheme . 'partials.noData', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('page-script'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const data = document.querySelector('body > div.page-wrapper > div.main-content-wrapper > div > div > div.container > div > div > div:nth-child(1) > div > div');
            if (data && typeof setElementStyles === 'function') {
                await setElementStyles(data, { position: 'relative', top: '-20px' });
            } else if (data) {
                data.style.position = 'relative';
                data.style.top = '-5px';
            }
        });
    </script>
    <script>
        (function($) {
            'use strict';

            // Chart data for all timeframes
            const chartDataAll = {
                daily: {
                    downloads: <?php echo json_encode($chartData['daily']['downloads']); ?>,
                    earnings: <?php echo json_encode($chartData['daily']['earnings']); ?>,
                    labels: <?php echo json_encode($chartData['daily']['labels']); ?>

                },
                weekly: {
                    downloads: <?php echo json_encode($chartData['weekly']['downloads']); ?>,
                    earnings: <?php echo json_encode($chartData['weekly']['earnings']); ?>,
                    labels: <?php echo json_encode($chartData['weekly']['labels']); ?>

                },
                monthly: {
                    downloads: <?php echo json_encode($chartData['monthly']['downloads']); ?>,
                    earnings: <?php echo json_encode($chartData['monthly']['earnings']); ?>,
                    labels: <?php echo json_encode($chartData['monthly']['labels']); ?>

                },
                yearly: {
                    downloads: <?php echo json_encode($chartData['yearly']['downloads']); ?>,
                    earnings: <?php echo json_encode($chartData['yearly']['earnings']); ?>,
                    labels: <?php echo json_encode($chartData['yearly']['labels']); ?>

                },
                lifetime: {
                    downloads: <?php echo json_encode($chartData['lifetime']['downloads']); ?>,
                    earnings: <?php echo json_encode($chartData['lifetime']['earnings']); ?>,
                    labels: <?php echo json_encode($chartData['lifetime']['labels']); ?>

                }
            };

            // Preview timeframe data
            const previewData = {
                daily: {
                    downloads: <?php echo e(\App\Models\Download::where('author_id', $user->id)->whereDate('created_at', today())->count()); ?>,
                    earnings: <?php echo e(\App\Models\EarningRecord::where('author_id', $user->id)->whereDate('created_at', today())->sum('amount')); ?>

                },
                weekly: {
                    downloads: <?php echo e(\App\Models\Download::where('author_id', $user->id)->where('created_at', '>=', now()->subWeek())->count()); ?>,
                    earnings: <?php echo e(\App\Models\EarningRecord::where('author_id', $user->id)->where('created_at', '>=', now()->subWeek())->sum('amount')); ?>

                },
                monthly: {
                    downloads: <?php echo e(\App\Models\Download::where('author_id', $user->id)->where('created_at', '>=', now()->subMonth())->count()); ?>,
                    earnings: <?php echo e(\App\Models\EarningRecord::where('author_id', $user->id)->where('created_at', '>=', now()->subMonth())->sum('amount')); ?>

                },
                yearly: {
                    downloads: <?php echo e(\App\Models\Download::where('author_id', $user->id)->where('created_at', '>=', now()->subYear())->count()); ?>,
                    earnings: <?php echo e(\App\Models\EarningRecord::where('author_id', $user->id)->where('created_at', '>=', now()->subYear())->sum('amount')); ?>

                },
                lifetime: {
                    downloads: <?php echo e(\App\Models\Download::where('author_id', $user->id)->count()); ?>,
                    earnings: <?php echo e(\App\Models\EarningRecord::where('author_id', $user->id)->sum('amount')); ?>

                }
            };

            let chart = null;

            // Initialize chart
            function initChart(timeframe) {
                const data = chartDataAll[timeframe];
                
                // Handle empty arrays - use 0 as default max
                const maxDownloads = data.downloads.length > 0 ? Math.max(...data.downloads) : 0;
                const maxEarnings = data.earnings.length > 0 ? Math.max(...data.earnings) : 0;
                
                // Ensure max values are valid and > 0 for chart rendering
                // If all values are 0, use 10 as minimum to show empty chart properly
                const safeMaxDownloads = (isFinite(maxDownloads) && maxDownloads > 0) ? Math.ceil(maxDownloads * 1.2) : 10;
                const safeMaxEarnings = (isFinite(maxEarnings) && maxEarnings > 0) ? Math.ceil(maxEarnings * 1.2) : 10;
                
                const options = {
                    series: [{
                        name: 'Earnings',
                        type: 'line',
                        data: data.earnings
                    }, {
                        name: 'Downloads',
                        type: 'bar',
                        data: data.downloads
                    }],
                    chart: {
                        height: 350,
                        type: 'line',
                        toolbar: {
                            show: false,
                        }
                    },
                    stroke: {
                        width: [3, 0],
                        curve: 'straight'
                    },
                    plotOptions: {
                        bar: {
                            borderRadius: 4,
                            columnWidth: '60%',
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    colors: ['#ff4560', '#1d4ed8'],
                    markers: {
                        size: [6, 0],
                        colors: ['#ff4560', '#1d4ed8'],
                        strokeColors: '#fff',
                        strokeWidth: 2,
                        hover: {
                            size: 8
                        }
                    },
                    xaxis: {
                        categories: data.labels,
                        labels: {
                            style: {
                                fontSize: '12px'
                            }
                        }
                    },
                    yaxis: [{
                        title: {
                            text: 'Earnings ($)'
                        },
                        min: 0,
                        max: Math.ceil(safeMaxEarnings * 1.2),
                        labels: {
                            formatter: function(val) {
                                return '$' + val.toFixed(0);
                            }
                        }
                    }, {
                        opposite: true,
                        title: {
                            text: 'Downloads'
                        },
                        min: 0,
                        max: Math.ceil(safeMaxDownloads * 1.2),
                        labels: {
                            formatter: function(val) {
                                return Math.floor(val);
                            }
                        }
                    }],
                    tooltip: {
                        shared: true,
                        intersect: false,
                        y: [{
                            formatter: function (val) {
                                return "$" + val.toFixed(2)
                            }
                        }, {
                            formatter: function (val) {
                                return val + " downloads"
                            }
                        }]
                    },
                    legend: {
                        show: true,
                        position: 'top',
                        horizontalAlign: 'right'
                    },
                    responsive: [{
                        breakpoint: 768,
                        options: {
                            chart: {
                                height: 300,
                            }
                        },
                    }]
                };

                if (chart) {
                    chart.destroy();
                }
                
                chart = new ApexCharts(document.querySelector("#downloads__chart"), options);
                chart.render();
            }

            // Update chart title and label
            function updateChartLabels(timeframe) {
                const titles = {
                    daily: '30-Day Trend',
                    weekly: '12-Week Trend',
                    monthly: '12-Month Trend',
                    yearly: '5-Year Trend',
                    lifetime: 'Lifetime Trend'
                };
                
                $('#chart-title').text(titles[timeframe]);
                
                // Update downloads and earnings totals
                const data = chartDataAll[timeframe];
                const totalDownloads = data.downloads.reduce((a, b) => a + b, 0);
                const totalEarnings = data.earnings.reduce((a, b) => a + b, 0);
                
                $('#chart-downloads-total').text(totalDownloads);
                $('#chart-earnings-total').text('<?php echo e($setting->cur_sym); ?>' + totalEarnings.toFixed(2));
            }

            // Chart timeframe change
            $('#chart-timeframe').on('change', function() {
                const timeframe = $(this).val();
                initChart(timeframe);
                updateChartLabels(timeframe);
                
                // Sync stats timeframe selector (without triggering change event to avoid loop)
                $('#stats-timeframe').val(timeframe);
                
                // Update stats cards
                const data = previewData[timeframe];
                if (data) {
                    $('#stats-downloads').text(data.downloads);
                    $('#stats-earnings').text('<?php echo e($setting->cur_sym); ?>' + data.earnings.toFixed(2));
                }
            });

            // Stats timeframe change (NEW DESIGN)
            $('#stats-timeframe').on('change', function() {
                const timeframe = $(this).val();
                const data = previewData[timeframe];
                
                // Update stats cards
                if (data) {
                    $('#stats-downloads').text(data.downloads);
                    $('#stats-earnings').text('<?php echo e($setting->cur_sym); ?>' + data.earnings.toFixed(2));
                }
                // Balance stays the same as it's current balance
                
                // Sync chart timeframe selector (without triggering change event to avoid loop)
                $('#chart-timeframe').val(timeframe);
                
                // Update chart
                initChart(timeframe);
                updateChartLabels(timeframe);
            });

            // Preview timeframe change (OLD DESIGN - keeping for compatibility)
            $('#preview-timeframe').on('change', function() {
                const timeframe = $(this).val();
                const data = previewData[timeframe];
                
                $('#preview-downloads').text(data.downloads);
                $('#preview-earnings').text('<?php echo e($setting->cur_sym); ?>' + data.earnings.toFixed(2));
                
                // Also update chart to match
                $('#chart-timeframe').val(timeframe);
                initChart(timeframe);
                updateChartLabels(timeframe);
            });

            // Initialize with weekly data
            if($("#downloads__chart").length) {
                initChart('weekly');
                updateChartLabels('weekly');
                const weeklyData = previewData.weekly;
                
                // Update new stats cards
                $('#stats-downloads').text(weeklyData.downloads);
                $('#stats-earnings').text('<?php echo e($setting->cur_sym); ?>' + weeklyData.earnings.toFixed(2));
                
                // Update old preview (if exists)
                $('#preview-downloads').text(weeklyData.downloads);
                $('#preview-earnings').text('<?php echo e($setting->cur_sym); ?>' + weeklyData.earnings.toFixed(2));
            }

            $('.countdown[data-expiry]').each(function () {
                let $this  = $(this);
                let expiry = $this.data('expiry');
                startCountdown($this, expiry);
            });

            function startCountdown($container, expiryTime) {
                let endTime = new Date(expiryTime).getTime();

                function updateCountdown() {
                    let now      = new Date().getTime();
                    let distance = endTime - now;

                    if (distance <= 0) {
                        $container.html(`<span><?php echo app('translator')->get('Expired'); ?></span>`);
                        return;
                    }

                    let days    = Math.floor(distance / (1000 * 60 * 60 * 24));
                    let hours   = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    $container.find('.days').text(days + 'd');
                    $container.find('.hours').text(hours + 'h');
                    $container.find('.minutes').text(minutes + 'm');
                    $container.find('.seconds').text(seconds + 's');

                    setTimeout(updateCountdown, 1000);
                }

                updateCountdown();
            }
        })(jQuery);
    </script>
    <script>
        // Portfolio filter tabs
        document.querySelectorAll('[data-filter]').forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active tab styling
                document.querySelectorAll('[data-filter]').forEach(b => {
                    b.classList.remove('active');
                    b.style.color = '#6c757d';
                    b.style.borderBottom = 'none';
                });
                this.classList.add('active');
                this.style.color = '#000';
                this.style.borderBottom = '2px solid #000';
                
                const filter = this.dataset.filter;
                renderPortfolio();
            });
        });

        // Portfolio search
        const searchInput = document.getElementById('portfolio-search');
        if(searchInput){
            searchInput.addEventListener('input', function() {
                renderPortfolio();
            });
        }

        // Portfolio sort
        const sortSelect = document.getElementById('portfolio-sort');
        if(sortSelect){
            sortSelect.addEventListener('change', function() {
                renderPortfolio();
            });
        }

        // Bulk selection
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('portfolio-checkbox')) {
                const checkedCount = document.querySelectorAll('.portfolio-checkbox:checked').length;
                console.log(`Selected ${checkedCount} items`);
            }
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make($activeTheme . 'layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp8\htdocs\blarstock\main\main\resources\views/themes/primary/user/page/dashboard.blade.php ENDPATH**/ ?>