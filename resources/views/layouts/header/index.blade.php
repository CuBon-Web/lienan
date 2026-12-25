<div class="opacity_menu"></div>
<header class="header">
   <div class="container">
      <div class="topbar">
         <div class="row">
            <div class="col-lg-6 col-md-7 top-bar-left">
               {{-- <ul>
                  <li>
                     <a title="{{$setting->email}}" href="">
                        <div class="icon">
                           <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                              stroke="#ffffff">
                              <path
                                 d="M3 8L8.44992 11.6333C9.73295 12.4886 10.3745 12.9163 11.0678 13.0825C11.6806 13.2293 12.3194 13.2293 12.9322 13.0825C13.6255 12.9163 14.2671 12.4886 15.5501 11.6333L21 8M6.2 19H17.8C18.9201 19 19.4802 19 19.908 18.782C20.2843 18.5903 20.5903 18.2843 20.782 17.908C21 17.4802 21 16.9201 21 15.8V8.2C21 7.0799 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V15.8C3 16.9201 3 17.4802 3.21799 17.908C3.40973 18.2843 3.71569 18.5903 4.09202 18.782C4.51984 19 5.07989 19 6.2 19Z"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>
                        </div>
                        {{$setting->email}}
                     </a>
                  </li>
                  <li>
                     <a title="{{$setting->phone1}}" href="">
                        <div class="icon">
                           <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="#ffffff"
                              stroke="#ffffff">

                              <path fill-rule="evenodd" clip-rule="evenodd"
                                 d="M4.7177 3.0919C5.94388 1.80096 7.9721 2.04283 8.98569 3.47641L10.2467 5.25989C11.0574 6.40656 10.9889 8.00073 10.0214 9.0194L9.7765 9.27719C9.77582 9.27897 9.7751 9.2809 9.77436 9.28299C9.76142 9.31935 9.7287 9.43513 9.7609 9.65489C9.82765 10.1104 10.1793 11.0361 11.607 12.5392C13.0391 14.0469 13.9078 14.4023 14.3103 14.4677C14.484 14.4959 14.5748 14.4714 14.6038 14.4612L15.0124 14.031C15.8862 13.111 17.2485 12.9298 18.347 13.5621L20.2575 14.6617C21.8904 15.6016 22.2705 17.9008 20.9655 19.2747L19.545 20.7703C19.1016 21.2371 18.497 21.6355 17.75 21.7092C15.9261 21.8893 11.701 21.6548 7.27161 16.9915C3.13844 12.64 2.35326 8.85513 2.25401 7.00591L2.92011 6.97016L2.25401 7.00591C2.20497 6.09224 2.61224 5.30855 3.1481 4.7444L4.7177 3.0919ZM7.7609 4.34237C7.24855 3.61773 6.32812 3.57449 5.80528 4.12493L4.23568 5.77743C3.90429 6.12632 3.73042 6.52621 3.75185 6.92552C3.83289 8.43533 4.48307 11.8776 8.35919 15.9584C12.4234 20.2373 16.1676 20.3581 17.6026 20.2165C17.8864 20.1885 18.1783 20.031 18.4574 19.7373L19.8779 18.2417C20.4907 17.5965 20.3301 16.4342 19.5092 15.9618L17.5987 14.8621C17.086 14.567 16.4854 14.6582 16.1 15.064L15.6445 15.5435L15.1174 15.0428C15.6445 15.5435 15.6438 15.5442 15.6432 15.545L15.6417 15.5464L15.6388 15.5495L15.6324 15.556L15.6181 15.5701C15.6078 15.5801 15.5959 15.591 15.5825 15.6028C15.5556 15.6264 15.5223 15.6533 15.4824 15.6816C15.4022 15.7384 15.2955 15.8009 15.1606 15.8541C14.8846 15.963 14.5201 16.0214 14.0699 15.9483C13.1923 15.8058 12.0422 15.1755 10.5194 13.5722C8.99202 11.9642 8.40746 10.7645 8.27675 9.87234C8.21022 9.41827 8.26346 9.05468 8.36116 8.78011C8.40921 8.64508 8.46594 8.53742 8.51826 8.45566C8.54435 8.41489 8.56922 8.38075 8.5912 8.35298C8.60219 8.33909 8.61246 8.32678 8.62182 8.31603L8.63514 8.30104L8.64125 8.29441L8.64415 8.2913L8.64556 8.2898C8.64625 8.28907 8.64694 8.28835 9.17861 8.79333L8.64695 8.28834L8.93376 7.98637C9.3793 7.51731 9.44403 6.72292 9.02189 6.12586L7.7609 4.34237Z">
                              </path>
                              <path
                                 d="M13.2595 1.87983C13.3257 1.47094 13.7122 1.19357 14.1211 1.25976C14.1464 1.26461 14.2279 1.27983 14.2705 1.28933C14.3559 1.30834 14.4749 1.33759 14.6233 1.38082C14.9201 1.46726 15.3347 1.60967 15.8323 1.8378C16.8286 2.29456 18.1544 3.09356 19.5302 4.46936C20.906 5.84516 21.705 7.17097 22.1617 8.16725C22.3899 8.66487 22.5323 9.07947 22.6187 9.37625C22.6619 9.52466 22.6912 9.64369 22.7102 9.72901C22.7197 9.77168 22.7267 9.80594 22.7315 9.83125L22.7373 9.86245C22.8034 10.2713 22.5286 10.6739 22.1197 10.7401C21.712 10.8061 21.3279 10.53 21.2601 10.1231C21.258 10.1121 21.2522 10.0828 21.2461 10.0551C21.2337 9.9997 21.2124 9.91188 21.1786 9.79572C21.1109 9.56339 20.9934 9.21806 20.7982 8.79238C20.4084 7.94207 19.7074 6.76789 18.4695 5.53002C17.2317 4.29216 16.0575 3.59117 15.2072 3.20134C14.7815 3.00618 14.4362 2.88865 14.2038 2.82097C14.0877 2.78714 13.9417 2.75363 13.8863 2.7413C13.4793 2.67347 13.1935 2.28755 13.2595 1.87983Z">
                              </path>
                              <path fill-rule="evenodd" clip-rule="evenodd"
                                 d="M13.4861 5.32931C13.5999 4.93103 14.015 4.70041 14.4133 4.81421L14.2072 5.53535C14.4133 4.81421 14.4136 4.81431 14.414 4.81441L14.4147 4.81462L14.4162 4.81506L14.4196 4.81604L14.4273 4.81835L14.4471 4.82451C14.4622 4.82934 14.481 4.83562 14.5035 4.84358C14.5484 4.85952 14.6077 4.88218 14.6805 4.91339C14.8262 4.97582 15.0253 5.07224 15.2698 5.21695C15.7593 5.50664 16.4275 5.98781 17.2124 6.77279C17.9974 7.55776 18.4786 8.22595 18.7683 8.71541C18.913 8.95992 19.0094 9.15899 19.0718 9.30467C19.103 9.37748 19.1257 9.43683 19.1416 9.48175C19.1496 9.5042 19.1559 9.52303 19.1607 9.5381L19.1669 9.55789L19.1692 9.56564L19.1702 9.56898L19.1706 9.57051L19.1708 9.57124C19.1709 9.5716 19.171 9.57195 18.4499 9.77799L19.171 9.57195C19.2848 9.97023 19.0542 10.3853 18.6559 10.4991C18.261 10.612 17.8496 10.3862 17.7317 9.99414L17.728 9.98336C17.7227 9.96833 17.7116 9.93875 17.6931 9.89555C17.6561 9.80921 17.589 9.66798 17.4774 9.47939C17.2544 9.10265 16.8517 8.5334 16.1518 7.83345C15.4518 7.13349 14.8826 6.73079 14.5058 6.50782C14.3172 6.3962 14.176 6.32911 14.0897 6.2921C14.0465 6.27359 14.0169 6.26256 14.0019 6.25722L13.9911 6.25353C13.599 6.13565 13.3733 5.7242 13.4861 5.32931Z">
                              </path>
                           </svg>
                        </div>
                        {{$setting->phone1}}
                     </a>
                  </li>
               </ul> --}}
            </div>
            <div class="col-lg-6 col-md-5 top-bar-right d-none d-md-block">
               <ul class="social">

                  <li>
                     <a href="{{$setting->facebook}}" title="Facebook"><img width="40" height="40" title="Facebook"
                           class="lazyload"
                           src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAANSURBVBhXYzh8+PB/AAffA0nNPuCLAAAAAElFTkSuQmCC"
                           data-src="/frontend/images/facebook.webp"></a>
                  </li>


                  <li>
                     <a href="{{$setting->fax}}" title="Youtube"><img width="40" height="40" title="Youtube" class="lazyload"
                           src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsQAAA7EAZUrDhsAAAANSURBVBhXYzh8+PB/AAffA0nNPuCLAAAAAElFTkSuQmCC"
                           data-src="/frontend/images/youtube.webp"></a>
                  </li>



               </ul>
            </div>
         </div>
      </div>
      <div class="header-thumb">
         <div class="row row-fix align-items-center">
            <div class="col-12 col-md-6 col-lg-2 col-xl-2 col-fix margin-0 d-flex align-items-center">

               <a href="{{route('home')}}" class="logo" title="Logo">
                  <img width="300" height="130" src="{{$setting->logo}}" alt="{{ cmsText($setting->webname) }}">
               </a>
            </div>
            <div class="col-12 col-lg-7 col-xl-7 col-fix margin-0 header-menu">


               <div class="header-menu-des">
                  <nav class="header-nav">
                     <ul class="item_big">
                        <li class="d-block d-lg-none title-danhmuc"><span>{{ cmsText($setting->webname) }}</span></li>
                        <li class="nav-item active  ">
                           <a class="a-img" href="{{route('home')}}" title="{{ getLanguage('menu_home') }}">
                              {{ getLanguage('menu_home') }}
                           </a>
                        </li>
                        <li class="nav-item  ">
                           <a class="a-img" href="{{route('aboutUs')}}" title="{{ getLanguage('menu_about') }}">
                              {{ getLanguage('menu_about') }}
                           </a>
                        </li>

                        <li class="nav-item   has-mega ">
                           <a class="a-img caret-down" href="{{ route('allProduct') }}" title="{{ getLanguage('menu_products') }}">
                              {{ getLanguage('menu_products') }}
                           </a>
                           <i class="fa fa-caret-down"></i>
                           <div class="mega-content d-lg-block d-none">

                              <ul class="level0">
                                 @foreach ($categoryhome as $item)
                                    @php
                                       $cateName = cmsText($item->name);
                                       $cateUrl = route('allListProCate', ['danhmuc' => $item->slug]);
                                       $hasChild = count($item->typeCate) > 0;
                                    @endphp
                                    <li class="level1 parent item{{ $hasChild ? ' fix-navs' : '' }}"
                                       @if ($hasChild) data-title="{{ $cateName }}" data-link="{{ $cateUrl }}" @endif>
                                       <a class="hmega" href="{{ $cateUrl }}" title="{{ $cateName }}">{{ $cateName }}</a>
                                       @if ($hasChild)
                                       <ul class="level1">
                                          @foreach ($item->typeCate as $type)
                                             @php
                                                $typeName = cmsText($type->name);
                                                $typeUrl = route('allListType', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug]);
                                                $hasTypeTwo = count($type->typetwo) > 0;
                                             @endphp
                                             <li class="level2">
                                                <a href="{{ $typeUrl }}" title="{{ $typeName }}">{{ $typeName }}</a>
                                                @if ($hasTypeTwo)
                                                <ul class="level2">
                                                   @foreach ($type->typetwo as $typeTwo)
                                                      @php
                                                         $typeTwoName = cmsText($typeTwo->name);
                                                         $typeTwoUrl = route('allListTypeTwo', [
                                                            'danhmuc' => $item->slug,
                                                            'loaidanhmuc' => $type->slug,
                                                            'loai2' => $typeTwo->slug,
                                                         ]);
                                                      @endphp
                                                      <li>
                                                         <a href="{{ $typeTwoUrl }}" title="{{ $typeTwoName }}">{{ $typeTwoName }}</a>
                                                      </li>
                                                   @endforeach
                                                </ul>
                                                @endif
                                             </li>
                                          @endforeach
                                       </ul>
                                       @endif
                                    </li>
                                 @endforeach
                              </ul>


                           </div>
                           <ul class="item_small d-lg-none d-block">
                              @foreach ($categoryhome as $item)
                                 @php
                                    $cateName = cmsText($item->name);
                                    $cateUrl = route('allListProCate', ['danhmuc' => $item->slug]);
                                    $hasChild = count($item->typeCate) > 0;
                                 @endphp
                                 <li>
                                    <a class="{{ $hasChild ? 'caret-down' : '' }}" href="{{ $cateUrl }}" title="{{ $cateName }}">
                                       {{ $cateName }}
                                    </a>
                                    @if ($hasChild)
                                    <i class="fa fa-caret-down"></i>
                                    <ul>
                                       @foreach ($item->typeCate as $type)
                                          @php
                                             $typeName = cmsText($type->name);
                                             $typeUrl = route('allListType', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug]);
                                             $hasTypeTwo = count($type->typetwo) > 0;
                                          @endphp
                                          <li>
                                             <a class="{{ $hasTypeTwo ? 'caret-down' : 'a3' }}" href="{{ $typeUrl }}" title="{{ $typeName }}">{{ $typeName }}</a>
                                             @if ($hasTypeTwo)
                                             <i class="fa fa-caret-down"></i>
                                             <ul>
                                                @foreach ($type->typetwo as $typeTwo)
                                                   @php
                                                      $typeTwoName = cmsText($typeTwo->name);
                                                      $typeTwoUrl = route('allListTypeTwo', [
                                                         'danhmuc' => $item->slug,
                                                         'loaidanhmuc' => $type->slug,
                                                         'loai2' => $typeTwo->slug,
                                                      ]);
                                                   @endphp
                                                   <li>
                                                      <a href="{{ $typeTwoUrl }}" title="{{ $typeTwoName }}" class="a3">{{ $typeTwoName }}</a>
                                                   </li>
                                                @endforeach
                                             </ul>
                                             @endif
                                          </li>
                                       @endforeach
                                    </ul>
                                    @endif
                                 </li>
                              @endforeach
                           </ul>
                        </li>
                        {{-- <li class="nav-item  ">
                           <a class="a-img" href="{{ route('duanTieuBieu') }}" title="{{ getLanguage('menu_projects') }}">
                              {{ getLanguage('menu_projects') }}
                           </a>
                        </li> --}}
                        @php $newsCates = $blogCate ?? collect(); @endphp
                        <li class="nav-item  ">
                           <a class="a-img{{ $newsCates->count() ? ' caret-down' : '' }}" href="{{ route('allListBlog') }}" title="{{ getLanguage('menu_news') }}">
                              {{ getLanguage('menu_news') }}
                           </a>
                           @if ($newsCates->count())
                           <i class="fa fa-caret-down"></i>
                           <ul class="item_small">
                              @foreach ($newsCates as $item)
                                 @php
                                    $newsCateName = cmsText($item->name);
                                    $newsCateUrl = route('listCateBlog', ['slug' => $item->slug]);
                                    $newsTypes = $item->typeCate ?? collect();
                                 @endphp
                                 <li>
                                    <a class="{{ $newsTypes->count() ? 'caret-down' : '' }}" href="{{ $newsCateUrl }}" title="{{ $newsCateName }}">
                                       {{ $newsCateName }}
                                    </a>
                                    @if ($newsTypes->count())
                                    <i class="fa fa-caret-down"></i>
                                    <ul>
                                       @foreach ($newsTypes as $type)
                                          @php
                                             $newsTypeName = cmsText($type->name);
                                             $newsTypeUrl = route('listTypeBlog', ['slug' => $type->slug]);
                                          @endphp
                                          <li>
                                             <a href="{{ $newsTypeUrl }}" title="{{ $newsTypeName }}" class="a3">{{ $newsTypeName }}</a>
                                          </li>
                                       @endforeach
                                    </ul>
                                    @endif
                                 </li>
                              @endforeach
                           </ul>
                           @endif
                        </li>
                        <li class="nav-item  ">
                           <a class="a-img" href="{{ route('lienHe') }}" title="{{ getLanguage('contact') }}">
                              {{ getLanguage('contact') }}
                           </a>
                        </li>
                        {{-- <li class="nav-item  ">
                           <a class="a-img" href="{{ route('fag') }}" title="FAQs">
                              FAQs
                           </a>
                        </li> --}}



                     </ul>
                  </nav>
                  <div class="control-menu d-none">
                     <a href="" id="prev">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                           <path fill="#fff"
                              d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 278.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z" />
                        </svg>
                     </a>
                     <a href="" id="next">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                           <path fill="#fff"
                              d="M342.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L274.7 256 105.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z" />
                        </svg>
                     </a>
                  </div>
               </div>

            </div>
            <div class="col-12 col-lg-3 col-xl-3 col-fix margin-0 header-control">
               @php
                  $headerLangs = getActiveLanguages();
                  $headerLocale = currentLocale();
               @endphp
               @if (count($headerLangs) > 1)
               <div class="lang-switch" role="group" aria-label="Language">
                  @foreach ($headerLangs as $langItem)
                  <a href="{{ route('language.switch', ['code' => $langItem->code]) }}"
                     class="lang-switch__btn{{ $headerLocale === $langItem->code ? ' is-active' : '' }}"
                     title="{{ $langItem->name }}">{{ strtoupper(substr($langItem->code, 0, 2)) }}</a>
                  @endforeach
               </div>
               @endif
               <div class="see-header d-none d-xl-block">
                  <a href="" title="{{ getLanguage('contact') }}" style="white-space:nowrap">{{ getLanguage('contact') }}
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
                  </a>
               </div>
               <ul class="header-control-right">
                  <li class="menu-header-mb d-block d-lg-none">
                     <a href="#" class="menu-bar icon" role="button" aria-label="{{ getLanguage('open_menu') }}">

                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                           <path d="M4 17H20M4 12H20M4 7H20" stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round">
                        </svg>
                     </a>
                  </li>
                  <li class="search-header">
                     <div class="icon">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle cx="10.5" cy="10.5" r="6.5" stroke="#ffffff" stroke-linejoin="round">
                           </circle>
                           <path
                              d="M19.6464 20.3536C19.8417 20.5488 20.1583 20.5488 20.3536 20.3536C20.5488 20.1583 20.5488 19.8417 20.3536 19.6464L19.6464 20.3536ZM20.3536 19.6464L15.3536 14.6464L14.6464 15.3536L19.6464 20.3536L20.3536 19.6464Z"
                              fill="#000000"></path>
                        </svg>
                     </div>


                     <div class="search-smart">
                        <form action="/search" method="get"
                           class="header-search-form input-group search-bar" role="search">
                           <input type="text" name="q" required
                              class="input-group-field auto-search search-auto form-control"
                              placeholder="{{ getLanguage('search_placeholder') }}" autocomplete="off">
                           <input type="hidden" name="type" value="product">
                           <button type="submit" class="btn icon-fallback-text" aria-label="{{ getLanguage('search') }}"
                              title="{{ getLanguage('search') }}">
                              <svg fill="#000000" viewBox="0 0 64 64" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg"
                                 xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve"
                                 style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;">
                                 <path
                                    d="M39.94,44.142c-3.387,2.507 7.145,-8.263 4.148,-4.169c0.075,-0.006 -0.064,0.221 -0.53,0.79c0,0 8.004,7.95 11.933,11.996c1.364,1.475 -1.097,4.419 -2.769,2.882c-3.558,-3.452 -11.977,-12.031 -11.99,-12.045l-0.792,0.546Z">
                                 </path>
                                 <path
                                    d="M28.179,48.162c5.15,-0.05 10.248,-2.183 13.914,-5.806c4.354,-4.303 6.596,-10.669 5.814,-16.747c-1.34,-10.415 -9.902,-17.483 -19.856,-17.483c-7.563,0 -14.913,4.731 -18.137,11.591c-2.468,5.252 -2.473,11.593 0,16.854c3.201,6.812 10.431,11.518 18.008,11.591c0.086,0 0.172,0 0.257,0Zm-0.236,-3.337c-7.691,-0.074 -14.867,-6.022 -16.294,-13.648c-1.006,-5.376 0.893,-11.194 4.849,-15.012c4.618,-4.459 11.877,-5.952 17.913,-3.425c5.4,2.261 9.442,7.511 10.187,13.295c0.638,4.958 -1.141,10.154 -4.637,13.733c-3.067,3.14 -7.368,5.014 -11.803,5.057c-0.072,0 -0.143,0 -0.215,0Z"
                                    style="fill-rule:nonzero;"></path>
                              </svg>
                           </button>
                        </form>



                     </div>
                  </li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</header>