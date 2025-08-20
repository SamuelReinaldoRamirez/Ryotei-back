<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        @if($data)
        <link rel="icon" href="{{ $p.'/'.$data->tabfaviconfile }}">
        @endif
        <!-- Libs CSS -->
        @include('admin.layouts.web_common_styles')
        <title>{{ env('APP_NAME') }}</title>
        <style>
            .driver a.nav-link {
                font-size: 14px;  
                margin-top: 3px;
                font-weight: 100;
                color: #ffffff !important;
                display: none;
            }
            .navbar-light .navbar-nav .nav-link:focus,
            .navbar-light .navbar-nav .nav-link:hover,
            .nav-link.active {
                background: linear-gradient(90deg, {{ $data->menutexthover }} 15%, {{ $data->menutexthover }} 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
        </style>
        
        @stack('styles')
    </head>
    <body data-spy="scroll" data-target=".navbar" data-offset="71">
        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-xl navbar-light fixed-top padding-bottom-custome" style="background-color:{{ $data->menucolor }};">
          <div class="container-fluid">
              <!-- Brand -->
              <a class="navbar-brand order-1 order-md-1" href="{{ url('/') }}">
                  @if($data)
                      <img src="{{ $p.'/'.$data->faviconfile }}" alt="Logo" style="height: 60;">
                  @endif
              </a>
              <!--<a class="navbar-brand order-3 order-md-2">
                    <marquee>
                      Coming Soon Fall 2021. Now Accepting Driver Applications
                    </marquee>
              </a>-->
              <!-- Toggler -->
              <button class="navbar-toggler order-2" type="button" data-toggle="collapse" data-target="#navbarLandingCollapse" aria-controls="navbarLandingCollapse" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
              </button>
              <!-- Collapse -->
              <div class="collapse navbar-collapse order-md-3" id="navbarLandingCollapse">
                <ul class="navbar-nav nav-divided ml-auto">
                    <li class="nav-item">
                        <a class="nav-link home" style="color:{{ $data->menutextcolor }} !important;" href="{{ url('/') }}">
                        {{-- @lang('view_pages.Overview') --}} Aperçu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="color:{{ $data->menutextcolor }} !important;" href="{{ url('howdriving') }}">
                        {{-- @lang('view_pages.How it Works') --}} Comment ça marche
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link areas"  style="color:{{ $data->menutextcolor }} !important;" href="{{ url('contactus') }}">
                        {{-- @lang('view_pages.Contact us') --}} Contactez-nous
                        </a>
                    </li>
                    <li class="">
                        <a class="nav-link btn areas" 
                            style="background-color: #010105; border-radius: 15px; padding: 10px 20px; font-weight: bold; text-align: center; {{ $data->menutextcolor ? 'color: ' . $data->menutextcolor . ' !important;' : '' }}" 
                            href="https://taxi.thetechtrial.com/web/">
                            Réservez un trajet
                        </a>
                    </li>
                    {{-- 
                    <li class="nav-item dropdown">
                      <a class="nav-link driver" style="color:{{ $data->menutextcolor }} !important;" data-toggle="dropdown" href="javascript:void(0);">
                          <img src="{{ url('public/assets/images/flags/'. (session()->has('applocale') ? session()->get('applocale') : 'fr') . '.svg') }}" alt="Header Language" height="30" class="rounded" style="margin-right:10px">
                          <?php 
                              if( session()->get('applocale') == 'en' ) {
                                  echo " English";
                              } else if(session()->get('applocale') == 'fr') {
                                  echo " Français";
                              } else {
                                  echo " Français";
                              }
                          ?>
                      </a>
                      <div class="dropdown-menu">
                          <div class="card">
                            <div class="card-body">
                                <ul class="list-styled font-size-lg">
                                    <li class="list-styled-item">
                                        <a class="list-styled-link apply changeLanguage" href="javascript:void(0);" data-lang="en" title="English">
                                            <img src="{{url('public/assets/images/flags/en.svg')}}" alt="user-image" class="me-2 rounded" height="18">
                                            <span class="align-middle">English</span>
                                        </a>
                                    </li>
                                    <li class="list-styled-item">
                                        <a class="list-styled-link drive changeLanguage" href="javascript:void(0);" data-lang="fr" title="Français">
                                            <img src="{{url('public/assets/images/flags/fr.svg')}}" alt="user-image" class="me-2 rounded" height="18">
                                            <span class="align-middle">Français</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                          </div>
                      </div>
                    </li>
                    --}}
                </ul>
              </div>
              <div class="collapse navbar-collapse order-md-3 custome-position-sub-nav" id="navbarLandingCollapse" style="">
                <ul class="navbar-nav nav-divided ml-auto">
                    <li class="nav-item">
                        <a class="nav-link"  style="color:{{ $data->menutextcolor }} !important;" href="https://taxi.thetechtrial.com/storage/app/public/uploads/politique%20confidentialite%CC%81%20et%20cookies.pdf" target="_blank">
                        Politique confidentialité (policy)
                        </a>
                    </li>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"  style="color:{{ $data->menutextcolor }} !important;" href="https://taxi.thetechtrial.com/storage/app/public/uploads/CGU%20RYOTEI0225.pdf" target="_blank">
                        Conditions générales utilisation (CGU)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"  style="color:{{ $data->menutextcolor }} !important;" href="https://taxi.thetechtrial.com/storage/app/public/uploads/charte%20securite%20et%20respect.pdf" target="_blank">
                        Charte sécurité et respect
                        </a>
                    </li>
                </ul>
              </div>
          </div>
        </nav>
        {{-- MULTI DONE --}}