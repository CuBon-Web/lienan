@extends('layouts.main.master')
@section('title')
{{ cmsText($title_page) }}
@endsection
@section('description')
{{ cmsText($title_page) }}
@endsection
@section('image')
{{url(''.$banner[0]->image)}}
@endsection
@section('schema')

@endsection
@section('css')
@endsection
@section('js')

@endsection
@section('content')

<section class="page-title">
    <div class="auto-container">
      <div class="title-outer text-center"> <div class="h1 title">{{ cmsText($title_page) }}</div>
        <ul class="page-breadcrumb">
          <li><a href="{{route('home')}}">{{ getLanguage('menu_home') }}</a></li>
          <li><a href="{{ route('allListBlog') }}">{{ getLanguage('menu_news') }}</a></li>
          <li>{{ cmsText($title_page) }}</li>
        </ul>
      </div>
    </div>
  </section>
  <section class="blog-section">
    <div class="auto-container">
      @if (!empty($activeTag))
      <div class="mb-3">
        <span class="badge badge-primary">{{ getLanguage('viewing_tag') }}: #{{ $activeTag }}</span>
      </div>
      @endif
      @if (!empty($popularBlogTags))
      <div class="mb-4">
        <div class="sidebar__tags-list">
          @foreach ($popularBlogTags as $tag)
          <a
            href="{{ route('listBlogTag', ['tag' => urlencode($tag)]) }}"
            class="{{ !empty($activeTag) && mb_strtolower($activeTag, 'UTF-8') === mb_strtolower($tag, 'UTF-8') ? 'active' : '' }}"
          >
            #{{ cmsText($tag) }}
          </a>
          @endforeach
        </div>
      </div>
      @endif
      <div class="row">
        @forelse ($blog as $item)
        <div class="col-xl-4 col-md-6">
            <!-- News Block -->
            <div class="blog-block">
              <div class="inner-block">
                <div class="content">
                    <div class="h3 title"><a href="{{route('detailBlog',['slug'=>$item->slug])}}">{{cmsText($item->title)}}</a></div>
                  <div class="text line_2">{{cmsText($item->description)}}</div>
                  @php
                    $itemTags = json_decode($item->tags ?? '[]', true);
                    if (!is_array($itemTags)) {
                      $itemTags = array_filter(array_map('trim', explode(',', (string) ($item->tags ?? ''))));
                    }
                    $itemTags = array_slice($itemTags, 0, 3);
                  @endphp
                  @if (!empty($itemTags))
                  <div class="sidebar__tags-list mt-2">
                    @foreach ($itemTags as $tag)
                    <a href="{{ route('listBlogTag', ['tag' => urlencode($tag)]) }}">#{{ cmsText($tag) }}</a>
                    @endforeach
                  </div>
                  @endif
                </div>
                <div class="image">
                  <a href="{{route('detailBlog',['slug'=>$item->slug])}}">
                    <img src="{{url(''.$item->image)}}" alt="{{cmsText($item->title)}}">
                    <img src="{{url(''.$item->image)}}" alt="{{cmsText($item->title)}}">
                  </a>
                  <div class="date">{{date_format($item->created_at,'m/y')}}</div>
                </div>
                <a class="btn-more" href="{{route('detailBlog',['slug'=>$item->slug])}}"><span class="btn-title">{{ getLanguage('read_more') }}</span> <span class="line"></span> <span class="arrow fal fa-arrow-right"></span></a>
              </div>
            </div>
          </div>
        @empty
        <div class="col-12">
          <p class="alert alert-warning mb-0">{{ getLanguage('no_posts_for_tag') }}</p>
        </div>
        @endforelse
        {{$blog->links()}}
      </div>
    </div>
  </section>
@endsection