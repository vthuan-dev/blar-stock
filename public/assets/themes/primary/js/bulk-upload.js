/**
 * Bulk Upload Manager
 * Handles multiple file uploads with drag & drop, thumbnails, and batch editing
 */

class BulkUploadManager {
    constructor() {
        this.files = [];
        this.selectedFiles = [];
        this.currentEditingFile = null;
        this.categories = [];
        this.colors = [];
        this.fileTypes = [];
        this.tags = [];
        this.currentFilter = 'all'; // Default to all
        this.pricingFiles = new Map(); // Store pricing files separately (fileId_index -> File)
        
        // Upload progress modal properties
        this.uploadQueue = [];
        this.uploadingFiles = [];
        this.uploadModalMinimized = false;

        this.init();
    }

    init() {
        this.setupDropzone();
        this.setupEventListeners();
        this.loadMetadata();
        
        // Check URL parameter to switch tab
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        if (activeTab === 'pending') {
            setTimeout(() => {
                const pendingTab = document.querySelector('[data-bs-target="#pending"]');
                if (pendingTab) {
                    const tab = new bootstrap.Tab(pendingTab);
                    tab.show();
                }
            }, 500);
        }
        
        // Initially hide filter bar and upload CSV button since no files yet
        this.toggleFilterBar();
        
        // Call again after DOM is fully rendered (for assets from database)
        setTimeout(() => {
            this.toggleFilterBar();
        }, 100);
        
        // Also call after window load to ensure all images/thumbnails are loaded
        window.addEventListener('load', () => {
            this.toggleFilterBar();
        });
    }

    /**
     * Setup file input
     */
    setupDropzone() {
        const fileInput = document.getElementById('fileInput');
        const browseBtn = document.getElementById('browseFiles');

        if (!fileInput || !browseBtn) return;

        // Browse button - click to select files
        browseBtn.addEventListener('click', () => {
            fileInput.click();
        });

        // File input change
        fileInput.addEventListener('change', (e) => {
            this.handleFiles(e.target.files);
            // Reset input so same file can be selected again
            e.target.value = '';
        });
    }

    /**
     * Handle selected files
     */
    async handleFiles(files) {
        const fileArray = Array.from(files);
        const filesToUpload = [];

        fileArray.forEach(file => {
            // Validate file
            if (!this.validateFile(file)) {
                return;
            }

            // Create file object
            const fileObj = {
                id: this.generateId(),
                file: file,
                name: file.name,
                size: file.size,
                type: file.type,
                status: 'uploading',
                thumbnail: null,
                metadata: {
                    title: this.generateTitle(file.name),
                    category: '',
                    category2: '',
                    fileType: '',
                    imageType: '',
                    colors: [],
                    extensions: [],
                    tags: [],
                    description: '',
                    usage: 'commercial',
                    modelRelease: false,
                    propertyRelease: false,
                    pricing: []
                },
                uploadProgress: 0
            };

            // Generate thumbnail
            this.generateThumbnail(file, fileObj);

            // Add to files array
            this.files.push(fileObj);
            
            // Add to upload queue
            filesToUpload.push(fileObj);
        });

        // Update UI
        this.renderThumbnails();
        this.updateCounts();
        
        // Auto-upload files to server (only file + title, no metadata)
        if (filesToUpload.length > 0) {
            await this.autoUploadFiles(filesToUpload);
        }
    }
    
    /**
     * Auto-upload files when selected (only file + title)
     */
    async autoUploadFiles(filesToUpload) {
        // Add all files to upload queue for modal
        filesToUpload.forEach(fileObj => {
            this.addToUploadQueue(fileObj);
        });
        
        // Upload files one by one
        for (const fileObj of filesToUpload) {
            try {
                // Update status to uploading in modal
                this.updateFileUploadStatus(fileObj.id, 'uploading');
                
                // Small delay to show modal
                await new Promise(resolve => setTimeout(resolve, 300));
                
                // Upload file (only file + title)
                await this.uploadFileToServer(fileObj);
                
                // Update status to success
                this.updateFileUploadStatus(fileObj.id, 'success');
                fileObj.status = 'draft'; // Mark as draft (uploaded but not submitted)
                
                // Re-render thumbnail to show the server thumbnail (especially for EPS files)
                this.renderThumbnails();
                
                // Delay between uploads
                await new Promise(resolve => setTimeout(resolve, 800));
            } catch (error) {
                console.error('Error uploading file:', fileObj.name, error);
                this.updateFileUploadStatus(fileObj.id, 'error', error.message || 'Upload failed');
                fileObj.status = 'error';
                
                await new Promise(resolve => setTimeout(resolve, 500));
            }
        }
        
        // Refresh UI
        this.renderThumbnails();
        this.updateCounts();
    }
    
    /**
     * Upload file to server (initial upload - only file + title)
     */
    async uploadFileToServer(fileObj) {
        // Wait for video thumbnail to be generated
        if (fileObj.type.startsWith('video/') && !fileObj.videoPoster) {
            // Wait up to 5 seconds for thumbnail generation
            let attempts = 0;
            while (!fileObj.videoPoster && attempts < 50) {
                await new Promise(resolve => setTimeout(resolve, 100));
                attempts++;
            }
        }
        
        const formData = new FormData();
        formData.append('photo', fileObj.file);
        formData.append('title', fileObj.metadata.title);
        formData.append('type', fileObj.type.startsWith('video/') ? '2' : '1');
        
        // For videos, send duration and captured thumbnail
        if (fileObj.type.startsWith('video/')) {
            // Add video duration if available
            if (fileObj.metadata.videoDuration) {
                formData.append('duration', fileObj.metadata.videoDuration);
            }
            
            // Send the captured thumbnail
            if (fileObj.videoPoster) {
                // Convert data URL to Blob
                const response = await fetch(fileObj.videoPoster);
                const blob = await response.blob();
                formData.append('video_thumbnail', blob, 'thumbnail.jpg');
            }
        }
        
        try {
            const response = await fetch('/user/asset/upload-initial', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: formData
            });
            
            // Handle 419 CSRF token mismatch
            if (response.status === 419) {
                this.showToast('error', 'Session expired. Please refresh the page and try again.');
                throw new Error('CSRF token expired. Please refresh the page.');
            }
            
            // Check if response is JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Server returned non-JSON response:', text.substring(0, 500));
                
                // Check for specific PHP upload errors
                if (text.includes('POST Content-Length') && text.includes('exceeds the limit')) {
                    throw new Error('File too large for server. Please use a smaller video file (< 40MB) or contact admin to increase upload limits.');
                }
                
                if (text.includes('Maximum execution time')) {
                    throw new Error('Upload timeout. Please try a smaller file or contact admin.');
                }
                
                throw new Error('Server configuration error. Please contact admin.');
            }
            
            const data = await response.json();
            
            if (!response.ok || !data.success) {
                console.error('Upload failed:', data);
                throw new Error(data.message || 'Upload failed');
            }
            
            // Save server ID to file object
            fileObj.serverId = data.data.id;
            
            // Save thumbnail URL if provided (for EPS/vector files)
            if (data.data.thumb_url) {
                console.log('✅ Received thumb_url from server:', data.data.thumb_url);
                fileObj.thumbnail = data.data.thumb_url;
            }
            
