@extends('layouts.main.master')
@section('title')
    {{ optional($gioithieu)->title ? cmsText($gioithieu->title) : getLanguage('about_us_title') }}
@endsection
@section('description')
    {{ getLanguage('company_name') }}
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/about-page.css') }}?v=2" />
<link href="{{ asset('frontend/css/about-page.css') }}?v=2" rel="stylesheet" type="text/css" />
@endsection
@section('js')
@endsection
@section('content')
@php
    $aboutTitle = optional($gioithieu)->title ? cmsText($gioithieu->title) : getLanguage('about_us_title');
    $aboutImages = json_decode(optional($gioithieu)->image ?? '[]', true);
    $aboutImage = is_array($aboutImages) ? ($aboutImages[0] ?? '') : (optional($gioithieu)->image ?? '');
    $crumbBanner = collect($banner ?? [])->first(function ($slide) {
        return filled(optional($slide)->image);
    });
    $crumbImage = $aboutImage ?: (optional($crumbBanner)->image ?: asset('frontend/images/banner2.jpg'));
    $crumbImageUrl = preg_match('#^https?://#i', (string) $crumbImage) ? $crumbImage : url($crumbImage);
    $aboutContent = optional($gioithieu)->content ?: optional($gioithieu)->description;
    $aboutHighlights = $aboutHighlights ?? collect();
    $aboutStats = $aboutStats ?? collect();
@endphp
    <div class="bodywrap about-page">
        <section class="bread-crumb">
            <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImageUrl }}');">
                <div class="container">
                    <div class="shop-crumb-content">
                        <h1>{{ $aboutTitle }}</h1>
                        <ul class="breadcrumb">
                            <li class="home">
                                <a href="{{ route('home') }}"><span>{{ getLanguage('menu_home') }}</span></a>
                                <span class="mr_lr">&gt;</span>
                            </li>
                            <li><strong><span>{{ getLanguage('about_us_title') }}</span></strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <section class="page about-page-section">
            <div class="container">
                <div class="about-page-card">
                    <h2 class="about-page-card__title">{{ $aboutTitle }}</h2>
                    <div class="content-page rte">
                        @if ($aboutContent)
                            {!! cmsText($aboutContent) !!}
                        @else
                            <p>{{ getLanguage('about_intro_1') }}</p>
                            <p>{{ getLanguage('about_intro_2') }}</p>
                        @endif
                    </div>
                </div>

                @if ($aboutHighlights->isNotEmpty() || $aboutStats->isNotEmpty())
                <div class="section_about">
                    <div class="thump-content">
                        @if ($aboutHighlights->isNotEmpty())
                        <div class="thump">
                            <ul>
                                @foreach ($aboutHighlights as $highlight)
                                <li>
                                    <div class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                    <div class="content">
                                        <b>{{ cmsText($highlight->title) }}</b>
                                        <span>{{ cmsText($highlight->description) }}</span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @if ($aboutStats->isNotEmpty())
                        <div class="about-stats" aria-label="{{ getLanguage('outstanding_numbers') }}">
                            @foreach ($aboutStats as $stat)
                            <div class="about-stats__item">
                                <span class="about-stats__num"><span>{{ $stat->value }}</span>@if (filled($stat->suffix))<small>{{ $stat->suffix }}</small>@endif</span>
                                <span class="about-stats__label">{{ cmsText($stat->label) }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </section>
    </div>
@endsection
