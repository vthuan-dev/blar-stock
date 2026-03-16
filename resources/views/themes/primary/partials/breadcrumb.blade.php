<!-- ==================== Breadcrumb Start Here ==================== -->
@php
    $content = getSiteData('breadcrumb.content', true);
@endphp
<section class="breadcrumb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="breadcrumb__wrapper">
                    <h1 class="breadcrumb__title">{{ __($pageTitle) }}</h1>
                    <p class="breadcrumb__desc">{{ __($subTitle ?? '') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==================== Breadcrumb End Here ==================== -->