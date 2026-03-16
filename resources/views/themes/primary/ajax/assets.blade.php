@if ($assets->isNotEmpty())
     <div class="product__row">
          @foreach ($assets as $asset)
               <div class="product__card {{ $asset->video ? 'product-video' : 'product-image' }}">
                    <a href="{{ route('asset.detail', [encrypt($asset->id), slug($asset->title)]) }}" @if($asset->video) data-video-src="{{ videoFileUrl($asset->video) }}" @endif class="product__card__thumb">
                         <img src="{{ smartImageUrl($asset->thumb) }}" alt="Image"
                              onerror="this.closest('.product__card').style.display='none'">
                    </a>
                    <div class="product__card__txt">
                         <p class="product__card__name">{{ __($asset->category->name) }}</p>
                         <a href="{{ route('all.assets', ['category_id' => $asset->category_id]) }}" class="product__card__btn"><i class="ti ti-stack-2"></i> @lang('View Category')</a>
                    </div>
                    <div class="product__card__badges">
                         @if ($asset->video) 
                              <span class="product__card__badge video"><i class="ti ti-video"></i></span>
                         @endif

                         @if ($asset->imageFiles->isNotEmpty())
                              <span class="product__card__badge premium"><i class="ti ti-crown"></i></span>
                         @endif
                    </div>

                    {{-- Asset Type Badge (Top Left) --}}
                    @if ($asset->fileType)
                         @php
                              $typeSlug = strtolower($asset->fileType->slug ?? $asset->fileType->name ?? '');
                              $isVideo = ($typeSlug === 'video' || $asset->video);
                         @endphp
                         <div class="product__card__asset-type {{ $isVideo ? 'has-text' : '' }}">
                              @if ($isVideo)
                                   {{-- Video Player SVG Icon --}}
                                   <svg width="20" height="16" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 1px 3px rgba(0, 0, 0, 0.8));">
                                        <path id="frame" d="M2.667 6v21.333H24c2.933 0 5.333-2.4 5.333-5.333V6H2.666zm24 16c0 1.467-1.2 2.667-2.667 2.667H5.333v-16h21.333V22z" fill="white"/>
                                        <path id="triangle" d="M12 11.867v9.6l9.6-4.8-9.6-4.8z" fill="white"/>
                                   </svg>
                                   @php
                                        $duration = null;
                                        $availableResolutions = [];
                                        
                                        // ✅ PRIORITY 1: Lấy duration từ database (đã lưu từ frontend)
                                        if ($asset->duration) {
                                             $duration = $asset->duration;
                                        }
                                        
                                        // PRIORITY 2: Lấy từ videoFiles nếu chưa có
                                        if (!$duration && $asset->videoFiles && $asset->videoFiles->isNotEmpty()) {
                                             $firstVideoFile = $asset->videoFiles->first();
                                             if ($firstVideoFile && $firstVideoFile->duration) {
                                                  $duration = $firstVideoFile->formatted_duration;
                                             }
                                             
                                             // Lấy tất cả độ phân giải có sẵn
                                             $resolutions = $asset->videoFiles->pluck('resolution')->unique()->toArray();
                                             $resolutionOrder = ['4K', 'HD', 'SD'];
                                             
                                             foreach ($resolutionOrder as $res) {
                                                  if (in_array($res, $resolutions)) {
                                                       $availableResolutions[] = $res;
                                                  }
                                             }
                                        }
                                        
                                        // Final fallback
                                        if (!$duration || $duration === 'N/A') {
                                             $duration = '0:30';
                                        }
                                        
                                        // Tạo chuỗi hiển thị độ phân giải
                                        if (!empty($availableResolutions)) {
                                             $resolutionText = implode(' ', $availableResolutions);
                                        } else {
                                             // Fallback: Hiển thị tất cả độ phân giải mặc định
                                             $resolutionText = '4K HD SD';
                                        }
                                   @endphp
                                   <span class="badge-text">{{ $resolutionText }} {{ $duration }}</span>
                              @else
                                   @php
                                        $typeMap = [
                                             'photo' => ['icon' => 'ti-photo'],
                                             'vector' => ['icon' => 'ti-vector'],
                                             'illustration' => ['icon' => 'ti-palette'],
                                             '3d object' => ['icon' => 'ti-box'],
                                             'ai-generated' => ['icon' => 'ti-sparkles']
                                        ];
                                        $typeInfo = $typeMap[$typeSlug] ?? ['icon' => 'ti-file'];
                                   @endphp
                                   <i class="ti {{ $typeInfo['icon'] }}"></i>
                              @endif
                         </div>
                    @endif

                    <div class="product__card__action">
                         @if ($user)
                              @php
                                   $isLiked = $asset->likes->isNotEmpty();
                              @endphp
          
                              <button title="{{ $isLiked ? trans('Liked') : trans('Like') }}" data-bs-placement="left" class="likeBtn @if ($isLiked) active @endif"
                                   data-asset_id="{{ $asset->id }}"
                                   data-user_id="{{ $user->id }}">
                                   <i class="ti ti-heart"></i>
                              </button>
                              <button class="collectionBtn" title="@lang('Collect')" 
                                   data-bs-placement="left"
                                   data-user_id="{{ $user->id }}"
                                   data-asset_id="{{ $asset->id }}">
                                   <i class="ti ti-folder-plus"></i>
                              </button>                    
                         @else
                              <button role="button" title="@lang('Like')" data-bs-placement="left" class="signInfoBtn" data-label_text="{{ trans('Like') }}"><i class="ti ti-heart"></i></button>
                              <button role="button" title="@lang('Collect')" data-bs-placement="left" class="signInfoBtn" data-label_text="{{ trans('Add to collection') }}"><i class="ti ti-folder-plus"></i></button>
                         @endif
          
                         <button title="@lang('Share')" data-bs-placement="left" class="shareAssetBtn"
                              data-route="{{ route('asset.detail', [encrypt($asset->id), slug($asset->title)]) }}"
                              data-encoded_route="{{ urlencode(route('asset.detail', [encrypt($asset->id), slug($asset->title)])) }}"
                              data-asset_title="{{ $asset->title }}">
                              <i class="ti ti-share-3"></i>
                         </button>
                    </div>
               </div>
          @endforeach
     </div>
