@php
   $lazyPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
   $absUrl = function ($url) {
      $url = trim((string) $url);
      if ($url === '') {
         return '';
      }
      if (preg_match('#^https?://#i', $url) || strpos($url, 'mailto:') === 0 || strpos($url, 'tel:') === 0) {
         return $url;
      }
      return 'https://' . ltrim($url, '/');
   };
   $telHref = function ($phone) {
      $digits = preg_replace('/[^\d+]/', '', (string) $phone);
      return $digits !== '' ? 'tel:' . $digits : '';
   };

   $footerAddress = cmsText(filled(optional($setting)->address1)
      ? $setting->address1
      : 'Số 423 Đường Minh Khai, Phường Vĩnh Tuy, TP Hà Nội');
   $footerAddress2 = filled(optional($setting)->address2) ? cmsText($setting->address2) : '';
   $footerPhone = filled(optional($setting)->phone1) ? $setting->phone1 : '0903 246 456';
   $footerPhone2 = filled(optional($setting)->phone2) ? $setting->phone2 : '';
   $footerEmail = filled(optional($setting)->email) ? $setting->email : 'Nhubien@lienan.com.vn';
   $footerBrand = filled(optional($setting)->company) ? $setting->company : 'LIEN AN JSC';
   $footerLogo = filled(optional($setting)->logo_footer)
      ? $setting->logo_footer
      : (filled(optional($setting)->logo) ? $setting->logo : '/frontend/images/logo.png');
   $footerFacebook = filled(optional($setting)->facebook) ? $absUrl($setting->facebook) : '';
   $footerGoogle = filled(optional($setting)->google) ? $absUrl($setting->google) : '';
   $footerContent = filled(optional($setting)->footer_content) ? $setting->footer_content : '';

   $policyPages = collect($pageContent ?? [])
      ->filter(function ($page) {
         return optional($page)->type === 'ho-tro-khanh-hang' && filled(optional($page)->slug);
      })
      ->values();
