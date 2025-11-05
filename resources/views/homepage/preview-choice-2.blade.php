<x-choice1.app>
@push('css-page')
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css" integrity="sha384-DNOHZ68U8hZfKXOrtjWvjxusGo9WQnrNx2sqG0tfsghAvtVlRW3tvkXWZh58N9jp" crossorigin="anonymous">
    <link rel="stylesheet" href="https://lavue.test/assets/css/shop.css">
@endpush
<main class="position-relative">
    <!--Search Form-->
    <div class="main-search-form transition-02s">
        <div class="container">
            <div class="pt-50 pb-50 main-search-form-cover">
                <div class="row mb-20">
                    <div class="col-12">
                        <form action="#" method="get" class="search-form position-relative">
                            <div class=" search-form-icon"><i class="ti-search"></i></div>
                            <label>
                                <input type="text" class="search_field" placeholder="Enter keywords for search..."
                                    value="" name="s">
                            </label>
                            <div class="search-switch">
                                <ul class="list-inline">
                                    <li class="list-inline-item"><a href="#" class="active">Articles</a></li>
                                    <li class="list-inline-item"><a href="#">Authors</a></li>
                                </ul>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 font-small suggested-area">
                        <p class="d-inline font-small suggested"><strong>Suggested:</strong></p>
                        <ul class="list-inline d-inline-block">
                            <li class="list-inline-item"><a href="#">Covid-19</a></li>
                            <li class="list-inline-item"><a href="#">Health</a></li>
                            <li class="list-inline-item"><a href="#">WFH</a></li>
                            <li class="list-inline-item"><a href="#">UltraNet</a></li>
                            <li class="list-inline-item"><a href="#">Hospital</a></li>
                            <li class="list-inline-item"><a href="#">Policies</a></li>
                            <li class="list-inline-item"><a href="#">Energy</a></li>
                            <li class="list-inline-item"><a href="#">Business</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--archive header-->
    <div class="archive-header shop-header pt-50 pb-50 mb-80" style="background: rgb(243,120,14)">
        <div class="container">
            <div class="row align-items-center h-100">
                <div class="col-md-6 mx-auto">
                    <h2 style="color: white"><span class="color6"><small>{{strtoupper($laporan_hoak->hasil_klarifikasi)}}</small></span></h2>
                </div>
                <div class="col-md-6 mx-auto text-right">
                    <div class="breadcrumb">
                        <a style="color: white" href="{{ route('choice-1.index') }}" rel="nofollow">Home</a><span></span>
                        <a style="color: white" href="shop-category.html" rel="nofollow">Periksa
                            Fakta</a><span></span>
                        <a style="color: white" href="shop-category.html" rel="nofollow">{{ strtolower($laporan_hoak->hasil_klarifikasi)}}</a>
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
                                    <!-- MAIN SLIDES -->

                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <div class="detail-info">
                                    <h2 class="title-detail" style="text-align: justify;">
                                        {{strtoupper($laporan_hoak->judul_laporan)}}</h2>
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
                                    @if ($laporan_hoak->hasil_klarifikasi == 'HOAKS')
                                    <ul class="product-meta font-small color-grey text-uppercase">
                                        <li class="mb-5">
                                            <p><strong style='font-size:1.2rem;'>Kategori Informasi:
                                                </strong>Disinformasi</span></p>
                                        </li>
                                        <li class="mb-5">
                                            <p><strong style='font-size:1.2rem;'>Kategori Hoaks:
                                                </strong>{{App\Transaction\Constants\GlobalConstant::SUB_HASIL_KLARIFIKASI[$laporan_hoak->sub_hasil_klarifikasi]}}</span>
                                            </p>
                                        </li>
                                    </ul>
                                    @endif

                                    <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                    <div class="single-social-share clearfix mb-15">
                                        <ul class="d-inline-block list-inline">
                                            <li class="list-inline-item text-muted text-uppercase font-small"><i
                                                    class="fa fa-share-alt"></i><span class="ml-5">Share </span>
                                            </li>
                                            <li class="list-inline-item"><a
                                                    class="social-icon facebook-icon text-xs-center color-white"
                                                    target="_blank" href="#"><i class="ti-facebook"></i></a>
                                            </li>
                                            <li class="list-inline-item"><a
                                                    class="social-icon twitter-icon text-xs-center color-white"
                                                    target="_blank" href="#"><i class="ti-twitter-alt"></i></a>
                                            </li>
                                            <li class="list-inline-item"><a
                                                    class="social-icon pinterest-icon text-xs-center color-white"
                                                    target="_blank" href="#"><i class="ti-pinterest"></i></a>
                                            </li>
                                            <li class="list-inline-item"><a
                                                    class="social-icon instagram-icon text-xs-center color-white"
                                                    target="_blank" href="#"><i class="ti-instagram"></i></a>
                                            </li>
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
                            <div class="product-layout product-grid col-lg-3 col-md-6 col-12">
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
                            <div class="product-layout product-grid col-lg-3 col-md-6 col-12">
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
                            <div class="product-layout product-grid col-lg-3 col-md-6 col-12">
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
                            <div class="product-layout product-grid col-lg-3 col-md-6 col-12">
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
</main>
@if (auth()->user()->hasRole('kasie') && $laporan_hoak->mediaDesignTemplate->count() >= 4)
<div class="floating-button-container">
    <button class="fab" title="Publish!" id="btn_approve">
        <i class="fas fa-check"></i>
    </button>
