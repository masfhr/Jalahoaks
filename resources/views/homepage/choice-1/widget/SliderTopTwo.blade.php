<div class="col-12">
    <div class="featured-slider-1 border-radius-10">
        <div class="featured-slider-1-items">
            @foreach ($laporan_hoaks as $item)
            <div class="slider-single">
                <div class="row no-gutters">
                    <div class="col-lg-6 col-md-12 order-lg-1 order-2 align-center-vertical">
                        <div class="slider-caption">
                            {{-- <div class="entry-meta meta-0 mb-25">
                                <a href="category.html"><span
                                        class="post-in background1 color-white font-small">World</span></a>
                            </div> --}}
                            <h2 class="post-title"><a href="{{ route('choice-1.detail', $item->url) }}">{{ $item->judul_laporan }}</a>
                            </h2>
                            <div class="entry-meta meta-1 font-small color-grey mt-20 mb-20">
                                <span class="post-on"><i class="ti-marker-alt"></i>{{ date_humans($item->tgl_laporan) }}</span>
                                {{-- <span class="time-reading"><i class="ti-timer"></i>10 mins
                                    read</span>
                                <span class="hit-count"><i class="ti-bolt"></i> 159k
                                    Views</span> --}}
                            </div>
                            <p class="excerpt font-medium mt-25 mb-25">{!! $item->isi_laporan !!}</p>
                        </div>
                    </div>
                    <div class="slider-img col-lg-6 order-lg-2 order-1 col-md-12">
                        <div class="img-hover-scale">
                            <span class="top-right-icon background8"><i class="mdi mdi-favorite"></i></span>
                            <a href="single.html">
                                <img src="{{ $item->media_thumbnail_twitter->view_image }}"
                                    alt="post-slider">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="arrow-cover"></div>
            </div>
        </div>
    </div>
</div>
