@extends('admin.layouts.master')
@section('master')
    <div class="col-12">
        <form action="{{ route('admin.asset.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="asset_id" value="{{ $asset->id }}" required>
            <input type="hidden" name="type" value="{{ $asset->type }}" required>
            
            <div class="row g-4">
                <div class="col-xl-6">
                    <div class="custom--card">
                        <div class="card-header">
                            <h3 class="title">
                                @if ($asset->image_name)
                                    @lang('Image')
                                @else
                                    @lang("Video")
                                @endif
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="align-items-center">
                                        <div class="col-xxl-12 col-sm-12">
                                            <div class="reviewer-asset-preview">
                                                <div class="upload__img">
                                                    @if ($asset->video)
                                                        <video src="{{ videoFileUrl($asset->video) }}" controls autoplay muted loop></video>
                                                    @elseif ($asset->image_name)
                                                        @php
                                                            $nonRasterExts = ['eps', 'ai', 'svg', 'cdr', 'pdf', 'psd'];
                                                            $assetExt = strtolower(pathinfo($asset->image_name, PATHINFO_EXTENSION));
                                                            $isNonRaster = in_array($assetExt, $nonRasterExts);
                                                        @endphp
                                                        @if ($isNonRaster && $asset->thumb)
                                                            {{-- Show GS-generated PNG thumbnail with download link --}}
                                                            <div style="position:relative;">
                                                                <img src="{{ smartImageUrl($asset->thumb) }}" alt="preview" style="max-width:100%;border-radius:6px;">
                                                                <a href="{{ smartImageUrl($asset->image_name) }}" download
                                                                   style="display:inline-block;margin-top:8px;font-size:12px;color:#7c4dff;">
                                                                    <i class="ti ti-download"></i> Download {{ strtoupper($assetExt) }} file
                                                                </a>
                                                            </div>
                                                        @elseif ($isNonRaster)
                                                            {{-- No thumbnail yet, show placeholder --}}
                                                            <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:200px;background:#f4f4f4;border-radius:8px;color:#555;">
                                                                <i class="ti ti-file-vector" style="font-size:64px;color:#7c4dff;"></i>
                                                                <span style="margin-top:10px;font-size:14px;font-weight:600;">{{ strtoupper($assetExt) }} File</span>
                                                                <span style="font-size:12px;color:#888;margin-top:4px;">{{ basename($asset->image_name) }}</span>
                                                                <a href="{{ smartImageUrl($asset->image_name) }}" download style="margin-top:12px;font-size:12px;color:#7c4dff;">
                                                                    <i class="ti ti-download"></i> Download to preview
                                                                </a>
                                                            </div>
                                                        @else
                                                            <img src="{{ smartImageUrl($asset->image_name) }}" alt="image">
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="custom--card">
                        <div class="card-header">
                            <h3 class="title">@lang('Asset Contents')</h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Contributor')</label>
                                            <input type="text" class="form--control" value="{{ $asset->user->author_name }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Total View')</label>
                                            <input type="text" class="form--control" value="{{ $asset->total_view }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Total Likes')</label>
                                            <input type="text" class="form--control" value="{{ $asset->total_like }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Total Download')</label>
                                            <input type="text" class="form--control" value="{{ $asset->total_download }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="custom--card">
                        <div class="card-header">
                            <h3 class="title">@lang('Information')</h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Title')</label>
                                            <input type="text" class="form--control" name="title" value="{{ $asset->title }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('File Type')</label>
                                            @php
                                                $uploadedFile  = $asset->image_name ?: $asset->video;
                                                $detectedExt   = $uploadedFile ? '.' . strtolower(pathinfo($uploadedFile, PATHINFO_EXTENSION)) : null;

                                                // Check if current file_type_id is valid for this asset's type
                                                $currentFtValid = false;
                                                foreach ($fileTypes as $ft) {
                                                    if ($ft->id == $asset->file_type_id && $ft->type == $asset->type) {
                                                        $currentFtValid = true;
                                                        break;
                                                    }
                                                }

                                                // Auto-detect correct file type from extension if mismatch or no extensions saved
                                                $hasNoExt      = !$asset->extensions || count($asset->extensions) === 0;
                                                $autoFileTypeId = $asset->file_type_id;
                                                if ((!$currentFtValid || $hasNoExt) && $detectedExt) {
                                                    foreach ($fileTypes as $ft) {
                                                        $supported = $ft->supported_file_extension ?? [];
                                                        if (in_array($detectedExt, (array) $supported)) {
                                                            $autoFileTypeId = $ft->id;
                                                            break;
                                                        }
                                                    }
                                                }
                                            @endphp
                                            <select class="form--control form-select select-2" name="file_type_id">
                                                @foreach ($fileTypes as $fileType)
                                                    @if ($fileType->type == $asset->type)
                                                        <option value="{{ $fileType->id }}"
                                                            @if ($fileType->id == $autoFileTypeId) selected @endif
                                                            data-extensions="{{ json_encode($fileType->supported_file_extension ?? []) }}"
                                                            data-type="{{ $fileType->type }}">
                                                                {{ __($fileType->name) }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Category')</label>
                                            <select class="form--control form-select select-2" name="category_id">
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" @if ($category->id == $asset->category_id) selected @endif>{{ __($category->name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Colors')</label>
                                            <select class="form--control form-select select-2" multiple data-tags="false" name="colors[]">
                                                <option value="" disabled>@lang('Select One')</option>
                                                @foreach($colors as $color)
                                                    <option value="{{ $color->code }}" @if (in_array($color->code, $asset->colors ?? [])) selected @endif>{{ __($color->name) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Tags')</label>
                                            <select class="form--control form-select select-2" multiple data-tags="false" name="tags[]" required>
                                                <option value="" disabled>@lang('Select One')</option>
                                                @foreach ($asset->tags ?? [] as $tag)
                                                    <option value="{{ $tag }}" selected>{{ __($tag) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12">
                                            <label class="form--label required">@lang('Extensions')</label>
                                            <select class="form--control form-select select-2" multiple data-tags="false" name="extensions[]" id="addExtensionsSelect" required></select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-12 col-sm-12 editor-wrapper">
                                            <label class="form--label required">@lang('Description')</label>
                                            <textarea class="form--control trumEdit" name="description">{{ $asset->description ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="custom--card">
                        <div class="card-header">
                            <h3 class="title">@lang('Action')</h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-3 col-sm-4"><label class="col-form--label required">@lang('Status')</label></div>
                                        <div class="col-xxl-9 col-sm-8">
                                            <select class="form--control form-select" name="status" required>
                                                <option value="" disabled>@lang('Select One')</option>
                                                <option value="0" @if ($asset->status == ManageStatus::IMAGE_PENDING) selected @endif>@lang('Pending')</option>
                                                <option value="1" @if ($asset->status == ManageStatus::IMAGE_APPROVED) selected @endif>@lang('Approved')</option>
                                                <option value="2" @if ($asset->status == ManageStatus::IMAGE_REJECTED) selected @endif>@lang('Rejected')</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($asset->imageFiles->isNotEmpty())
                    <div class="col-xl-12">
                        <div class="custom--card">
                            <div class="card-header">
                                <h3 class="title">@lang('Files')</h3>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    @foreach ($asset->imageFiles as $file)
                                        <div class="col-12 fileElement">
                                            <div class="row gy-3 align-items-center">
                                                <div class="col-auto">
                                                    <a href="{{ route('admin.asset.download', $file->id) }}" class="btn btn--base btn--sm">
                                                        <i class="ti ti-download"></i> @lang('Download')
                                                    </a>
                                                </div>
                                                <div class="col">
                                                    <span class="badge badge--info">{{ $file->resolution ?? ($file->width && $file->height ? $file->width . 'x' . $file->height : 'N/A') }}</span>
                                                    <span class="badge badge--{{ $file->format ? 'dark' : 'secondary' }} ms-1">{{ strtoupper($file->format ?? 'FILE') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="col-xl-12 reason @if ($asset->status != ManageStatus::IMAGE_REJECTED) d-none @endif">
                    <div class="custom--card">
                        <div class="card-header">
                            <h3 class="title">@lang('Rejection Reason')</h3>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-3 col-sm-4"><label class="col-form--label required">@lang('Predefined Reason')</label></div>
                                        <div class="col-xxl-9 col-sm-8">
                                            <select class="form--control form-select select-2" id="predefinedReason">
                                                <option value="" disabled selected>@lang('Select One')</option>
                                                @foreach ($predefinedReasons as $reason)
                                                    <option value="{{ $reason->description }}">{{ __($reason->title) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row align-items-center gy-2">
                                        <div class="col-xxl-3 col-sm-4"><label class="col-form--label required">@lang('Reason')</label></div>
                                        <div class="col-xxl-9 col-sm-8">
                                            <textarea class="form--control" name="reason" @if ($asset->status == 3) required @endif>{{ __($asset->reason) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        <button class="btn btn--base px-4" type="submit">@lang('Submit')</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('breadcrumb')
    <a href="{{ route('admin.asset.index') }}" class="btn btn--sm btn--base"><i class="ti ti-circle-arrow-left"></i> @lang('Back')</a>
@endpush

@push('page-script-lib')
    <script src="{{asset('assets/admin/js/page/ckEditor.js')}}"></script>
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

            // ___________________________________Extension for file type start____________________________________

            @php
                $uploadedFile  = $asset->image_name ?: $asset->video;
                $detectedExt   = $uploadedFile ? '.' . strtolower(pathinfo($uploadedFile, PATHINFO_EXTENSION)) : null;
                $hasNoExt      = !$asset->extensions || count($asset->extensions) === 0;
            @endphp
            let detectedExtension = @json($detectedExt);

            let selectedExtension = [
                @foreach($asset->extensions ?? [] as $i => $ext)
                    "{{ $ext }}"@if(!$loop->last),@endif
                @endforeach
            ];

            // If no extensions saved yet, auto-select the detected extension
            if (selectedExtension.length === 0 && detectedExtension) {
                selectedExtension = [detectedExtension];
            }

            let fileTypeSelect  = $('select[name="file_type_id"]');
            let extensionSelect = $('#addExtensionsSelect');

            // Populate extensions on page load (PHP already selected the correct file type)
            function populateExtensions(allExtensions, selectedExtensions) {
                let html = `<option value="" disabled>@lang('Select Extensions')</option>`;

                if (allExtensions.length) {
                    allExtensions.forEach(extension => {
                        let isSelect = selectedExtensions.includes(extension) ? 'selected' : '';
                        html += `<option value="${extension}" ${isSelect}>${extension}</option>`;
                    });
                } else if (selectedExtensions.length) {
                    selectedExtensions.forEach(extension => {
                        html += `<option value="${extension}" selected>${extension}</option>`;
                    });
                }

                extensionSelect.html(html).trigger('change');
            }

            // When file type dropdown changes
            fileTypeSelect.on('change', function() {
                let selected      = $(this).find('option:selected');
                let newExtensions = selected.data('extensions') ?? [];
                let type          = selected.data('type');
                $('[name=type]').val(type);

                let autoSelect = (detectedExtension && newExtensions.includes(detectedExtension))
                    ? [detectedExtension]
                    : [];
                populateExtensions(newExtensions, autoSelect);
            });

            // Initial populate — delay to ensure Select2 is ready
            setTimeout(function() {
                let currentExts = fileTypeSelect.find('option:selected').data('extensions') ?? [];
                populateExtensions(currentExts, selectedExtension);
            }, 200);

            // ___________________________________Extension for file type end____________________________________

            // __________________________________Predefined reject reason start__________________________________

            let rejectedStatus = '{{ ManageStatus::IMAGE_REJECTED }}';
            let reasonDiv      = $('.reason');

            $('select[name="status"]').on('change', function() {
                if ($(this).val() == rejectedStatus) {
                    reasonDiv.removeClass('d-none');
                } else {
                    reasonDiv.addClass('d-none');
                }
            });

            $('#predefinedReason').on('change', function() {
                $('[name=reason]').val($(this).val());
            });
            // __________________________________Predefined reject reason end____________________________________

        })(jQuery);
    </script>
@endpush