</div>
@push('css-page')
    <style>
        .floating-button-container {
            position: fixed;
            bottom: 100px;
            right: 27px;
            z-index: 1000;
        }

        .fab {
            background-color: #4CAF50; /* Example background color */
            color: white;              /* Text color */
            border: none;              /* No border */
            border-radius: 50%;        /* Makes it circular */
            width: 60px;               /* Width of the button */
            height: 60px;              /* Height of the button */
            font-size: 24px;           /* Font size of the content (e.g., '+') */
            display: flex;             /* Use flexbox for centering content */
            justify-content: center;   /* Center horizontally */
            align-items: center;       /* Center vertically */
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); /* Adds a subtle shadow */
            cursor: pointer;           /* Changes cursor to pointer on hover */
            transition: background-color 0.3s ease; /* Smooth transition for background color */
        }

        .fab:hover {
            background-color: #45a049; /* Darker background on hover */
        }

        /* Tooltip container */
        .tooltip {
            position: relative;
            display: inline-block;
            border-bottom: 1px dotted black; /* Add dots under the hoverable text */
            cursor: pointer;
        }

        /* Tooltip text */
        .tooltiptext {
            visibility: hidden; /* Hidden by default */
            width: 130px;
            background-color: black;
            color: #fffffff;
            text-align: center;
            padding: 5px 0;
            border-radius: 6px;
            position: absolute;
            z-index: 1; /* Ensure tooltip is displayed above content */
        }

        /* Show the tooltip text on hover */
        .tooltip:hover .tooltiptext {
            visibility: visible;
        }
    </style>
@endpush
@push('js-page')
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#btn_approve').click(function () {
            publish();
        });

        function publish() {
            $.post("{{ route('admin.verification-design.store') }}", {id: "{{ $laporan_hoak->id }}"},
                function (data, textStatus, jqXHR) {
                    if (data.status) {
                        alert('Berhasil publish!')
                        $(location).attr('href', "{{ route('choice-1.detail', ['url' => $laporan_hoak->url]) }}");
                    }
                },
                "json"
            );
        }
    });

</script>
@endpush
@endif
@push('js-page')
    <script src="https://lavue.test/assets/js/vendor/jquery-ui.min.js"></script>
    <script src="https://lavue.test/assets/js/vendor/jquery.elevatezoom.js"></script>
@endpush
</x-choice1.app>
