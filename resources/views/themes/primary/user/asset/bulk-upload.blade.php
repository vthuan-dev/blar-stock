@extends($activeTheme . 'layouts.auth')
@section('auth')
    {{-- Hidden CSRF Token for AJAX requests --}}
    <input type="hidden" name="_token" value="{{ csrf_token() }}">

    {{-- Bulk Selection Toolbar (Fixed below site header) --}}
    <div class="bulk-selection-toolbar" id="bulkSelectionToolbar" style="display: none;">
        <div class="toolbar-container">
            <div class="toolbar-left">
                <button type="button" class="btn-close-toolbar" id="closeBulkToolbar">
                    <i class="ti ti-x"></i>
                </button>
                <span class="selection-count" id="toolbarSelectionCount">Selected 0 of 0</span>
                <button type="button" class="btn-select-all" id="selectAllToolbarBtn">
                    Select All
                </button>
                <button type="button" class="btn-deselect-all" id="deselectAllBtn">
                    Deselect All
                </button>
            </div>
            <div class="toolbar-middle">
                <button type="button" class="carousel-nav carousel-prev" id="carouselPrev" disabled>
                    <i class="ti ti-chevron-left"></i>
                </button>
                <div class="thumbnail-carousel" id="thumbnailCarousel"></div>
                <button type="button" class="carousel-nav carousel-next" id="carouselNext" disabled>
                    <i class="ti ti-chevron-right"></i>
                </button>
            </div>
            <div class="toolbar-right">
                <button type="button" class="btn-toolbar-action btn-submit" id="bulkSubmitBtn">
                    <i class="ti ti-send"></i>
                    <span>Submit</span>
                </button>
                <button type="button" class="btn-toolbar-action btn-delete" id="bulkDeleteBtn">
                    <i class="ti ti-trash"></i>
                    <span>Delete</span>
                </button>
            </div>
        </div>
    </div>
    
    <div class="py-60" style="padding-top: 20px !important;">
        <div class="row g-4">
            {{-- Bulk Upload Interface --}}
            <div class="col-12">
                <div class="custom--card">
                    <div class="card-header">
                        <h3 class="title">@lang('Bulk Upload Assets')</h3>
                    </div>
                    <div class="card-body p-0">
                        {{-- Tabs Navigation --}}
                        <div class="bulk-upload-tabs">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#not-submitted" type="button">
                                        @lang('Not submitted') <span class="tab-count" id="not-submitted-count">(0)</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pending" type="button">
                                        @lang('Pending') <span class="tab-count" id="pending-count">(0)</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#recent-review" type="button">
                                        @lang('Recently reviewed') <span class="tab-count" id="recent-count">(0)</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#marketplace" type="button">
                                        @lang('Marketplace catalog') <span class="tab-count" id="marketplace-count">(0)</span>
                                    </button>
                                </li>
                            </ul>
                        </div>

                        {{-- Filter Bar (shared across all tabs) --}}
                        <div class="filter-bar">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="filter-btn active" data-filter="all">
                                        <i class="ti ti-layout-grid"></i>
                                        <span>@lang('All')</span>
                                        <span class="filter-count" id="all-count">0</span>
                                    </button>
                                    <button type="button" class="filter-btn" data-filter="image">
                                        <i class="ti ti-photo"></i>
                                        <span>@lang('Images')</span>
                                        <span class="filter-count" id="image-count">0</span>
                                    </button>
                                    <button type="button" class="filter-btn" data-filter="video">
                                        <i class="ti ti-video"></i>
                                        <span>@lang('Videos')</span>
                                        <span class="filter-count" id="video-count">0</span>
                                    </button>

                                    <select class="form-select form-select-sm" id="sortBy" style="width: auto; min-width: 120px;">
                                        <option value="newest">@lang('Newest')</option>
                                        <option value="oldest">@lang('Oldest')</option>
                                        <option value="name">@lang('Name')</option>
                                    </select>

                                    {{-- Delete button --}}
                                    <button type="button" class="btn-delete-selected" id="deleteSelectedBtn" style="background: #fff; border: 1px solid #dc3545; color: #dc3545; padding: 0.5rem 1rem; border-radius: 4px; font-size: 0.875rem; font-weight: 600; display: none;">
                                        <i class="ti ti-trash"></i>
                                        <span>@lang('Delete')</span>
                                    </button>

                                    {{-- Upload CSV button --}}
                                    <button type="button" class="btn-upload-csv" id="uploadCsvBtn" style="background: transparent; border: none; color: #6c757d; padding: 0.5rem 0.75rem; border-radius: 4px; font-size: 0.75rem; font-weight: 500; display: inline-flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.25rem; min-width: 80px; transition: all 0.2s ease;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11 17.979V5.811L7.856 8.954L6.442 7.54L11.982 2L17.576 7.559L16.166 8.978L13 5.832V17.979H11ZM15 12.9804V10.9804H20V21.9834H4V10.9804H9V12.9804H6V19.9804H18V12.9804H15Z"></path>
                                        </svg>
                                        <span style="line-height: 1; white-space: nowrap;">@lang('Upload CSV')</span>
                                    </button>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    {{-- Upload button --}}
                                    <button type="button" class="btn-upload-large" id="browseFiles" style="display: none;">
                                        <i class="ti ti-upload"></i>
                                        <span>@lang('Upload')</span>
                                    </button>
                                </div>
                                <input type="file" id="fileInput" multiple accept=".png,.jpg,.jpeg,.eps,.mp4,.mov" class="d-none">
                            </div>
                        </div>

                        {{-- Tab Content --}}
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="not-submitted">
                                <div class="bulk-upload-container">
                                    {{-- Left Side: Grid View --}}
                                    <div class="bulk-upload-grid">
                                        {{-- Grid Controls --}}
                                        <div class="grid-controls">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                                    <label class="form-check-label" for="selectAll">
                                                        @lang('Select All') (<span id="selectedCount">0</span>)
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Bulk Selection Toolbar moved to top-level fixed bar --}}

                                        {{-- Thumbnails Grid --}}
                                        <div class="thumbnails-grid" id="thumbnailsGrid">
                                            {{-- Default empty state - show upload button --}}
                                            <div class="col-12 text-center py-5" id="defaultEmptyState" style="margin-top: 80px;">
                                                <h4 class="mb-3" style="color: #333; font-weight: 500;">There are no assets to display</h4>
                                                <p class="text-muted mb-4">Upload your latest work and start earning</p>
                                                <button type="button" class="btn btn-lg" id="empty-upload-btn" style="background: #f8f9fa !important; border: 2px solid #dee2e6 !important; color: #000 !important; padding: 0.75rem 2rem; border-radius: 50px; font-weight: 700; transition: all 0.3s;">
                                                    <i class="ti ti-upload" style="color: #000 !important;"></i> Upload
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Right Side: Edit Panel --}}
                                    <div class="bulk-upload-sidebar">
                                        <div class="sidebar-content" id="editPanel">
                                            {{-- Default Empty State - Only show message --}}
                                            <div class="edit-form-container">
                                                <div class="text-center py-5" id="emptyEditHint">
                                                    <i class="ti ti-click" style="font-size: 48px; color: #6c757d;"></i>
                                                    <h5 class="mt-3 mb-2">Select an item to add details</h5>
                                                    <p class="text-muted small mb-0">
                                                        Tip: Select multiple items by holding "Shift"<br>
                                                        or "Command/Control"
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Other tabs (Pending, Recent, Marketplace) --}}
                            <div class="tab-pane fade" id="pending">
                                <div class="thumbnails-grid" id="thumbnailsGrid">
                                    {{-- Thumbnails will be dynamically added here --}}
                                </div>
                            </div>
                            <div class="tab-pane fade" id="recent-review">
                                <div class="thumbnails-grid" id="thumbnailsGrid">
                                    {{-- Thumbnails will be dynamically added here --}}
                                </div>
                            </div>
                            <div class="tab-pane fade" id="marketplace">
                                <div class="thumbnails-grid" id="thumbnailsGrid">
                                    {{-- Thumbnails will be dynamically added here --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-2">
                    <h5 class="modal-title" id="deleteConfirmModalLabel">Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">1 item will be deleted. This action cannot be undone and any uploaded assets will be removed from the library.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>
    
    {{-- CSV Upload Modal --}}
    <div class="modal fade" id="csvUploadModal" tabindex="-1" aria-labelledby="csvUploadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="csvUploadModalLabel">Upload file metadata from CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- Info Alert --}}
                    <div class="alert alert-info d-flex align-items-start mb-4" role="alert">
                        <i class="ti ti-info-circle me-2" style="font-size: 1.25rem;"></i>
                        <div style="font-size: 0.875rem;">
                            Content must be uploaded before the CSV file can be processed.
                        </div>
                    </div>

                    {{-- Upload Section --}}
                    <div class="mb-4">
                        <h6 class="mb-3">Upload</h6>
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <button type="button" class="btn btn-danger d-flex align-items-center gap-2" id="selectCsvFileBtn">
                                <i class="ti ti-upload"></i>
                                <span>Upload CSV file</span>
                            </button>
                            <a href="{{ route('user.asset.download-csv-template') }}" class="text-primary" style="text-decoration: none; font-size: 0.875rem; font-weight: 500;">
                                Download CSV template
                            </a>
                            <input type="file" id="csvFileInput" accept=".csv" class="d-none">
                        </div>
                        <div id="csvFileName" class="mt-2 text-muted" style="font-size: 0.875rem;"></div>
                    </div>

                    {{-- Two Column Layout: Process & Requirements --}}
                    <div class="row">
                        {{-- Left Column: Process --}}
                        <div class="col-md-6 mb-4">
                            <h6 class="mb-3">Process</h6>
                            <ol class="ps-3 mb-0" style="font-size: 0.875rem; line-height: 1.8;">
                                <li class="mb-2">Upload your media files.</li>
                                <li class="mb-2">Upload CSV file with all metadata for your media.</li>
                                <li class="mb-2">When processing is complete, your metadata will be applied on this page.</li>
                            </ol>
                        </div>

                        {{-- Right Column: CSV Requirements --}}
                        <div class="col-md-6 mb-4">
                            <h6 class="mb-3">CSV file requirements</h6>
                            <ul class="ps-3 mb-0" style="font-size: 0.875rem; line-height: 1.8;">
                                <li class="mb-2">Column names must exactly match the names listed below.</li>
                                <li class="mb-2">Each row must have a filename. Other columns are optional.</li>
                                <li class="mb-2">If a value is not recognized, that value will be skipped.</li>
                            </ul>
                        </div>
                    </div>

                    {{-- CSV Format Section (Collapsible) --}}
                    <div class="mb-3">
                        <button class="btn btn-link text-dark p-0 d-flex align-items-center justify-content-between w-100" type="button" data-bs-toggle="collapse" data-bs-target="#csvFormatCollapse" aria-expanded="false" id="csvCollapseBtn">
                            <h6 class="mb-0">Helpful tips and requirements</h6>
                            <svg class="collapse-arrow-icon" focusable="false" aria-hidden="true" viewBox="0 0 24 24" width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16.59 8.29492L12 12.8749L7.41 8.29492L6 9.70492L12 15.7049L18 9.70492L16.59 8.29492Z" fill="black"></path>
                            </svg>
                        </button>
                        <div class="collapse mt-3" id="csvFormatCollapse">
                            <div style="font-size: 0.875rem;">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Column name</th>
                                                <th>Our requirements</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><code>Filename</code></td>
                                                <td>The root filename of the media you uploaded. Example: forest-shoot-4.mp4</td>
                                            </tr>
                                            <tr>
                                                <td><code>Title</code></td>
                                                <td>Title of your asset</td>
                                            </tr>
                                            <tr>
                                                <td><code>Description</code></td>
                                                <td>Description of your asset</td>
                                            </tr>
                                            <tr>
                                                <td><code>Keywords</code></td>
                                                <td>Keywords separated by semicolons (;). Example: nature;forest;trees</td>
                                            </tr>
                                            <tr>
                                                <td><code>Categories</code></td>
                                                <td>
                                                    <div style="margin-bottom: 0.5rem;">Category names separated by semicolons (;)</div>
                                                    <div style="font-weight: 600; margin-bottom: 0.25rem;">Available categories (for both images and videos):</div>
                                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.25rem; font-size: 0.813rem;">
                                                        @foreach($categories as $category)
                                                            <div>{{ $category->name }}</div>
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><code>Usage</code></td>
                                                <td>License type: commercial or editorial</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="processCsvBtn" disabled>Process CSV</button>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Upload Progress Modal (Shutterstock Style) --}}
    <div class="upload-progress-modal" id="uploadProgressModal" style="display: none;">
        <div class="upload-progress-header" onclick="window.bulkUploadManager.toggleUploadModal()">
            <h5 class="upload-progress-title">Uploading <span id="uploadTotalCount">0</span> Items</h5>
            <div class="upload-progress-actions">
                <button type="button" onclick="event.stopPropagation(); window.bulkUploadManager.toggleUploadModal()">
                    <i class="ti ti-chevron-down" id="uploadToggleIcon"></i>
                </button>
                <button type="button" onclick="event.stopPropagation(); window.bulkUploadManager.closeUploadModal()">
                    <i class="ti ti-x"></i>
                </button>
            </div>
        </div>
        
        <div class="upload-overall-progress">
            <div class="upload-overall-text"><span id="uploadCompletedCount">0</span>%</div>
            <div class="upload-overall-bar">
                <div class="upload-overall-bar-fill" id="uploadOverallBar" style="width: 0%"></div>
            </div>
        </div>
        
        <div class="upload-progress-body" id="uploadProgressBody">
            {{-- File items will be added here dynamically --}}
        </div>
    </div>
