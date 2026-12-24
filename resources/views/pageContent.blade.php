@extends('layouts.main.master')
@php
    $pageTitle = cmsText($pagecontentdetail->title);
    $pageDescription = filled($pagecontentdetail->description)
        ? cmsText($pagecontentdetail->description)
        : $pageTitle;
    $pageImages = json_decode($pagecontentdetail->image ?? '[]', true);
    $pageImage = is_array($pageImages) ? ($pageImages[0] ?? '') : (string) ($pagecontentdetail->image ?? '');
    $crumbBanner = collect($banner ?? [])->first(function ($slide) {
        return filled(optional($slide)->image);
    });
    $crumbImage = $pageImage ?: (optional($crumbBanner)->image ?: asset('frontend/images/banner2.jpg'));
    $crumbImageUrl = preg_match('#^https?://#i', (string) $crumbImage) ? $crumbImage : url($crumbImage);
    $relatedPages = collect($pageContent ?? [])
        ->filter(function ($page) use ($pagecontentdetail) {
            return filled(optional($page)->slug)
                && optional($page)->quiz_id != optional($pagecontentdetail)->quiz_id
                && (
                    !filled(optional($pagecontentdetail)->type)
                    || optional($page)->type === $pagecontentdetail->type
                );
        })
        ->values();
@endphp
@section('title')
{{ $pageTitle }}
@endsection
@section('description')
{{ $pageDescription }}
@endsection
@section('image')
{{ $crumbImageUrl }}
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/page-content.css') }}?v=1" />
<link href="{{ asset('frontend/css/page-content.css') }}?v=1" rel="stylesheet" type="text/css" />
@endsection
@section('js')
@endsection
@section('content')
    <div class="bodywrap page-content-page">
        <section class="bread-crumb">
            <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImageUrl }}');">
                <div class="container">
                    <div class="shop-crumb-content">
                        <h1>{{ $pageTitle }}</h1>
                        @if ($pageDescription !== '' && $pageDescription !== $pageTitle)
                            <p>{{ $pageDescription }}</p>
                        @endif
                        <ul class="breadcrumb">
                            <li class="home">
                                <a href="{{ route('home') }}"><span>{{ getLanguage('menu_home') }}</span></a>
                                <span class="mr_lr">&gt;</span>
                            </li>
                            <li><strong><span>{{ $pageTitle }}</span></strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <section class="page page-content-section">
            <div class="container">
                <div class="page-content-layout{{ $relatedPages->isNotEmpty() ? ' has-related' : '' }}">
                    <article class="page-content-card">
                        <h2 class="page-content-card__title">{{ $pageTitle }}</h2>
                        <div class="content-page rte">
                            @if (filled($pagecontentdetail->content))
                                {!! $pagecontentdetail->content !!}
                            @else
                                <p class="page-content-empty">{{ $pageTitle }}</p>
                            @endif
                        </div>
                    </article>
                    @if ($relatedPages->isNotEmpty())
                        <aside class="page-content-related">
                            <h2>{{ getLanguage('support') }}</h2>
                            <ul>
                                @foreach ($relatedPages as $relatedPage)
                                    <li>
                                        <a href="{{ route('pagecontent', ['slug' => $relatedPage->slug]) }}">{{ cmsText($relatedPage->title) }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </aside>
                    @endif
                </div>
            </div>
        </section>
    </div>
@endsection
