<div class="author-masonry-item {{ $authorAsset->video ? 'product-video' : 'product-image' }}">
     <a href="{{ route('asset.detail', [encrypt($authorAsset->id), slug($authorAsset->title)]) }}"
          @if($authorAsset->video) data-video-src="{{ videoFileUrl($authorAsset->video) }}" @endif
          class="author-masonry-item__thumb">
          <img src="{{ smartImageUrl($authorAsset->thumb) }}"
               alt="{{ __($authorAsset->title) }}">
          <div class="author-masonry-item__overlay">
               <span class="author-masonry-item__title">{{ __($authorAsset->title) }}</span>
          </div>
     </a>

     <div class="author-masonry-item__badges">
          @if ($authorAsset->video)
               <span class="product__card__badge video"><i class="ti ti-video"></i></span>
          @endif
          @if ($authorAsset->imageFiles->isNotEmpty())
               <span class="product__card__badge premium"><i class="ti ti-crown"></i></span>
          @endif
     </div>

     {{-- Video Duration Badge (Top Left) --}}
     @if ($authorAsset->video && $authorAsset->videoFiles->isNotEmpty())
          @php
               $firstVideoFile = $authorAsset->videoFiles->first();
               $duration = $firstVideoFile ? $firstVideoFile->formatted_duration : null;
          @endphp
          @if ($duration && $duration !== 'N/A')
               <div class="product__card__video-duration">
                    <i class="ti ti-video"></i> {{ $duration }}
               </div>
          @endif
     @endif

     <div class="author-masonry-item__actions">
          @if ($user)
               @php
                    $isLiked = $authorAsset->likes->isNotEmpty();
               @endphp
               <button title="{{ $isLiked ? trans('Liked') : trans('Like') }}"
                    class="action-btn likeBtn @if ($isLiked) active @endif"
                    data-asset_id="{{ $authorAsset->id }}" data-user_id="{{ $user->id }}">
                    <i class="ti ti-heart"></i>
               </button>
               <button class="action-btn collectionBtn" title="@lang('Collect')"
                    data-user_id="{{ $user->id }}" data-asset_id="{{ $authorAsset->id }}">
                    <i class="ti ti-folder-plus"></i>
               </button>
          @else
               <button role="button" title="@lang('Like')" class="action-btn signInfoBtn"
                    data-label_text="{{ trans('Like') }}"><i class="ti ti-heart"></i></button>
               <button role="button" title="@lang('Collect')" class="action-btn signInfoBtn"
                    data-label_text="{{ trans('Add to collection') }}"><i
                         class="ti ti-folder-plus"></i></button>
          @endif
          <button title="@lang('Share')" class="action-btn shareAssetBtn"
               data-route="{{ route('asset.detail', [encrypt($authorAsset->id), slug($authorAsset->id), slug($authorAsset->title)]) }}"
               data-encoded_route="{{ urlencode(route('asset.detail', [encrypt($authorAsset->id), slug($authorAsset->title)])) }}"
               data-asset_title="{{ $authorAsset->title }}">
               <i class="ti ti-share-3"></i>
          </button>

          <div class="asset-menu-wrapper" style="position: relative;">
               <button class="action-btn asset-menu-btn" title="@lang('More options')">
                    <i class="ti ti-dots-vertical"></i>
               </button>
               <div class="asset-dropdown-menu" style="display: none;">
                    <a href="{{ route('asset.detail', [encrypt($authorAsset->id), slug($authorAsset->title)]) }}" class="dropdown-item">
                         <i class="ti ti-send"></i> @lang('Gửi')
                    </a>
                    <a href="#" class="dropdown-item delete-asset-btn" data-asset-id="{{ $authorAsset->id }}">
                         <i class="ti ti-trash"></i> @lang('Xóa')
                    </a>
                    <a href="{{ smartImageUrl($authorAsset->image_name) }}" target="_blank" class="dropdown-item">
                         <i class="ti ti-eye"></i> @lang('Xem bản xem trước lớn')
                    </a>
               </div>
          </div>
     </div>
</div>
