<div class="container mb-50">
    <div class="row">
        <div class="col-lg-12">
            <div class="row d-flex justify-content-between">
                <div class="col-lg-12 col-md-12">
                    <!--Tab Nav  -->
                    <nav class="tab-nav style-1" style="width: 100%;overflow: auto;border-radius: 0;">
                        <div class="nav nav-tabs flex-nowrap overflow-auto" role="tablist">
                            <a style="border: 1px solid black; border-radius: 5px;" class="nav-item nav-link active"
                                id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab"
                                aria-controls="nav-home" aria-selected="true"><i class="mr-5 ti-pulse"></i>All</a>
                            <a style="border: 1px solid black; border-radius: 5px;" class="nav-item nav-link"
                                id="nav-fabricated-content-tab" data-toggle="tab" href="#nav-fabricated-content" role="tab"
                                aria-controls="nav-fabricated-content" aria-selected="false">Konten Buatan</a>
                            <a style="border: 1px solid black; border-radius: 5px;" class="nav-item nav-link"
                                id="nav-manipulated-content-tab" data-toggle="tab" href="#nav-manipulated-content" role="tab"
                                aria-controls="nav-manipulated-content" aria-selected="false">Konten Manipulasi</a>
                            <a style="border: 1px solid black; border-radius: 5px;" class="nav-item nav-link"
                                id="nav-impostor-content-tab" data-toggle="tab" href="#nav-impostor-content" role="tab"
                                aria-controls="nav-impostor-content" aria-selected="false">Konten Tiruan</a>
                            <a style="border: 1px solid black; border-radius: 5px;" class="nav-item nav-link"
                                id="nav-false-context-tab" data-toggle="tab" href="#nav-false-context" role="tab"
                                aria-controls="nav-false-context" aria-selected="false">Konteks Yang Salah</a>
                            <a style="border: 1px solid black; border-radius: 5px;" class="nav-item nav-link"
                                id="nav-misleading-content-tab" data-toggle="tab" href="#nav-misleading-content" role="tab"
                                aria-controls="nav-misleading-content" aria-selected="false">Konten / Informasi Sesat</a>
                            <a style="border: 1px solid black; border-radius: 5px;" class="nav-item nav-link"
                                id="nav-false-connection-tab" data-toggle="tab" href="#nav-false-connection" role="tab"
                                aria-controls="nav-false-connection" aria-selected="false">Informasi Tidak
                                Berhubungan</a>
                            <a style="border: 1px solid black; border-radius: 5px;" class="nav-item nav-link"
                                id="nav-satire-parodi-tab" data-toggle="tab" href="#nav-satire-parodi" role="tab"
                                aria-controls="nav-satire-parodi" aria-selected="false">Sindiran Parodi</a>
                        </div>
                    </nav>
                    <!--End Tab Nav  -->
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <!-- Tab content -->
                    <div class="tab-content" id="nav-tabContent">
                        <!-- Tab one -->
                        <div class="tab-pane fade mt-10 show active" id="nav-home" role="tabpanel"
                            aria-labelledby="nav-home-tab">
                            <div class="block-tab-item post-module-2 post-module-1">
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="post-block-style">
                                            <div class="post-thumb position-relative thumb-overlay mb-15">
                                                <div class="img-hover-slide border-radius-5 position-relative"
                                                    style="background-image: url({{ $laporan_hoaks[0]->mediaThumbnailTwitter->view_image }})">
                                                    <a class="img-link" href="{{route('choice-1.detail', ['url' => $laporan_hoaks[0]->url])}}"></a>
                                                    {{-- <div
                                                        class="post-content-overlay entry-meta meta-0 font-small transition-ease-04">
                                                        <a href="category.html"><span
                                                                class="post-cat background1 color-white">Fashion</span></a>
                                                    </div> --}}
                                                    <span class="top-right-icon background8"><i
                                                            class="mdi mdi-flash-on"></i></span>
                                                </div>
                                            </div>
                                            <div class="post-content">
                                                <h4 class="post-title">
                                                    <a href="{{route('choice-1.detail', ['url' => $laporan_hoaks[0]->url])}}">{{ ucwords($laporan_hoaks[0]->judul_laporan) }}</a>
                                                </h4>
                                                <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                                    <span class="post-on"><i class="ti-marker-alt"></i>{{ date_humans($laporan_hoaks[0]->tgl_laporan) }}</span>
                                                    {{-- <span class="time-reading"><i class="ti-timer"></i>10 mins
                                                        read</span>
                                                    <span class="hit-count"><i class="ti-bolt"></i> 159k
                                                        Views</span> --}}
                                                </div>
                                                <p style="text-align: justify" class="font-medium d-none d-lg-block">{{ strip_tags($laporan_hoaks[0]->isi_laporan) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            @foreach ($laporan_hoaks->slice(1) as $laporan_hoak)
                                            <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                                <div
                                                    class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                    <a href="{{ $laporan_hoak->url }}">
                                                        <img src="{{ $laporan_hoak->mediaThumbnailTwitter->view_image }}"
                                                            alt="{{ $laporan_hoak->judul_laporan }}">
                                                    </a>
                                                </div>
                                                <div class="post-content media-body">
                                                    <h6 class="post-title mb-10 text-limit-2-row">{{ ucwords($laporan_hoak->judul_laporan) }}</h6>
                                                    <div class="entry-meta meta-1 font-x-small color-grey">
                                                        <span class="post-on">{{ date_humans($laporan_hoak->tgl_laporan) }}</span>
                                                        {{-- <span class="hit-count has-dot">126k
                                                            Views</span> --}}
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Tab two -->
                        <div class="tab-pane fade mt-10" id="nav-fabricated-content" role="tabpanel"
                            aria-labelledby="nav-fabricated-content-tab">
                            <div class="block-tab-item post-module-1">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="post-block-style">
                                            <div class="post-thumb position-relative thumb-overlay mb-15">
                                                <div class="img-hover-slide border-radius-5 position-relative"
                                                    style="background-image: url({{$laporanDikelompokkan['FABRICATED-CONTENT'][0]->mediaThumbnailTwitter->view_image }})">
                                                    <a class="img-link" href="{{ route('choice-1.detail', ['url' => $laporanDikelompokkan['FABRICATED-CONTENT'][0]->url]) }}"></a>
                                                    {{-- <div
                                                        class="post-content-overlay entry-meta meta-0 font-small transition-ease-04">
                                                        <a href="category.html"><span
                                                                class="post-cat background1 color-white">Fashion</span></a>
                                                    </div> --}}
                                                </div>
                                            </div>
                                            <div class="post-content">
                                                <h4 class="post-title">
                                                    <a href="{{route('choice-1.detail', ['url' => $laporanDikelompokkan['FABRICATED-CONTENT'][0]->url])}}">{{ ucwords($laporanDikelompokkan['FABRICATED-CONTENT'][0]->judul_laporan) }}</a>
                                                </h4>
                                                <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                                    <span class="post-on"><i class="ti-marker-alt"></i>{{date_humans($laporanDikelompokkan['FABRICATED-CONTENT'][0]->tgl_laporan)}}</span>
                                                    {{-- <span class="time-reading"><i class="ti-timer"></i>10 mins
                                                        read</span>
                                                    <span class="hit-count"><i class="ti-bolt"></i> 159k
                                                        Views</span> --}}
                                                </div>
                                                <p style="text-align: justify" class="font-medium">{!! strip_tags($laporanDikelompokkan['FABRICATED-CONTENT'][0]->isi_laporan) !!}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="post-block-list">
                                            <ul class="list-post">
                                                @forelse ($laporanDikelompokkan['FABRICATED-CONTENT']->slice(1) as $fabricated_content)
                                                <li class="mb-30">
                                                    <div class="d-flex">
                                                        <div
                                                            class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale" style="width: 300px; height: 150px;">
                                                            <a href="{{ route('choice-1.detail', ['url' => $fabricated_content->url]) }}">
                                                                <img src="{{ $fabricated_content->mediaThumbnailTwitter->view_image }}" alt="{{ $fabricated_content->judul_laporan }}">
                                                            </a>
                                                        </div>
                                                        <div class="post-content media-body">
                                                            {{-- <div class="entry-meta meta-0 mb-5">
                                                                <a href="category.html"><span
                                                                        class="post-in color5 font-small pl-0">World</span></a>
                                                            </div> --}}
                                                            <h6 class="post-title mb-10 text-limit-2-row">{{ ucwords($fabricated_content->judul_laporan) }}</h6>
                                                            <p style="text-align: justify;display: -webkit-box;-webkit-line-clamp: 4; /* Number of lines to show before truncating */-webkit-box-orient: vertical;overflow: hidden;text-overflow: ellipsis; /* This adds the ellipsis at the end of the truncated line */">{!! strip_tags($fabricated_content->isi_laporan)  !!}</p>
                                                            <div class="entry-meta meta-1 font-x-small color-grey">
                                                                <span class="post-on">{{ date_humans($fabricated_content->tgl_laporan) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                @empty

                                                @endforelse
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Tab three -->
                        <div class="tab-pane fade mt-10" id="nav-manipulated-content" role="tabpanel" aria-labelledby="nav-manipulated-content-tab">
                            <div class="block-tab-item post-module-1">
                                <div class="row mb-30">
                                    <div class="col-md-6">
                                        <div class="post-thumb position-relative thumb-overlay">
                                            <div class="img-hover-slide border-radius-5 position-relative"
                                                style="background-image: url({{ $laporanDikelompokkan['MANIPULATED-CONTENT'][0]->mediaThumbnailTwitter->view_image }})">
                                                <a class="img-link" href="{{ route('choice-1.detail', ['url' => $laporanDikelompokkan['MANIPULATED-CONTENT'][0]->url ])}}"></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 align-center-vertical">
                                        <div class="post-content">
                                            {{-- <div class="entry-meta meta-0 font-small mb-15"><a
                                                    href="category.html"><span
                                                        class="post-cat background1 color-white">Fashion</span></a>
                                            </div> --}}
                                            <h4 class="post-title">
                                                <a href="{{ route('choice-1.detail', ['url' => $laporanDikelompokkan['MANIPULATED-CONTENT'][0]->url]) }}">{{ ucwords($laporanDikelompokkan['MANIPULATED-CONTENT'][0]->judul_laporan) }}</a>
                                            </h4>
                                            <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                                <span class="post-on"><i class="ti-marker-alt"></i>{{ date_humans($laporanDikelompokkan['MANIPULATED-CONTENT'][0]->tgl_laporan) }}</span>
                                            </div>
                                            <p style="text-align: justify" class="font-medium">{{ strip_tags($laporanDikelompokkan['MANIPULATED-CONTENT'][0]->isi_laporan) }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row list-post">
                                        @forelse ($laporanDikelompokkan['MANIPULATED-CONTENT']->slice(1) as $item)
                                        <div class="col-md-6 d-flex mb-30">
                                            <div class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale" style="width: 200px; height: 150px;">
                                                <a href="{{ route('choice-1.detail', ['url'=>$item->url]) }}">
                                                    <img src="{{ $item->mediaThumbnailTwitter->view_image }}" alt="{{ $item->judul_laporan }}">
                                                </a>
                                            </div>
                                            <div class="post-content media-body">
                                                {{-- <div class="entry-meta meta-0 mb-5">
                                                    <a href="category.html"><span
                                                            class="post-in color5 font-small pl-0">World</span></a>
                                                </div> --}}
                                                <h6 class="post-title mb-10 text-limit-2-row">{{ ucwords($item->judul_laporan) }}</h6>
                                                <p style="text-align: justify;display: -webkit-box;-webkit-line-clamp: 2; /* Number of lines to show before truncating */-webkit-box-orient: vertical;overflow: hidden;text-overflow: ellipsis; /* This adds the ellipsis at the end of the truncated line */" class="font-medium">{{ strip_tags($item->isi_laporan) }}</p>
                                                <div class="entry-meta meta-1 font-x-small color-grey">
                                                    <span class="post-on">{{ date_humans($item->tgl_laporan) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                        <h2>Belum Ada Laporan Untuk Kategori Konten Manipulasi.</
                                        @endforelse
                                </div>
                            </div>
                        </div>
                        <!-- Tab four -->
                        <div class="tab-pane fade mt-10" id="nav-impostor-content" role="tabpanel"
                            aria-labelledby="nav-impostor-content-tab">
                            <div class="block-tab-item post-module-1">
                                <div class="row" style="overflow-x: auto; flex-wrap: nowrap;">
                                    @forelse ($laporanDikelompokkan['IMPOSTER-CONTENT'] as $impostor_content)
                                    <div class="col-md-5">
                                        <div class="post-block-style">
                                            <div class="post-thumb position-relative thumb-overlay mb-15">
                                                <div class="img-hover-slide border-radius-5 position-relative"
                                                    style="background-image: url({{$impostor_content->mediaThumbnailTwitter->view_image }})">
                                                    <a class="img-link" href="{{ route('choice-1.detail', ['url' => $impostor_content->url])}}"></a>
                                                </div>
                                            </div>
                                            <div class="post-content">
                                                <h4 class="post-title">
                                                    <a href="{{route('choice-1.detail', ['url' => $impostor_content->url])}}">{{ ucwords($impostor_content->judul_laporan) }}</a>
                                                </h4>
                                                <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                                    <span class="post-on"><i class="ti-marker-alt"></i>{{date_humans($impostor_content->tgl_laporan)}}</span>
                                                    {{-- <span class="time-reading"><i class="ti-timer"></i>10 mins
                                                        read</span>
                                                    <span class="hit-count"><i class="ti-bolt"></i> 159k
                                                        Views</span> --}}
                                                </div>
                                                <p style="text-align: justify" class="font-medium">{!! strip_tags($impostor_content->isi_laporan) !!}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <h2>Belum Ada Laporan Untuk Kategori Konten Tiruan.</h2>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <!-- Tab five -->
                        <div class="tab-pane fade mt-10" id="nav-false-context" role="tabpanel"
                            aria-labelledby="nav-false-context-tab">
                            <div class="row" style="overflow-x: auto; flex-wrap: nowrap;">
                                @forelse ($laporanDikelompokkan['FALSE-CONTEXT'] ?? [] as $item)
                                <div class="slider-single col-md-4 mb-30">
                                    <div class="img-hover-scale border-radius-5">
                                        <a href="{{ route('choice-1.detail', ['url' => $item->url]) }}">
                                            <img class="border-radius-5" src="{{ $item->mediaThumbnailTwitter->view_image }}"
                                                alt="post-slider">
                                        </a>
                                    </div>
                                    <h6 class="post-title pr-5 pl-5 mb-10 mt-15 text-limit-2-row">
                                        <a href="{{ route('choice-1.detail', ['url' => $item->url])}}">{{ $item->judul_laporan }}</a>
                                    </h6>
                                    <div class="entry-meta meta-1 font-small color-grey mt-10 pr-5 pl-5">
                                        <span class="post-on">{{date_humans($item->tgl_laporan)}}</span>
                                    </div>
                                </div>
                                @empty
                                <h2>Belum Ada Laporan Untuk Kategori Konteks Yang Salah.</h2>
                                @endforelse
                            </div>
                        </div>
                        <!-- Tab six -->
                        <div class="tab-pane fade mt-10" id="nav-misleading-content" role="tabpanel"
                            aria-labelledby="nav-false-context-tab">
                            <div class="row" style="overflow-x: auto; flex-wrap: nowrap;">
                                @forelse ($laporanDikelompokkan['MISLEADING-CONTENT'] ?? [] as $item)
                                <div class="slider-single col-md-4 mb-30">
                                    <div class="img-hover-scale border-radius-5">
                                        <a href="{{ route('choice-1.detail', ['url' => $item->url]) }}">
                                            <img class="border-radius-5" src="{{ $item->mediaThumbnailTwitter->view_image }}"
                                                alt="post-slider">
                                        </a>
                                    </div>
                                    <h6 class="post-title pr-5 pl-5 mb-10 mt-15 text-limit-2-row">
                                        <a href="{{ route('choice-1.detail', ['url' => $item->url])}}">{{ $item->judul_laporan }}</a>
                                    </h6>
                                    <div class="entry-meta meta-1 font-small color-grey mt-10 pr-5 pl-5">
                                        <span class="post-on">{{date_humans($item->tgl_laporan)}}</span>
                                    </div>
                                </div>
                                @empty
                                <h2>Belum Ada Laporan Untuk Kategori Konten / Informasi Sesat.</h2>
                                @endforelse
                            </div>
                        </div>
                        <!-- Tab seven -->
                        <div class="tab-pane fade mt-10" id="nav-false-connection" role="tabpanel"
                            aria-labelledby="nav-false-context-tab">
                            <div class="row" style="overflow-x: auto; flex-wrap: nowrap;">
                                @forelse ($laporanDikelompokkan['FALSE-CONNECTION'] ?? [] as $item)
                                <div class="slider-single col-md-4 mb-30">
                                    <div class="img-hover-scale border-radius-5">
                                        <a href="{{ route('choice-1.detail', ['url' => $item->url]) }}">
                                            <img class="border-radius-5" src="{{ $item->mediaThumbnailTwitter->view_image }}"
                                                alt="post-slider">
                                        </a>
                                    </div>
                                    <h6 class="post-title pr-5 pl-5 mb-10 mt-15 text-limit-2-row">
                                        <a href="{{ route('choice-1.detail', ['url' => $item->url])}}">{{ $item->judul_laporan }}</a>
                                    </h6>
                                    <div class="entry-meta meta-1 font-small color-grey mt-10 pr-5 pl-5">
                                        <span class="post-on">{{date_humans($item->tgl_laporan)}}</span>
                                    </div>
                                </div>
                                @empty
                                <h2>Belum Ada Laporan Untuk Kategori Informasi tidak Berhubungan.</h2>
                                @endforelse
                            </div>
                        </div>
                        <!-- Tab eight -->
                        <div class="tab-pane fade mt-10" id="nav-satire-parodi" role="tabpanel"
                            aria-labelledby="nav-false-context-tab">
                            <div class="row" style="overflow-x: auto; flex-wrap: nowrap;">
                                @forelse ($laporanDikelompokkan['FALSE-CONNECTION'] ?? [] as $item)
                                <div class="slider-single col-md-4 mb-30">
                                    <div class="img-hover-scale border-radius-5">
                                        <a href="{{ route('choice-1.detail', ['url' => $item->url]) }}">
                                            <img class="border-radius-5" src="{{ $item->mediaThumbnailTwitter->view_image }}"
                                                alt="post-slider">
                                        </a>
                                    </div>
                                    <h6 class="post-title pr-5 pl-5 mb-10 mt-15 text-limit-2-row">
                                        <a href="{{ route('choice-1.detail', ['url' => $item->url]) }}">{{ $item->judul_laporan }}</a>
                                    </h6>
                                    <div class="entry-meta meta-1 font-small color-grey mt-10 pr-5 pl-5">
                                        <span class="post-on">{{date_humans($item->tgl_laporan)}}</span>
                                    </div>
                                </div>
                                @empty
                                <h2>Belum Ada Laporan Untuk Kategori Satire Parodi.</h2>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <!-- End Tab content-->
                </div>
            </div>
        </div>
    </div>
</div>

