<x-choice1.app>
    @push('css-page')
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css"
        integrity="sha384-DNOHZ68U8hZfKXOrtjWvjxusGo9WQnrNx2sqG0tfsghAvtVlRW3tvkXWZh58N9jp" crossorigin="anonymous">
    <link rel="stylesheet" href="https://lavue.test/assets/css/shop.css">
    @endpush
    @section('judul_laporan', $laporan_hoak->judul_laporan)

    <div class="archive-header shop-header mb-50 p-30" style="background: rgb(243,120,14)">
        <div class="container">
            <div class="row align-items-center h-100">
                <div class="col-md-6 mx-auto">
                    <h2 style="color: white"><span class="color6"><small>{{strtoupper($laporan_hoak->hasil_klarifikasi)}}</small></span></h2>
                </div>
                <div class="col-md-6 mx-auto text-right">
                    <div class="breadcrumb">
                        <a style="color: white" href="#" rel="nofollow">Home</a><span></span>
                        <a style="color: white" href="#" rel="nofollow">Periksa Fakta</a><span></span>
                        <a style="color: white" href="#" rel="nofollow">{{ strtolower($laporan_hoak->hasil_klarifikasi)}}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--main content-->
    <div class="main_content shop sidebar_right pb-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="product-detail accordion-detail">
                        <div class="row mb-50">
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <div class="detail-gallery">
                                    @if ($laporan_hoak->mediaDesignTemplate->count() == 0)
                                    <img
                                        src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/literasi_asset/content/content-literasi-Teknologi-Digital-Peringatan-Dini-Banjir-di-Jakarta-1.jpeg">
                                    @else
                                    <div class="product-image-slider">
                                        @foreach ($laporan_hoak->mediaDesignTemplate as $item)
                                        <figure class="border-radius-10">
                                            <img src="{{ $item->view_image }}" alt="{{ $item->judul_laporan }}">
                                        </figure>
                                        @endforeach
                                    </div>
                                    <!-- THUMBNAILS -->
                                    <div class="slider-nav-thumbnails pl-15 pr-15">
                                        @foreach ($laporan_hoak->mediaDesignTemplate as $item)
                                        <figure class="border-radius-10">
                                            <div><img src="{{ $item->view_image }}" alt="{{ $item->judul_laporan }}">
                                            </div>
                                        </figure>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <div class="detail-info">
                                    <h2 class="title-detail text-justify">{{$laporan_hoak->judul_laporan}}</h2>
                                    <div class="bt-1 border-color-1 mt-15 mb-15"></div>
                                    <div class="short-desc mb-15">
                                        @if ($laporan_hoak->hasil_klarifikasi == 'HOAKS')
                                        @include('homepage.choice-1.widget.ContentHoaks')
                                        @endif

                                        @if ($laporan_hoak->hasil_klarifikasi == 'FAKTA')
                                        @include('homepage.choice-1.widget.ContentFakta')
                                        @endif

                                        @if ($laporan_hoak->hasil_klarifikasi == 'KLARIFIKASI')
                                        @include('homepage.choice-1.widget.ContentKlarifikasi')
                                        @endif
                                    </div>
                                    <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                    <ul class="product-meta font-small color-grey text-uppercase">
                                        @if ($laporan_hoak->hasil_klarifikasi == 'HOAKS')
                                        <li class="mb-5">
                                            <p><strong style='font-size:1.2rem;'>Kategori Informasi:
                                                </strong>Disinformasi</span></p>
                                        </li>
                                        <li class="mb-5">
                                            <p><strong style='font-size:1.2rem;'>Kategori Hoaks:
                                                </strong>{{App\Transaction\Constants\GlobalConstant::SUB_HASIL_KLARIFIKASI[$laporan_hoak->sub_hasil_klarifikasi]}}</span>
                                            </p>
                                        </li>
                                        @endif
                                    </ul>
                                    <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                    <div class="single-social-share clearfix mb-15">
                                        <ul class="d-inline-block list-inline">
                                            <li class="list-inline-item text-muted text-uppercase font-small"><i
                                                    class="fa fa-share-alt"></i><span class="ml-5">Share </span>
                                            </li>
                                            <li class="list-inline-item"><a
                                                    class="social-icon facebook-icon text-xs-center color-white"
                                                    target="_blank" href="#"><i class="ti-facebook"></i></a></li>
                                            <li class="list-inline-item"><a
                                                    class="social-icon twitter-icon text-xs-center color-white"
                                                    target="_blank" href="#"><i class="ti-twitter-alt"></i></a></li>
                                            <li class="list-inline-item"><a
                                                    class="social-icon pinterest-icon text-xs-center color-white"
                                                    target="_blank" href="#"><i class="ti-pinterest"></i></a></li>
                                            <li class="list-inline-item"><a
                                                    class="social-icon instagram-icon text-xs-center color-white"
                                                    target="_blank" href="#"><i class="ti-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Detail Info -->
                            </div>
                        </div>
                        <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                        <div class="row">
                            <div class="col-12">
                                <h3 class="mb-30">Laporan Terkait</h3>
                            </div>
                            <div class="product-layout product-grid col-lg-3 col-md-6 col-12 mb-5">
                                <div class="single-product mt-0">
                                    <div class="product-img border-radius-10">
                                        <a href="shop-product-detail.html">
                                            <img class="default-img"
                                                src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/laporan/Hoaks-Wartawati-CNN-Indonesia-Dapat-Hadiah-Supercar-dari-Presiden-Prabowo-setelah-Tanya-Soal-MBG-1.jpg"
                                                alt="#">
                                            <img class="hover-img"
                                                src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/laporan/Hoaks-Wartawati-CNN-Indonesia-Dapat-Hadiah-Supercar-dari-Presiden-Prabowo-setelah-Tanya-Soal-MBG-2.jpg"
                                                alt="#">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="product-layout product-grid col-lg-3 col-md-6 col-12 mb-5">
                                <div class="single-product mt-0">
                                    <div class="product-img border-radius-10">
                                        <a href="shop-product-detail.html">
                                            <img class="default-img"
                                                src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/laporan/Hoaks-Presiden-Prabowo-Setop-Program-MBG-1.jpg"
                                                alt="#">
                                            <img class="hover-img"
                                                src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/laporan/Hoaks-Presiden-Prabowo-Setop-Program-MBG-2.jpg"
                                                alt="#">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="product-layout product-grid col-lg-3 col-md-6 col-12 mb-5">
                                <div class="single-product mt-0">
                                    <div class="product-img border-radius-10">
                                        <a href="shop-product-detail.html">
                                            <img class="default-img"
                                                src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/laporan/Hoaks-BGN-Mengakui-Ompreng-MBG-Mengandung-Minyak-Babi-1.jpg"
                                                alt="#">
                                            <img class="hover-img"
                                                src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/laporan/Hoaks-BGN-Mengakui-Ompreng-MBG-Mengandung-Minyak-Babi-2.jpg"
                                                alt="#">
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="product-layout product-grid col-lg-3 col-md-6 col-12 mb-5">
                                <div class="single-product mt-0">
                                    <div class="product-img border-radius-10">
                                        <a href="shop-product-detail.html">
                                            <img class="default-img"
                                                src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/laporan/Hoaks-PKI-Menyabotase-Program-MBG-dengan-Racun-1.jpg"
                                                alt="#">
                                            <img class="hover-img"
                                                src="https://jalahoaks.jakarta.go.id/apps/dashboard/view/laporan/Hoaks-PKI-Menyabotase-Program-MBG-dengan-Racun-2.jpg"
                                                alt="#">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('js-page')
    <script src="https://lavue.test/assets/js/vendor/jquery-ui.min.js"></script>
    <script src="https://lavue.test/assets/js/vendor/jquery.elevatezoom.js"></script>
    @endpush

</x-choice1.app>