@endphp
<footer class="footer">
   <div class="footer-thumb lazyload"
      data-src="http://cdn.hstatic.net/themes/200001152744/1001466322/14/footer-bg.png?v=1100">

      <div class="container">
         <div class="top-footer">
            <div class="row row-fix">
               <div class="col-md-4 col-fix">
                  <div class="icon">
                     <svg viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg">
                        <path
                           d="M512 1012.8c-253.6 0-511.2-54.4-511.2-158.4 0-92.8 198.4-131.2 283.2-143.2h3.2c12 0 22.4 8.8 24 20.8 0.8 6.4-0.8 12.8-4.8 17.6-4 4.8-9.6 8.8-16 9.6-176.8 25.6-242.4 72-242.4 96 0 44.8 180.8 110.4 463.2 110.4s463.2-65.6 463.2-110.4c0-24-66.4-70.4-244.8-96-6.4-0.8-12-4-16-9.6-4-4.8-5.6-11.2-4.8-17.6 1.6-12 12-20.8 24-20.8h3.2c85.6 12 285.6 50.4 285.6 143.2 0.8 103.2-256 158.4-509.6 158.4z m-16.8-169.6c-12-11.2-288.8-272.8-288.8-529.6 0-168 136.8-304.8 304.8-304.8S816 145.6 816 313.6c0 249.6-276.8 517.6-288.8 528.8l-16 16-16-15.2zM512 56.8c-141.6 0-256.8 115.2-256.8 256.8 0 200.8 196 416 256.8 477.6 61.6-63.2 257.6-282.4 257.6-477.6C768.8 172.8 653.6 56.8 512 56.8z m0 392.8c-80 0-144.8-64.8-144.8-144.8S432 160 512 160c80 0 144.8 64.8 144.8 144.8 0 80-64.8 144.8-144.8 144.8zM512 208c-53.6 0-96.8 43.2-96.8 96.8S458.4 401.6 512 401.6c53.6 0 96.8-43.2 96.8-96.8S564.8 208 512 208z"
                           fill=""></path>
                     </svg>
                  </div>
                  <div class="info">
                     <b>{{ getLanguage('address_colon') }}
                     </b>
                     <span>
                        {{ $footerAddress }}
                        @if ($footerAddress2)
                           <br>{{ $footerAddress2 }}
                        @endif
                     </span>
                  </div>
               </div>
               <div class="col-md-4 col-fix">
                  <div class="icon">
                     <svg version="1.1" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 487.766 487.766"
                        xml:space="preserve">
                        <path
                           d="M345.487,487.566c2.2,0.1,4.3,0.2,6.5,0.2c23.5,0,43.1-8.5,58.5-25.2c0.1-0.1,0.3-0.3,0.4-0.4 c5.5-6.6,11.7-12.6,18.3-18.9c4.5-4.3,9.1-8.7,13.4-13.3c20.5-21.4,20.4-48.5-0.2-69.1l-57-57c-9.8-10.2-21.5-15.6-33.9-15.6 c-12.3,0-24.1,5.3-34.2,15.4l-33.7,33.7c-3-1.7-6.1-3.2-9.1-4.7c-3.8-1.9-7.3-3.7-10.4-5.6c-30.9-19.6-58.9-45.2-85.7-78.1 c-13.5-17-22.4-31.2-28.7-45.8c8.8-8,17-16.3,24.9-24.4c2.9-2.9,5.8-5.9,8.8-8.9c21.4-21.4,21.4-47.9,0-69.2l-28.3-28.3 c-3.3-3.3-6.5-6.6-9.7-9.8c-6.3-6.4-12.8-13.1-19.3-19.1c-9.8-9.8-21.4-14.9-33.7-14.9c-12.2,0-24,5.1-34.2,14.9l-35.5,35.4 c-13,13-20.4,28.8-22,47.1c-1.8,22.8,2.4,47,13.2,76.2c16.7,45.1,41.8,87,79,131.8c45.3,54,99.7,96.7,161.9,126.8 C278.487,472.066,310.187,485.266,345.487,487.566z M111.787,318.266c-35.4-42.6-59.1-82.2-74.8-124.6 c-9.7-26.1-13.3-46.4-11.8-65.7c1.1-12.5,5.9-22.9,14.9-31.8l35.3-35.3c5.4-5.2,11.3-7.9,17.1-7.9c5.7,0,11.3,2.7,16.7,8 c6.3,5.9,12.4,12.1,18.8,18.6c3.2,3.3,6.5,6.7,9.9,10l28.3,28.3c11.6,11.6,11.6,23,0,34.6c-3,3-6,6-8.9,9 c-8.8,8.9-17,17.3-26.1,25.4c-0.2,0.2-0.3,0.3-0.5,0.5c-8.1,8.1-6.9,15.9-4.9,21.7c0.1,0.3,0.2,0.5,0.3,0.8 c7.3,17.6,17.6,34.3,33.4,54.3c28.5,35.1,58.5,62.4,91.7,83.5c4.1,2.6,8.4,4.8,12.6,6.9c3.8,1.9,7.3,3.7,10.4,5.6 c0.4,0.2,0.7,0.4,1.1,0.6c3.2,1.6,6.3,2.4,9.5,2.4c7.9,0,12.9-5,14.5-6.7l35.5-35.5c5.4-5.4,11.2-8.2,16.9-8.2 c7,0,12.7,4.4,16.4,8.2l57.2,57.2c14,14,7.6,26.6-0.3,34.9c-4,4.3-8.2,8.3-12.6,12.6c-6.7,6.4-13.6,13.1-19.9,20.6 c-10.8,11.6-23.6,17-40.3,17c-1.6,0-3.3-0.1-4.9-0.2c-31.1-2-59.9-14.1-81.6-24.4 C206.487,410.166,154.787,369.666,111.787,318.266z">
                        </path>
                        <path
                           d="M268.087,89.266c-6.7-1.1-13,3.4-14.1,10c-1.1,6.7,3.4,13,10,14.1c27.5,4.7,52.5,17.7,72.5,37.6 c19.9,19.9,32.9,45,37.6,72.5c1,6,6.2,10.2,12.1,10.2c0.7,0,1.4-0.1,2.1-0.2c6.7-1.1,11.2-7.5,10-14.1 c-5.5-32.5-20.9-62.2-44.4-85.7C330.187,110.066,300.587,94.766,268.087,89.266z">
                        </path>
                        <path
                           d="M475.187,229.466c0.7,0,1.4-0.1,2.1-0.2c6.7-1.1,11.2-7.5,10-14.1c-9.1-53.8-34.5-102.7-73.4-141.6 c-39-38.9-87.9-64.3-141.7-73.4c-6.7-1.1-13,3.4-14.1,10c-1.1,6.7,3.4,13,10,14.1c48.7,8.3,93.1,31.3,128.4,66.6 s58.3,79.7,66.6,128.4C464.087,225.266,469.287,229.466,475.187,229.466z">
                        </path>
                     </svg>
                  </div>
                  <div class="info">
                     <b>{{ getLanguage('phone_number_colon') }}
                     </b>
                     <a title="{{ $footerPhone }}" href="{{ $telHref($footerPhone) }}">{{ $footerPhone }}</a>
                     @if ($footerPhone2)
                        <span> - </span>
                        <a title="{{ $footerPhone2 }}" href="{{ $telHref($footerPhone2) }}">{{ $footerPhone2 }}</a>
                     @endif
                  </div>
               </div>
               <div class="col-md-4 col-fix">
                  <div class="icon">
                     <svg height="200px" width="200px" version="1.1" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                        xml:space="preserve">


                        <path class="st0"
                           d="M510.746,110.361c-2.128-10.754-6.926-20.918-13.926-29.463c-1.422-1.794-2.909-3.39-4.535-5.009 c-12.454-12.52-29.778-19.701-47.531-19.701H67.244c-17.951,0-34.834,7-47.539,19.708c-1.608,1.604-3.099,3.216-4.575,5.067 c-6.97,8.509-11.747,18.659-13.824,29.428C0.438,114.62,0,119.002,0,123.435v265.137c0,9.224,1.874,18.206,5.589,26.745 c3.215,7.583,8.093,14.772,14.112,20.788c1.516,1.509,3.022,2.901,4.63,4.258c12.034,9.966,27.272,15.45,42.913,15.45h377.51 c15.742,0,30.965-5.505,42.967-15.56c1.604-1.298,3.091-2.661,4.578-4.148c5.818-5.812,10.442-12.49,13.766-19.854l0.438-1.05 c3.646-8.377,5.497-17.33,5.497-26.628V123.435C512,119.06,511.578,114.649,510.746,110.361z M34.823,99.104 c0.951-1.392,2.165-2.821,3.714-4.382c7.689-7.685,17.886-11.914,28.706-11.914h377.51c10.915,0,21.115,4.236,28.719,11.929 c1.313,1.327,2.567,2.8,3.661,4.272l2.887,3.88l-201.5,175.616c-6.212,5.446-14.21,8.443-22.523,8.443 c-8.231,0-16.222-2.99-22.508-8.436L32.19,102.939L34.823,99.104z M26.755,390.913c-0.109-0.722-0.134-1.524-0.134-2.341V128.925 l156.37,136.411L28.199,400.297L26.755,390.913z M464.899,423.84c-6.052,3.492-13.022,5.344-20.145,5.344H67.244 c-7.127,0-14.094-1.852-20.142-5.344l-6.328-3.668l159.936-139.379l17.528,15.246c10.514,9.128,23.922,14.16,37.761,14.16 c13.89,0,27.32-5.032,37.827-14.16l17.521-15.253L471.228,420.18L464.899,423.84z M485.372,388.572 c0,0.803-0.015,1.597-0.116,2.304l-1.386,9.472L329.012,265.409l156.36-136.418V388.572z">
                        </path>
                     </svg>
                  </div>
                  <div class="info">
                     <b>{{ getLanguage('email_colon') }}
                     </b>
                     <a title="{{ $footerEmail }}" href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>

                  </div>
               </div>
            </div>
         </div>
         <div class="mid-footer">

            <div class="row row-fix">
               <div class="col-12 col-md-12 col-lg-12 col-xl-5  col-fix">
                  <div class=" ft-info">
                     <a href="{{ route('home') }}" class="logo-ft" title="{{ $footerBrand }}">
                        <img style="max-height: 80px;  width: auto;" width="414" height="85"
                           class="lazyload"
                           src="{{ $lazyPng }}"
                           data-src="{{ $footerLogo }}" alt="{{ $footerBrand }}">
                     </a>
                     @if ($footerContent)
                        <div class="footer-content mt-2">{!! cmsText($footerContent) !!}</div>
                     @endif
                     <ul class="social">
                        @if ($footerFacebook)
                        <li>
                           <a href="{{ $footerFacebook }}" target="_blank" rel="noopener noreferrer" title="Facebook"><img width="32" height="32" title="Facebook"
                                 class="lazyload"
                                 src="{{ $lazyPng }}"
                                 data-src="/frontend/images/facebook.webp"></a>
                        </li>
                        @endif

                        @if ($footerGoogle)
                        <li>
                           <a href="{{ $footerGoogle }}" target="_blank" rel="noopener noreferrer" title="Social"><img width="32" height="32" title="Social"
                                 class="lazyload"
                                 src="{{ $lazyPng }}"
                                 data-src="/frontend/images/youtube.webp"></a>
                        </li>
                        @endif
                     </ul>
                  </div>
               </div>
               <div class="col-6 col-md-6 col-lg-4 col-xl-2 link-list col-footer footer-click col-fix">
                  <h4 class="title-menu">
                     {{ getLanguage('policy') }}

                  </h4>
                  <div class="group-address d-none">
                     <ul>
                        <li>
                           <b>{{ getLanguage('address_colon') }}
                           </b>
                           <span>
                              {{ $footerAddress }}
                           </span>
                        </li>
                        <li>
                           <b>{{ getLanguage('phone_colon') }}
                           </b>
                           <a title="{{ $footerPhone }}" href="{{ $telHref($footerPhone) }}">{{ $footerPhone }}</a>
                        </li>
                        <li>
                           <b>{{ getLanguage('email_colon') }}
                           </b>
                           <a title="{{ $footerEmail }}" href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>
                        </li>
                     </ul>
                  </div>
                  <ul class="list-menu hidden-mobile">
                     @forelse ($policyPages as $page)
                     <li>
                        <a href="{{ route('pagecontent', ['slug' => $page->slug]) }}" title="{{ cmsText($page->title) }}">{{ cmsText($page->title) }}</a>
                     </li>
                     @empty
                     <li>
                        <a href="{{ route('fag') }}" title="{{ getLanguage('faq') }}">{{ getLanguage('faq') }}</a>
                     </li>
                     <li>
                        <a href="{{ route('lienHe') }}" title="{{ getLanguage('contact') }}">{{ getLanguage('contact') }}</a>
                     </li>
                     @endforelse
                  </ul>
               </div>
               <div class="col-6 col-md-6 col-lg-4 col-xl-2 link-list col-footer footer-click col-fix">
                  <h4 class="title-menu">
                     {{ getLanguage('support') }}
                  </h4>
                  <ul class="list-menu hidden-mobile">
                     <li>
                        <a href="{{ route('lienHe') }}" title="{{ getLanguage('contact') }}">{{ getLanguage('contact') }}</a>
                     </li>
                     <li>
                        <a href="{{ route('aboutUs') }}" title="{{ getLanguage('menu_about') }}">{{ getLanguage('menu_about') }}</a>
                     </li>
                     {{-- <li>
                        <a href="{{ route('fag') }}" title="{{ getLanguage('faq') }}">{{ getLanguage('faq') }}</a>
                     </li>
                     <li>
                        <a href="{{ route('baogia') }}" title="{{ getLanguage('request_quote') }}">{{ getLanguage('request_quote') }}</a>
                     </li> --}}
                     {{-- <li>
                        <a href="{{ route('duanTieuBieu') }}" title="{{ getLanguage('menu_projects') }}">{{ getLanguage('menu_projects') }}</a>
                     </li> --}}
                  </ul>
               </div>
               <div class="col-12 col-md-12 col-lg-4 col-xl-3 link-list col-footer footer-click col-fix">
                  <h4 class="title-menu">
                    {{ getLanguage('location') }}

                  </h4>
                  {!!$setting->iframe_map!!}
               </div>
            </div>
         </div>


      </div>
      <div id="copyright" class="copyright">

         <span class="copy-right">

            © {{ getLanguage('copyright') }} <b>{{ $footerBrand }}</b>.
         </span>
         <span class="opacity1">
            {{ getLanguage('provided_by') }}
            <a href="{{ route('home') }}">LIEN AN JSC</a>
         </span>

      </div>
   </div>
</footer>
