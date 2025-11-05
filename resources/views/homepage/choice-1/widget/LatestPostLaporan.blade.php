<div class="container">
    <div class="sidebar-widget">
        <div class="widget-header position-relative mb-30">
            <h5 class="widget-title mb-30 text-uppercase color1 font-weight-ultra">Latest Post</h5>
            <div class="letter-background">M</div>
        </div>
        <div class="post-carausel-2 post-module-1 row">
            @foreach ($laporan_hoaks as $laporan_hoak)
            <div class="col-3 post-module-1">
                        <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                            <a href="https://lavue.test/choice-1/detail/Hoaks-mandi-setiap-hari-dapat-menyebakan-kulit-kering-dan-iritasi">
                                <img src="{{ $laporan_hoak->mediaThumbnailTwitter->view_image }}" alt="{{ $laporan_hoak->judul_laporan }}">
                            </a>
                        </div>
                        <div class="post-content media-body">
                            <h6 class="post-title mb-10 text-limit-2-row">{{$laporan_hoak->judul_laporan}} </h6>
                            <div class="entry-meta meta-1 font-x-small color-grey">
                                <span class="post-on">{{ date_humans($laporan_hoak->tgl_laporan) }}</span>

                            </div>
                        </div>
                    </div>
            @endforeach
        </div>
    </div>
</div>
