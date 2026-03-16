@extends($activeTheme . 'layouts.auth')
@section('auth')
    <div class="py-120">
        <div class="row g-4">
            <div class="col-12">
                <div class="custom--card border--base">
                    <div class="card-body text-center guideline-txt">
                        <p class="h3 fw-bold">{{ __($setting->instruction?->heading ?? '') }}</p>
                        <p>@php echo $setting->instruction?->instruction ?? ''; @endphp</p>
                        <p class="fw-semibold">@lang('Click below to download the license file').</p>
                        <a href="{{ route('user.author.manual.download') }}" class="btn btn--base">@lang('Download Now')</a>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="custom--card">
                    <div class="card-header">
                        <h3 class="title">@lang('Upload Your Asset')</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('user.asset.store') }}" method="POST" class="row g-4" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="type" required>

                            <div class="col-lg-5">
                                <label for="fileInput" class="dropzone" tabindex="0" data-drag-text="@lang('Drop Here')...">
                                    <span class="dropzone__icon"><i class="ti ti-upload"></i></span>
                                    <span class="dropzone__txt">@lang('Choose'), @lang('or drag and drop a file here')</span>
                                    <span class="dropzone__preview"></span>
                                </label>
                                <span class="d-block small fw-semibold pt-2 note-for-image">@lang('Supported files'): <span class="fw-bold">.@lang('png')</span>, <span class="fw-bold">.@lang('jpg')</span>, <span class="fw-bold">.@lang('jpeg')</span></span>
                                <input type="file" id="fileInput" class="d-none" name="photo" accept=".png, .jpg, .jpeg" required>
                            </div>
                            <div class="col-lg-7">
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label class="form--label required">@lang('Asset Title')</label>
                                        <input type="text" class="form--control" name="title" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form--label required">@lang('Asset Type')</label>
                                        <select id="assetType" class="form--control form--select select-2" name="file_type_id" required data-placeholder="@lang('Select one')">
                                            <option value="">@lang('Select one')</option>
                                            @foreach ($fileTypes as $fileType)
                                                <option value="{{ $fileType->id }}"
                                                    data-extensions="{{ json_encode($fileType->supported_file_extension) }}"
                                                    data-type="{{ $fileType->type }}">
                                                    {{ __($fileType->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form--label required">@lang('Category')</label>
                                        <select class="form--control form--select select-2" name="category" required data-placeholder="@lang('Select one')">
                                            <option value="">@lang('Select one')</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ __($category->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form--label">@lang('Colors')</label>
                                        <select class="form--control form--select select-2" name="colors[]" multiple data-tags="false" data-placeholder="@lang('Select colors')">
                                            @foreach ($colors as $color)
                                                <option value="{{ $color->code }}">{{ __($color->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form--label required">@lang('Extensions')</label>
                                        <select class="form--control form--select select-2" id="addExtensionSelect" name="extensions[]" required multiple data-tags="false" data-placeholder="@lang('Enter extensions') @lang('e.g.') '.@lang('png')'"></select>
                                    </div>
                                    <div class="col-12 videoDiv d-none">
                                        <label class="form--label required">@lang('Video') (@lang('Supported files:') <span class="fw-bold text--base">@lang('.mp4'), @lang('.3gp')</span>)</label>
                                        <input type="file" class="form--control" name="video" accept=".mp4, .3gp" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form--label required">@lang('Tags') (@lang('maximum') {{ __($setting->tag_limit_per_asset) }} @lang('tags'))</label>
                                <select class="form--control form--select select-2" name="tags[]" required multiple data-tags="true" data-placeholder="@lang('Enter keywords')">
                                    <option value="">@lang('Enter keywords')</option>
                                    @foreach ($tags as $tag)
                                        <option value="{{ $tag }}">{{ $tag }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 editor-wrapper">
                                <label class="form--label required">@lang('Description')</label>
                                <textarea class="form--control trumEdit" name="description"></textarea>
                            </div>
                            
                            <div class="col-12">
                                <div class="custom--card border--dark-subtle">
                                    <div class="pricing-set-card">
                                        <div class="card-body">
                                            <div class="card-subtitle d-flex justify-content-between align-items-center">
                                                <span class="pricing-set-card__title">@lang('Pricing Set') - 1</span>
                                                <button type="button" class="btn btn--sm btn--danger py-1 remove-pricing-set"><i class="ti ti-circle-minus"></i> @lang('Remove')</button>
                                            </div>
                                            <div class="row g-4">
                                                <div class="col-sm-6">
                                                    <label class="form--label required">@lang('Resolution') <span class="text--base small lh-1" title="@lang('Separate width & height by x'), @lang('e.g.') 600x1200"><i class="ti ti-help-circle"></i></span></label>
                                                    <select class="form--control form--select select-2" name="resolution[]" data-search="true" required>
                                                        <option value="" selected disabled>@lang('Select One')</option>
                                                        @foreach ($resolutions as $resolution)
                                                            <option value="{{ $resolution->resolution }}">{{ $resolution->resolution }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label class="form--label required">@lang('Compressed File')</label>
                                                    <input type="file" class="form--control" name="file[]" accept="{{ getArchiveExtensions() }}" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label class="form--label required">@lang('Status')</label>
                                                    <select class="form--control form--select select-2" name="status[]" data-search="false" required>
                                                        <option value="1">@lang('Enable')</option>
                                                        <option value="0">@lang('Disable')</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-6 licenseDiv">
                                                    <label class="form--label required">@lang('License')</label>
                                                    <select class="form--control form--select" name="is_free[]" required>
                                                        <option value="0" selected>@lang('Premium')</option>
                                                        <option value="1">@lang('Free')</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 priceDiv">
                                                    <label class="form--label">@lang('Price') (@lang('You will get') <span class="text--base">{{ showAmount($setting->authors_commission) }}%</span> @lang('in each download'))</label>
                                                    <div class="input--group">
                                                        <input type="number" class="form--control assetPrice" name="price[]">
                                                        <span class="input-group-text">{{ __($setting->site_cur) }}</span>
                                                    </div>
                                                    <span class="d-block small fw-semibold pt-1">@lang('Maximum price') <span class="text--base">{{ showAmount($setting->max_price_limit) }} {{ __($setting->site_cur) }}</span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn--sm btn--base py-1 add-pricing-set"><i class="ti ti-circle-plus"></i> @lang('Add More')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn--base w-100">@lang('Submit Asset')</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-script-lib')
    <script src="{{ asset($activeThemeTrue . 'js/page/ckEditor.js') }}"></script>
@endpush

@push('page-script')
    <script>
        (function($) {
            'use strict';

            if ($(".trumEdit")[0]) {
                $('.editor-wrapper').find('.ck-editor').remove();
                window.editors = {};
                document.querySelectorAll('.trumEdit').forEach((node, index) => {
                    ClassicEditor
                    .create(node)
                    .then(newEditor => {
                        window.editors[index] = newEditor;
                    });
                });
            }

            let extensionSelect   = $('#addExtensionSelect');

            // ===== AUTO-DETECT FILE TYPE FROM UPLOADED FILE =====
            $('#fileInput').on('change', function() {
                let file = this.files[0];
                if (!file) return;
                
                // Get file extension
                let fileName = file.name;
                let fileExt = fileName.split('.').pop().toLowerCase();
                
                console.log('File uploaded:', fileName, 'Extension:', fileExt);
                
                // Extension to file_type_id mapping
                let extensionMap = {
                    // Photo
                    'jpg': 1, 'jpeg': 1, 'png': 1, 'webp': 1, 'psd': 1,
                    // Video
                    'mp4': 2, 'mov': 2, 'avi': 2, 'mpg': 2, '3gp': 2,
                    // Vector
                    'eps': 3, 'ai': 3, 'svg': 3, 'pdf': 3,
                    // Illustration
                    'cdr': 4
                };
                
                let detectedFileTypeId = extensionMap[fileExt];
                
                if (detectedFileTypeId) {
                    console.log('Auto-detected file_type_id:', detectedFileTypeId);
                    
                    // Auto-select the file type
                    $('select[name="file_type_id"]').val(detectedFileTypeId).trigger('change');
                    
                    // Show notification
                    showToasts('success', `Auto-detected: ${fileExt.toUpperCase()} file`);
                }
            });

            $('select[name="file_type_id"]').on('change', function() {
                let type       = $(this).find('option:selected').data('type');
                let extensions = $(this).find('option:selected').data('extensions');

                fileInputManipulation(type);
                populateExtensions(extensions, []);
            });

            function populateExtensions(allExtensions) {
                let html = ``;

                if (allExtensions.length) {
                    allExtensions.forEach(extension => {
                        html += `<option value="${extension}">${extension.toUpperCase()}</option>`;
                    });
                }

                extensionSelect.html(html).trigger('change');
            }

            function fileInputManipulation(type) {
                if (type == 2) {
                    $('.videoDiv').removeClass('d-none');
                    $('[name=video]').attr('required', true);
                    $('[name=type]').val(type);
                } else {
                    $('.videoDiv').addClass('d-none');
                    $('[name=video]').val('').removeAttr('required');
                    $('[name=type]').val(type);
                }
            }

            // ___________________________________Tag Selection Start_____________________________
            let tagLimit = '{{ $setting->tag_limit_per_asset }}';

            $('select[name="tags[]"]').on('select2:select', function (e) {
               let selelctedTags = $(this).find('option:selected');

               if (selelctedTags.length > tagLimit) {
                   $(this).find('option:selected').last().prop('selected', false);

                   $(this).trigger('change');

                   showToasts('warning', `@lang('You can select up to') ${tagLimit} @lang('tags only')`);
               }
            });
            // ___________________________________Tag Selection End_______________________________

            // ___________________________Price div & field manipulation start____________________
            $('select[name="is_free[]"]').each(function() {
                tooglePriceField($(this));
            });

            $(document).on('change', 'select[name="is_free[]"]', function() {
               tooglePriceField($(this));
            });

            function tooglePriceField(selectElement) {
                let priceFieldDiv = selectElement.closest('.licenseDiv').next('.priceDiv');
                let priceField    = priceFieldDiv.find('[name="price[]"]');

                if (selectElement.val() == 1) {
                    priceField.removeAttr('required').val('0.00');
                    priceFieldDiv.addClass('d-none');
                } else {
                    priceFieldDiv.removeClass('d-none');
                    priceField.attr('required', true);
                }
            }
            // ___________________________Price div & field manipulation end______________________


            // ========================= Pricing Set Form Add & Remove Start =====================
            let pricingSetCounter = $('.add-pricing-set > .card-body').length + 1;
            $('.add-pricing-set').on('click', function(){
                pricingSetCounter++;
                let newForm = `<div class="card-body">
                                <div class="card-subtitle d-flex justify-content-between align-items-center">
                                    <span class="pricing-set-card__title">@lang('Pricing Set') - ${pricingSetCounter}</span>
                                    <button type="button" class="btn btn--sm btn--danger py-1 remove-pricing-set"><i class="ti ti-circle-minus"></i> @lang('Remove')</button>
                                </div>
                                <div class="row g-4">
                                    <div class="col-sm-6">
                                        <label class="form--label required">@lang('Resolution') <span class="text--base small lh-1" title="@lang('Separate width & height by x, e.g. 600x1200')"><i class="ti ti-help-circle"></i></span></label>
                                        <select class="form--control form--select select-2" name="resolution[]" data-search="true" required>
                                            <option value="" selected disabled>@lang('Select One')</option>
                                            @foreach ($resolutions as $resolution)
                                                <option value="{{ $resolution->resolution }}">{{ $resolution->resolution }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form--label required">@lang('Compressed File')</label>
                                        <input type="file" class="form--control" name='file[]' accept="{{ getArchiveExtensions() }}">
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form--label required">@lang('Status')</label>
                                        <select class="form--control form--select select-2" name=status[] data-search="false">
                                            <option value="1">@lang('Enable')</option>
                                            <option value="0">@lang('Disable')</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 licenseDiv">
                                        <label class="form--label required">@lang('License')</label>
                                        <select class="form--control form--select select-2" name=is_free[] required>
                                            <option value="0" selected>@lang('Premium')</option>
                                            <option value="1">@lang('Free')</option>
                                        </select>
                                    </div>
                                    <div class="col-12 priceDiv">
                                        <label class="form--label">@lang('Price') (@lang('You will get') <span class="text--base">{{ showAmount($setting->authors_commission) }}%</span> @lang('in each download'))</label>
                                        <div class="input--group">
                                            <input type="number" class="form--control assetPrice" name=price[] value="">
                                            <span class="input-group-text">{{ $setting->site_cur }}</span>
                                        </div>
                                        <span class="d-block small fw-semibold pt-1">@lang('Maximum price') <span class="text--base">{{ showAmount($setting->max_price_limit) }} {{ __($setting->site_cur) }}</span></span>
                                    </div>
                                </div>
                            </div>`;
                $('.pricing-set-card').append(newForm);

                updatePricingSetNumbers();

                $(".pricing-set-card .card-body:last-child .select-2").each(function() {
                    var $select = $(this);
                    var tags = $select.data('tags') === true;
                    var noSearch = $select.data('search') === false;

                    $select.select2({
                    containerCssClass: ":all:",
                    tags: tags,
                    templateResult: resultState,
                    minimumResultsForSearch: noSearch ? Infinity : 0,
                    });
                });

                function resultState(data, container) {
                    if(data.element) {
                        $(container).addClass($(data.element).attr("class"));
                    }

                    return data.text;
                }
            });

            $(document).on('click', '.remove-pricing-set', function(){
                $(this).closest('.card-body').remove();
                updatePricingSetNumbers();
            });

            function updatePricingSetNumbers() {
                $('.pricing-set-card__title').each(function(index) {
                    $(this).text(`Pricing Set - ${index + 1}`);
                });
            }
            // ========================= Pricing Set Form Add & Remove End ==========

            $(document).on('input', '.assetPrice', function() {
               let amount = parseFloat($(this).val());
               let maximalPrice = parseFloat('{{ showAmount($setting->max_price_limit) }}');

               if (amount > maximalPrice) {
                   $(this).val('');
                   showToasts('warning', `@lang('Maximum price') ${maximalPrice.toFixed(2)} {{ __($setting->site_cur) }}`);
                   return;
               }

               if (amount <= 0) {
                   showToasts('warning', '@lang('Price must be greater than 0')');
                   return;
               }
            });

        })(jQuery);
    </script>
@endpush
