<li class="mega-menu-item">
    <a href="category.html">Periksa Fakta <i class="fas fa-caret-down"></i></a>
    <div class="sub-mega-menu">
        <div class="nav flex-column nav-pills" role="tablist">
            <a class="nav-link active" data-toggle="pill" href="#news-0" role="tab">All</a>
            <a class="nav-link" data-toggle="pill" href="#hoaks" role="tab">Hoaks</a>
            <a class="nav-link" data-toggle="pill" href="#fakta" role="tab">Fakta</a>
            <a class="nav-link" data-toggle="pill" href="#klarifikasi" role="tab">Klarifikasi</a>
        </div>
        <div class="tab-content">
            <div class="tab-pane show active" id="news-0" role="tabpanel">
                <div class="row">
                    @foreach ($all_laporans as $laporan)
                    <div class="col-3 post-module-1">
                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                            <a href="{{ route('choice-1.detail', $laporan->url)}}">
                                <img src="{{ $laporan->mediaThumbnailTwitter->view_image }}"
                                    alt="{{ ucwords($laporan->judul_laporan) }}">
                            </a>
                        </div>
                        <div class="post-content media-body">
                            <h6 class="post-title mb-10 text-limit-2-row">{{ ucwords($laporan->judul_laporan) }} </h6>
                            <div class="entry-meta meta-1 font-x-small color-grey">
                                <span class="post-on">{{ date_humans($laporan->tgl_laporan) }}</span>
                                {{-- <span class="hit-count has-dot">126k Views</span> --}}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane" id="hoaks" role="tabpanel">
                <div class="row">
                    @foreach ($all_laporan_hoaks as $laporan_hoak)
                    <div class="col-3 post-module-1">
                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                            <a href="{{ route('choice-1.detail', ['url' => $laporan_hoak->url])}}">
                                <img src="{{ $laporan_hoak->mediaThumbnailTwitter->view_image }}"
                                    alt="{{ ucwords($laporan_hoak->judul_laporan) }}">
                            </a>
                        </div>
                        <div class="post-content media-body">
                            <h6 class="post-title mb-10 text-limit-2-row">{{ ucwords($laporan_hoak->judul_laporan) }}</h6>
                            <div class="entry-meta meta-1 font-x-small color-grey">
                                <span class="post-on">{{ date_humans($laporan_hoak->tgl_laporan) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane" id="fakta" role="tabpanel">
                <div class="row">
                    @foreach ($all_laporan_faktas as $laporan_fakta)
                    <div class="col-3 post-module-1">
                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                            <a href="{{ route('choice-1.detail', ['url' => $laporan_fakta->url])}}">
                                <img src="{{ $laporan_fakta->mediaThumbnailTwitter->view_image }}"
                                    alt="{{ ucwords($laporan_fakta->judul_laporan) }}">
                            </a>
                        </div>
                        <div class="post-content media-body">
                            <h6 class="post-title mb-10 text-limit-2-row">{{ ucwords($laporan_fakta->judul_laporan) }}</h6>
                            <div class="entry-meta meta-1 font-x-small color-grey">
                                <span class="post-on">{{ date_humans($laporan_fakta->tgl_laporan) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane" id="klarifikasi" role="tabpanel">
                <div class="row">
                    @foreach ($all_klarifikasis as $klarifikasi)
                    <div class="col-3 post-module-1">
                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                            <a href="{{ route('choice-1.detail', ['url' => $klarifikasi->url]) }}">
                                <img src="{{ $klarifikasi->mediaThumbnailTwitter->view_image }}"
                                    alt="">
                            </a>
                        </div>
                        <div class="post-content media-body">
                            <h6 class="post-title mb-10 text-limit-2-row">{{ ucwords($klarifikasi->judul_laporan) }}</h6>
                            <div class="entry-meta meta-1 font-x-small color-grey">
                                <span class="post-on">{{ date_humans($klarifikasi->tgl_laporan) }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</li>