            return data;
        } catch (error) {
            console.error('Upload error:', error);
            throw error;
        }
    }

    /**
     * Validate file
     */
    validateFile(file) {
        // Images: .eps, .jpg, .png
        // Videos: .mov, .mp4
        const validTypes = [
            'image/png', 
            'image/jpeg', 
            'image/jpg',
            'application/postscript', // .eps
            'video/mp4', 
            'video/quicktime' // .mov
        ];
        const maxSize = 100 * 1024 * 1024; // 100MB

        if (!validTypes.includes(file.type)) {
            this.showToast('error', `Invalid file type: ${file.name}. Images must be .eps, .jpg, or .png. Videos must be .mov or .mp4.`);
            return false;
        }

        if (file.size > maxSize) {
            this.showToast('error', `File too large: ${file.name}`);
            return false;
        }

        return true;
    }

    /**
     * Generate unique ID
     */
    generateId() {
        return 'file_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    }

    /**
     * Generate title from filename
     */
    generateTitle(filename) {
        return filename
            .replace(/\.[^/.]+$/, '') // Remove extension
            .replace(/[_-]/g, ' ') // Replace underscores and hyphens with spaces
            .replace(/\b\w/g, l => l.toUpperCase()); // Capitalize first letter of each word
    }

    /**
     * Generate thumbnail for image/video
     */
    generateThumbnail(file, fileObj) {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                fileObj.thumbnail = e.target.result;
                this.renderThumbnails();
            };
            reader.readAsDataURL(file);
        } else if (file.type.startsWith('video/')) {
            // For video, create object URL and generate thumbnail from first frame
            const videoUrl = URL.createObjectURL(file);
            fileObj.fileUrl = videoUrl;
            
            // Generate thumbnail from video first frame
            const video = document.createElement('video');
            video.src = videoUrl;
            video.muted = true;
            video.playsInline = true;
            
            video.addEventListener('loadedmetadata', () => {
                // Store video metadata
                fileObj.metadata.videoDuration = this.formatVideoDuration(video.duration);
                fileObj.metadata.videoResolution = `${video.videoWidth}x${video.videoHeight}`;
                
                console.log('Video metadata:', {
                    duration: fileObj.metadata.videoDuration,
                    resolution: fileObj.metadata.videoResolution
                });
            });
            
            video.addEventListener('loadeddata', () => {
                video.currentTime = 0.1; // Seek to 0.1s to get first frame
            });
            
            video.addEventListener('seeked', () => {
                // Create canvas to capture frame
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                
                // Convert to data URL
                fileObj.thumbnail = canvas.toDataURL('image/jpeg', 0.8);
                fileObj.videoPoster = fileObj.thumbnail;
                
                this.renderThumbnails();
            });
        }
    }
    
    /**
     * Format video duration to MM:SS
     */
    formatVideoDuration(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    /**
     * Render thumbnails grid
     */
    renderThumbnails() {
        // Render ALL tabs, not just the active one
        const tabs = [
            { id: 'not-submitted', filter: (f) => f.status === 'draft' }, // Only DRAFT, not PENDING
            { id: 'pending', filter: (f) => f.status === 'pending' },
            { id: 'recent-review', filter: (f) => f.status === 'approved' || f.status === 'rejected' },
            { id: 'marketplace', filter: (f) => f.status === 'approved' }
        ];

        console.log('Rendering thumbnails for ALL tabs');
        console.log('Total files:', this.files.length);
        console.log('Files by status:', {
            draft: this.files.filter(f => f.status === 'draft').length,
            pending: this.files.filter(f => f.status === 'pending').length,
            approved: this.files.filter(f => f.status === 'approved').length,
            rejected: this.files.filter(f => f.status === 'rejected').length
        });

        // Render each tab
        tabs.forEach(tab => {
            const tabPane = document.getElementById(tab.id);
            if (!tabPane) {
                console.warn(`Tab pane not found: ${tab.id}`);
                return;
            }

            const grid = tabPane.querySelector('.thumbnails-grid');
            if (!grid) {
                console.warn(`Grid not found in tab: ${tab.id}`);
                return;
            }

            // Clear existing
            grid.innerHTML = '';

            // Filter files for this tab
            let filteredFiles = this.files.filter(tab.filter);

            // Apply type filter (all, image, video)
            if (this.currentFilter === 'image') {
                filteredFiles = filteredFiles.filter(f => f.type.startsWith('image/'));
            } else if (this.currentFilter === 'video') {
                filteredFiles = filteredFiles.filter(f => f.type.startsWith('video/'));
            }

            console.log(`Tab ${tab.id}: ${filteredFiles.length} files after filtering`);

            // Render each file
            filteredFiles.forEach((fileObj, index) => {
                try {
                    const item = this.createThumbnailElement(fileObj);
                    grid.appendChild(item);
                } catch (error) {
                    console.error(`❌ Error creating thumbnail for file in tab ${tab.id}:`, fileObj.id, error);
                }
            });

            // Show empty state if no files
            if (filteredFiles.length === 0) {
                grid.innerHTML = `
                    <div class="col-12 text-center py-5" style="margin-top: 80px;">
                        <h4 class="mb-3" style="color: #333; font-weight: 500;">There are no assets to display</h4>
                        <p class="text-muted mb-4">Upload your latest work and start earning</p>
                        <button type="button" class="btn btn-lg" id="empty-upload-btn-${tab.id}" style="background: #f8f9fa !important; border: 2px solid #dee2e6 !important; color: #000 !important; padding: 0.75rem 2rem; border-radius: 50px; font-weight: 700; transition: all 0.3s;">
                            <i class="ti ti-upload" style="color: #000 !important;"></i> Upload
                        </button>
                    </div>
                `;

                // Add click handler for empty state upload button
                const emptyUploadBtn = document.getElementById(`empty-upload-btn-${tab.id}`);
                if (emptyUploadBtn) {
                    emptyUploadBtn.addEventListener('click', () => {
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
            }
        });

        console.log('Finished rendering all tabs');

        // Show/hide filter bar and upload button based on files
        this.toggleFilterBar();

        // Update filter counts
        this.updateFilterCounts();
    }

    /**
     * Toggle filter bar visibility based on files
     */
    toggleFilterBar() {
        const filterBar = document.querySelector('.filter-bar');
        const gridControls = document.querySelector('.grid-controls');
        const uploadBtn = document.getElementById('browseFiles');
        const uploadCsvBtn = document.getElementById('uploadCsvBtn');
        const emptyEditHint = document.getElementById('emptyEditHint');
        const sidebar = document.querySelector('.bulk-upload-sidebar');
        const isAllFilterActive = !!document.querySelector('.filter-btn.active[data-filter="all"]');
        
        // Check if there are any VISIBLE thumbnails in ANY tab
        const hasVisibleThumbnails = document.querySelectorAll('.thumbnail-item').length > 0;
        // Use draft count to control upload buttons (only show when Not Submitted tab has assets)
        const draftCount = this.files ? this.files.filter(f => f.status === 'draft').length : 0;
        const shouldHideWhenEmptyAll = !hasVisibleThumbnails && isAllFilterActive;
        
        // ALWAYS SHOW FILTER BAR
        if (filterBar) filterBar.style.setProperty('display', 'block', 'important');
        
        if (shouldHideWhenEmptyAll) {
            // No thumbnails + All filter active: hide 3 components + sidebar
            if (gridControls) gridControls.style.display = 'none';
            if (uploadBtn) {
                uploadBtn.style.setProperty('display', 'none', 'important');
            }
            if (uploadCsvBtn) {
                uploadCsvBtn.style.setProperty('display', 'none', 'important');
            }
            if (emptyEditHint) {
                emptyEditHint.style.setProperty('display', 'none', 'important');
            }
            // Hide sidebar when no assets
            if (sidebar) {
                sidebar.style.setProperty('display', 'none', 'important');
            }
        } else {
            // Otherwise restore normal display
            if (gridControls) gridControls.style.display = hasVisibleThumbnails ? 'block' : 'none';
            if (uploadBtn) {
                if (draftCount > 0) {
                    uploadBtn.style.removeProperty('display');
                    uploadBtn.style.setProperty('display', 'inline-flex', 'important');
                } else {
                    uploadBtn.style.setProperty('display', 'none', 'important');
                }
            }
            if (uploadCsvBtn) {
                if (draftCount > 0) {
                    uploadCsvBtn.style.removeProperty('display');
                    uploadCsvBtn.style.setProperty('display', 'inline-flex', 'important');
                } else {
                    uploadCsvBtn.style.setProperty('display', 'none', 'important');
                }
            }
            if (emptyEditHint) {
                emptyEditHint.style.removeProperty('display');
            }
            // Show sidebar when there are assets
            if (sidebar) {
                sidebar.style.removeProperty('display');
            }
        }
    }

    /**
     * Create thumbnail element
     */
    createThumbnailElement(fileObj) {
        const div = document.createElement('div');
        div.className = 'thumbnail-item';
        div.dataset.fileId = fileObj.id;

        const isSelected = this.selectedFiles.includes(fileObj.id);
        if (isSelected) {
            div.classList.add('selected');
        }

        // Truncate filename if too long
        const displayName = fileObj.name.length > 20
            ? fileObj.name.substring(0, 17) + '...'
            : fileObj.name;

        const isVideo = fileObj.type && fileObj.type.startsWith('video/');
        let mediaHtml = '';

        if (isVideo && fileObj.fileUrl) {
            // Use poster attribute to show thumbnail immediately
            // For local files: use videoPoster (captured from first frame)
            // For server files: use thumbnail (from database)
            const posterAttr = fileObj.videoPoster 
                ? `poster="${fileObj.videoPoster}"` 
                : (fileObj.thumbnail ? `poster="${fileObj.thumbnail}"` : '');
            
            mediaHtml = `
                <div class="video-container">
                    <video class="thumbnail-image" muted loop playsinline preload="metadata" ${posterAttr}>
                        <source src="${fileObj.fileUrl}" type="${fileObj.type}">
                    </video>
                    <div class="video-play-overlay">
                        <i class="ti ti-player-play"></i>
                    </div>
                    <div class="video-badge">VIDEO</div>
                </div>
            `;
        } else {
            mediaHtml = `<img src="${fileObj.thumbnail || '/assets/images/video-placeholder.png'}" alt="${fileObj.name}" class="thumbnail-image" onerror="this.onerror=null;this.src='/assets/images/video-placeholder.png';">`;
        }

        div.innerHTML = `
            <div class="thumbnail-checkbox">
                <input type="checkbox" ${isSelected ? 'checked' : ''} data-file-id="${fileObj.id}">
            </div>
            ${mediaHtml}
            <div class="thumbnail-info">
                <div class="thumbnail-filename" title="${fileObj.name}">${displayName}</div>
                <span class="thumbnail-status ${fileObj.status}">${this.getStatusLabel(fileObj.status)}</span>
            </div>
            <div class="thumbnail-actions">
                <div class="thumbnail-menu-wrapper">
                    <button type="button" class="btn-menu" data-file-id="${fileObj.id}" title="More options">
                        <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="thumbnail-dropdown-menu" style="display: none;">
                        <a href="#" class="dropdown-item btn-edit-dropdown" data-file-id="${fileObj.id}">
                            <i class="ti ti-send"></i> Submit
                        </a>
                        <a href="#" class="dropdown-item btn-delete-dropdown" data-file-id="${fileObj.id}">
                            <i class="ti ti-trash"></i> Delete
                        </a>
                        <a href="${fileObj.thumbnail || '#'}" target="_blank" class="dropdown-item">
                            <i class="ti ti-eye"></i> View Large Preview
                        </a>
                    </div>
                </div>
            </div>
        `;

        // Add direct event listener to menu button
        const menuBtn = div.querySelector('.btn-menu');
        const dropdown = div.querySelector('.thumbnail-dropdown-menu');
        
        if (menuBtn && dropdown) {
            menuBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                console.log('Menu button clicked directly!');
                console.log('Dropdown element:', dropdown);
                console.log('Dropdown computed style:', window.getComputedStyle(dropdown));
                
                // Close all other dropdowns
                document.querySelectorAll('.thumbnail-dropdown-menu').forEach(menu => {
                    if (menu !== dropdown) {
                        menu.style.display = 'none';
                    }
                });
                
                // Toggle current dropdown
                const isVisible = dropdown.style.display === 'block';
                dropdown.style.display = isVisible ? 'none' : 'block';
                console.log('Dropdown toggled to:', dropdown.style.display);
                console.log('Dropdown offsetHeight:', dropdown.offsetHeight);
                console.log('Dropdown offsetWidth:', dropdown.offsetWidth);
            });
            
            // Handle dropdown item clicks
            const editBtn = dropdown.querySelector('.btn-edit-dropdown');
            const deleteBtn = dropdown.querySelector('.btn-delete-dropdown');
            
            if (editBtn) {
                editBtn.addEventListener('click', async (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropdown.style.display = 'none';
                    
                    // Validate asset before submitting
                    if (!this.validateAsset(fileObj)) {
                        return; // Validation failed, toast already shown
                    }
                    
                    // If validation passed, submit the asset
                    try {
                        await this.submitAsset(fileObj);
                        this.showToast('success', 'Asset submitted successfully');
                        
                        // Refresh the thumbnail to show updated status
                        this.updateThumbnail(fileObj);
                    } catch (error) {
                        console.error('Submit error:', error);
                        this.showToast('error', error.message || 'Failed to submit asset');
                    }
                });
            }
            
            if (deleteBtn) {
                deleteBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropdown.style.display = 'none';
                    this.deleteFile(fileObj.id);
                });
            }
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (dropdown && !div.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Click to edit (but not on checkbox, actions, or menu)
        div.addEventListener('click', (e) => {
            // Don't trigger edit if clicking on checkbox, actions, or dropdown menu
            if (!e.target.closest('.thumbnail-checkbox') && 
                !e.target.closest('.thumbnail-actions') &&
                !e.target.closest('.thumbnail-menu-wrapper')) {
                this.editFile(fileObj.id);
            }
        });

        // Video hover play/pause
        if (isVideo && fileObj.fileUrl) {
            const video = div.querySelector('video');
            const overlay = div.querySelector('.video-play-overlay');
            
            if (video) {
                div.addEventListener('mouseenter', () => {
                    if (overlay) overlay.style.opacity = '0';
                    video.play().catch(() => {
                        // Silently handle play errors
                    });
                });
                
                div.addEventListener('mouseleave', () => {
                    if (overlay) overlay.style.opacity = '1';
                    video.pause();
                    video.currentTime = 0;
                });
            }
        }

        return div;
    }

    /**
     * Get status label
     */
    getStatusLabel(status) {
        const labels = {
            'draft': 'Draft',
            'pending': 'Pending',
            'approved': 'Approved',
            'rejected': 'Rejected'
        };
        return labels[status] || status;
    }

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Select all checkbox
        const selectAll = document.getElementById('selectAll');
        if (selectAll) {
            selectAll.addEventListener('change', (e) => {
                this.toggleSelectAll(e.target.checked);
            });
        }

        // Sort dropdown
        const sortBy = document.getElementById('sortBy');
        if (sortBy) {
            sortBy.addEventListener('change', (e) => {
                this.sortFiles(e.target.value);
            });
        }

        // Filter buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const filter = e.currentTarget.dataset.filter;
                this.setFilter(filter);
            });
        });

        // Thumbnail checkboxes (delegated)
        document.addEventListener('change', (e) => {
            if (e.target.matches('.thumbnail-checkbox input')) {
                const fileId = e.target.dataset.fileId;
                this.toggleFileSelection(fileId, e.target.checked);
            }
        });
        
        // Delete confirmation button
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        if (confirmDeleteBtn) {
            confirmDeleteBtn.addEventListener('click', () => {
                this.confirmDelete();
            });
        }

        // Delete buttons (delegated)
        document.addEventListener('click', (e) => {
            if (e.target.closest('.btn-delete')) {
                const fileId = e.target.closest('.btn-delete').dataset.fileId;
                this.deleteFile(fileId);
            }
            
            // Dropdown menu toggle (inline to avoid duplicate listeners)
            if (e.target.closest('.btn-menu')) {
                e.preventDefault();
                e.stopPropagation();
                
                const btn = e.target.closest('.btn-menu');
                const wrapper = btn.closest('.thumbnail-menu-wrapper');
                const dropdown = wrapper.querySelector('.thumbnail-dropdown-menu');
                
                console.log('Dropdown button clicked', dropdown);
                
                // Close all other dropdowns
                document.querySelectorAll('.thumbnail-dropdown-menu').forEach(menu => {
                    if (menu !== dropdown) {
                        menu.style.display = 'none';
                    }
                });
                
                // Toggle current dropdown
                const isVisible = dropdown.style.display === 'block';
                dropdown.style.display = isVisible ? 'none' : 'block';
                
                console.log('Dropdown toggled to:', dropdown.style.display);
            }
            
            // Edit from dropdown
            if (e.target.closest('.btn-edit-dropdown')) {
                e.preventDefault();
                const fileId = e.target.closest('.btn-edit-dropdown').dataset.fileId;
                this.editFile(fileId);
                // Close dropdown
                document.querySelectorAll('.thumbnail-dropdown-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
            }
            
            // Delete from dropdown
            if (e.target.closest('.btn-delete-dropdown')) {
                e.preventDefault();
                const fileId = e.target.closest('.btn-delete-dropdown').dataset.fileId;
                this.deleteFile(fileId);
                // Close dropdown
                document.querySelectorAll('.thumbnail-dropdown-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
            }
            
            // Close dropdown when clicking outside
            if (!e.target.closest('.thumbnail-menu-wrapper')) {
                document.querySelectorAll('.thumbnail-dropdown-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
            }
        });

        // Bulk toolbar close button
        const closeBulkToolbar = document.getElementById('closeBulkToolbar');
        if (closeBulkToolbar) {
            closeBulkToolbar.addEventListener('click', () => {
                this.selectedFiles = [];
                this.updateBulkToolbar();
                this.renderThumbnails();
            });
        }

        // Select all button (toolbar)
        const selectAllToolbarBtn = document.getElementById('selectAllToolbarBtn');
        if (selectAllToolbarBtn) {
            selectAllToolbarBtn.addEventListener('click', () => {
                this.toggleSelectAll(true);
            });
        }

        // Deselect all button
        const deselectAllBtn = document.getElementById('deselectAllBtn');
        if (deselectAllBtn) {
            deselectAllBtn.addEventListener('click', () => {
                this.selectedFiles = [];
                this.updateBulkToolbar();
                this.renderThumbnails();
            });
        }

        // Carousel navigation
        const carouselPrev = document.getElementById('carouselPrev');
        const carouselNext = document.getElementById('carouselNext');
        const carousel = document.getElementById('thumbnailCarousel');

        if (carouselPrev) {
            carouselPrev.addEventListener('click', () => {
                carousel.scrollBy({ left: -200, behavior: 'smooth' });
                setTimeout(() => this.updateCarouselNav(), 300);
            });
        }

        if (carouselNext) {
            carouselNext.addEventListener('click', () => {
                carousel.scrollBy({ left: 200, behavior: 'smooth' });
                setTimeout(() => this.updateCarouselNav(), 300);
            });
        }

        // Carousel scroll event
        if (carousel) {
            carousel.addEventListener('scroll', () => {
                this.updateCarouselNav();
            });
        }

        // Remove from carousel
        document.addEventListener('click', (e) => {
            if (e.target.closest('.carousel-thumbnail .remove-btn')) {
                const fileId = e.target.closest('.remove-btn').dataset.fileId;
                this.toggleFileSelection(fileId, false);
            }
        });

        // Bulk submit button
        const bulkSubmitBtn = document.getElementById('bulkSubmitBtn');
        if (bulkSubmitBtn) {
            bulkSubmitBtn.addEventListener('click', () => {
                this.bulkSubmit();
            });
        }

        // Bulk delete button
        const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
        if (bulkDeleteBtn) {
            bulkDeleteBtn.addEventListener('click', () => {
                this.bulkDelete();
            });
        }

        // Tab changes
        document.querySelectorAll('.bulk-upload-tabs .nav-link').forEach(tab => {
            tab.addEventListener('shown.bs.tab', () => {
                this.renderThumbnails();
            });
        });
    }

    /**
     * Set filter (all, image, video)
     */
    setFilter(filter) {
        this.currentFilter = filter;

        // Update active button
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.filter === filter) {
                btn.classList.add('active');
            }
        });

        // Re-render thumbnails
        this.renderThumbnails();
    }

    /**
     * Toggle select all
     */
    toggleSelectAll(checked) {
        // Save current editing file metadata first
        this.saveCurrentFileMetadata();
        
        // Get current tab to only select files in current tab
        const currentTab = document.querySelector('.bulk-upload-tabs .nav-link.active');
        const tabId = currentTab ? currentTab.getAttribute('data-bs-target').replace('#', '') : 'not-submitted';
        
        // Filter files by current tab
        let tabFiles = this.files;
        if (tabId === 'pending') {
            tabFiles = this.files.filter(f => f.status === 'pending');
        } else if (tabId === 'recent-review') {
            tabFiles = this.files.filter(f => f.status === 'approved' || f.status === 'rejected');
        } else if (tabId === 'marketplace') {
            tabFiles = this.files.filter(f => f.status === 'approved');
        } else {
            tabFiles = this.files.filter(f => f.status === 'draft');
        }
        
        if (checked) {
            // Only select files in current tab
            this.selectedFiles = tabFiles.map(f => f.id);
        } else {
            this.selectedFiles = [];
        }

        this.renderThumbnails();
        this.updateSelectedCount();
        this.updateBulkToolbar();

        // Check if all selected files are fully edited
        if (this.selectedFiles.length > 1) {
            const incompleteFiles = [];
            this.selectedFiles.forEach(fileId => {
                const fileObj = this.files.find(f => f.id === fileId);
                if (fileObj && !this.isFileComplete(fileObj)) {
                    incompleteFiles.push(fileObj);
                }
            });
            
            if (incompleteFiles.length === 0) {
                // All files are complete - show submit all button only
                this.showSubmitAllPanel();
            } else {
                // Some files incomplete - show batch edit form with warning
                this.showBatchEdit(incompleteFiles);
            }
        } else if (this.selectedFiles.length === 1) {
            this.editFile(this.selectedFiles[0]);
        } else {
            this.clearEditPanel();
        }
    }

    /**
     * Check if file has all required fields filled
     */
    isFileComplete(fileObj) {
        const meta = fileObj.metadata;
        
        // Check each required field theo form mới
        const hasDescription = !!(meta.description && meta.description.trim());
        const hasCategory = !!meta.category;
        const hasTags = !!(meta.tags && meta.tags.length >= 7);
        
        return hasDescription && hasCategory && hasTags;
    }

    /**
     * Show submit all panel (when all files are complete)
     */
    showSubmitAllPanel() {
        const panel = document.getElementById('editPanel');
        if (!panel) return;

        panel.innerHTML = `
            <div class="batch-edit-header">
                <h5>Ready to Submit</h5>
                <p class="mb-0">${this.selectedFiles.length} files selected</p>
            </div>
            
            <div class="edit-form">
                <div class="alert alert-success">
                    <i class="ti ti-check-circle"></i>
                    All selected files are complete and ready to submit!
                </div>
                
                <div class="edit-form-group">
                    <label class="edit-form-label">Selected Files:</label>
                    <ul class="list-unstyled small">
                        ${this.selectedFiles.map(fileId => {
                            const fileObj = this.files.find(f => f.id === fileId);
                            return `<li><i class="ti ti-check text-success"></i> ${fileObj.name}</li>`;
                        }).join('')}
                    </ul>
                </div>
                
                <div class="edit-actions">
                    <button type="button" class="btn-submit w-100" id="submit-all-complete">
                        <i class="ti ti-upload"></i> Submit All (${this.selectedFiles.length})
                    </button>
                </div>
            </div>
        `;

        // Setup submit button
        const submitBtn = document.getElementById('submit-all-complete');
        if (submitBtn) {
            submitBtn.addEventListener('click', () => {
                this.submitBatch();
            });
        }
    }

    /**
     * Toggle file selection
     */
    toggleFileSelection(fileId, checked) {
        if (checked) {
            if (!this.selectedFiles.includes(fileId)) {
                this.selectedFiles.push(fileId);
            }
        } else {
            this.selectedFiles = this.selectedFiles.filter(id => id !== fileId);
        }

        // Update thumbnail visual
        const thumbnail = document.querySelector(`[data-file-id="${fileId}"]`);
        if (thumbnail) {
            thumbnail.classList.toggle('selected', checked);
        }

        this.updateSelectedCount();
        this.updateBulkToolbar(); // Add this line

        // Update edit panel
        if (this.selectedFiles.length > 1) {
            this.showBatchEdit();
        } else if (this.selectedFiles.length === 1) {
            this.editFile(this.selectedFiles[0]);
        } else {
            this.clearEditPanel();
        }
    }

    /**
     * Update selected count
     */
    updateSelectedCount() {
        const countEl = document.getElementById('selectedCount');
        if (countEl) {
            countEl.textContent = this.selectedFiles.length;
        }
    }

    /**
     * Sort files
     */
    sortFiles(sortBy) {
        switch (sortBy) {
            case 'newest':
                this.files.sort((a, b) => b.id.localeCompare(a.id));
                break;
            case 'oldest':
                this.files.sort((a, b) => a.id.localeCompare(b.id));
                break;
            case 'name':
                this.files.sort((a, b) => a.name.localeCompare(b.name));
                break;
        }

        this.renderThumbnails();
    }

    /**
     * Delete file
     */
    deleteFile(fileId) {
        // Store fileId for later use in confirmation
        this.pendingDeleteFileId = fileId;
        
        // Show delete confirmation modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        deleteModal.show();
    }
    
    /**
     * Confirm and execute delete
     */
    confirmDelete() {
        // Check if bulk delete
        if (this.pendingBulkDeleteFiles && this.pendingBulkDeleteFiles.length > 0) {
            this.confirmBulkDelete();
            return;
        }
        
        // Single delete
        if (!this.pendingDeleteFileId) return;
        
        const fileId = this.pendingDeleteFileId;
        this.pendingDeleteFileId = null;
        
        // Hide modal
        const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
        if (deleteModal) deleteModal.hide();

        // If it's a server file, we need to delete it from the database too
        if (fileId.startsWith('server_')) {
            const realId = fileId.replace('server_', '');
            
            // Show loading state if possible
            const btn = document.querySelector(`.btn-delete[data-file-id="${fileId}"]`);
            const originalHtml = btn ? btn.innerHTML : '';
            if (btn) btn.innerHTML = '<i class="ti ti-loader rotate"></i>';

            $.ajax({
                url: '/user/asset/bulk-delete',
                method: 'POST',
                data: {
                    id: realId,
                    _token: $('input[name="_token"]').val()
                },
                success: (response) => {
                    if (response.success) {
                        this.removeFileFromState(fileId);
                        this.showToast('success', 'Asset deleted successfully');
                    } else {
                        this.showToast('error', response.message || 'Failed to delete file from server');
                        if (btn) btn.innerHTML = originalHtml;
                    }
                },
                error: (xhr) => {
                    console.error('Error deleting server file:', xhr);
                    this.showToast('error', 'Error deleting file from server. Please try again.');
                    if (btn) btn.innerHTML = originalHtml;
                }
            });
        } else {
            // Local file, just remove from state
            this.removeFileFromState(fileId);
            this.showToast('success', 'Asset deleted successfully');
        }
    }

    /**
     * Helper to remove file from local state and update UI
     */
    removeFileFromState(fileId) {
        this.files = this.files.filter(f => f.id !== fileId);
        this.selectedFiles = this.selectedFiles.filter(id => id !== fileId);

        this.renderThumbnails();
        this.updateCounts();
        this.updateSelectedCount();

        if (this.currentEditingFile === fileId) {
            this.clearEditPanel();
        }
    }

    /**
     * Save current file metadata before switching
     */
    saveCurrentFileMetadata() {
        if (!this.currentEditingFile) return;
        
        const fileObj = this.files.find(f => f.id === this.currentEditingFile);
        if (!fileObj) return;
        
        // Capture all form values
        const categorySelect = document.getElementById('edit-category');
        const category2Select = document.getElementById('edit-category-2');
        const descriptionTextarea = document.getElementById('edit-description');
        const usageRadio = document.querySelector('input[name="usage"]:checked');
        const modelReleaseCheckbox = document.getElementById('model-release');
        const propertyReleaseCheckbox = document.getElementById('property-release');
        const adultContentCheckbox = document.getElementById('edit-adult-content');
        const referenceNumberInput = document.getElementById('edit-reference-number');
        
        if (categorySelect) fileObj.metadata.category = categorySelect.value;
        if (category2Select) fileObj.metadata.category2 = category2Select.value;
        if (descriptionTextarea) fileObj.metadata.description = descriptionTextarea.value;
        if (usageRadio) fileObj.metadata.usage = usageRadio.value;
        if (modelReleaseCheckbox) fileObj.metadata.modelRelease = modelReleaseCheckbox.checked;
        if (propertyReleaseCheckbox) fileObj.metadata.propertyRelease = propertyReleaseCheckbox.checked;
        if (adultContentCheckbox) fileObj.metadata.adultContent = adultContentCheckbox.checked;
        if (referenceNumberInput) fileObj.metadata.referenceNumber = referenceNumberInput.value;
        
        // Tags are already saved in metadata when addKeyword() is called
        // No need to read from DOM again
        // Just log for debugging
        console.log('Current tags in metadata:', fileObj.metadata.tags);
        
        console.log('Saved metadata for file:', fileObj.name, fileObj.metadata);
    }

    /**
     * Edit single file
     */
    editFile(fileId) {
        // Save current file metadata before switching
        this.saveCurrentFileMetadata();
        
        const fileObj = this.files.find(f => f.id === fileId);
        if (!fileObj) return;

        this.currentEditingFile = fileId;
        this.renderEditForm(fileObj);
    }

    /**
     * Render edit form - Shutterstock style
     */
    renderEditForm(fileObj) {
        const panel = document.getElementById('editPanel');
        if (!panel) return;

        // Get selected files count for buttons
        const selectedCount = this.selectedFiles.length > 0 ? this.selectedFiles.length : 1;

        panel.innerHTML = `
            <div class="edit-form shutterstock-style">
                <!-- Large Filename Header -->
                <div class="file-header mb-4">
                    <h5 class="file-title">${fileObj.name}</h5>
                    <button type="button" class="btn-close-edit" onclick="window.bulkUploadManager.clearEditPanel()">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                
                <!-- 1. Description -->
                <div class="edit-form-group">
                    <label class="edit-form-label required">Description</label>
                    <textarea class="edit-form-control" id="edit-description" rows="3" placeholder="Describe your asset">${fileObj.metadata.description}</textarea>
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-muted">Minimum 5 words</small>
                        <small class="text-muted" id="description-counter">0/2048</small>
                    </div>
                </div>
                
                <!-- 2. Category 1 -->
                <div class="edit-form-group">
                    <label class="edit-form-label required">Category 1</label>
                    <select class="edit-form-control" id="edit-category">
                        <option value="">Select primary category</option>
                    </select>
                </div>
                
                <!-- 3. Category 2 -->
                <div class="edit-form-group">
                    <label class="edit-form-label">Category 2 (optional)</label>
                    <select class="edit-form-control" id="edit-category-2">
                        <option value="">Select secondary category</option>
                    </select>
                </div>
                
                <!-- 4. Keywords -->
                <div class="edit-form-group">
                    <label class="edit-form-label required">Keywords</label>
                    <div style="position: relative;">
                        <input type="text" class="edit-form-control" id="edit-keyword-input" placeholder="Enter keywords and press Enter" style="padding-right: 45px;">
                        <button type="button" id="keywords-input-menu-btn" style="position: absolute !important; right: 8px !important; top: 50% !important; transform: translateY(-50%) !important; font-size: 1.5rem !important; color: #666 !important; z-index: 100 !important; line-height: 1 !important; font-weight: normal !important; background: transparent !important; border: none !important; cursor: pointer !important; padding: 2px 8px !important; min-width: auto !important;">
                            ⋮
                        </button>
                        <div class="custom-dropdown-menu" id="keywords-input-dropdown-menu" style="display: none; position: absolute; right: 0; top: 100%; background: #fff; border: 1px solid #dee2e6; border-radius: 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); min-width: 160px; z-index: 1000; margin-top: 4px;">
                            <a class="dropdown-item" href="#" id="copy-keywords-input" style="display: block; padding: 0.5rem 1rem; color: #333; text-decoration: none; font-size: 0.875rem;">Copy keywords</a>
                            <a class="dropdown-item" href="#" id="paste-keywords-input" style="display: block; padding: 0.5rem 1rem; color: #333; text-decoration: none; font-size: 0.875rem;">Paste keywords</a>
                            <div style="height: 1px; background: #dee2e6; margin: 0.25rem 0;"></div>
                            <a class="dropdown-item text-danger" href="#" id="clear-keywords-input" style="display: block; padding: 0.5rem 1rem; color: #dc3545; text-decoration: none; font-size: 0.875rem;">Clear keywords</a>
                        </div>
                    </div>
                    <div class="keyword-tags mt-2" id="edit-keywords"></div>
                    
                    <!-- Keyword Suggestions Section -->
                    <div class="keyword-suggestions-section" id="keyword-suggestions-section">
                        <div class="keyword-suggestions-header">
                            <span class="keyword-suggestions-title">Suggested keywords</span>
                            <a href="#" class="add-all-keywords-btn" id="add-all-suggestions">Add all</a>
                        </div>
                        <div class="suggestion-tags" id="keyword-suggestions">
                            <div class="suggestion-tags-empty">Suggestions will appear here</div>
                        </div>
                    </div>
                    <small class="text-muted">Minimum 7 keywords</small>
                </div>
                
                <!-- 5. Usage Purpose -->
                <div class="edit-form-group">
                    <label class="edit-form-label">Usage Purpose</label>
                    <div class="usage-options">
                        <div class="usage-option active" id="usage-commercial-box">
                            <input type="radio" name="usage" id="usage-commercial" value="commercial" checked style="display: none;">
                            <label for="usage-commercial">
                                <i class="ti ti-check"></i> Commercial
                            </label>
                        </div>
                        <div class="usage-option" id="usage-editorial-box">
                            <input type="radio" name="usage" id="usage-editorial" value="editorial" style="display: none;">
                            <label for="usage-editorial">
                                <span class="check-placeholder"></span> Editorial
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- 6. License/Releases -->
                <div class="edit-form-group">
                    <label class="edit-form-label">License</label>
                    <div class="releases-section">
                        <div class="release-option">
                            <input type="checkbox" id="model-release" class="form-check-input">
                            <label for="model-release" class="form-check-label">
                                Model release
                            </label>
                        </div>
                        <div class="release-option mt-2">
                            <input type="checkbox" id="property-release" class="form-check-input">
                            <label for="property-release" class="form-check-label">
                                Property release
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- 7. Other Options - Collapsible -->
                <div class="edit-form-group">
                    <div class="other-options-header" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #dee2e6;" onclick="this.parentElement.querySelector('.other-options-content').style.display = this.parentElement.querySelector('.other-options-content').style.display === 'none' ? 'block' : 'none'; this.querySelector('.toggle-icon').style.transform = this.parentElement.querySelector('.other-options-content').style.display === 'none' ? 'rotate(0deg)' : 'rotate(180deg)';">
                        <label class="edit-form-label" style="margin: 0; font-weight: 500;">Other Options (when needed)</label>
                        <i class="ti ti-chevron-up toggle-icon" style="transition: transform 0.3s; font-size: 1.2rem; color: #666;"></i>
                    </div>
                    <div class="other-options-content" style="display: none; padding: 1rem 0;">
                        <!-- Reference Number -->
                        <div class="other-option-item" style="margin-bottom: 1rem;">
                            <label class="edit-form-label" style="font-size: 0.875rem; color: #666; margin-bottom: 0.5rem; display: block;">Reference Number</label>
                            <input type="text" class="edit-form-control" id="edit-reference-number" placeholder="" style="border: none !important; border-bottom: 1px solid #dee2e6 !important; border-radius: 0 !important; padding: 0.5rem 0 !important; background: transparent !important; width: 100% !important; position: relative !important; z-index: 1 !important; pointer-events: auto !important;">
                        </div>
                        
                        <!-- Adult Content -->
                        <div class="other-option-item">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" id="edit-adult-content" class="form-check-input" style="margin: 0;">
                                <label for="edit-adult-content" class="form-check-label" style="margin: 0; font-size: 0.875rem; color: #333; cursor: pointer;">
                                    Adult content
                                </label>
                                <i class="ti ti-info-circle" style="font-size: 0.75rem; color: #6c757d; cursor: help;" title="Check if content is suitable for adults only"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons with Count -->
                <div class="edit-actions mt-4">
                    <button type="button" class="btn-save" id="save-draft">
                        Save (${selectedCount})
                    </button>
                    <button type="button" class="btn-submit" id="submit-asset">
                        Submit (${selectedCount})
                    </button>
                </div>
            </div>
        `;

        // Generate and render keyword suggestions (async)
        this.generateKeywordSuggestions(fileObj).then(suggestions => {
            this.renderKeywordSuggestions(suggestions, fileObj);
        });
        
        // Populate dropdowns
        this.populateDropdowns();
        
        // Restore Category
        const categorySelect = document.getElementById('edit-category');
        if (categorySelect && fileObj.metadata.category) {
            categorySelect.value = fileObj.metadata.category;
        }
        
        // Restore Category 2
        const category2Select = document.getElementById('edit-category-2');
        if (category2Select && fileObj.metadata.category2) {
            category2Select.value = fileObj.metadata.category2;
        }
        
        // Restore Asset Type or auto-detect
        const imageTypeSelect = document.getElementById('edit-image-type');
        if (imageTypeSelect) {
            if (fileObj.metadata.imageType) {
                // Use saved value
                imageTypeSelect.value = fileObj.metadata.imageType;
            } else {
                // Auto-detect based on file extension
                const extension = fileObj.name.split('.').pop().toLowerCase();
                let detectedType = '';
                
                // Photo extensions
                if (['jpg', 'jpeg', 'png', 'webp', 'heic', 'raw', 'cr2', 'nef'].includes(extension)) {
                    detectedType = 'photo';
                }
                // Vector extensions
                else if (['svg', 'ai', 'eps', 'pdf'].includes(extension)) {
                    detectedType = 'vector';
                }
                // Illustration extensions
                else if (['psd', 'psb', 'sketch', 'fig', 'xd'].includes(extension)) {
                    detectedType = 'illustration';
                }
                
                if (detectedType) {
                    imageTypeSelect.value = detectedType;
                    fileObj.metadata.imageType = detectedType;
                }
            }
        }
        
        // Restore Usage with visual active state
        const usageCommercialBox = document.getElementById('usage-commercial-box');
        const usageEditorialBox = document.getElementById('usage-editorial-box');
        if (fileObj.metadata.usage === 'commercial' && usageCommercialBox) {
            usageCommercialBox.classList.add('active');
            if (usageEditorialBox) usageEditorialBox.classList.remove('active');
        } else if (fileObj.metadata.usage === 'editorial' && usageEditorialBox) {
            usageEditorialBox.classList.add('active');
            if (usageCommercialBox) usageCommercialBox.classList.remove('active');
        } else if (usageCommercialBox) {
            // Default to commercial
            usageCommercialBox.classList.add('active');
        }
        
        // Restore Releases
        const modelReleaseCheckbox = document.getElementById('model-release');
        if (modelReleaseCheckbox && fileObj.metadata.modelRelease) {
            modelReleaseCheckbox.checked = true;
        }
        
        const propertyReleaseCheckbox = document.getElementById('property-release');
        if (propertyReleaseCheckbox && fileObj.metadata.propertyRelease) {
            propertyReleaseCheckbox.checked = true;
        }

        // Setup form interactions
        this.setupEditFormListeners(fileObj);
    }

    /**
     * Generate keyword suggestions based on filename, title, and description (using backend API)
     */
    async generateKeywordSuggestions(fileObj) {
        try {
            // Call backend API for keyword suggestions
            const response = await fetch('/user/asset/suggest-keywords', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    filename: fileObj.name,
                    title: fileObj.metadata.title || '',
                    description: fileObj.metadata.description || '',
                    category_id: fileObj.metadata.category || null
                })
            });
            
            const data = await response.json();
            
            if (data.success && data.keywords) {
                return data.keywords;
            }
            
            // Fallback to local generation if API fails
            return this.generateKeywordSuggestionsLocal(fileObj);
        } catch (error) {
            console.error('Error fetching keyword suggestions:', error);
            // Fallback to local generation
            return this.generateKeywordSuggestionsLocal(fileObj);
        }
    }
    
    /**
     * Local keyword generation (fallback)
     */
    generateKeywordSuggestionsLocal(fileObj) {
        // Extract words from filename
        const filename = fileObj.name.replace(/\.[^/.]+$/, ''); // Remove extension
        
        // Split by common separators and clean
        const words = filename
            .replace(/[_-]/g, ' ')
            .replace(/([a-z])([A-Z])/g, '$1 $2') // Split camelCase
            .toLowerCase()
            .split(/\s+/)
            .filter(w => w.length > 2);

        // Common stock photo keywords
        const commonKeywords = [
            'stock', 'photo', 'image', 'background', 'design', 'creative',
            'business', 'concept', 'modern', 'abstract', 'nature', 'technology',
            'lifestyle', 'people', 'work', 'office', 'professional', 'digital',
            'color', 'bright', 'beautiful', 'fresh', 'clean', 'simple',
            'pattern', 'texture', 'art', 'graphic', 'illustration', 'vector'
        ];

        // File type specific keywords
        let typeKeywords = [];
        if (fileObj.type.startsWith('image/')) {
            typeKeywords = ['photography', 'picture', 'visual', 'snapshot', 'shot', 'frame'];
        } else if (fileObj.type.startsWith('video/')) {
            typeKeywords = ['video', 'footage', 'clip', 'motion', 'animation', 'film'];
        }

        // Combine all suggestions
        const allSuggestions = [
            ...words,
            ...commonKeywords,
            ...typeKeywords
        ];

        // Remove duplicates and limit to 30
        const uniqueSuggestions = [...new Set(allSuggestions)];
        
        // Shuffle for variety
        const shuffled = uniqueSuggestions.sort(() => Math.random() - 0.5);
        
        return shuffled.slice(0, 30);
    }

    /**
     * Render keyword suggestions
     */
    renderKeywordSuggestions(suggestions, fileObj) {
        const container = document.getElementById('keyword-suggestions');
        if (!container) return;
        
        // Ensure suggestions is an array
        if (!suggestions || !Array.isArray(suggestions)) {
            suggestions = [];
        }
        
        // Filter out suggestions that are already added as keywords
        const availableSuggestions = suggestions.filter(
            keyword => !fileObj.metadata.tags.includes(keyword)
        );
        
        container.innerHTML = '';
        
        if (availableSuggestions.length === 0) {
            container.innerHTML = '<p class="text-muted small mb-0">All suggestions have been added</p>';
            return;
        }
        
        availableSuggestions.forEach(keyword => {
            const tag = document.createElement('span');
            tag.className = 'suggestion-tag';
            tag.textContent = keyword;
            tag.dataset.keyword = keyword;
            
            // Click to add keyword with animation
            tag.addEventListener('click', (e) => {
                if (!fileObj.metadata.tags.includes(keyword)) {
                    // Add animation
                    tag.style.transform = 'scale(0.9)';
                    tag.style.opacity = '0.5';
                    
                    setTimeout(() => {
                        this.addKeyword(fileObj, keyword);
                        // Remove the tag with fade out
                        tag.style.transition = 'all 0.3s ease';
                        tag.style.transform = 'scale(0.8)';
                        tag.style.opacity = '0';
                        
                        setTimeout(() => {
                            tag.remove();
                            
                            // Check if all suggestions are used
                            const remainingTags = container.querySelectorAll('.suggestion-tag');
                            if (remainingTags.length === 0) {
                                container.innerHTML = '<p class="text-muted small mb-0">All suggestions have been added</p>';
                            }
                        }, 300);
                    }, 150);
                }
            });
            
            container.appendChild(tag);
        });
        
        // Setup "Add all" button
        const addAllBtn = document.getElementById('add-all-suggestions');
        if (addAllBtn) {
            // Remove old listeners
            const newAddAllBtn = addAllBtn.cloneNode(true);
            addAllBtn.parentNode.replaceChild(newAddAllBtn, addAllBtn);
            
            newAddAllBtn.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Add all available suggestions
                availableSuggestions.forEach(keyword => {
                    if (!fileObj.metadata.tags.includes(keyword)) {
                        this.addKeyword(fileObj, keyword);
                    }
                });
                
                // Clear all suggestions with animation
                const allTags = container.querySelectorAll('.suggestion-tag');
                allTags.forEach((tag, index) => {
                    setTimeout(() => {
                        tag.style.transition = 'all 0.3s ease';
                        tag.style.transform = 'scale(0.8)';
                        tag.style.opacity = '0';
                        
                        setTimeout(() => {
                            tag.remove();
                            
                            // Show message after last tag
                            if (index === allTags.length - 1) {
                                container.innerHTML = '<p class="text-muted small mb-0">All suggestions have been added</p>';
                            }
                        }, 300);
                    }, index * 50); // Stagger animation
                });
            });
        }
    }

    /**
     * Populate resolutions dropdown
     */
    populateResolutions() {
        const resolutionSelects = document.querySelectorAll('select[name="resolution[]"]');
        if (resolutionSelects.length && this.resolutions) {
            let html = '<option value="">Select resolution</option>';
            this.resolutions.forEach(res => {
                html += `<option value="${res.resolution}">${res.resolution}</option>`;
            });
            resolutionSelects.forEach(select => {
                select.innerHTML = html;
            });
        }
    }

    /**
     * Setup edit form listeners
     */
    setupEditFormListeners(fileObj) {
        // Category select - regenerate suggestions on change
        const categorySelect = document.getElementById('edit-category');
        if (categorySelect) {
            categorySelect.addEventListener('change', (e) => {
                fileObj.metadata.category = e.target.value;
                // Regenerate keyword suggestions when category changes
                this.generateKeywordSuggestions(fileObj);
            });
        }

        // Description textarea with character counter
        const descriptionTextarea = document.getElementById('edit-description');
        if (descriptionTextarea) {
            // Update counter on input
            descriptionTextarea.addEventListener('input', (e) => {
                const text = e.target.value;
                const charCount = text.length;
                const wordCount = text.trim().split(/\s+/).filter(w => w.length > 0).length;
                
                const counter = document.getElementById('description-counter');
                if (counter) {
                    counter.textContent = `${charCount}/2048`;
                    
                    // Change color based on word count
                    if (wordCount >= 5) {
                        counter.style.color = '#28a745';
                    } else {
                        counter.style.color = '#6c757d';
                    }
                }
            });
            
            descriptionTextarea.addEventListener('change', (e) => {
                fileObj.metadata.description = e.target.value;
                // Regenerate keyword suggestions when description changes
                this.generateKeywordSuggestions(fileObj);
            });
            
            // Trigger initial counter update
            const event = new Event('input');
            descriptionTextarea.dispatchEvent(event);
        }
        
        // Category 2 select
        const category2Select = document.getElementById('edit-category-2');
        if (category2Select) {
            category2Select.addEventListener('change', (e) => {
                fileObj.metadata.category2 = e.target.value;
            });
        }
        
        // Usage radio buttons with custom styling (Shutterstock style)
        const usageCommercialBox = document.getElementById('usage-commercial-box');
        const usageEditorialBox = document.getElementById('usage-editorial-box');
        const usageCommercial = document.getElementById('usage-commercial');
        const usageEditorial = document.getElementById('usage-editorial');
        
        if (usageCommercialBox && usageCommercial) {
            usageCommercialBox.addEventListener('click', () => {
                usageCommercial.checked = true;
                fileObj.metadata.usage = 'commercial';
                usageCommercialBox.classList.add('active');
                if (usageEditorialBox) usageEditorialBox.classList.remove('active');
            });
        }
        
        if (usageEditorialBox && usageEditorial) {
            usageEditorialBox.addEventListener('click', () => {
                usageEditorial.checked = true;
                fileObj.metadata.usage = 'editorial';
                usageEditorialBox.classList.add('active');
                if (usageCommercialBox) usageCommercialBox.classList.remove('active');
            });
        }

        // Keyword input
        const keywordInput = document.getElementById('edit-keyword-input');
        if (keywordInput) {
            keywordInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const keyword = e.target.value.trim();
                    if (keyword) {
                        this.addKeyword(fileObj, keyword);
                        e.target.value = '';
                    }
                }
            });
        }
        
        // Initialize keyword counter
        this.updateKeywordCounter(fileObj);
        
        // Generate keyword suggestions on file select
        this.generateKeywordSuggestions(fileObj);
        
        // Add all suggestions button
        const addAllBtn = document.getElementById('add-all-suggestions');
        if (addAllBtn) {
            addAllBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.addAllSuggestions(fileObj);
            });
        }
        
        // Keywords dropdown menu (Copy/Paste/Clear)
        this.setupKeywordsDropdown(fileObj);
        
        // Suggestions dropdown menu
        this.setupSuggestionsDropdown(fileObj);

        // Releases checkboxes
        const modelReleaseCheckbox = document.getElementById('model-release');
        if (modelReleaseCheckbox) {
            modelReleaseCheckbox.addEventListener('change', (e) => {
                fileObj.metadata.modelRelease = e.target.checked;
            });
        }
        
        const propertyReleaseCheckbox = document.getElementById('property-release');
        if (propertyReleaseCheckbox) {
            propertyReleaseCheckbox.addEventListener('change', (e) => {
                fileObj.metadata.propertyRelease = e.target.checked;
            });
        }

        // Save draft button
        const saveDraftBtn = document.getElementById('save-draft');
        if (saveDraftBtn) {
            saveDraftBtn.addEventListener('click', () => {
                this.saveDraft(fileObj);
            });
        }

        // Submit button
        const submitBtn = document.getElementById('submit-asset');
        if (submitBtn) {
            submitBtn.addEventListener('click', async () => {
                console.log('Submit button clicked!');
                console.log('Current file:', fileObj);
                console.log('Server ID:', fileObj.serverId);
                console.log('Tags:', fileObj.metadata.tags);
                
                try {
                    await this.submitAsset(fileObj);
                    this.showToast('success', 'Asset submitted successfully');
                    
                    // Reload page and switch to Pending tab
                    setTimeout(() => {
                        window.location.href = window.location.pathname + '?tab=pending';
                    }, 1000);
                } catch (error) {
                    console.error('Submit error:', error);
                    this.showToast('error', error.message || 'Submit failed');
                }
            });
        }

        // Adult Content checkbox (Other Options)
        const adultContentCheckbox = document.getElementById('edit-adult-content');
        if (adultContentCheckbox) {
            adultContentCheckbox.addEventListener('change', (e) => {
                fileObj.metadata.adultContent = e.target.checked;
            });
        }

        // Reference Number input (Other Options)
        const referenceNumberInput = document.getElementById('edit-reference-number');
        if (referenceNumberInput) {
            // Force enable input
            referenceNumberInput.removeAttribute('disabled');
            referenceNumberInput.removeAttribute('readonly');
            referenceNumberInput.style.pointerEvents = 'auto';
            referenceNumberInput.style.userSelect = 'text';
            
            referenceNumberInput.addEventListener('input', (e) => {
                fileObj.metadata.referenceNumber = e.target.value;
            });
            
            // Test click handler
            referenceNumberInput.addEventListener('click', (e) => {
                console.log('Reference number input clicked');
                e.target.focus();
            });
        }

        // Render keywords
        this.renderKeywords(fileObj);
    }

    /**
     * Populate extensions dropdown
     */
    populateExtensions(extensions) {
        const extensionsGrid = document.getElementById('edit-extensions');
        if (!extensionsGrid) return;

        let html = '';
        extensions.forEach(ext => {
            html += `
                <label class="extension-option">
                    <input type="checkbox" name="extensions[]" value="${ext}">
                    <span class="extension-label">${ext.toUpperCase()}</span>
                </label>
            `;
        });
        extensionsGrid.innerHTML = html;
    }

    /**
     * Add keyword
     */
    addKeyword(fileObj, keyword) {
        if (!fileObj.metadata.tags.includes(keyword)) {
            fileObj.metadata.tags.push(keyword);
            this.renderKeywords(fileObj);
            this.updateKeywordCounter(fileObj);
        }
    }

    /**
     * Remove keyword
     */
    removeKeyword(fileObj, keyword) {
        fileObj.metadata.tags = fileObj.metadata.tags.filter(t => t !== keyword);
        this.renderKeywords(fileObj);
        this.updateKeywordCounter(fileObj);
    }

    /**
     * Generate keyword suggestions based on filename, title, and description
     */
    async generateKeywordSuggestions(fileObj) {
        const suggestionsContainer = document.getElementById('keyword-suggestions');
        if (!suggestionsContainer) return;

        // Show loading state
        suggestionsContainer.innerHTML = '<div class="suggestion-tags-loading"><span class="suggestion-spinner"></span> Generating suggestions...</div>';

        try {
            const response = await fetch('/user/asset/suggest-keywords', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    filename: fileObj.name,
                    title: fileObj.metadata.title || '',
                    description: fileObj.metadata.description || ''
                })
            });

            const data = await response.json();

            if (data.success && data.keywords && data.keywords.length > 0) {
                this.displayKeywordSuggestions(fileObj, data.keywords);
            } else {
                suggestionsContainer.innerHTML = '<div class="suggestion-tags-empty">No suggestions available</div>';
            }
        } catch (error) {
            console.error('Error generating keyword suggestions:', error);
            suggestionsContainer.innerHTML = '<div class="suggestion-tags-empty">Failed to generate suggestions</div>';
        }
    }

    /**
     * Display keyword suggestions as clickable chips
     */
    displayKeywordSuggestions(fileObj, suggestions) {
        const suggestionsContainer = document.getElementById('keyword-suggestions');
        if (!suggestionsContainer) return;

        // Filter out keywords that are already added
        const availableSuggestions = suggestions.filter(keyword => 
            !fileObj.metadata.tags.includes(keyword)
        );

        if (availableSuggestions.length === 0) {
            suggestionsContainer.innerHTML = '<div class="suggestion-tags-empty">All suggestions already added</div>';
            return;
        }

        // Render suggestion chips
        let html = '';
        availableSuggestions.forEach(keyword => {
            html += `<span class="suggestion-tag" data-keyword="${keyword}">${keyword}</span>`;
        });
        suggestionsContainer.innerHTML = html;

        // Add click handlers to suggestion chips
        suggestionsContainer.querySelectorAll('.suggestion-tag').forEach(chip => {
            chip.addEventListener('click', () => {
                const keyword = chip.dataset.keyword;
                this.addKeywordToFile(fileObj, keyword);
                chip.remove();

                // Check if all suggestions are added
                if (suggestionsContainer.querySelectorAll('.suggestion-tag').length === 0) {
                    suggestionsContainer.innerHTML = '<div class="suggestion-tags-empty">All suggestions added</div>';
                }
            });
        });
    }

    /**
     * Add keyword from suggestion to file
     */
    addKeywordToFile(fileObj, keyword) {
        if (!fileObj.metadata.tags.includes(keyword) && fileObj.metadata.tags.length < 50) {
            this.addKeyword(fileObj, keyword);
            this.showToast('success', `Added keyword: ${keyword}`);
        }
    }

    /**
     * Add all suggested keywords
     */
    addAllSuggestions(fileObj) {
        const suggestionsContainer = document.getElementById('keyword-suggestions');
        if (!suggestionsContainer) return;

        const suggestionChips = suggestionsContainer.querySelectorAll('.suggestion-tag');
        let addedCount = 0;

        suggestionChips.forEach(chip => {
            const keyword = chip.dataset.keyword;
            if (!fileObj.metadata.tags.includes(keyword) && fileObj.metadata.tags.length < 50) {
                this.addKeyword(fileObj, keyword);
                addedCount++;
            }
        });

        if (addedCount > 0) {
            this.showToast('success', `Added ${addedCount} keywords`);
            suggestionsContainer.innerHTML = '<div class="suggestion-tags-empty">All suggestions added</div>';
        }
    }

    /**
     * Update keyword counter
     */
    updateKeywordCounter(fileObj) {
        const counter = document.getElementById('keywords-counter');
        if (counter) {
            const count = fileObj.metadata.tags.length;
            counter.textContent = `${count}/50 Keywords`;
            
            // Change color based on count
            if (count >= 7) {
                counter.style.color = '#28a745';
            } else {
                counter.style.color = '#6c757d';
            }
        }
    }

    /**
     * Setup keywords dropdown menu (Copy/Paste/Clear)
     */
    setupKeywordsDropdown(fileObj) {
        // Dropdown for label (old position)
        const menuBtn = document.getElementById('keywords-menu-btn');
        const dropdownMenu = document.getElementById('keywords-dropdown-menu');
        
        // Dropdown for input (new position)
        const inputMenuBtn = document.getElementById('keywords-input-menu-btn');
        const inputDropdownMenu = document.getElementById('keywords-input-dropdown-menu');
        
        // Setup label dropdown if exists
        if (menuBtn && dropdownMenu) {
            menuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isVisible = dropdownMenu.style.display === 'block';
                dropdownMenu.style.display = isVisible ? 'none' : 'block';
                if (inputDropdownMenu) inputDropdownMenu.style.display = 'none';
            });
            
            dropdownMenu.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }
        
        // Setup input dropdown
        if (inputMenuBtn && inputDropdownMenu) {
            inputMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isVisible = inputDropdownMenu.style.display === 'block';
                inputDropdownMenu.style.display = isVisible ? 'none' : 'block';
                if (dropdownMenu) dropdownMenu.style.display = 'none';
            });
            
            inputDropdownMenu.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }
        
        // Close all dropdowns when clicking outside
        document.addEventListener('click', () => {
            if (dropdownMenu) dropdownMenu.style.display = 'none';
            if (inputDropdownMenu) inputDropdownMenu.style.display = 'none';
        });
        
        // Copy keywords (label dropdown)
        const copyBtn = document.getElementById('copy-keywords');
        if (copyBtn) {
            copyBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (dropdownMenu) dropdownMenu.style.display = 'none';
                const keywordsText = fileObj.metadata.tags.join(', ');
                navigator.clipboard.writeText(keywordsText).then(() => {
                    this.showToast('success', 'Keywords copied to clipboard');
                }).catch(() => {
                    this.showToast('error', 'Failed to copy keywords');
                });
            });
        }
        
        // Copy keywords (input dropdown)
        const copyInputBtn = document.getElementById('copy-keywords-input');
        if (copyInputBtn) {
            copyInputBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (inputDropdownMenu) inputDropdownMenu.style.display = 'none';
                const keywordsText = fileObj.metadata.tags.join(', ');
                navigator.clipboard.writeText(keywordsText).then(() => {
                    this.showToast('success', 'Keywords copied to clipboard');
                }).catch(() => {
                    this.showToast('error', 'Failed to copy keywords');
                });
            });
        }
        
        // Paste keywords (label dropdown)
        const pasteBtn = document.getElementById('paste-keywords');
        if (pasteBtn) {
            pasteBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (dropdownMenu) dropdownMenu.style.display = 'none';
                navigator.clipboard.readText().then(text => {
                    const keywords = text.split(/[,\n\s]+/).map(k => k.trim()).filter(k => k.length > 0);
                    keywords.forEach(keyword => {
                        if (!fileObj.metadata.tags.includes(keyword)) {
                            fileObj.metadata.tags.push(keyword);
                        }
                    });
                    this.renderKeywords(fileObj);
                    this.updateKeywordCounter(fileObj);
                    this.showToast('success', `${keywords.length} keywords pasted`);
                }).catch(() => {
                    this.showToast('error', 'Failed to paste keywords');
                });
            });
        }
        
        // Paste keywords (input dropdown)
        const pasteInputBtn = document.getElementById('paste-keywords-input');
        if (pasteInputBtn) {
            pasteInputBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (inputDropdownMenu) inputDropdownMenu.style.display = 'none';
                navigator.clipboard.readText().then(text => {
                    const keywords = text.split(/[,\n\s]+/).map(k => k.trim()).filter(k => k.length > 0);
                    keywords.forEach(keyword => {
                        if (!fileObj.metadata.tags.includes(keyword)) {
                            fileObj.metadata.tags.push(keyword);
                        }
                    });
                    this.renderKeywords(fileObj);
                    this.updateKeywordCounter(fileObj);
                    this.showToast('success', `${keywords.length} keywords pasted`);
                }).catch(() => {
                    this.showToast('error', 'Failed to paste keywords');
                });
            });
        }
        
        // Clear keywords (label dropdown)
        const clearBtn = document.getElementById('clear-keywords');
        if (clearBtn) {
            clearBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (dropdownMenu) dropdownMenu.style.display = 'none';
                if (fileObj.metadata.tags.length > 0 && confirm('Are you sure you want to clear all keywords?')) {
                    fileObj.metadata.tags = [];
                    this.renderKeywords(fileObj);
                    this.updateKeywordCounter(fileObj);
                    this.showToast('success', 'All keywords cleared');
                }
            });
        }
        
        // Clear keywords (input dropdown)
        const clearInputBtn = document.getElementById('clear-keywords-input');
        if (clearInputBtn) {
            clearInputBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (inputDropdownMenu) inputDropdownMenu.style.display = 'none';
                if (fileObj.metadata.tags.length > 0 && confirm('Are you sure you want to clear all keywords?')) {
                    fileObj.metadata.tags = [];
                    this.renderKeywords(fileObj);
                    this.updateKeywordCounter(fileObj);
                    this.showToast('success', 'All keywords cleared');
                }
            });
        }
    }

    /**
     * Setup suggestions dropdown menu
     */
    setupSuggestionsDropdown(fileObj) {
        const menuBtn = document.getElementById('suggestions-menu-btn');
        const dropdownMenu = document.getElementById('suggestions-dropdown-menu');
        
        // Toggle dropdown
        if (menuBtn && dropdownMenu) {
            menuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isVisible = dropdownMenu.style.display === 'block';
                dropdownMenu.style.display = isVisible ? 'none' : 'block';
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', () => {
                dropdownMenu.style.display = 'none';
            });
            
            // Prevent closing when clicking inside dropdown
            dropdownMenu.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }
        
        // Copy all suggestions
        const copyBtn = document.getElementById('suggestions-copy');
        if (copyBtn) {
            copyBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                if (dropdownMenu) dropdownMenu.style.display = 'none';
                // Generate current suggestions
                const suggestions = await this.generateKeywordSuggestions(fileObj);
                const suggestionsText = suggestions.join(', ');
                navigator.clipboard.writeText(suggestionsText).then(() => {
                    this.showToast('success', 'Suggestions copied to clipboard');
                }).catch(() => {
                    this.showToast('error', 'Failed to copy suggestions');
                });
            });
        }
        
        // Refresh suggestions
        const refreshBtn = document.getElementById('suggestions-refresh');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                if (dropdownMenu) dropdownMenu.style.display = 'none';
                // Regenerate and render suggestions
                const suggestions = await this.generateKeywordSuggestions(fileObj);
                this.renderKeywordSuggestions(suggestions, fileObj);
                this.showToast('success', 'Suggestions refreshed');
            });
        }
    }

    /**
     * Render keywords
     */
    renderKeywords(fileObj) {
        const container = document.getElementById('edit-keywords');
        if (!container) return;

        const noKeywordsMessage = document.getElementById('no-keywords-message');
        
        if (fileObj.metadata.tags.length === 0) {
            // Hide entire container when no keywords
            container.style.display = 'none';
            
            // Show "no keywords" message if exists
            if (noKeywordsMessage) {
                noKeywordsMessage.style.display = 'block';
            }
            // Clear any existing tags
            const existingTags = container.querySelectorAll('.keyword-tag');
            existingTags.forEach(tag => tag.remove());
        } else {
            // Show container when has keywords
            container.style.display = 'flex';
            
            // Hide "no keywords" message
            if (noKeywordsMessage) {
                noKeywordsMessage.style.display = 'none';
            }
            
            // Clear existing tags
            const existingTags = container.querySelectorAll('.keyword-tag');
            existingTags.forEach(tag => tag.remove());
            
            // Add new tags
            fileObj.metadata.tags.forEach(tag => {
                const tagEl = document.createElement('span');
                tagEl.className = 'keyword-tag';
                tagEl.innerHTML = `
                    ${tag}
                    <button type="button" class="remove-keyword" data-keyword="${tag}">&times;</button>
                `;

                tagEl.querySelector('.remove-keyword').addEventListener('click', () => {
                    this.removeKeyword(fileObj, tag);
                });

                container.appendChild(tagEl);
            });
        }
    }

    /**
     * Show batch edit - Shutterstock style (same form as single edit)
     */
    showBatchEdit(incompleteFiles = []) {
        const panel = document.getElementById('editPanel');
        if (!panel) return;

        const selectedCount = this.selectedFiles.length;

        panel.innerHTML = `
            <div class="edit-form shutterstock-style" style="padding-bottom: 100px;">
                <!-- Header for Multiple Selection -->
                <div class="file-header mb-4">
                    <h5 class="file-title">Multiple items selected</h5>
                    <small class="text-muted">of ${selectedCount}</small>
                    <button type="button" class="btn-close-edit" onclick="window.bulkUploadManager.clearEditPanel()">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                
                <!-- 1. Description -->
                <div class="edit-form-group">
                    <label class="edit-form-label required">Description</label>
                    <textarea class="edit-form-control" id="batch-description" rows="3" placeholder="Enter description for all assets"></textarea>
                    <div class="d-flex justify-content-between mt-1">
                        <small class="text-muted">Minimum 5 words</small>
                        <small class="text-muted" id="batch-description-counter">0/2048</small>
                    </div>
                </div>
                
                <!-- 2. Category 1 -->
                <div class="edit-form-group">
                    <label class="edit-form-label required">Category 1</label>
                    <select class="edit-form-control" id="batch-category">
                        <option value="">Select primary category</option>
                    </select>
                </div>
                
                <!-- 3. Category 2 -->
                <div class="edit-form-group">
                    <label class="edit-form-label">Category 2 (optional)</label>
                    <select class="edit-form-control" id="batch-category-2">
                        <option value="">Select secondary category</option>
                    </select>
                </div>
                
                <!-- 4. Keywords -->
                <div class="edit-form-group">
                    <label class="edit-form-label required">Keywords</label>
                    <div style="position: relative;">
                        <input type="text" class="edit-form-control" id="batch-keyword-input" placeholder="Enter keywords and press Enter" style="padding-right: 45px;">
                        <button type="button" id="batch-keywords-menu-btn" style="position: absolute !important; right: 8px !important; top: 50% !important; transform: translateY(-50%) !important; font-size: 1.5rem !important; color: #666 !important; z-index: 100 !important; line-height: 1 !important; font-weight: normal !important; background: transparent !important; border: none !important; cursor: pointer !important; padding: 2px 8px !important; min-width: auto !important;">
                            ⋮
                        </button>
                        <div class="custom-dropdown-menu" id="batch-keywords-dropdown-menu" style="display: none; position: absolute; right: 0; top: 100%; background: #fff; border: 1px solid #dee2e6; border-radius: 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); min-width: 160px; z-index: 1000; margin-top: 4px;">
                            <a class="dropdown-item" href="#" id="batch-copy-keywords" style="display: block; padding: 0.5rem 1rem; color: #333; text-decoration: none; font-size: 0.875rem;">Copy keywords</a>
                            <a class="dropdown-item" href="#" id="batch-paste-keywords" style="display: block; padding: 0.5rem 1rem; color: #333; text-decoration: none; font-size: 0.875rem;">Paste keywords</a>
                            <div style="height: 1px; background: #dee2e6; margin: 0.25rem 0;"></div>
                            <a class="dropdown-item text-danger" href="#" id="batch-clear-keywords" style="display: block; padding: 0.5rem 1rem; color: #dc3545; text-decoration: none; font-size: 0.875rem;">Clear keywords</a>
                        </div>
                    </div>
                    <div class="keyword-tags mt-2" id="batch-keywords-display"></div>
                    <small class="text-muted">Minimum 7 keywords</small>
                </div>
                
                <!-- 5. Usage Purpose -->
                <div class="edit-form-group">
                    <label class="edit-form-label">Usage Purpose</label>
                    <div class="usage-options">
                        <div class="usage-option active" id="batch-usage-commercial-box">
                            <input type="radio" name="batch-usage" id="batch-usage-commercial" value="commercial" checked style="display: none;">
                            <label for="batch-usage-commercial">
                                <i class="ti ti-check"></i> Commercial
                            </label>
                        </div>
                        <div class="usage-option" id="batch-usage-editorial-box">
                            <input type="radio" name="batch-usage" id="batch-usage-editorial" value="editorial" style="display: none;">
                            <label for="batch-usage-editorial">
                                <span class="check-placeholder"></span> Editorial
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- 6. License/Releases -->
                <div class="edit-form-group">
                    <label class="edit-form-label">License</label>
                    <div class="releases-section">
                        <div class="release-option">
                            <input type="checkbox" id="batch-model-release" class="form-check-input">
                            <label for="batch-model-release" class="form-check-label">
                                Model release
                            </label>
                        </div>
                        <div class="release-option mt-2">
                            <input type="checkbox" id="batch-property-release" class="form-check-input">
                            <label for="batch-property-release" class="form-check-label">
                                Property release
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- 7. Other Options - Collapsible -->
                <div class="edit-form-group">
                    <div class="other-options-header" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #dee2e6;" onclick="this.parentElement.querySelector('.other-options-content').style.display = this.parentElement.querySelector('.other-options-content').style.display === 'none' ? 'block' : 'none'; this.querySelector('.toggle-icon').style.transform = this.parentElement.querySelector('.other-options-content').style.display === 'none' ? 'rotate(0deg)' : 'rotate(180deg)';">
                        <label class="edit-form-label" style="margin: 0; font-weight: 500;">Other Options (when needed)</label>
                        <i class="ti ti-chevron-up toggle-icon" style="transition: transform 0.3s; font-size: 1.2rem; color: #666;"></i>
                    </div>
                    <div class="other-options-content" style="display: none; padding: 1rem 0;">
                        <!-- Reference Number -->
                        <div class="other-option-item" style="margin-bottom: 1rem;">
                            <label class="edit-form-label" style="font-size: 0.875rem; color: #666; margin-bottom: 0.5rem; display: block;">Reference Number</label>
                            <input type="text" class="edit-form-control" id="batch-reference-number" placeholder="" style="border: none !important; border-bottom: 1px solid #dee2e6 !important; border-radius: 0 !important; padding: 0.5rem 0 !important; background: transparent !important; width: 100% !important; position: relative !important; z-index: 1 !important; pointer-events: auto !important;">
                        </div>
                        
                        <!-- Adult Content -->
                        <div class="other-option-item">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" id="batch-adult-content" class="form-check-input" style="margin: 0;">
                                <label for="batch-adult-content" class="form-check-label" style="margin: 0; font-size: 0.875rem; color: #333; cursor: pointer;">
                                    Adult content
                                </label>
                                <i class="ti ti-info-circle" style="font-size: 0.75rem; color: #6c757d; cursor: help;" title="Check if content is suitable for adults only"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons with Count -->
                <div class="edit-actions mt-4">
                    <button type="button" class="btn-save" id="batch-save">
                        Save (${selectedCount})
                    </button>
                    <button type="button" class="btn-submit" id="batch-submit">
                        Submit (${selectedCount})
                    </button>
                </div>
            </div>
        `;

        // Populate dropdowns
        this.populateDropdowns();
        
        // Setup batch edit listeners
        this.setupBatchEditListeners();
    }

    /**
     * Add pricing row
     */
    addPricingRow() {
        const pricingSection = document.getElementById('pricing-section');
        if (!pricingSection) return;

        // Get current pricing index
        const currentIndex = pricingSection.querySelectorAll('.pricing-item').length;

        const newRow = document.createElement('div');
        newRow.className = 'pricing-item mt-2';
        newRow.innerHTML = `
            <div class="row g-2">
                <div class="col-6">
                    <select class="form-control form-control-sm" name="resolution[]">
                        <option value="">Select resolution</option>
                    </select>
                </div>
                <div class="col-6">
                    <select class="form-control form-control-sm license-select" name="license[]">
                        <option value="0">Premium</option>
                        <option value="1">Free</option>
                    </select>
                </div>
                <div class="col-10">
                    <input type="number" class="form-control form-control-sm price-input" name="price[]" placeholder="Price (USD)" step="0.01" min="0">
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-sm btn-danger remove-pricing w-100" title="Remove">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
                <div class="col-12">
                    <input type="file" class="form-control form-control-sm" name="file[]" accept=".zip,.rar" data-pricing-index="${currentIndex}">
                    <small class="text-muted">Upload ZIP/RAR file</small>
                </div>
            </div>
        `;

        pricingSection.appendChild(newRow);

        // Populate resolutions for new row
        this.populateResolutions();

        // Add remove listener
        newRow.querySelector('.remove-pricing').addEventListener('click', () => {
            newRow.remove();
        });

        // Add license change listener
        const licenseSelect = newRow.querySelector('.license-select');
        const priceInput = newRow.querySelector('.price-input');
        
        licenseSelect.addEventListener('change', (e) => {
            if (e.target.value === '1') { // Free
                priceInput.value = '0';
                priceInput.disabled = true;
            } else { // Premium
                priceInput.disabled = false;
                if (priceInput.value === '0') {
                    priceInput.value = '';
                }
            }
        });
        
        // Add file input change listener to save to Map
        const fileInput = newRow.querySelector('input[name="file[]"]');
        if (fileInput && this.currentEditingFile) {
            fileInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const fileKey = `${this.currentEditingFile}_${currentIndex}`;
                    this.pricingFiles.set(fileKey, file);
                    
                    // Update display text
                    const smallText = fileInput.nextElementSibling;
                    if (smallText) {
                        smallText.textContent = `Selected: ${file.name}`;
                    }
                }
            });
        }
    }

    /**
     * Setup batch edit listeners
     */
    setupBatchEditListeners() {
        // Batch keywords dropdown menu
        const menuBtn = document.getElementById('batch-keywords-menu-btn');
        const dropdownMenu = document.getElementById('batch-keywords-dropdown-menu');
        
        if (menuBtn && dropdownMenu) {
            menuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isVisible = dropdownMenu.style.display === 'block';
                dropdownMenu.style.display = isVisible ? 'none' : 'block';
            });
            
            document.addEventListener('click', () => {
                dropdownMenu.style.display = 'none';
            });
            
            dropdownMenu.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }
        
        // Copy keywords
        const copyBtn = document.getElementById('batch-copy-keywords');
        if (copyBtn) {
            copyBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (dropdownMenu) dropdownMenu.style.display = 'none';
                // Collect all keywords from selected files
                const allKeywords = new Set();
                this.selectedFiles.forEach(fileId => {
                    const fileObj = this.files.find(f => f.id === fileId);
                    if (fileObj && fileObj.metadata.tags) {
                        fileObj.metadata.tags.forEach(tag => allKeywords.add(tag));
                    }
                });
                const keywordsText = Array.from(allKeywords).join(', ');
                navigator.clipboard.writeText(keywordsText).then(() => {
                    this.showToast('success', 'Keywords copied to clipboard');
                }).catch(() => {
                    this.showToast('error', 'Failed to copy keywords');
                });
            });
        }
        
        // Paste keywords
        const pasteBtn = document.getElementById('batch-paste-keywords');
        if (pasteBtn) {
            pasteBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (dropdownMenu) dropdownMenu.style.display = 'none';
                navigator.clipboard.readText().then(text => {
                    // Split by space only - each word is a keyword
                    const keywords = text.split(/\s+/).map(k => k.trim()).filter(k => k.length > 0);
                    // Add keywords to all selected files
                    this.selectedFiles.forEach(fileId => {
                        const fileObj = this.files.find(f => f.id === fileId);
                        if (fileObj) {
                            keywords.forEach(keyword => {
                                if (!fileObj.metadata.tags.includes(keyword)) {
                                    fileObj.metadata.tags.push(keyword);
                                }
                            });
                        }
                    });
                    this.showToast('success', `${keywords.length} keywords pasted to ${this.selectedFiles.length} files`);
                    // Display keywords in batch form
                    this.displayBatchKeywords(keywords);
                    // Re-render thumbnails to show updated keyword counts
                    this.renderThumbnails();
                }).catch(() => {
                    this.showToast('error', 'Failed to paste keywords');
                });
            });
        }
        
        // Clear keywords
        const clearBtn = document.getElementById('batch-clear-keywords');
        if (clearBtn) {
            clearBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (dropdownMenu) dropdownMenu.style.display = 'none';
                if (confirm('Are you sure you want to clear all keywords from selected files?')) {
                    this.selectedFiles.forEach(fileId => {
                        const fileObj = this.files.find(f => f.id === fileId);
                        if (fileObj) {
                            fileObj.metadata.tags = [];
                        }
                    });
                    this.showToast('success', 'All keywords cleared from selected files');
                    // Clear display
                    const displayContainer = document.getElementById('batch-keywords-display');
                    if (displayContainer) {
                        displayContainer.innerHTML = '';
                    }
                    // Re-render thumbnails to show updated keyword counts
                    this.renderThumbnails();
                }
            });
        }
        
        // Batch Save button
        const saveBtn = document.getElementById('batch-save');
        if (saveBtn) {
            saveBtn.addEventListener('click', () => {
                this.saveBatchEdit();
            });
        }

        // Batch Submit button
        const submitBtn = document.getElementById('batch-submit');
        if (submitBtn) {
            submitBtn.addEventListener('click', () => {
                this.submitBatch();
            });
        }

        // Description input counter
        const descriptionInput = document.getElementById('batch-description');
        const descriptionCounter = document.getElementById('batch-description-counter');
        if (descriptionInput && descriptionCounter) {
            descriptionInput.addEventListener('input', () => {
                const length = descriptionInput.value.length;
                descriptionCounter.textContent = `${length}/2048`;
            });
        }

        // Usage radio buttons
        const commercialBox = document.getElementById('batch-usage-commercial-box');
        const editorialBox = document.getElementById('batch-usage-editorial-box');
        const commercialRadio = document.getElementById('batch-usage-commercial');
        const editorialRadio = document.getElementById('batch-usage-editorial');
        
        if (commercialBox && editorialBox && commercialRadio && editorialRadio) {
            commercialBox.addEventListener('click', () => {
                commercialRadio.checked = true;
                commercialBox.classList.add('active');
                editorialBox.classList.remove('active');
            });
            
            editorialBox.addEventListener('click', () => {
                editorialRadio.checked = true;
                editorialBox.classList.add('active');
                commercialBox.classList.remove('active');
            });
        }

        // Model Release checkbox
        const modelReleaseCheckbox = document.getElementById('batch-model-release');
        if (modelReleaseCheckbox) {
            modelReleaseCheckbox.addEventListener('change', () => {
                // Handle model release change
                console.log('Model release:', modelReleaseCheckbox.checked);
            });
        }

        // Property Release checkbox
        const propertyReleaseCheckbox = document.getElementById('batch-property-release');
        if (propertyReleaseCheckbox) {
            propertyReleaseCheckbox.addEventListener('change', () => {
                // Handle property release change
                console.log('Property release:', propertyReleaseCheckbox.checked);
            });
        }

        // Populate category dropdowns
        const categorySelect = document.getElementById('batch-category');
        const category2Select = document.getElementById('batch-category-2');
        
        if (categorySelect && this.categories.length) {
            let html = '<option value="">Select primary category</option>';
            this.categories.forEach(cat => {
                html += `<option value="${cat.id}">${cat.name}</option>`;
            });
            categorySelect.innerHTML = html;
        }
        
        if (category2Select && this.categories.length) {
            let html = '<option value="">Select secondary category</option>';
            this.categories.forEach(cat => {
                html += `<option value="${cat.id}">${cat.name}</option>`;
            });
            category2Select.innerHTML = html;
        }

        // Keywords input handling
        const keywordInput = document.getElementById('batch-keyword-input');
        if (keywordInput) {
            keywordInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const keyword = keywordInput.value.trim();
                    if (keyword) {
                        // Add keyword to all selected files
                        this.selectedFiles.forEach(fileId => {
                            const fileObj = this.files.find(f => f.id === fileId);
                            if (fileObj) {
                                if (!fileObj.metadata.tags.includes(keyword)) {
                                    fileObj.metadata.tags.push(keyword);
                                }
                            }
                        });
                        keywordInput.value = '';
                        this.displayBatchKeywords([keyword]);
                        this.renderThumbnails();
                    }
                }
            });
        }

        // Adult Content checkbox
        const adultContentCheckbox = document.getElementById('batch-adult-content');
        if (adultContentCheckbox) {
            adultContentCheckbox.addEventListener('change', () => {
                // Handle adult content change
                console.log('Adult content:', adultContentCheckbox.checked);
            });
        }

        // Reference Number input
        const referenceNumberInput = document.getElementById('batch-reference-number');
        if (referenceNumberInput) {
            // Force enable input
            referenceNumberInput.removeAttribute('disabled');
            referenceNumberInput.removeAttribute('readonly');
            referenceNumberInput.style.pointerEvents = 'auto';
            referenceNumberInput.style.userSelect = 'text';
            
            referenceNumberInput.addEventListener('input', () => {
                // Handle reference number change
                console.log('Reference number:', referenceNumberInput.value);
            });
            
            // Test click handler
            referenceNumberInput.addEventListener('click', (e) => {
                console.log('Batch reference number input clicked');
                e.target.focus();
            });
        }
    }

    /**
     * Display batch keywords in the form
     */
    displayBatchKeywords(keywords) {
        const container = document.getElementById('batch-keywords-display');
        if (!container) return;
        
        // Clear existing
        container.innerHTML = '';
        
        // Add keyword tags
        keywords.forEach(keyword => {
            const tagEl = document.createElement('span');
            tagEl.className = 'keyword-tag';
            tagEl.innerHTML = `
                ${keyword}
                <button type="button" class="remove-keyword" data-keyword="${keyword}">&times;</button>
            `;
            
            tagEl.querySelector('.remove-keyword').addEventListener('click', () => {
                // Remove from all selected files
                this.selectedFiles.forEach(fileId => {
                    const fileObj = this.files.find(f => f.id === fileId);
                    if (fileObj && fileObj.metadata.tags) {
                        const index = fileObj.metadata.tags.indexOf(keyword);
                        if (index > -1) {
                            fileObj.metadata.tags.splice(index, 1);
                        }
                    }
                });
                // Remove tag element
                tagEl.remove();
                // Re-render thumbnails
                this.renderThumbnails();
            });
            
            container.appendChild(tagEl);
        });
    }

    /**
     * Save batch edit - apply changes to all selected files
     */
    saveBatchEdit() {
        const description = document.getElementById('batch-description')?.value.trim();
        const category = document.getElementById('batch-category')?.value;
        const category2 = document.getElementById('batch-category-2')?.value;
        const usage = document.querySelector('input[name="batch-usage"]:checked')?.value || 'commercial';
        const modelRelease = document.getElementById('batch-model-release')?.checked || false;
        const propertyRelease = document.getElementById('batch-property-release')?.checked || false;
        const adultContent = document.getElementById('batch-adult-content')?.checked || false;
        const referenceNumber = document.getElementById('batch-reference-number')?.value.trim();

        let updatedCount = 0;
        
        this.selectedFiles.forEach(fileId => {
            const fileObj = this.files.find(f => f.id === fileId);
            if (fileObj) {
                // Apply changes only if values are provided
                if (description) {
                    fileObj.metadata.description = description;
                }
                if (category) {
                    fileObj.metadata.category = category;
                }
                if (category2) {
                    fileObj.metadata.category2 = category2;
                }
                fileObj.metadata.usage = usage;
                fileObj.metadata.modelRelease = modelRelease;
                fileObj.metadata.propertyRelease = propertyRelease;
                fileObj.metadata.adultContent = adultContent;
                if (referenceNumber) {
                    fileObj.metadata.referenceNumber = referenceNumber;
                }
                
                updatedCount++;
            }
        });

        this.showToast('success', `Saved changes to ${updatedCount} files`);
        this.renderThumbnails();
        this.updateCounts();
    }

    /**
     * Submit batch - submit all selected files
     */
    async submitBatch() {
        // Save batch edit first to apply form values to all files
        this.saveBatchEdit();
        
        if (!confirm(`Submit ${this.selectedFiles.length} files?`)) {
            return;
        }

        // Add all files to upload queue
        this.selectedFiles.forEach(fileId => {
            const fileObj = this.files.find(f => f.id === fileId);
            if (fileObj) {
                this.addToUploadQueue(fileObj);
            }
        });

        let successCount = 0;
        let errorCount = 0;

        // Submit files one by one with delay to avoid race conditions
        for (const fileId of this.selectedFiles) {
            const fileObj = this.files.find(f => f.id === fileId);
            if (fileObj) {
                try {
                    // Update status to uploading
                    this.updateFileUploadStatus(fileObj.id, 'uploading');
                    
                    console.log('Submitting file:', fileObj.name);
                    console.log('File metadata:', fileObj.metadata);
                    
                    // Add small delay before starting upload to show modal
                    await new Promise(resolve => setTimeout(resolve, 300));
                    
                    await this.submitAsset(fileObj);
                    
                    // Update status to success
                    this.updateFileUploadStatus(fileObj.id, 'success');
                    successCount++;
                    
                    // Delay between submissions to show progress
                    await new Promise(resolve => setTimeout(resolve, 800));
                } catch (error) {
                    console.error('Error submitting file:', fileObj.name, error);
                    // Update status to error
                    this.updateFileUploadStatus(fileObj.id, 'error', error.message || 'Upload failed');
                    errorCount++;
                    
                    // Small delay before next file
                    await new Promise(resolve => setTimeout(resolve, 500));
                }
            }
        }
        
        if (errorCount > 0) {
            this.showToast('warning', `Submitted ${successCount} files, ${errorCount} failed`);
        } else {
            this.showToast('success', `Successfully submitted ${successCount} files`);
        }
        
        // Refresh the view
        this.renderThumbnails();
        this.updateCounts();
    }

    /**
     * Clear edit panel
     */
    clearEditPanel() {
        // Save current file metadata before clearing
        this.saveCurrentFileMetadata();
        
        const panel = document.getElementById('editPanel');
        if (!panel) return;

        // Return to empty state - just show message like Shutterstock
        panel.innerHTML = `
            <div class="edit-form-container">
                <div class="text-center py-5">
                    <i class="ti ti-click" style="font-size: 48px; color: #6c757d;"></i>
                    <h5 class="mt-3 mb-2">Select an item to add details</h5>
                    <p class="text-muted small mb-0">
                        Tip: Select multiple items by holding "Shift"<br>
                        or "Command/Control"
                    </p>
                </div>
            </div>
        `;

        this.currentEditingFile = null;
    }

    /**
     * Save draft
     */
    saveDraft(fileObj) {
        // Save current metadata first
        this.saveCurrentFileMetadata();
        
        // Validate required fields
        if (!fileObj.metadata.title) {
            this.showToast('error', 'Title is required');
            return;
        }

        fileObj.status = 'draft';
        this.showToast('success', 'Draft saved');
        this.renderThumbnails();
        this.updateCounts();
    }

    /**
     * Submit asset - Update status from "not submitted" to "pending"
     */
    async submitAsset(fileObj) {
        console.log('=== submitAsset called ===');
        console.log('File ID:', fileObj.id);
        console.log('File name:', fileObj.name);
        console.log('Has serverId:', !!fileObj.serverId);
        console.log('serverId value:', fileObj.serverId);
        console.log('Current status:', fileObj.status);
        
        // If file already uploaded to server (has serverId), just update status
        if (fileObj.serverId) {
            console.log('✅ File has serverId, calling updateAssetStatus()');
            return this.updateAssetStatus(fileObj);
        }
        
        // Otherwise, do full upload (legacy support)
        console.log('⚠️ File has NO serverId, calling uploadFullAsset()');
        return this.uploadFullAsset(fileObj);
    }
    
    /**
     * Update asset status from "not submitted" to "pending"
     */
    async updateAssetStatus(fileObj) {
        console.log('=== updateAssetStatus called ===');
        console.log('Asset ID:', fileObj.serverId);
        console.log('Title:', fileObj.metadata.title);
        
        // Only save metadata if this file is currently being edited
        if (this.currentEditingFile === fileObj.id) {
            this.saveCurrentFileMetadata();
        }
        
        // Validate
        if (!this.validateAsset(fileObj)) {
            throw new Error('Validation failed');
        }
        
        const isVideo = fileObj.type && fileObj.type.startsWith('video/');
        
        // Create FormData with metadata only
        const formData = new FormData();
        formData.append('asset_id', fileObj.serverId);
        formData.append('title', fileObj.metadata.title);
        formData.append('category', fileObj.metadata.category);
        
        if (fileObj.metadata.category2) {
            formData.append('category2', fileObj.metadata.category2);
        }
        
        // Only add file_type_id for images, not videos
        if (!isVideo) {
            // Map imageType to file_type_id
            const imageTypeToId = {
                'photo': 1,
                'vector': 2,
                'illustration': 3
            };
            const fileTypeId = imageTypeToId[fileObj.metadata.imageType] || 1;
            formData.append('file_type_id', fileTypeId);
        } else {
            // For videos, use a default file_type_id or skip it
            formData.append('file_type_id', 1); // Default to 1 for videos
        }
        
        formData.append('description', fileObj.metadata.description);
        formData.append('status', 'pending'); // Update to pending
        
        // Add video duration if available
        if (isVideo && fileObj.metadata.videoDuration) {
            formData.append('duration', fileObj.metadata.videoDuration);
        }
        
        // Add tags
        if (fileObj.metadata.tags && Array.isArray(fileObj.metadata.tags)) {
            fileObj.metadata.tags.forEach(tag => {
                formData.append('tags[]', tag);
            });
        }
        
        // Add colors
        if (fileObj.metadata.colors && fileObj.metadata.colors.length > 0) {
            fileObj.metadata.colors.forEach(color => {
                formData.append('colors[]', color);
            });
        }
        
        // Add extensions
        if (fileObj.metadata.extensions && fileObj.metadata.extensions.length > 0) {
            const extensions = fileObj.metadata.extensions.map(ext => {
                ext = ext.trim();
                if (ext && !ext.startsWith('.')) {
                    ext = '.' + ext;
                }
                return ext;
            }).filter(ext => ext && ext.length > 1);
            
            extensions.forEach(ext => {
                formData.append('extensions[]', ext);
            });
        }
        
        try {
            const response = await fetch('/user/asset/update-status', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: formData
            });
            
            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.message || 'Update failed');
            }
            
            const data = await response.json();
            fileObj.status = 'pending';
            
            return data;
        } catch (error) {
            console.error('Error updating asset:', error);
            throw error;
        }
    }
    
    /**
     * Upload full asset (legacy method for files without serverId)
     */
    async uploadFullAsset(fileObj) {
        console.log('=== uploadFullAsset called ===');
        console.log('File ID:', fileObj.id);
        console.log('File name:', fileObj.name);
        console.log('This will upload the file AGAIN to the server');
        
        // Only save metadata if this file is currently being edited
        // Don't save if we're in batch mode, as metadata was already saved
        if (this.currentEditingFile === fileObj.id) {
            this.saveCurrentFileMetadata();
        }
        
        // Debug: Log metadata before validation
        console.log('=== SUBMITTING FILE ===');
        console.log('File:', fileObj.name);
        console.log('Metadata:', JSON.parse(JSON.stringify(fileObj.metadata)));
        
        // Validate
        if (!this.validateAsset(fileObj)) {
            return;
        }

        // Map imageType to file_type_id
        const imageTypeToId = {
            'photo': 1,
            'vector': 2,
            'illustration': 3
        };
        const fileTypeId = imageTypeToId[fileObj.metadata.imageType] || 1; // Default to 1 (photo)

        // Create FormData
        const formData = new FormData();
        formData.append('photo', fileObj.file);
        formData.append('title', fileObj.metadata.title);
        formData.append('category', fileObj.metadata.category);
        
        // Add category2 if exists
        if (fileObj.metadata.category2) {
            formData.append('category2', fileObj.metadata.category2);
        }
        
        formData.append('file_type_id', fileTypeId);
        formData.append('description', fileObj.metadata.description);
        formData.append('type', fileObj.type.startsWith('video/') ? '2' : '1');

        // Add tags
        console.log('Adding tags:', fileObj.metadata.tags);
        console.log('Tags type:', typeof fileObj.metadata.tags);
        console.log('Tags is array:', Array.isArray(fileObj.metadata.tags));
        
        if (fileObj.metadata.tags && Array.isArray(fileObj.metadata.tags)) {
            fileObj.metadata.tags.forEach(tag => {
                formData.append('tags[]', tag);
                console.log('Appended tag:', tag);
            });
        } else {
            console.error('❌ Tags is not an array or undefined!', fileObj.metadata.tags);
        }

        // Add colors from metadata (not from DOM, because file might not be currently editing)
        console.log('Adding colors:', fileObj.metadata.colors);
        if (fileObj.metadata.colors && fileObj.metadata.colors.length > 0) {
            fileObj.metadata.colors.forEach(color => {
                formData.append('colors[]', color);
            });
        }

        // Add extensions from metadata (not from DOM)
        console.log('Adding extensions:', fileObj.metadata.extensions);
        if (fileObj.metadata.extensions && fileObj.metadata.extensions.length > 0) {
            const extensions = fileObj.metadata.extensions.map(ext => {
                ext = ext.trim();
                // Add dot if missing
                if (ext && !ext.startsWith('.')) {
                    ext = '.' + ext;
                }
                return ext;
            }).filter(ext => ext && ext.length > 1);
            
            console.log('Processed extensions:', extensions);
            extensions.forEach(ext => {
                formData.append('extensions[]', ext);
            });
        }

        // Add pricing data from metadata or DOM
        // First try to get from DOM (if currently editing this file)
        const resolutions = document.querySelectorAll('select[name="resolution[]"]');
        const licenses = document.querySelectorAll('select[name="license[]"]');
        const prices = document.querySelectorAll('input[name="price[]"]');
        const fileInputs = document.querySelectorAll('input[name="file[]"]');

        let hasPricingFromDOM = false;
        resolutions.forEach((res, index) => {
            if (res.value) {
                hasPricingFromDOM = true;
                const isFree = licenses[index].value;
                const price = isFree === '1' ? 0 : (prices[index].value || 0);
                
                formData.append('resolution[]', res.value);
                formData.append('is_free[]', isFree);
                formData.append('price[]', price);
                formData.append('status[]', 1);

                // Get file from Map
                const fileKey = `${fileObj.id}_${index}`;
                const savedFile = this.pricingFiles.get(fileKey);
                
                if (savedFile) {
                    formData.append('file[]', savedFile);
                } else if (fileInputs[index] && fileInputs[index].files[0]) {
                    formData.append('file[]', fileInputs[index].files[0]);
                }
            }
        });
        
        // If no pricing from DOM, use metadata or add default
        if (!hasPricingFromDOM) {
            if (fileObj.metadata.pricing && fileObj.metadata.pricing.length > 0) {
                // Use pricing from metadata
                fileObj.metadata.pricing.forEach((pricingData, index) => {
                    if (pricingData.resolution) {
                        formData.append('resolution[]', pricingData.resolution);
                        formData.append('is_free[]', pricingData.license || '0');
                        formData.append('price[]', pricingData.price || '0');
                        formData.append('status[]', 1);
                        
                        // Get file from Map
                        const fileKey = `${fileObj.id}_${index}`;
                        const savedFile = this.pricingFiles.get(fileKey);
                        if (savedFile) {
                            formData.append('file[]', savedFile);
                        }
                    }
                });
            } else {
                // Add default pricing if none exists
                console.warn('No pricing data found, adding default pricing');
                formData.append('resolution[]', '1920x1080');
                formData.append('is_free[]', '1'); // Free
                formData.append('price[]', '0');
                formData.append('status[]', 1);
            }
        }

        try {
            // Show progress
            fileObj.uploadProgress = 0;
            fileObj.status = 'uploading';
            this.renderThumbnails();

            // Debug: Log what we're sending
            console.log('Submitting asset:', {
                title: fileObj.metadata.title,
                category: fileObj.metadata.category,
                fileType: fileObj.metadata.fileType,
                type: fileObj.type.startsWith('video/') ? '2' : '1',
                tags: fileObj.metadata.tags,
                extensions: fileObj.metadata.extensions,
                colors: fileObj.metadata.colors,
                resolutionCount: resolutions.length
            });
            
            // Debug: Log FormData contents
            console.log('FormData contents:');
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }

            // Upload
            const response = await this.uploadFile(formData, (progress) => {
                fileObj.uploadProgress = progress;
            });

            console.log('Upload response:', response);

            if (response.success) {
                // Use status from server response
                // 0 = pending, 1 = approved
                if (response.data && response.data.status !== undefined) {
                    fileObj.status = response.data.status === 1 ? 'approved' : 'pending';
                } else {
                    fileObj.status = 'pending';
                }
                
                console.log('File status updated:', fileObj.id, fileObj.status);
                
                const statusMsg = fileObj.status === 'approved' 
                    ? 'Asset submitted and approved successfully!' 
                    : 'Asset submitted successfully!';
                    
                this.showToast('success', statusMsg);
                
                // Auto-switch to the appropriate tab and reload data
                const targetTab = fileObj.status === 'approved' ? 'marketplace' : 'pending';
                const tabButton = document.querySelector(`[data-bs-target="#${targetTab}"]`);
                if (tabButton) {
                    const tab = new bootstrap.Tab(tabButton);
                    
                    // Listen for tab shown event, then reload data from server
                    tabButton.addEventListener('shown.bs.tab', async () => {
                        await this.loadAssetsFromServer(targetTab);
                        this.renderThumbnails();
                        this.updateCounts();
                    }, { once: true });
                    
                    tab.show();
                } else {
                    // Fallback if tab button not found
                    this.renderThumbnails();
                    this.updateCounts();
                }
            } else {
                fileObj.status = 'draft';
                const errorMsg = response.message || 'Upload failed';
                const errors = response.errors ? '\n' + JSON.stringify(response.errors, null, 2) : '';
                this.showToast('error', errorMsg + errors);
                console.error('Upload failed:', response);
            }
        } catch (error) {
            fileObj.status = 'draft';
            this.showToast('error', 'Upload failed: ' + error.message);
            console.error('Upload exception:', error);
        }

        this.renderThumbnails();
        this.updateCounts();
    }

    /**
     * Validate asset
     */
    validateAsset(fileObj) {
        console.log('Validating asset:', fileObj);
        console.log('Tags:', fileObj.metadata.tags);
        console.log('Tags count:', fileObj.metadata.tags ? fileObj.metadata.tags.length : 0);
        
        if (!fileObj.metadata.title) {
            this.showToast('error', 'Title is required');
            return false;
        }

        if (!fileObj.metadata.description || fileObj.metadata.description.length < 5) {
            this.showToast('error', 'Description is required (minimum 5 characters)');
            return false;
        }

        if (!fileObj.metadata.category) {
            this.showToast('error', 'Category is required');
            return false;
        }

        if (!fileObj.metadata.tags || fileObj.metadata.tags.length < 7) {
            this.showToast('error', `At least 7 keywords are required (current: ${fileObj.metadata.tags ? fileObj.metadata.tags.length : 0})`);
            return false;
        }

        // Auto-add extension if not exists
        if (!fileObj.metadata.extensions || fileObj.metadata.extensions.length === 0) {
            const extension = fileObj.name.split('.').pop().toLowerCase();
            fileObj.metadata.extensions = ['.' + extension];
        }

        return true;
    }

    /**
     * Upload file with progress
     */
    uploadFile(formData, onProgress) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();

            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    const progress = (e.loaded / e.total) * 100;
                    onProgress(progress);
                }
            });

            xhr.addEventListener('load', () => {
                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        resolve(response);
                    } catch (e) {
                        console.error('Parse error:', e, 'Response:', xhr.responseText);
                        reject(new Error('Invalid response from server'));
                    }
                } else {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        console.error('Upload failed:', xhr.status, response);
                        
                        // Format error message with validation errors if present
                        let errorMsg = response.message || `Upload failed with status ${xhr.status}`;
                        if (response.errors) {
                            const errorList = Object.entries(response.errors)
                                .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
                                .join('\n');
                            errorMsg += '\n\nValidation errors:\n' + errorList;
                        }
                        
                        reject(new Error(errorMsg));
                    } catch (e) {
                        console.error('Parse error:', e, 'Response:', xhr.responseText);
                        reject(new Error(`Upload failed with status ${xhr.status}: ${xhr.responseText.substring(0, 200)}`));
                    }
                }
            });

            xhr.addEventListener('error', () => {
                reject(new Error('Network error'));
            });

            xhr.open('POST', '/user/asset/bulk-store');
            
            // Get CSRF token from meta tag or form
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content 
                           || document.querySelector('input[name="_token"]')?.value
                           || '';
            
            if (csrfToken) {
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            }
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            
            xhr.send(formData);
        });
    }

    /**
     * Update counts
     */
    updateCounts() {
        const draftCount = this.files.filter(f => f.status === 'draft').length;
        const pendingCount = this.files.filter(f => f.status === 'pending').length;
        const reviewedCount = this.files.filter(f => f.status === 'approved' || f.status === 'rejected').length;
        const approvedCount = this.files.filter(f => f.status === 'approved').length;

        document.getElementById('not-submitted-count').textContent = `(${draftCount})`;
        document.getElementById('pending-count').textContent = `(${pendingCount})`;
        document.getElementById('recent-count').textContent = `(${reviewedCount})`;
        document.getElementById('marketplace-count').textContent = `(${approvedCount})`;

        // Update filter counts
        this.updateFilterCounts();
    }

    /**
     * Update filter counts
     */
    updateFilterCounts() {
        // Get current tab
        const currentTab = document.querySelector('.bulk-upload-tabs .nav-link.active');
        const tabId = currentTab ? currentTab.getAttribute('data-bs-target').replace('#', '') : 'not-submitted';
        
        // Filter files by current tab first
        let tabFiles = this.files;
        if (tabId === 'pending') {
            tabFiles = this.files.filter(f => f.status === 'pending');
        } else if (tabId === 'recent-review') {
            tabFiles = this.files.filter(f => f.status === 'approved' || f.status === 'rejected');
        } else if (tabId === 'marketplace') {
            tabFiles = this.files.filter(f => f.status === 'approved');
        } else {
            tabFiles = this.files.filter(f => f.status === 'draft');
        }
        
        // Count all, images and videos in current tab only
        const allCount = tabFiles.length;
        const imageCount = tabFiles.filter(f => f.type.startsWith('image/')).length;
        const videoCount = tabFiles.filter(f => f.type.startsWith('video/')).length;

        const allCountEl = document.getElementById('all-count');
        const imageCountEl = document.getElementById('image-count');
        const videoCountEl = document.getElementById('video-count');

        if (allCountEl) allCountEl.textContent = allCount;
        if (imageCountEl) imageCountEl.textContent = imageCount;
        if (videoCountEl) videoCountEl.textContent = videoCount;
        
        // Hide/show Upload and Upload CSV buttons based on not-submitted (draft) count
        const draftCount = this.files.filter(f => f.status === 'draft').length;
        const uploadBtn = document.getElementById('browseFiles');
        const uploadCsvBtn = document.getElementById('uploadCsvBtn');
        if (uploadBtn) {
            if (draftCount === 0) {
                uploadBtn.style.setProperty('display', 'none', 'important');
            } else {
                uploadBtn.style.removeProperty('display');
                uploadBtn.style.setProperty('display', 'inline-flex', 'important');
            }
        }
        if (uploadCsvBtn) {
            if (draftCount === 0) {
                uploadCsvBtn.style.setProperty('display', 'none', 'important');
            } else {
                uploadCsvBtn.style.removeProperty('display');
                uploadCsvBtn.style.setProperty('display', 'inline-flex', 'important');
            }
        }
    }

    /**
     * Load metadata (categories, colors, etc)
     */
    async loadMetadata() {
        try {
            console.log('Loading metadata from /user/asset/metadata...');
            const response = await fetch('/user/asset/metadata', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            console.log('Metadata response status:', response.status);
            
            if (response.ok) {
                const data = await response.json();
                console.log('Metadata response data:', data);
                
                if (data.success) {
                    this.categories = data.data.categories || [];
                    this.colors = data.data.colors || [];
                    this.fileTypes = data.data.fileTypes || [];
                    this.tags = data.data.tags || [];
                    this.resolutions = data.data.resolutions || [];

                    // Populate dropdowns
                    this.populateDropdowns();
                    
                    console.log('Metadata loaded successfully:', {
                        categories: this.categories.length,
                        colors: this.colors.length,
                        fileTypes: this.fileTypes.length,
                        resolutions: this.resolutions.length
                    });
                    
                    if (this.categories.length > 0) {
                        console.log('First 3 categories:', this.categories.slice(0, 3));
                    } else {
                        console.warn('WARNING: No categories loaded!');
                    }
                } else {
                    console.error('Metadata API returned success=false:', data);
                }
            } else {
                const errorText = await response.text();
                console.error('Metadata API failed:', response.status, response.statusText, errorText);
            }
        } catch (error) {
            console.error('Failed to load metadata:', error);
        }
        
        // Load existing assets from server
        await this.loadExistingAssets();
    }
    
    /**
     * Load existing assets from server
     */
    async loadExistingAssets() {
        console.log('Loading existing assets from server...');
        
        try {
            const response = await fetch('/user/asset/list', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            console.log('List API response status:', response.status);

            if (response.ok) {
                const data = await response.json();
                console.log('List API response data:', data);
                
                if (data.success && data.data) {
                    console.log('Processing', data.data.length, 'assets from server');
                    
                    // Convert server assets to file objects
                    data.data.forEach(asset => {
                        // Map status correctly: 3=draft, 0=pending, 1=approved, 2=rejected
                        let status = 'draft';
                        if (asset.status == 0) status = 'pending';
                        else if (asset.status == 1) status = 'approved';
                        else if (asset.status == 2) status = 'rejected';
                        // status == 3 or anything else → 'draft' (not submitted)
                        
                        // Build thumbnail URL
                        // IMPORTANT: do not fallback to `/user/asset/{id}` because that route doesn't exist (causes 404)
                        let thumbnailUrl = asset.thumb_url || '/assets/images/placeholder.png';
                        if (!asset.thumb_url && asset.image) {
                            // Construct URL from image path
                            thumbnailUrl = asset.image.startsWith('http') ? asset.image : `/assets/images/asset/${asset.image}`;
                        }
                        
                        const fileObj = {
                            id: 'server_' + asset.id,
                            serverId: asset.id,
                            name: asset.title,
                            type: asset.type === 1 ? 'image/jpeg' : 'video/mp4',
                            status: status,
                            thumbnail: thumbnailUrl,
                            fileUrl: asset.video_url || null,
                            metadata: {
                                title: asset.title,
                                category: asset.category_id,
                                fileType: asset.file_type_id,
                                colors: Array.isArray(asset.colors) ? asset.colors : (asset.colors ? JSON.parse(asset.colors) : []),
                                extensions: Array.isArray(asset.extensions) ? asset.extensions : (asset.extensions ? JSON.parse(asset.extensions) : []),
                                tags: Array.isArray(asset.tags) ? asset.tags : (asset.tags ? JSON.parse(asset.tags) : []),
                                description: asset.description || ''
                            },
                            uploadProgress: 100,
                            fromServer: true
                        };
                        
                        this.files.push(fileObj);
                    });
                    
                    console.log('✅ Loaded existing assets:', this.files.length);
                    this.renderThumbnails();
                    this.updateCounts();
                    this.toggleFilterBar(); // Update filter bar visibility after loading
                } else {
                    console.warn('List API returned no data or success=false');
                }
            } else {
                console.error('List API failed with status:', response.status);
                const text = await response.text();
                console.error('Response:', text);
            }
        } catch (error) {
            console.error('❌ Failed to load existing assets:', error);
        }
    }

    /**
     * Populate dropdowns with loaded data
     */
    populateDropdowns() {
        console.log('populateDropdowns called, categories count:', this.categories.length);
        
        // Category dropdown (both default and edit forms)
        const categorySelects = [
            document.getElementById('edit-category'),
            document.getElementById('edit-category-2'),
            document.getElementById('default-category')
        ];
        
        console.log('Category select elements found:', categorySelects.filter(el => el !== null).length);
        
        categorySelects.forEach((categorySelect, index) => {
            if (categorySelect && this.categories.length) {
                let html = '<option value="">Select one</option>';
                this.categories.forEach(cat => {
                    html += `<option value="${cat.id}">${cat.name}</option>`;
                });
                categorySelect.innerHTML = html;
                console.log(`Populated category select #${index} with ${this.categories.length} options`);
            } else if (categorySelect && !this.categories.length) {
                console.warn(`Category select #${index} found but no categories available`);
            }
        });
    }

    /**
     * Show toast notification
     */
    showToast(type, message) {
        // Use existing toast system
        if (typeof showToasts === 'function') {
            showToasts(type, message);
        } else {
            alert(message);
        }
    }
    
    /**
     * Show upload progress modal
     */
    showUploadModal() {
        const modal = document.getElementById('uploadProgressModal');
        if (modal) {
            modal.style.display = 'block';
            this.uploadModalMinimized = false;
            document.getElementById('uploadToggleIcon').className = 'ti ti-chevron-down';
        }
    }
    
    /**
     * Hide upload progress modal
     */
    hideUploadModal() {
        const modal = document.getElementById('uploadProgressModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }
    
    /**
     * Close upload progress modal
     */
    closeUploadModal() {
        this.hideUploadModal();
        this.uploadQueue = [];
        this.uploadingFiles = [];
    }
    
    /**
     * Toggle upload modal minimize/maximize
     */
    toggleUploadModal() {
        const modal = document.getElementById('uploadProgressModal');
        const icon = document.getElementById('uploadToggleIcon');
        
        if (!modal) return;
        
        this.uploadModalMinimized = !this.uploadModalMinimized;
        
        if (this.uploadModalMinimized) {
            modal.classList.add('minimized');
            icon.className = 'ti ti-chevron-up';
        } else {
            modal.classList.remove('minimized');
            icon.className = 'ti ti-chevron-down';
        }
    }
    
    /**
     * Add file to upload queue
     */
    addToUploadQueue(fileObj) {
        this.uploadQueue.push({
            id: fileObj.id,
            name: fileObj.name,
            thumbnail: fileObj.thumbnail,
            status: 'queued', // queued, uploading, success, error
            progress: 0,
            error: null
        });
        this.updateUploadModal();
    }
    
    /**
     * Update upload modal UI
     */
    updateUploadModal() {
        const modal = document.getElementById('uploadProgressModal');
        const body = document.getElementById('uploadProgressBody');
        const totalCount = document.getElementById('uploadTotalCount');
        const completedCount = document.getElementById('uploadCompletedCount');
        const overallBar = document.getElementById('uploadOverallBar');
        
        if (!modal || !body) return;
        
        // Show modal if there are files in queue
        if (this.uploadQueue.length > 0) {
            this.showUploadModal();
        }
        
        // Update counts
        totalCount.textContent = this.uploadQueue.length;
        
        const completed = this.uploadQueue.filter(f => f.status === 'success' || f.status === 'error').length;
        const percentage = this.uploadQueue.length > 0 ? Math.round((completed / this.uploadQueue.length) * 100) : 0;
        completedCount.textContent = percentage;
        overallBar.style.width = percentage + '%';
        
        // Render file items
        body.innerHTML = '';
        this.uploadQueue.forEach(file => {
            const item = document.createElement('div');
            item.className = 'upload-file-item';
            item.innerHTML = `
                <div class="upload-file-info">
                    <p class="upload-file-name">${file.name}</p>
                    <div class="upload-file-status ${file.status}">
                        ${this.getUploadStatusHTML(file)}
                    </div>
                </div>
                <div class="upload-file-action">
                    ${file.status === 'queued' || file.status === 'uploading' ? 
                        `<button class="upload-cancel-btn" onclick="window.bulkUploadManager.cancelUpload('${file.id}')">Cancel</button>` : 
                        ''}
                </div>
            `;
            body.appendChild(item);
        });
        
        // Auto-close when all done - wait 5 seconds instead of 3
        if (completed === this.uploadQueue.length && this.uploadQueue.length > 0) {
            setTimeout(() => {
                this.hideUploadModal();
                this.uploadQueue = [];
            }, 5000); // Changed from 3000 to 5000ms
        }
    }
    
    /**
     * Get upload status HTML
     */
    getUploadStatusHTML(file) {
        switch (file.status) {
            case 'queued':
                return 'Upload queued.';
            case 'uploading':
                return '<span class="upload-spinner"></span> Uploading';
            case 'success':
                return '<i class="ti ti-check upload-success-icon"></i> Upload complete';
            case 'error':
                return `<i class="ti ti-x upload-error-icon"></i> ${file.error || 'Upload failed'}`;
            default:
                return '';
        }
    }
    
    /**
     * Update file upload status
     */
    updateFileUploadStatus(fileId, status, error = null) {
        const file = this.uploadQueue.find(f => f.id === fileId);
        if (file) {
            file.status = status;
            file.error = error;
            this.updateUploadModal();
        }
    }
    
    /**
     * Cancel upload
     */
    cancelUpload(fileId) {
        const index = this.uploadQueue.findIndex(f => f.id === fileId);
        if (index > -1) {
            this.uploadQueue.splice(index, 1);
            this.updateUploadModal();
        }
    }
    
    /**
     * Load assets from server API
     */
    async loadAssetsFromServer(tab = 'pending') {
        try {
            console.log('Loading assets from server for tab:', tab);
            
            // Map tab to status
            let status = null;
            if (tab === 'pending') {
                status = 0; // Pending
            } else if (tab === 'marketplace') {
                status = 1; // Approved
            }
            
            // Call API
            const url = status !== null 
                ? `/user/asset/list?status=${status}`
                : '/user/asset/list';
                
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error('Failed to load assets');
            }
            
            const data = await response.json();
            console.log('Loaded assets:', data);
            
            if (data.success && data.data) {
                // Convert server assets to file objects
                const serverAssets = data.data.map(asset => ({
                    id: 'server_' + asset.id,
                    serverId: asset.id,
                    name: asset.title,
                    type: asset.type === '2' ? 'video/mp4' : 'image/jpeg',
                    status: asset.status == 3 ? 'draft' : (asset.status == 0 ? 'pending' : (asset.status == 1 ? 'approved' : 'rejected')),
                    thumbnail: asset.thumb_url,
                    metadata: {
                        title: asset.title,
                        category: asset.category_id,
                        fileType: asset.file_type_id,
                        tags: asset.tags || [],
                        colors: asset.colors || [],
                        extensions: asset.extensions || [],
                        description: asset.description || ''
                    }
                }));
                
                // Remove old server assets from this.files
                this.files = this.files.filter(f => !f.id.startsWith('server_'));
                
                // Add new server assets
                this.files.push(...serverAssets);
                
                console.log('Total files after loading:', this.files.length);
            }
        } catch (error) {
            console.error('Error loading assets from server:', error);
            this.showToast('error', 'Failed to load assets: ' + error.message);
        }
    }
    
    /**
     * Process CSV file and apply metadata to assets
     */
    async processCsvFile(file) {
        const formData = new FormData();
        formData.append('csv_file', file);
        formData.append('_token', document.querySelector('input[name="_token"]').value);

        // Show loading
        const processCsvBtn = document.getElementById('processCsvBtn');
        const originalText = processCsvBtn.textContent;
        processCsvBtn.disabled = true;
        processCsvBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

        try {
            const response = await fetch('/user/asset/process-csv', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {
                // Close modal
                const csvModal = bootstrap.Modal.getInstance(document.getElementById('csvUploadModal'));
                if (csvModal) {
                    csvModal.hide();
                }

                // Show success message
                this.showToast('success', data.message);

                // Reload assets to show updated metadata
                await this.loadExistingAssets();

                // Show errors if any
                if (data.errors && data.errors.length > 0) {
                    console.warn('CSV Processing Errors:', data.errors);
                    
                    // Show first few errors to user
                    if (data.errors.length <= 3) {
                        data.errors.forEach(error => {
                            this.showToast('warning', error);
                        });
                    } else {
                        this.showToast('warning', ` errors occurred. Check console for details.`);
                    }
                }
            } else {
                this.showToast('error', data.message || 'Failed to process CSV');
            }
        } catch (error) {
            console.error('CSV Processing Error:', error);
            this.showToast('error', 'An error occurred while processing CSV');
        } finally {
            processCsvBtn.disabled = false;
            processCsvBtn.textContent = originalText;
            
            // Reset file input
            const csvFileInput = document.getElementById('csvFileInput');
            const csvFileName = document.getElementById('csvFileName');
            if (csvFileInput) csvFileInput.value = '';
            if (csvFileName) csvFileName.textContent = '';
        }
    }
    
    /**
     * Show/hide bulk selection toolbar
     */
    updateBulkToolbar() {
        const toolbar = document.getElementById('bulkSelectionToolbar');
        const selectedCount = this.selectedFiles.length;
        const totalCount = this.files.length;
        
        if (selectedCount > 0) {
            // Show toolbar with animation
            toolbar.style.display = 'flex';
            
            // Force reflow to trigger animation
            void toolbar.offsetHeight;
            
            // Add show class for animation
            toolbar.classList.add('show');
            
            const countEl = document.getElementById('toolbarSelectionCount');
            countEl.textContent = `Selected ${selectedCount} of ${totalCount}`;
            
            // Update carousel
            this.updateCarousel();
        } else {
            toolbar.classList.remove('show');
            toolbar.style.display = 'none';
        }
    }
    
    /**
     * Update thumbnail carousel
     */
    updateCarousel() {
        const carousel = document.getElementById('thumbnailCarousel');
        carousel.innerHTML = '';
        
        this.selectedFiles.forEach(fileId => {
            const fileObj = this.files.find(f => f.id === fileId);
            if (!fileObj) return;
            
            const isVideo = fileObj.type && fileObj.type.startsWith('video/');
            const thumbnail = fileObj.thumbnail || fileObj.fileUrl;
            
            const div = document.createElement('div');
            div.className = 'carousel-thumbnail';
            div.dataset.fileId = fileId;
            
            if (isVideo) {
                div.innerHTML = `
                    <video src="${thumbnail}" muted></video>
                    <button class="remove-btn" data-file-id="${fileId}">
                        <i class="ti ti-x"></i>
                    </button>
                `;
            } else {
                div.innerHTML = `
                    <img src="${thumbnail}" alt="${fileObj.name}">
                    <button class="remove-btn" data-file-id="${fileId}">
                        <i class="ti ti-x"></i>
                    </button>
                `;
            }
            
            carousel.appendChild(div);
        });
        
        // Update carousel navigation
        setTimeout(() => this.updateCarouselNav(), 100);
    }
    
    /**
     * Update carousel navigation buttons
     */
    updateCarouselNav() {
        const carousel = document.getElementById('thumbnailCarousel');
        const prevBtn = document.getElementById('carouselPrev');
        const nextBtn = document.getElementById('carouselNext');
        
        if (!carousel || !prevBtn || !nextBtn) return;
        
        const canScrollLeft = carousel.scrollLeft > 0;
        const canScrollRight = carousel.scrollLeft < (carousel.scrollWidth - carousel.clientWidth - 1);
        
        prevBtn.disabled = !canScrollLeft;
        nextBtn.disabled = !canScrollRight;
    }
    
    /**
     * Bulk submit selected assets
     */
    async bulkSubmit() {
        if (this.selectedFiles.length === 0) {
            this.showToast('error', 'No assets selected');
            return;
        }
        
        // Validate all selected assets
        const invalidFiles = [];
        this.selectedFiles.forEach(fileId => {
            const fileObj = this.files.find(f => f.id === fileId);
            if (fileObj && !this.validateAsset(fileObj)) {
                invalidFiles.push(fileObj);
            }
        });
        
        if (invalidFiles.length > 0) {
            this.showToast('error', `${invalidFiles.length} asset(s) have incomplete information. Please complete all required fields.`);
            return;
        }
        
        // Confirm submission
        if (!confirm(`Submit ${this.selectedFiles.length} asset(s)?`)) {
            return;
        }
        
        // Submit each asset
        let successCount = 0;
        let errorCount = 0;
        
        for (const fileId of this.selectedFiles) {
            const fileObj = this.files.find(f => f.id === fileId);
            if (!fileObj) continue;
            
            try {
                await this.submitAsset(fileObj);
                successCount++;
            } catch (error) {
                console.error('Submit error:', error);
                errorCount++;
            }
        }
        
        // Show result
        if (successCount > 0) {
            this.showToast('success', `${successCount} asset(s) submitted successfully`);
        }
        if (errorCount > 0) {
            this.showToast('error', `${errorCount} asset(s) failed to submit`);
        }
        
        // Clear selection and refresh
        this.selectedFiles = [];
        this.updateBulkToolbar();
        this.renderThumbnails();
    }
    
    /**
     * Bulk delete selected assets
     */
    bulkDelete() {
        if (this.selectedFiles.length === 0) {
            this.showToast('error', 'No assets selected');
            return;
        }
        
        // Store selected files for deletion
        this.pendingBulkDeleteFiles = [...this.selectedFiles];
        
        // Update modal message
        const modal = document.getElementById('deleteConfirmModal');
        const message = modal.querySelector('.modal-body p');
        message.textContent = `${this.pendingBulkDeleteFiles.length} item(s) will be deleted. This action cannot be undone and any uploaded assets will be removed from the library.`;
        
        // Show modal
        const deleteModal = new bootstrap.Modal(modal);
        deleteModal.show();
    }
    
    /**
     * Confirm bulk delete
     */
    async confirmBulkDelete() {
        if (!this.pendingBulkDeleteFiles || this.pendingBulkDeleteFiles.length === 0) return;
        
        const filesToDelete = [...this.pendingBulkDeleteFiles];
        this.pendingBulkDeleteFiles = null;
        
        // Hide modal
        const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
        if (deleteModal) deleteModal.hide();
        
        // Delete each file
        let successCount = 0;
        let errorCount = 0;
        let hasServerDelete = false;
        
        for (const fileId of filesToDelete) {
            try {
                if (fileId.startsWith('server_')) {
                    hasServerDelete = true;
                    const realId = fileId.replace('server_', '');
                    const response = await $.ajax({
                        url: '/user/asset/bulk-delete',
                        method: 'POST',
                        data: {
                            id: realId,
                            _token: $('input[name="_token"]').val()
                        }
                    });
                    
                    if (response.success) {
                        this.removeFileFromState(fileId);
                        successCount++;
                    } else {
                        errorCount++;
                    }
                } else {
                    this.removeFileFromState(fileId);
                    successCount++;
                }
            } catch (error) {
                console.error('Delete error:', error);
                errorCount++;
            }
        }
        
        // Show result
        if (successCount > 0) {
            this.showToast('success', `${successCount} asset(s) deleted successfully`);
        }
        if (errorCount > 0) {
            this.showToast('error', `${errorCount} asset(s) failed to delete`);
        }
        
        // Only reload if we had server deletes (to refresh from database)
        if (hasServerDelete && successCount > 0) {
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            // For local files only, just clear selection and refresh UI
            this.selectedFiles = [];
            this.updateBulkToolbar();
            this.renderThumbnails();
        }
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('browseFiles')) {
        window.bulkUploadManager = new BulkUploadManager();
    }
});

/* CSS cho releases section và other options */
const additionalCSS = `
<style>
.releases-section {
    margin-top: 0.5rem;
}

.release-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.release-option .form-check-input {
    margin: 0;
}

.release-option .form-check-label {
    margin: 0;
    font-size: 0.875rem;
    color: #333;
    cursor: pointer;
}

.other-options-header {
    border-bottom: 1px solid #dee2e6;
    margin-bottom: 0;
    background-color: #f8f9fa;
    border-radius: 4px 4px 0 0;
    padding: 0.75rem 1rem !important;
}

.other-options-header:hover {
    background-color: #e9ecef;
}

.other-options-content {
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 4px 4px;
    background-color: #fff;
    padding: 1rem !important;
    position: relative !important;
    z-index: 1 !important;
}

.other-option-item {
    margin-bottom: 1rem;
    position: relative !important;
    z-index: 1 !important;
}

.other-option-item:last-child {
    margin-bottom: 0;
}

.other-option-item input[type="text"] {
    width: 100% !important;
    border: none !important;
    border-bottom: 1px solid #dee2e6 !important;
    border-radius: 0 !important;
    padding: 0.5rem 0 !important;
    background: transparent !important;
    font-size: 0.875rem !important;
    position: relative !important;
    z-index: 10 !important;
    pointer-events: auto !important;
    outline: none !important;
    box-shadow: none !important;
}

.other-option-item input[type="text"]:focus {
    outline: none !important;
    border-bottom-color: #007bff !important;
    box-shadow: none !important;
    background: transparent !important;
}

.toggle-icon {
    font-size: 1.2rem;
    color: #666;
    transition: transform 0.3s ease;
}

.edit-form-label {
    font-weight: 500;
    color: #333;
    margin-bottom: 0.5rem;
}
</style>
`;

// Inject CSS if not already present
if (!document.querySelector('#bulk-upload-additional-css')) {
    const styleElement = document.createElement('div');
    styleElement.id = 'bulk-upload-additional-css';
    styleElement.innerHTML = additionalCSS;
    document.head.appendChild(styleElement);
}