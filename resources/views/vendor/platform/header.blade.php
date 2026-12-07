@php
    $favicon = \Orchid\Attachment\Models\Attachment::query()
        ->where('group', 'system')
        ->where('original_name', 'profile.png')
        ->first();
@endphp

@push('head')
    <meta name="robots" content="noindex"/>
    <meta name="google" content="notranslate">

    @if($favicon)
        <link
            href="{{ $favicon->url() }}"
            sizes="any"
            type="image/svg+xml"
            id="favicon"
            rel="icon"
        >
    @endif

    <!-- For Safari on iOS -->
    <meta name="theme-color" content="#21252a">

    <style>
        .badge, .label{
            text-shadow: none;
        }
        .shadow{
            box-shadow: 1 2px 2px rgba(90,90,90,.1) !important;
        }
        .row .col-md .mb-3 .bg-white .form-group .form-label{
            font-size: 1.2rem;
            color:black !important;
            font-weight: 500;
            margin-bottom: .500rem;
            text-align: center;
        }
        .center_for_order{
            font-size: 1.2rem;
            font-weight: 500;
            margin-bottom: .500rem;
            text-align: center;
        }
    </style>
@endpush

<div class="h2 d-flex align-items-center">
    @auth
        <x-orchid-icon path="bs.house" class="d-inline d-xl-none"/>
    @endauth

    <p class="my-0 {{ auth()->check() ? 'd-none d-xl-block' : '' }}">
        {{ config('app.name') }}
    </p>
</div>