@endsection

@push('page-style')
    <link rel="stylesheet" href="{{ asset('assets/themes/primary/css/bulk-upload.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/primary/css/csv-modal-fix.css') }}">
@endpush

@push('page-script')
    <script src="{{ asset('assets/themes/primary/js/bulk-upload.js') }}?v={{ time() }}"></script>
    <script>
        // Immediately hide upload button if no files
        document.addEventListener('DOMContentLoaded', function() {
            const browseBtn = document.getElementById('browseFiles');
            const uploadCsvBtn = document.getElementById('uploadCsvBtn');
            const emptyUploadBtn = document.getElementById('empty-upload-btn');
            const defaultEmptyState = document.getElementById('defaultEmptyState');
            
            // Hide both Upload and Upload CSV buttons initially
            if (browseBtn) {
                browseBtn.style.display = 'none';
                browseBtn.style.setProperty('display', 'none', 'important');
            }
            if (uploadCsvBtn) {
                uploadCsvBtn.style.display = 'none';
                uploadCsvBtn.style.setProperty('display', 'none', 'important');
            }
            
            // Setup empty upload button click handler
            if (emptyUploadBtn) {
                emptyUploadBtn.addEventListener('click', function() {
                    document.getElementById('fileInput').click();
                });
                
                // Hover effect
                emptyUploadBtn.addEventListener('mouseenter', function() {
                    this.style.setProperty('background', '#333', 'important');
                    this.style.setProperty('border-color', '#333', 'important');
                    this.style.setProperty('color', '#fff', 'important');
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.15)';
                    const icon = this.querySelector('i');
                    if (icon) icon.style.setProperty('color', '#fff', 'important');
                });
                emptyUploadBtn.addEventListener('mouseleave', function() {
                    this.style.setProperty('background', '#f8f9fa', 'important');
                    this.style.setProperty('border-color', '#dee2e6', 'important');
                    this.style.setProperty('color', '#000', 'important');
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                    const icon = this.querySelector('i');
                    if (icon) icon.style.setProperty('color', '#000', 'important');
                });
            }
            
            // Always visible upload button handler
            const alwaysVisibleBtn = document.getElementById('alwaysVisibleBtn');
            const fileInput = document.getElementById('fileInput');
            if (alwaysVisibleBtn && fileInput) {
                alwaysVisibleBtn.addEventListener('click', function() {
                    fileInput.click();
                });
            }
            
            // Delete selected button handler
            const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
            if (deleteSelectedBtn) {
                deleteSelectedBtn.addEventListener('click', function() {
                    if (window.bulkUploadManager) {
                        window.bulkUploadManager.deleteSelectedFiles();
                    }
                });
            }
            
            // Upload CSV button handler
            if (uploadCsvBtn) {
                uploadCsvBtn.addEventListener('click', function() {
                    // Show CSV upload modal
                    const csvModal = new bootstrap.Modal(document.getElementById('csvUploadModal'));
                    csvModal.show();
                });
            }
            
            // CSV file selection
            const selectCsvFileBtn = document.getElementById('selectCsvFileBtn');
            const csvFileInput = document.getElementById('csvFileInput');
            const processCsvBtn = document.getElementById('processCsvBtn');
            const csvFileName = document.getElementById('csvFileName');
            
            if (selectCsvFileBtn && csvFileInput) {
                selectCsvFileBtn.addEventListener('click', function() {
                    csvFileInput.click();
                });
                
                csvFileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        csvFileName.textContent = `Selected: ${file.name}`;
                        processCsvBtn.disabled = false;
                    } else {
                        csvFileName.textContent = '';
                        processCsvBtn.disabled = true;
                    }
                });
            }
            
            // Process CSV button
            if (processCsvBtn) {
                processCsvBtn.addEventListener('click', function() {
                    const file = csvFileInput.files[0];
                    if (file && window.bulkUploadManager) {
                        window.bulkUploadManager.processCsvFile(file);
                    }
                });
            }
            
            // Override toggleFilterBar to always show filter bar
            setTimeout(function() {
                if (window.bulkUploadManager) {
                    window.bulkUploadManager.toggleFilterBar = function() {
                        const filterBar = document.querySelector('.filter-bar');
                        const gridControls = document.querySelector('.grid-controls');
                        const uploadBtn = document.getElementById('browseFiles');
                        const csvBtn = document.getElementById('uploadCsvBtn');
                        const defaultEmpty = document.getElementById('defaultEmptyState');
                        const emptyEditHint = document.getElementById('emptyEditHint');
                        const sidebar = document.querySelector('.bulk-upload-sidebar');
                        const isAllFilterActive = !!document.querySelector('.filter-btn.active[data-filter="all"]');
                        
                        // Check draft count (Not submitted tab)
                        const draftCount = this.files ? this.files.filter(f => f.status === 'draft').length : 0;
                        // Check thumbnails across all tabs
                        const hasVisibleThumbnails = document.querySelectorAll('.thumbnail-item').length > 0;
                        const shouldHideWhenEmptyAll = !hasVisibleThumbnails && isAllFilterActive;
                        
                        // ALWAYS SHOW FILTER BAR
                        if (filterBar) filterBar.style.setProperty('display', 'block', 'important');
                        
                        if (shouldHideWhenEmptyAll) {
                            // No visible thumbnails + All filter active: hide components + sidebar
                            if (defaultEmpty) defaultEmpty.style.display = 'block';
                            if (gridControls) gridControls.style.display = 'none';
                            if (uploadBtn) uploadBtn.style.setProperty('display', 'none', 'important');
                            if (csvBtn) csvBtn.style.setProperty('display', 'none', 'important');
                            if (emptyEditHint) emptyEditHint.style.setProperty('display', 'none', 'important');
                            if (sidebar) sidebar.style.setProperty('display', 'none', 'important');
                        } else {
                            // Has visible thumbnails - restore components
                            if (defaultEmpty) defaultEmpty.style.display = draftCount > 0 ? 'none' : 'block';
                            if (gridControls) gridControls.style.display = draftCount > 0 ? 'block' : 'none';
                            if (uploadBtn) {
                                if (draftCount > 0) {
                                    uploadBtn.style.removeProperty('display');
                                    uploadBtn.style.setProperty('display', 'inline-flex', 'important');
                                } else {
                                    uploadBtn.style.setProperty('display', 'none', 'important');
                                }
                            }
                            if (csvBtn) {
                                if (draftCount > 0) {
                                    csvBtn.style.removeProperty('display');
                                    csvBtn.style.setProperty('display', 'inline-flex', 'important');
                                } else {
                                    csvBtn.style.setProperty('display', 'none', 'important');
                                }
                            }
                            if (emptyEditHint) emptyEditHint.style.removeProperty('display');
                            // Always restore sidebar so edit panel is clickable
                            if (sidebar) sidebar.style.removeProperty('display');
                        }
                    };
                    
                    // Call it once to apply
                    window.bulkUploadManager.toggleFilterBar();
                }
            }, 200);
        });
    </script>
@endpush
