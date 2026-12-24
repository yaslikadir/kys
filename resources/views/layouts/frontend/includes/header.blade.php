@auth
<div style="background-color:#1d2327;color:#f0f0f1;padding:8px 15px;font-size:13px;display:flex;justify-content:space-between;align-items:center;z-index:99999;position:relative;font-family:sans-serif;flex-wrap:wrap;gap:10px">
    <div style="display:flex;gap:15px;align-items:center">
        <a href="{{route('dashboard')}}" style="color:#f0f0f1;text-decoration:none;transition:.2s" onmouseover="this.style.color='#72aee6'" onmouseout="this.style.color='#f0f0f1'">
            <i class="fas fa-tachometer-alt"></i><span class="d-none d-md-inline ms-1">Yönetim Paneli</span>
        </a>
        <a href="{{route('settings.index')}}" style="color:#f0f0f1;text-decoration:none;transition:.2s" onmouseover="this.style.color='#72aee6'" onmouseout="this.style.color='#f0f0f1'">
            <i class="fas fa-cog"></i><span class="d-none d-md-inline ms-1">Site Ayarları</span>
        </a>
    </div>
    <div style="display:flex;gap:15px;align-items:center">
        <span style="color:#90a4ae" class="d-none d-sm-inline"><i class="fas fa-user-circle me-1"></i>{{Auth::user()->name}}</span>
        <form method="POST" action="{{route('logout')}}" style="margin:0">
            @csrf
            <a href="route('logout')" onclick="event.preventDefault();this.closest('form').submit();" style="color:#f0f0f1;text-decoration:none;transition:.2s" onmouseover="this.style.color='#ff6b6b'" onmouseout="this.style.color='#f0f0f1'">
                <i class="fas fa-sign-out-alt"></i><span class="d-none d-md-inline ms-1">Çıkış Yap</span>
            </a>
        </form>
    </div>
</div>
@endauth

@if(setting('header_font_family')&&setting('header_font_family')!='inherit')
    @php $fontName=str_replace(['\'',', sans-serif'],'',setting('header_font_family')); @endphp
    <link href="https://fonts.googleapis.com/css2?family={{urlencode($fontName)}}:wght@400;500;600;700&display=swap" rel="stylesheet">
@endif

