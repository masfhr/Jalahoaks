<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta https-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('judul_laporan', 'Jakarta Lawan Hoaks')</title>
    <meta name="description" content="@yield('judul_laporan', 'Jakarta Lawan Hoaks')">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('assets/imgs/favicon.png')}}">
    <!-- UltraNews CSS  -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/widgets.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/color.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/responsive.css')}}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('css-page')
</head>

<body>
    <div class="scroll-progress primary-bg"></div>
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <div data-loader="spinner"></div>
                    <p>Loading...</p>
                </div>
            </div>
        </div>
    </div>
    <div class="main-wrap">
        <!--Offcanvas sidebar-->

        <!-- Main Wrap Start -->
        <header class="main-header header-style-2 header-style-3">
            @auth
            <div class="top-bar background4 d-none d-md-block color-white">
                <div class="container">
                    <div class="topbar-inner pt-10 pb-10">
                        <div class="row">
                            <div class="col-6">
                                <div id="datetime" class="d-inline-block">
                                    <ul>
                                        <li><span class="font-small"><i class="wi wi-day-cloudy mr-5"></i>34ºc, Sunny.
                                                <a class="color-white" href="#">London</a></span></li>
                                        <li><span class="font-small"><i class="ti-calendar mr-5"></i>Monday, April 6,
                                                2020</span></li>
                                        <li><a class="color-white" href="#"><span class="font-small"><i
                                                        class="ti-book mr-5"></i>Read Today’s Paper</span></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-6 text-right">
                                <ul class="header-social-network d-inline-block list-inline color-white">
                                    <li class="list-inline-item"><a
                                            class="social-icon facebook-icon text-xs-center color-white" target="_blank"
                                            href="#"><i class="ti-facebook"></i></a></li>
                                    <li class="list-inline-item"><a
                                            class="social-icon twitter-icon text-xs-center color-white" target="_blank"
                                            href="#"><i class="ti-twitter-alt"></i></a></li>
                                    <li class="list-inline-item"><a
                                            class="social-icon pinterest-icon text-xs-center color-white"
                                            target="_blank" href="#"><i class="ti-pinterest"></i></a></li>
                                    <li class="list-inline-item"><a
                                            class="social-icon instagram-icon text-xs-center color-white"
                                            target="_blank" href="#"><i class="ti-instagram"></i></a></li>
                                </ul>
                                <div class="vline-space d-inline-block"></div>
                                <div class="user-account d-inline-block font-small">
                                    <a class="dropdown-toggle color-white" href="#" role="button" id="userMenu"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ti-user"></i>
                                        <span>Account</span>
                                    </a>
                                    <div id="userMenuDropdow" class="dropdown-menu dropdown-menu-right"
                                        aria-labelledby="userMenu">
                                        <a class="dropdown-item" href="#"><i class="ti-pencil-alt"></i>Edit Profile</a>
                                        <a class="dropdown-item" href="#"><i class="ti-settings"></i>Account
                                            Settings</a>
                                        <a class="dropdown-item" href="#"><i class="ti-stats-up"></i>Your Dashboard</a>
                                        <a class="dropdown-item" href="#"><i class="ti-heart"></i>Your Favorites</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="login.html"><i class="ti-share"></i>Logout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endauth
            <!--End top bar-->
            <div class="header-logo background-white pt-20 pb-20 d-none d-lg-block">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-12 align-center-vertical">
                            <a href="{{ route('choice-1.index') }}">
                                <img style="width: 25%" class="logo-img d-inline"
                                    src="https://jalahoaks.jakarta.go.id/assets/images/jala-logo.png" alt="">
                            </a>
                        </div>
                        <div class="col-lg-8 col-md-12 align-center-vertical d-none d-lg-inline text-right">
                            <a href="#">
                                <img class="ads-img d-inline" src="https://placehold.co/380x56" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!--End logo-->
            <div class="header-bottom header-sticky background-white text-center">
                <div class="mobile_menu d-lg-none d-block"></div>
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="logo-tablet d-md-inline d-lg-none d-none">
                                <a href="index.html">
                                    <img style="width: 20%" class="logo-img d-inline"
                                        src="https://jalahoaks.jakarta.go.id/assets/images/jala-logo.png" alt="">
                                </a>
                            </div>
                            <div class="logo-mobile d-inline d-md-none">
                                <a href="index.html">
                                    <img style="width: 20%" class="logo-img d-inline"
                                        src="https://jalahoaks.jakarta.go.id/assets/images/jala-logo.png" alt="">
                                </a>
                            </div>
                            <!-- Main-menu -->
                            <div class="main-nav text-left d-none d-lg-block">
                                <x-choice1.menu/>
                            </div>
                            <!-- Search -->
                            <div class="search-button">
                                <button class="search-icon"><i class="ti-search"></i></button>
                                <span class="search-close float-right font-small"><i
                                        class="ti-close mr-5"></i>CLOSE</span>
                            </div>
                            {{-- <div class="off-canvas-toggle-cover">
                                <div class="off-canvas-toggle hidden d-inline-block ml-15" id="off-canvas-toggle">
                                    <span></span>
                                    <p class="font-small d-none d-md-inline">All Sections</p>
                                </div>
                            </div> --}}
                            <!-- Shopping cart -->
                        </div>
                    </div>
                </div>
            </div>
        </header>
        {{ $slot }}
        <footer>
            <!-- footer-bottom aera -->
            <div class="footer-bottom-area background11">
                <div class="container">
                    <div class="footer-border pt-30 pb-30">
                        <div class="row d-flex align-items-center justify-content-between">
                            <div class="col-lg-6">
                                <div class="footer-copy-right">
                                    <p class="font-medium">© 2026, Jalahoaks | All rights reserved | Design by <a
                                            href="httpss://alithemes.com" target="_blank">Jakarta Lawan Hoaks</a></p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="footer-menu float-lg-right mt-lg-0 mt-3">
                                    <ul class="font-medium">
                                        {{-- <li><a href="#">Terms of use</a></li>
                                        <li><a href="#">Privacy Policy</a></li>
                                        <li><a href="#">Contact</a></li> --}}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End-->
        </footer>
    </div>
    <!-- Main Wrap End-->
    <div class="dark-mark"></div>
    <!-- Vendor JS-->
    <script src="{{asset('assets/js/vendor/modernizr-3.6.0.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery-3.6.0.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/popper.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.slicknav.js')}}"></script>
    <script src="{{asset('assets/js/vendor/owl.carousel.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/slick.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/wow.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/animated.headline.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.magnific-popup.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.ticker.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.vticker-min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.scrollUp.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.nice-select.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.sticky.js')}}"></script>
    <script src="{{asset('assets/js/vendor/perfect-scrollbar.js')}}"></script>
    <script src="{{asset('assets/js/vendor/waypoints.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.counterup.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/jquery.theia.sticky.js')}}"></script>
    @stack('js-page')
    <!-- UltraNews JS -->
    <script src="{{asset('assets/js/main.js')}}"></script>
</body>

</html>
