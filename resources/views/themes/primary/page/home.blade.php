@extends($activeTheme. 'layouts.frontend')

@push('page-style')
    {{-- CSS thu nhỏ category cards --}}
    <link rel="stylesheet" href="{{ asset('assets/themes/primary/css/category-compact.css') }}">
@endpush

@section('frontend')
    @include($activeTheme . 'sections.banner')
    @include($activeTheme . 'sections.category')
    @include($activeTheme . 'sections.product')
    
    @include($activeTheme . 'sections.whyChooseUs')
    @include($activeTheme . 'sections.popularCollection')
    @include($activeTheme . 'sections.bundleOffer')
    @include($activeTheme . 'sections.callToAction')
    @include($activeTheme . 'sections.contributor')
    @include($activeTheme . 'sections.callToSell')
@endsection