<style>
.custom-dynamic-header{background-color:{{setting('header_bg_color','#ffffff')}};padding-top:{{setting('header_padding','15')}}px;padding-bottom:{{setting('header_padding','15')}}px;border-bottom:1px solid #f0f0f1;transition:all .3s ease;overflow:visible!important;position:relative;z-index:999999}
.custom-dynamic-header .elementor-item,.custom-dynamic-header .menu-title-text{color:{{setting('header_text_color','#333333')}}!important;font-family:{!!setting('header_font_family','inherit')!!}!important;font-size:{{setting('header_font_size','15')}}px!important;font-weight:{{setting('header_font_weight','500')}}!important;transition:color .3s ease;white-space:nowrap!important}
.custom-dynamic-header .elementor-item{padding:20px 0!important}
.custom-dynamic-header .elementor-item:hover,.custom-dynamic-header .elementor-item:hover .menu-title-text,.custom-dynamic-header .menu-title-text:hover{color:{{setting('header_hover_color','#27ae60')}}!important}
.custom-dynamic-header .menu-item-has-children{position:relative!important}
.custom-dynamic-header .menu-item-has-children::after{content:'';position:absolute;top:100%;left:0;width:100%;height:25px;background:0 0;z-index:99998}
.custom-dynamic-header .menu-item-has-children .sub-menu{display:block!important;opacity:0!important;visibility:hidden!important;pointer-events:none!important;transform:translateY(15px)!important;transition:all .3s ease!important;position:absolute!important;top:100%!important;left:0!important;min-width:240px!important;background:#fff!important;box-shadow:0 10px 30px rgba(0,0,0,.08)!important;border-radius:8px!important;padding:10px 0!important;z-index:999999!important;margin:0!important;list-style:none!important}
.custom-dynamic-header .menu-item-has-children:hover > .sub-menu{opacity:1!important;visibility:visible!important;pointer-events:auto!important;transform:translateY(0)!important}
.custom-dynamic-header .sub-menu .menu-item-has-children .sub-menu{top:0!important;left:100%!important;margin-top:-10px!important;transform:translateX(15px)!important}
.custom-dynamic-header .sub-menu .menu-item-has-children:hover > .sub-menu{transform:translateX(0)!important}
.custom-dynamic-header .elementor-sub-item,.custom-dynamic-header .elementor-sub-item span{color:#555!important;font-family:{!!setting('header_font_family','inherit')!!}!important;font-size:{{setting('header_font_size','15')-1}}px!important;font-weight:{{setting('header_font_weight','500')}}!important;white-space:nowrap!important}
.custom-dynamic-header .elementor-sub-item{display:flex!important;justify-content:space-between!important;align-items:center!important;width:100%!important;padding:10px 20px!important;transition:background .2s,color .2s!important;text-decoration:none!important}
.custom-dynamic-header .elementor-sub-item:hover,.custom-dynamic-header .elementor-sub-item:hover span,.custom-dynamic-header .elementor-sub-item:hover i{background:#f8f9fa!important;color:{{setting('header_hover_color','#27ae60')}}!important}
.custom-html-widget img{max-width:100%;height:auto;object-fit:contain}
.mobile-offcanvas-menu{list-style:none;padding:0;margin:0}
.mobile-offcanvas-menu li{border-bottom:1px solid #f0f0f1}
.mobile-offcanvas-menu a{display:block;padding:15px 20px;color:#333;text-decoration:none;font-family:{!!setting('header_font_family','inherit')!!}!important;font-size:16px;font-weight:{{setting('header_font_weight','500')}}!important}
.mobile-offcanvas-menu a:hover{color:{{setting('header_hover_color','#27ae60')}};background:#f8f9fa}
.mobile-sub-menu{list-style:none;padding:0;margin:0;background:#f8f9fa}
.mobile-sub-menu a{padding:12px 20px 12px 40px;font-size:14px;color:#555;border-bottom:1px solid #e9ecef}
.mobile-sub-menu .mobile-sub-menu a{padding-left:60px!important;font-size:13px!important;background:#f1f4f9}
</style>

@php
$headerLayout=json_decode(setting('header_layout','[]'),true);
$mobileMenuId='header';
$mobileHtmlWidgets=[];
if(is_array($headerLayout)){
    foreach($headerLayout as $col){
        if($col['type']=='menu')$mobileMenuId=$col['menu_id']??'header';
        if($col['type']=='html')$mobileHtmlWidgets[]=$col['html']??'';
    }
}
$mobileMenuData=get_menu($mobileMenuId);
@endphp

<header class="custom-dynamic-header w-100">
    <div class="{{setting('header_container_type','container')}}">
        <div class="row w-100 m-0 align-items-center d-none d-lg-flex">
            @if(is_array($headerLayout)&&count($headerLayout)>0)
                @foreach($headerLayout as $col)
                    <div class="col-lg-{{$col['width']}} d-flex justify-content-{{$col['align']??'start'}} align-items-center">
                        
                        @if($col['type']=='logo')
                            <a href="{{url('/')}}" class="d-inline-block">
                                <img src="{{setting('favicon',asset('frontend/akademicevre-logo-yeni.webp'))}}" style="max-height:60px" alt="Logo">
                            </a>
                        @endif
                        
                        @if($col['type']=='menu')
                            <nav aria-label="Menü">
                                <ul class="elementor-nav-menu d-flex flex-wrap align-items-center m-0 p-0" style="list-style:none;gap:35px">
                                    @if($mobileMenuData)
                                        @foreach($mobileMenuData->items as $item)
                                            @if($item->children->count()>0)
                                                <li class="menu-item menu-item-has-children position-relative">
                                                    <a href="{{$item->url}}" class="elementor-item text-decoration-none d-flex align-items-center {{$item->css_class}}" target="{{$item->target}}">
                                                        {!!$item->icon_html!!}
                                                        @if(!$item->hide_title)<span class="menu-title-text ms-1">{{$item->title}}</span>@endif
                                                        <i class="fas fa-chevron-down ms-1" style="font-size:10px"></i>
                                                    </a>
                                                    <ul class="sub-menu">
                                                        @foreach($item->children as $child)
                                                            @if($child->children->count()>0)
                                                                <li class="menu-item-has-children">
                                                                    <a href="{{$child->url}}" class="elementor-sub-item {{$child->css_class}}" target="{{$child->target}}">
                                                                        <span>{!!$child->icon_html!!}@if(!$child->hide_title){{$child->title}}@endif</span>
                                                                        <i class="fas fa-chevron-right ms-2" style="font-size:10px"></i>
                                                                    </a>
                                                                    <ul class="sub-menu">
                                                                        @foreach($child->children as $grandchild)
                                                                            <li>
                                                                                <a href="{{$grandchild->url}}" class="elementor-sub-item {{$grandchild->css_class}}" target="{{$grandchild->target}}">
                                                                                    <span>{!!$grandchild->icon_html!!}@if(!$grandchild->hide_title){{$grandchild->title}}@endif</span>
                                                                                </a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </li>
                                                            @else
                                                                <li>
                                                                    <a href="{{$child->url}}" class="elementor-sub-item {{$child->css_class}}" target="{{$child->target}}">
                                                                        <span>{!!$child->icon_html!!}@if(!$child->hide_title){{$child->title}}@endif</span>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            @else
                                                <li class="menu-item">
                                                    <a href="{{$item->url}}" class="elementor-item text-decoration-none d-flex align-items-center {{$item->css_class}}" target="{{$item->target}}">
                                                        {!!$item->icon_html!!}
                                                        @if(!$item->hide_title)<span class="menu-title-text ms-1">{{$item->title}}</span>@endif
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    @endif
                                </ul>
                            </nav>
                        @endif
                        
                        @if($col['type']=='html')
                            <div class="custom-html-widget">{!!$col['html']??''!!}</div>
                        @endif
                        
                    </div>
                @endforeach
            @endif
        </div>

        <div class="d-flex d-lg-none justify-content-between align-items-center w-100 px-2 py-1">
            <a href="{{url('/')}}" class="d-inline-block">
                <img src="{{setting('favicon',asset('frontend/akademicevre-logo-yeni.webp'))}}" style="max-height:50px" alt="Logo">
            </a>
            <button class="btn border-0 shadow-none px-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuOffcanvas" aria-controls="mobileMenuOffcanvas" style="font-size:24px;color:{{setting('header_text_color','#333333')}}">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

@if((string) setting('language_selector_active', '1') === '1' && count(active_locales()) > 1)
    <div class="kyslab-header-language-switcher" aria-label="Dil seçimi">
        @foreach(active_locales() as $locale)
            <a href="{{ route('locale.switch', ['locale' => $locale, 'redirect' => url()->full()]) }}" class="{{ current_locale() === $locale ? 'active' : '' }}" title="{{ supported_locales()[$locale] }}">{{ strtoupper($locale) }}</a>
        @endforeach
    </div>
    <style>
        .kyslab-header-language-switcher{position:absolute;top:10px;right:20px;z-index:100000;display:flex;gap:4px;padding:3px;background:rgba(255,255,255,.92);border:1px solid #e4eadf;border-radius:6px;box-shadow:0 3px 12px rgba(37,65,42,.08)}
        .kyslab-header-language-switcher a{color:#607064;text-decoration:none;font-size:10px;font-weight:700;padding:3px 5px;border-radius:4px;line-height:1.1}
        .kyslab-header-language-switcher a:hover,.kyslab-header-language-switcher a.active{color:#fff;background:#79b83f}
        @media(max-width:991px){.kyslab-header-language-switcher{top:14px;right:62px}}
    </style>
@endif

<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenuOffcanvas" aria-labelledby="mobileMenuOffcanvasLabel">
    <div class="offcanvas-header border-bottom">
        <img src="{{setting('favicon',asset('frontend/akademicevre-logo-yeni.webp'))}}" style="max-height:40px" alt="Logo">
        <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column justify-content-between">
        <ul class="mobile-offcanvas-menu">
            @if($mobileMenuData)
                @foreach($mobileMenuData->items as $item)
                    @if($item->children->count()>0)
                        <li>
                            <a data-bs-toggle="collapse" href="#mobileCollapse-{{$item->id}}" role="button" aria-expanded="false" class="d-flex justify-content-between align-items-center {{$item->css_class}}">
                                <span>{!!$item->icon_html!!}@if(!$item->hide_title){{$item->title}}@endif</span>
                                <i class="fas fa-chevron-down text-muted" style="font-size:12px"></i>
                            </a>
                            <div class="collapse" id="mobileCollapse-{{$item->id}}">
                                <ul class="mobile-sub-menu">
                                    @foreach($item->children as $child)
                                        @if($child->children->count()>0)
                                            <li>
                                                <a data-bs-toggle="collapse" href="#mobileGrandCollapse-{{$child->id}}" role="button" aria-expanded="false" class="d-flex justify-content-between align-items-center {{$child->css_class}}">
                                                    <span>{!!$child->icon_html!!}@if(!$child->hide_title){{$child->title}}@endif</span>
                                                    <i class="fas fa-chevron-down text-muted" style="font-size:12px"></i>
                                                </a>
                                                <div class="collapse" id="mobileGrandCollapse-{{$child->id}}">
                                                    <ul class="mobile-sub-menu">
                                                        @foreach($child->children as $grandchild)
                                                            <li>
                                                                <a href="{{$grandchild->url}}" class="{{$grandchild->css_class}}" target="{{$grandchild->target}}">
                                                                    <span>{!!$grandchild->icon_html!!}@if(!$grandchild->hide_title){{$grandchild->title}}@endif</span>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{$child->url}}" class="{{$child->css_class}}" target="{{$child->target}}">
                                                    <span>{!!$child->icon_html!!}@if(!$child->hide_title){{$child->title}}@endif</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @else
                        <li>
                            <a href="{{$item->url}}" class="{{$item->css_class}}" target="{{$item->target}}">
                                <span>{!!$item->icon_html!!}@if(!$item->hide_title){{$item->title}}@endif</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            @endif
        </ul>
        @if(count($mobileHtmlWidgets)>0)
            <div class="p-4 mt-auto text-center border-top bg-light custom-html-widget">
                @foreach($mobileHtmlWidgets as $htmlWidget)
                    <div class="mb-3">{!!$htmlWidget!!}</div>
                @endforeach
            </div>
        @endif
    </div>
</div>