@else
     <div class="product__row product__row-empty">
          <div class="no-data-found">
          <img src="{{ getImage('assets/universal/images/noData.png') }}" alt="No Data Found">
          <span>@lang('No Assets Found')</span>
          </div>
     </div>
@endif

@if ($assets->hasPages())
     <div class="search-result__pagination d-flex allAssetsPagination" id="allAssetsPagination">
          @if ($assets->onFirstPage())
              <a class="search-result__pagination__page-1 disabled"><i class="ti ti-arrow-bar-to-left"></i> @lang('Go to page 1')</a>
          @else
              <a href="{{ $assets->url(1) }}" class="search-result__pagination__page-1"><i class="ti ti-arrow-bar-to-left"></i> @lang('Go to page 1')</a>
          @endif
          
          <div class="d-flex gap-2">
               @if ($assets->previousPageUrl())
                    <a href="{{ $assets->previousPageUrl() }}" class="btn btn-outline--base py-2 px-3"><i class="ti ti-arrow-left"></i></a>                   
               @endif

               @if ($assets->nextPageUrl())
                    <a href="{{ $assets->nextPageUrl() }}" class="btn btn--base py-2 px-4">@lang('Next Page') <i class="ti ti-arrow-right"></i></a>                   
               @endif
          </div>
          <div class="search-result__pagination__input">
               <form class="allAssetsPaginationForm">
                    <span>@lang('Page') <input type="number" class="form--control form--control--sm d-inline" id="pageNumberInput" value="{{ $assets->currentPage() }}" min="1" max="{{ $assets->lastPage() }}"> @lang('of') {{ $assets->lastPage() }}</span>
               </form>
          </div>
     </div> 
@endif