{{-- https://bean-tools.mysapo.net/ --}}
<!DOCTYPE html>
<html lang="{{ currentLocale() === 'vi' ? 'vi' : 'en' }}">
   <head>
      @php
      $seoCanonical = trim($__env->yieldContent('canonical')) ?: seo_canonical_url();
      $seoRobots = trim($__env->yieldContent('robots')) ?: seo_robots_directive();
      $seoTitle = cmsText(trim($__env->yieldContent('title')));
      $seoDescription = cmsText(trim($__env->yieldContent('description')));
      $seoImage = trim($__env->yieldContent('image'));
      $seoSiteName = cmsText($setting->webname ?? ($setting->company ?? config('app.name')));
      @endphp
      <meta charset="UTF-8" />
      <meta name="theme-color" content="#0A3A82">
      <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" />
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>{{ $seoTitle }}</title>
      <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
      <meta http-equiv="Content-Language" content="{{ currentLocale() === 'vi' ? 'vi' : 'en' }}" />
      <link rel="alternate" href="{{ $seoCanonical }}" hreflang="vi" />
      <link rel="alternate" href="{{ $seoCanonical }}" hreflang="en" />
      <meta name="description" content="{{ $seoDescription }}">
      <meta name="robots" content="{{ $seoRobots }}" />
      <meta name="googlebot" content="{{ $seoRobots }}">
      <meta name="revisit-after" content="3 days" />
      <meta name="rating" content="General">
      <meta name="application-name" content="{{ $seoSiteName }}" />
      <meta name="theme-color" content="#0A3A82" />
      <meta name="msapplication-TileColor" content="#0A3A82" />
      <meta name="apple-mobile-web-app-capable" content="yes" />
      <meta name="apple-mobile-web-app-title" content="{{ $seoSiteName }}" />
      @if ($seoImage)
      <link rel="apple-touch-icon-precomposed" href="{{ $seoImage }}" sizes="700x700">
      @endif
      <meta property="og:url" content="{{ $seoCanonical }}">
      <meta property="og:title" content="{{ $seoTitle }}">
      <meta property="og:description" content="{{ $seoDescription }}">
      <meta property="og:image" content="{{ $seoImage }}">
      <meta property="og:site_name" content="{{ $seoSiteName }}">
      <meta property="og:image:alt" content="{{ $seoTitle }}">
      <meta property="og:type" content="website" />
      <meta property="og:locale" content="{{ currentLocale() === 'vi' ? 'vi_VN' : 'en_US' }}" />
      <meta name="twitter:card" content="summary_large_image" />
      <meta name="twitter:title" content="{{ $seoTitle }}" />
      <meta name="twitter:description" content="{{ $seoDescription }}" />
      <meta name="twitter:image" content="{{ $seoImage }}" />
      <meta name="twitter:url" content="{{ $seoCanonical }}" />
      <meta itemprop="name" content="{{ $seoTitle }}">
      <meta itemprop="description" content="{{ $seoDescription }}">
      <meta itemprop="image" content="{{ $seoImage }}">
      <meta itemprop="url" content="{{ $seoCanonical }}">
      <link rel="canonical" href="{{ $seoCanonical }}">
      @if ($seoImage)
      <link rel="image_src" href="{{ $seoImage }}" />
      @endif
      <link rel="shortcut icon" href="{{ url('' . $setting->favicon) }}" type="image/x-icon">
      <link rel="icon" href="{{ url('' . $setting->favicon) }}" type="image/x-icon">
      <meta name="csrf-token" content="{{ csrf_token() }}" />
      @hasSection('schema')
      @yield('schema')
      @else
      @include('partials.seo-organization')
      @endif
      <!-- Styles Include -->
      <link rel="preload" as="script" href="/frontend/js/jquery.js" />
	<script src='/frontend/js/jquery.js' type='text/javascript'></script>
	<link rel="preload" as="script" href="/frontend/js/swiper.js" />
	<script src='/frontend/js/swiper.js' type='text/javascript'></script>
	<link rel="preload" as="script" href="/frontend/js/lazy.js" />
	<script src='/frontend/js/lazy.js' type='text/javascript'></script>
	<link rel="preload" as='style' type="text/css" href="/frontend/css/bootstrap-4-3-min.css">
	<link href='/frontend/css/bootstrap-4-3-min.css' rel='stylesheet' type='text/css' media='all' />
	<script src='/frontend/js/waypoints.js' type='text/javascript'></script>
	<script src='/frontend/js/counterup.js' type='text/javascript'></script>
	<link rel="preload" as='style' type="text/css" href="/frontend/css/bootstrap-4-3-min.css">
	<link href='/frontend/css/bootstrap-4-3-min.css' rel='stylesheet' type='text/css' media='all' />
	<link href='/frontend/css/main.scss.css?v=4' rel='stylesheet' type='text/css' media='all' />

	<link href='/frontend/css/index.scss.css?v=13' rel='stylesheet' type='text/css' media='all' />
	<style>
		@import url('/frontend/css/exo2.css');
	</style>

<style>
	:root {
		--mainColor: #c32025;
	--bg: #f5f5f5;
		--hover: #000000;
		--bgtopbar: #c32025;
		--texttopbar: #ffffff;
		--gradcolor3:#000000;
		--price:#c32025;
		--footerbg:#000000;
		--footertext:#fff;
		--footertitle:#c32025;
		--overlayimg: url(http://cdn.hstatic.net/themes/200001152744/1001466322/14/cursor-close.png?v=1100);
	}
</style>

	<script>
		$(document).ready(function ($) {
			awe_lazyloadImage();
		});
		function awe_lazyloadImage() {
			var ll = new LazyLoad({
				elements_selector: ".lazyload",
				load_delay: 100,
				threshold: 0
			});
		} window.awe_lazyloadImage = awe_lazyloadImage;
	</script>
      @yield('css')
   </head>
   <body>
     @include('layouts.header.index')
	@yield('content')
	@include('layouts.footer.index')


	<a href="" class="backtop" title="{{ getLanguage('back_to_top') }}">
		<svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="angle-up" role="img"
			xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="svg-inline--fa fa-angle-up fa-w-10">
			<path fill="currentColor"
				d="M168.5 164.2l148 146.8c4.7 4.7 4.7 12.3 0 17l-19.8 19.8c-4.7 4.7-12.3 4.7-17 0L160 229.3 40.3 347.8c-4.7 4.7-12.3 4.7-17 0L3.5 328c-4.7-4.7-4.7-12.3 0-17l148-146.8c4.7-4.7 12.3-4.7 17 0z"
				class=""></path>
		</svg>
	</a>

     <script src='/frontend/js/main.js' type='text/javascript'></script>
	<script src='/frontend/js/index.js' type='text/javascript'></script>
	<script src='/frontend/js/option_selection.js' type='text/javascript'></script>
	<script src='/frontend/js/api.jquery.js' type='text/javascript'></script>



	@php
		$widgetPhone = filled(optional($setting)->phone1) ? $setting->phone1 : '0903 246 456';
		$widgetPhoneTel = preg_replace('/[^\d+]/', '', (string) $widgetPhone);
		$widgetEmail = filled(optional($setting)->email) ? $setting->email : 'Nhubien@lienan.com.vn';
		$widgetAddress = cmsText(filled(optional($setting)->address1) ? $setting->address1 : 'Số 423 Đường Minh Khai, Phường Vĩnh Tuy, TP Hà Nội');
		$widgetFacebook = filled(optional($setting)->facebook)
			? (preg_match('#^https?://#i', $setting->facebook) ? $setting->facebook : 'https://' . ltrim($setting->facebook, '/'))
			: '';
		$widgetZalo = $widgetPhoneTel !== '' ? 'https://zalo.me/' . ltrim($widgetPhoneTel, '+') : '';
	@endphp
	<div class="main-widget">
		<div class="def-content unsee element">
			<div class="def-header">
				{{ getLanguage('contact_us') }}
				<div class="close-icon" title="{{ getLanguage('close') }}" role="button" tabindex="0" aria-label="{{ getLanguage('close') }}"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
						fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
						<path
							d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
					</svg></div>
			</div>
			<div class="item phone">
				<a href="{{ $widgetPhoneTel !== '' ? 'tel:' . $widgetPhoneTel : route('lienHe') }}">
					<span class="img">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
							<path fill="currentColor"
								d="M493.4 24.6l-104-24c-11.3-2.6-22.9 3.3-27.5 13.9l-48 112c-4.2 9.8-1.4 21.3 6.9 28l60.6 49.6c-36 76.7-98.9 140.5-177.2 177.2l-49.6-60.6c-6.8-8.3-18.2-11.1-28-6.9l-112 48C3.9 366.5-2 378.1.6 389.4l24 104C27.1 504.2 36.7 512 48 512c256.1 0 464-207.5 464-464 0-11.2-7.7-20.9-18.6-23.4z">
							</path>
						</svg>
					</span>
					<div class="detail">
						<b class="arcu-item-title">
							Hotline:
						</b>
						<span class="arcu-item-subtitle">
							{{ $widgetPhone }}
						</span>
					</div>
				</a>
			</div>

			<div class="item zalo">
				<a target="_blank" rel="noopener noreferrer" href="{{ $widgetZalo ?: route('lienHe') }}">
					<span class="img">
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1"
							viewBox="0 0 614.501 613.667" xml:space="preserve">
							<path fill="currentColor"
								d="M464.721,301.399c-13.984-0.014-23.707,11.478-23.944,28.312c-0.251,17.771,9.168,29.208,24.037,29.202   c14.287-0.007,23.799-11.095,24.01-27.995C489.028,313.536,479.127,301.399,464.721,301.399z">
							</path>
							<path fill="currentColor"
								d="M291.83,301.392c-14.473-0.316-24.578,11.603-24.604,29.024c-0.02,16.959,9.294,28.259,23.496,28.502   c15.072,0.251,24.592-10.87,24.539-28.707C315.214,313.318,305.769,301.696,291.83,301.392z">
							</path>
							<path fill="currentColor"
								d="M310.518,3.158C143.102,3.158,7.375,138.884,7.375,306.3s135.727,303.142,303.143,303.142   c167.415,0,303.143-135.727,303.143-303.142S477.933,3.158,310.518,3.158z M217.858,391.083   c-33.364,0.818-66.828,1.353-100.133-0.343c-21.326-1.095-27.652-18.647-14.248-36.583c21.55-28.826,43.886-57.065,65.792-85.621   c2.546-3.305,6.214-5.996,7.15-12.705c-16.609,0-32.784,0.04-48.958-0.013c-19.195-0.066-28.278-5.805-28.14-17.652   c0.132-11.768,9.175-17.329,28.397-17.348c25.159-0.026,50.324-0.06,75.476,0.026c9.637,0.033,19.604,0.105,25.304,9.789   c6.22,10.561,0.284,19.512-5.646,27.454c-21.26,28.497-43.015,56.624-64.559,84.902c-2.599,3.41-5.119,6.88-9.453,12.725   c23.424,0,44.123-0.053,64.816,0.026c8.674,0.026,16.662,1.873,19.941,11.267C237.892,379.329,231.368,390.752,217.858,391.083z    M350.854,330.211c0,13.417-0.093,26.841,0.039,40.265c0.073,7.599-2.599,13.647-9.512,17.084   c-7.296,3.642-14.71,3.028-20.304-2.968c-3.997-4.281-6.214-3.213-10.488-0.422c-17.955,11.728-39.908,9.96-56.597-3.866   c-29.928-24.789-30.026-74.803-0.211-99.776c16.194-13.562,39.592-15.462,56.709-4.143c3.951,2.619,6.201,4.815,10.396-0.053   c5.39-6.267,13.055-6.761,20.271-3.357c7.454,3.509,9.935,10.165,9.776,18.265C350.67,304.222,350.86,317.217,350.854,330.211z    M395.617,369.579c-0.118,12.837-6.398,19.783-17.196,19.908c-10.779,0.132-17.593-6.966-17.646-19.512   c-0.179-43.352-0.185-86.696,0.007-130.041c0.059-12.256,7.302-19.921,17.896-19.222c11.425,0.752,16.992,7.448,16.992,18.833   c0,22.104,0,44.216,0,66.327C395.677,327.105,395.828,348.345,395.617,369.579z M463.981,391.868   c-34.399-0.336-59.037-26.444-58.786-62.289c0.251-35.66,25.304-60.713,60.383-60.396c34.631,0.304,59.374,26.306,58.998,61.986   C524.207,366.492,498.534,392.205,463.981,391.868z">
							</path>
						</svg>
					</span>
					<div class="detail">
						<b class="arcu-item-title">
							Zalo chat:
						</b>
						<span class="arcu-item-subtitle">
							{{ getLanguage('zalo_account') }} {{ $widgetPhone }}
						</span>
					</div>
				</a>
			</div>


			<div class="item mess">
				<a href="mailto:{{ $widgetEmail }}">
					<span class="img">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
							class="bi bi-messenger" viewBox="0 0 16 16">
							<path
								d="M0 7.76C0 3.301 3.493 0 8 0s8 3.301 8 7.76-3.493 7.76-8 7.76c-.81 0-1.586-.107-2.316-.307a.639.639 0 0 0-.427.03l-1.588.702a.64.64 0 0 1-.898-.566l-.044-1.423a.639.639 0 0 0-.215-.456C.956 12.108 0 10.092 0 7.76zm5.546-1.459-2.35 3.728c-.225.358.214.761.551.506l2.525-1.916a.48.48 0 0 1 .578-.002l1.869 1.402a1.2 1.2 0 0 0 1.735-.32l2.35-3.728c.226-.358-.214-.761-.551-.506L9.728 7.381a.48.48 0 0 1-.578.002L7.281 5.98a1.2 1.2 0 0 0-1.735.32z" />
						</svg>
					</span>
					<div class="detail">
						<b class="arcu-item-title">
							{{ getLanguage('email_colon') }}
						</b>
						<span class="arcu-item-subtitle">
							{{ $widgetEmail }}
						</span>
					</div>
				</a>
			</div>


			<div class="item map">
				<a target="_blank" rel="noopener noreferrer" href="{{ $widgetFacebook ?: route('lienHe') }}">
					<span class="img">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
							class="bi bi-pin-map" viewBox="0 0 16 16">
							<path fill-rule="evenodd"
								d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8l3-4z" />
							<path fill-rule="evenodd"
								d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
						</svg>
					</span>
					<div class="detail">
						<b class="arcu-item-title">
							{{ getLanguage('address_colon') }}
						</b>
						<span class="arcu-item-subtitle">
							{{ $widgetAddress }}
						</span>
					</div>
				</a>
			</div>

		</div>
		<div class="out-circle">
			<div class="pregan element"></div>
			<div class="pregan element"></div>
			<div class="main-icon">
				<svg width="20" height="20" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg"
					xmlns:xlink="http://www.w3.org/1999/xlink">
					<g transform="translate(-825 -308)">
						<g>
							<path transform="translate(825 308)" fill="#FFFFFF"
								d="M 19 4L 17 4L 17 13L 4 13L 4 15C 4 15.55 4.45 16 5 16L 16 16L 20 20L 20 5C 20 4.45 19.55 4 19 4ZM 15 10L 15 1C 15 0.45 14.55 0 14 0L 1 0C 0.45 0 0 0.45 0 1L 0 15L 4 11L 14 11C 14.55 11 15 10.55 15 10Z">
							</path>
						</g>
					</g>
				</svg>
				<p>
					{{ getLanguage('contact') }}
				</p>
			</div>
			<div class="ser-icon unsee element">
				<div class="process">
					<span class="img phone item" data-type="phone" title="Hotline" role="button" tabindex="0">
						<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 512 512">
							<path fill="currentColor"
								d="M493.4 24.6l-104-24c-11.3-2.6-22.9 3.3-27.5 13.9l-48 112c-4.2 9.8-1.4 21.3 6.9 28l60.6 49.6c-36 76.7-98.9 140.5-177.2 177.2l-49.6-60.6c-6.8-8.3-18.2-11.1-28-6.9l-112 48C3.9 366.5-2 378.1.6 389.4l24 104C27.1 504.2 36.7 512 48 512c256.1 0 464-207.5 464-464 0-11.2-7.7-20.9-18.6-23.4z">
							</path>
						</svg>
					</span>

					<span class="img zalo item" data-type="zalo" title="Zalo" role="button" tabindex="0">
						<svg width="25" height="25" xmlns="http://www.w3.org/2000/svg"
							xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" viewBox="0 0 614.501 613.667"
							xml:space="preserve">
							<path fill="currentColor"
								d="M464.721,301.399c-13.984-0.014-23.707,11.478-23.944,28.312c-0.251,17.771,9.168,29.208,24.037,29.202   c14.287-0.007,23.799-11.095,24.01-27.995C489.028,313.536,479.127,301.399,464.721,301.399z">
							</path>
							<path fill="currentColor"
								d="M291.83,301.392c-14.473-0.316-24.578,11.603-24.604,29.024c-0.02,16.959,9.294,28.259,23.496,28.502   c15.072,0.251,24.592-10.87,24.539-28.707C315.214,313.318,305.769,301.696,291.83,301.392z">
							</path>
							<path fill="currentColor"
								d="M310.518,3.158C143.102,3.158,7.375,138.884,7.375,306.3s135.727,303.142,303.143,303.142   c167.415,0,303.143-135.727,303.143-303.142S477.933,3.158,310.518,3.158z M217.858,391.083   c-33.364,0.818-66.828,1.353-100.133-0.343c-21.326-1.095-27.652-18.647-14.248-36.583c21.55-28.826,43.886-57.065,65.792-85.621   c2.546-3.305,6.214-5.996,7.15-12.705c-16.609,0-32.784,0.04-48.958-0.013c-19.195-0.066-28.278-5.805-28.14-17.652   c0.132-11.768,9.175-17.329,28.397-17.348c25.159-0.026,50.324-0.06,75.476,0.026c9.637,0.033,19.604,0.105,25.304,9.789   c6.22,10.561,0.284,19.512-5.646,27.454c-21.26,28.497-43.015,56.624-64.559,84.902c-2.599,3.41-5.119,6.88-9.453,12.725   c23.424,0,44.123-0.053,64.816,0.026c8.674,0.026,16.662,1.873,19.941,11.267C237.892,379.329,231.368,390.752,217.858,391.083z    M350.854,330.211c0,13.417-0.093,26.841,0.039,40.265c0.073,7.599-2.599,13.647-9.512,17.084   c-7.296,3.642-14.71,3.028-20.304-2.968c-3.997-4.281-6.214-3.213-10.488-0.422c-17.955,11.728-39.908,9.96-56.597-3.866   c-29.928-24.789-30.026-74.803-0.211-99.776c16.194-13.562,39.592-15.462,56.709-4.143c3.951,2.619,6.201,4.815,10.396-0.053   c5.39-6.267,13.055-6.761,20.271-3.357c7.454,3.509,9.935,10.165,9.776,18.265C350.67,304.222,350.86,317.217,350.854,330.211z    M395.617,369.579c-0.118,12.837-6.398,19.783-17.196,19.908c-10.779,0.132-17.593-6.966-17.646-19.512   c-0.179-43.352-0.185-86.696,0.007-130.041c0.059-12.256,7.302-19.921,17.896-19.222c11.425,0.752,16.992,7.448,16.992,18.833   c0,22.104,0,44.216,0,66.327C395.677,327.105,395.828,348.345,395.617,369.579z M463.981,391.868   c-34.399-0.336-59.037-26.444-58.786-62.289c0.251-35.66,25.304-60.713,60.383-60.396c34.631,0.304,59.374,26.306,58.998,61.986   C524.207,366.492,498.534,392.205,463.981,391.868z">
							</path>
						</svg>
					</span>


					<span class="img mess item" data-type="mess" title="Email" role="button" tabindex="0">
						<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
							class="bi bi-messenger" viewBox="0 0 16 16">
							<path
								d="M0 7.76C0 3.301 3.493 0 8 0s8 3.301 8 7.76-3.493 7.76-8 7.76c-.81 0-1.586-.107-2.316-.307a.639.639 0 0 0-.427.03l-1.588.702a.64.64 0 0 1-.898-.566l-.044-1.423a.639.639 0 0 0-.215-.456C.956 12.108 0 10.092 0 7.76zm5.546-1.459-2.35 3.728c-.225.358.214.761.551.506l2.525-1.916a.48.48 0 0 1 .578-.002l1.869 1.402a1.2 1.2 0 0 0 1.735-.32l2.35-3.728c.226-.358-.214-.761-.551-.506L9.728 7.381a.48.48 0 0 1-.578.002L7.281 5.98a1.2 1.2 0 0 0-1.735.32z" />
						</svg>
					</span>


					<span class="img map item" data-type="map" title="{{ getLanguage('address') }}" role="button" tabindex="0">
						<svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
							class="bi bi-pin-map" viewBox="0 0 16 16">
							<path fill-rule="evenodd"
								d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8l3-4z" />
							<path fill-rule="evenodd"
								d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
						</svg>
					</span>

				</div>
			</div>
			<div class="close-icon unsee element" title="{{ getLanguage('close') }}" role="button" tabindex="0" aria-label="{{ getLanguage('close') }}"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
					fill="currentColor" class="bi bi-x" viewBox="0 0 16 16">
					<path
						d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
				</svg>
			</div>
		</div>
	</div>
	<script>
		(function ($) {
			var $widget = $('.main-widget');
			if (!$widget.length) return;

			var $mainIcon = $widget.find('.main-icon');
			var $serIcon = $widget.find('.ser-icon');
			var $closeBtn = $widget.find('.out-circle > .close-icon');
			var $defContent = $widget.find('.def-content');
			var $defClose = $defContent.find('.def-header .close-icon');

			function openWidget() {
				$mainIcon.addClass('unsee');
				$serIcon.addClass('unsee');
				$closeBtn.removeClass('unsee');
				$defContent.removeClass('unsee');
				$defContent.find('.item').show();
			}

			function closeWidget() {
				$serIcon.addClass('unsee');
				$closeBtn.addClass('unsee');
				$mainIcon.removeClass('unsee');
				$defContent.addClass('unsee');
			}

			$mainIcon.on('click', function (e) {
				e.preventDefault();
				e.stopPropagation();
				openWidget();
			});

			$widget.on('click', '.out-circle > .close-icon, .def-header .close-icon', function (e) {
				e.preventDefault();
				e.stopPropagation();
				closeWidget();
			});

			$widget.on('keydown', '.out-circle > .close-icon, .def-header .close-icon', function (e) {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					closeWidget();
				}
			});
		})(jQuery);
	</script>



	<div class="liquid-bg"></div>

	<div class="popup-form">
		<div class="icon">
			<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
				<path
					d="m22 2.25h-3.25v-1.5c-.014-.404-.344-.726-.75-.726s-.736.322-.75.725v.001 1.5h-4.5v-1.5c-.014-.404-.344-.726-.75-.726s-.736.322-.75.725v.001 1.5h-4.5v-1.5c-.014-.404-.344-.726-.75-.726s-.736.322-.75.725v.001 1.5h-3.25c-1.104 0-2 .895-2 1.999v17.75c0 1.105.895 2 2 2h20c1.105 0 2-.895 2-2v-17.75c0-1.104-.896-1.999-2-1.999zm.5 19.75c0 .276-.224.499-.499.5h-20.001c-.276 0-.5-.224-.5-.5v-17.75c.001-.276.224-.499.5-.499h3.25v1.5c.014.404.344.726.75.726s.736-.322.75-.725v-.001-1.5h4.5v1.5c.014.404.344.726.75.726s.736-.322.75-.725v-.001-1.5h4.5v1.5c.014.404.344.726.75.726s.736-.322.75-.725v-.001-1.5h3.25c.276 0 .499.224.499.499z">
				</path>
				<path d="m5.25 9h3v2.25h-3z"></path>
				<path d="m5.25 12.75h3v2.25h-3z"></path>
				<path d="m5.25 16.5h3v2.25h-3z"></path>
				<path d="m10.5 16.5h3v2.25h-3z"></path>
				<path d="m10.5 12.75h3v2.25h-3z"></path>
				<path d="m10.5 9h3v2.25h-3z"></path>
				<path d="m15.75 16.5h3v2.25h-3z"></path>
				<path d="m15.75 12.75h3v2.25h-3z"></path>
				<path d="m15.75 9h3v2.25h-3z"></path>
			</svg>
		</div>
		<div class="content">
			<div class="form-datlich">
				<h4>
					{{ getLanguage('send_request') }}

				</h4>
				<span class="content-form">
					{{ getLanguage('contact_form_intro') }}
				</span>
				<div id="pagelogin">
					@if (session('success'))
					<div class="alert alert-success mt-2 mb-2">{{ session('success') }}</div>
					@endif
					@if (session('error'))
					<div class="alert alert-danger mt-2 mb-2">{{ session('error') }}</div>
					@endif
					<form accept-charset="UTF-8" action="{{ route('postcontact') }}" class="contact-form" method="post">
						@csrf
						<input type="hidden" name="redirect_url" value="{{ url()->current() }}">
						<input type="hidden" name="mess" value="{{ getLanguage('send_request') }}">

						<div class="form-signup clearfix">
							<div class="group_contact row row-fix">
								<fieldset class="form-group col-12 col-fix">
									<label>{{ getLanguage('full_name_colon') }}</label>
									<input placeholder="{{ getLanguage('full_name_placeholder') }}" type="text" class="form-control form-control-lg"
										required value="{{ old('name') }}" name="name">
								</fieldset>
								<fieldset class="form-group col-12 col-fix">
									<label>{{ getLanguage('email_colon') }}</label>
									<input placeholder="Email" type="email"
										pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" required id="email1"
										class="form-control form-control-lg" value="{{ old('email') }}" name="email">
								</fieldset>
								<fieldset class="form-group col-12 col-fix">
									<label>{{ getLanguage('phone_number_colon') }}</label>
									<input placeholder="{{ getLanguage('phone_placeholder') }}" type="tel"
										class="form-control form-control-lg" required value="{{ old('phone') }}" name="phone">
								</fieldset>

								<fieldset class="form-group form-group-textarea col-12 col-fix d-none">
									<label>{{ getLanguage('note_colon') }}</label>
									<textarea placeholder="{{ getLanguage('note') }}" id="comment"
										class="form-control content-area form-control-lg" rows="5"></textarea>
								</fieldset>
								<div class="submit col-12 col-fix">
									<button type="submit" class="btn-primary button_45 btn button-style">{{ getLanguage('contact_now') }}
										<div class="icon">
											<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
												style="enable-background:new 0 0 50 50;" xml:space="preserve">
												<g>
													<path
														d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
													</path>
													<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
												</g>
											</svg>
										</div>
									</button>
								</div>

							</div>
						</div>

					</form>
				</div>
			</div>



			<a title="{{ getLanguage('close') }}" class="close-popup-form">
				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px"
					y="0px" viewBox="0 0 512.001 512.001" style="enable-background:new 0 0 512.001 512.001;"
					xml:space="preserve">
					<g>
						<g>
							<path
								d="M284.286,256.002L506.143,34.144c7.811-7.811,7.811-20.475,0-28.285c-7.811-7.81-20.475-7.811-28.285,0L256,227.717    L34.143,5.859c-7.811-7.811-20.475-7.811-28.285,0c-7.81,7.811-7.811,20.475,0,28.285l221.857,221.857L5.858,477.859    c-7.811,7.811-7.811,20.475,0,28.285c3.905,3.905,9.024,5.857,14.143,5.857c5.119,0,10.237-1.952,14.143-5.857L256,284.287    l221.857,221.857c3.905,3.905,9.024,5.857,14.143,5.857s10.237-1.952,14.143-5.857c7.811-7.811,7.811-20.475,0-28.285    L284.286,256.002z">
							</path>
						</g>
					</g>
				</svg>
			</a>
		</div>
	</div>
	<script>
		$('.popup-form .icon').click(function () {
			$(".popup-form").toggleClass("active");
		});
		$('.close-popup-form').click(function () {
			$(".popup-form").toggleClass("active");
		});

		@if (session('success') || session('error'))
		$('.popup-form').addClass('active');
		@else
		setTimeout(function () {
			$('.popup-form').addClass('active');
		}, 30000);
		@endif
	</script>
      @yield('js')
   </body>
</html>