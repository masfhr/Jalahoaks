<x-choice1.app>
    @push('css-page')
    <style>
        ::-webkit-scrollbar {
            height: 4px;
            width: 4px;
            background: gray;
            margin-top: 100px;
        }

        /* Track */
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        /* Handle */
        ::-webkit-scrollbar-thumb {
            background: #888;
        }

        /* Handle on hover */
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        ::-webkit-scrollbar-thumb:horizontal {
            background: #000;
            border-radius: 10px;
            margin-top: 10px;
        }
    </style>
    @endpush

    <main class="position-relative pt-40 background12">
        <!--Search Form-->
        @include('homepage.choice-1.layouts.search')
        <!--Featured post Start-->
        <div class="home-featured mb-50">
            <div class="container">
                <div class="row">
                    <x-choice1.slider-top-two />
                </div>
            </div>
        </div>
        <!--Featured post End-->
        <x-choice1.slider-news />
        <!-- Recent Posts Start -->
        <div class="pt-50 pb-50 background-white">

            <x-choice1.galeri-laporan />
            <x-choice1.latest-post-laporan />
        </div>
        <!-- Recent Posts End -->
        <!-- Start Youtube -->
        <x-choice1.youtube />
        <!-- End Start youtube -->
        <!--  Recent Articles start -->
        <div class="recent-area pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-12">
                        <div class="widget-header position-relative mb-30">
                            <h5 class="widget-title mb-30 text-uppercase color1 font-weight-ultra">Recent Posts</h5>
                            <div class="letter-background">Latest</div>
                        </div>
                        <div class="loop-list">
                            <article class="row mb-50">
                                <div class="col-md-6">
                                    <div class="post-thumb position-relative thumb-overlay mr-20">
                                        <div style="min-height:450px; !important"
                                            class="img-hover-slide border-radius-5 position-relative">
                                            <a class="img-link" href="single.html"></a>
                                            <img src="https://scontent-cgk1-2.cdninstagram.com/v/t51.82787-15/556700241_18078073856046846_7502198040798784978_n.webp?_nc_cat=107&ig_cache_key=MzczMjgyMTE2Njk2NjAwMjMwNw%3D%3D.3-ccb1-7&ccb=1-7&_nc_sid=58cdad&efg=eyJ2ZW5jb2RlX3RhZyI6InhwaWRzLjE0NDB4MTgwMC5zZHIuQzMifQ%3D%3D&_nc_ohc=jzVHyH3dRPEQ7kNvwE85ZR_&_nc_oc=AdlXMyOTVrFi8LxrR38gsCTRXf8Z1pBO9sBescxNd8fZFSp0bLXSCh-qcfPiclPHSrY&_nc_ad=z-m&_nc_cid=0&_nc_zt=23&_nc_ht=scontent-cgk1-2.cdninstagram.com&_nc_gid=kZuxg1gTS9MoF9sh79_DvQ&oh=00_Afh1_uxOGgAwmVKggXHNxl5FIX4Cc1O5AnzuggcyZ_Gl8Q&oe=690F44B5" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 align-center-vertical">
                                    <div class="post-content">
                                        <div class="entry-meta meta-0 font-small mb-15"><a href="category.html"><span
                                                    class="post-cat background2 color-white">Fashion</span></a>
                                        </div>
                                        <h4 class="post-title">
                                            <a href="single.html">The World Caters to Average People and Mediocre
                                                Lifestyles</a>
                                        </h4>
                                        <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                            <span class="post-on"><i class="ti-marker-alt"></i>25 April 2020</span>
                                            <span class="time-reading"><i class="ti-timer"></i>10 mins read</span>
                                            <span class="hit-count"><i class="ti-bolt"></i> 159k Views</span>
                                        </div>
                                        <p class="font-medium">These people envy me for having a lifestyle they
                                            don’t have, but the truth is, sometimes I envy their lifestyle instead.
                                            Struggling to sell one multi-million dollar home currently.</p>
                                        <a class="readmore-btn font-small text-uppercase font-weight-ultra"
                                            href="single.html">Read More<i class="ti-arrow-right ml-5"></i></a>
                                    </div>
                                </div>
                            </article>
                            <article class="row mb-50">
                                <div class="col-md-6">
                                    <div class="post-thumb position-relative thumb-overlay mr-20">
                                        <div style="min-height:450px; !important"
                                            class="img-hover-slide border-radius-5 position-relative">
                                            <a class="img-link" href="single.html"></a>
                                            <img src="https://scontent-cgk2-1.cdninstagram.com/v/t51.82787-15/538804161_18073860242046846_8421939694240642703_n.webp?_nc_cat=103&ig_cache_key=MzcwNjEzMTgwMjc2MTYwMTMwMw%3D%3D.3-ccb1-7&ccb=1-7&_nc_sid=58cdad&efg=eyJ2ZW5jb2RlX3RhZyI6InhwaWRzLjE0NDB4MTgwMC5zZHIuQzMifQ%3D%3D&_nc_ohc=tARpaFHrlVYQ7kNvwGuphJu&_nc_oc=AdnNp0VXqgynh8weNVoWJTV3trhib-w_RFHKo3u-Q-GD10Rj_bXGJqApaRj_aomHxa8&_nc_ad=z-m&_nc_cid=0&_nc_zt=23&_nc_ht=scontent-cgk2-1.cdninstagram.com&_nc_gid=BoDm20DXNMprngamL0Bzag&oh=00_Afib3KWFUPEOQh4uc0_txaxwyMrjD7-FIBOS-L1ppQaP0A&oe=690F6241" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 align-center-vertical">
                                    <div class="post-content">
                                        <div class="entry-meta meta-0 font-small mb-15"><a href="category.html"><span
                                                    class="post-cat background3 color-white">Technology</span></a>
                                        </div>
                                        <h4 class="post-title">
                                            <a href="single.html">Why Teamwork Really Makes The Dream Work</a>
                                        </h4>
                                        <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                            <span class="post-on"><i class="ti-marker-alt"></i>25 April 2020</span>
                                            <span class="time-reading"><i class="ti-timer"></i>10 mins read</span>
                                            <span class="hit-count"><i class="ti-bolt"></i> 159k Views</span>
                                        </div>
                                        <p class="font-medium">We live in a world where disruption and dynamism
                                            reign supreme and businesses must be ready to adapt to the many
                                            unpredictable changes that come with this.</p>
                                        <a class="readmore-btn font-small text-uppercase font-weight-ultra"
                                            href="single.html">Read More<i class="ti-arrow-right ml-5"></i></a>
                                    </div>
                                </div>
                            </article>
                            <article class="row mb-50">
                                <div class="col-md-6">
                                    <div class="post-thumb position-relative thumb-overlay mr-20">
                                        <div style="min-height:450px; !important"
                                            class="img-hover-slide border-radius-5 position-relative">
                                            <a class="img-link" href="single.html"></a>
                                            <img src="https://scontent-cgk2-1.cdninstagram.com/v/t51.82787-15/515049363_18068987492046846_6209306179248595052_n.webp?_nc_cat=104&ig_cache_key=MzY2ODI0ODg0MzA2NzAyMDI4OQ%3D%3D.3-ccb1-7&ccb=1-7&_nc_sid=58cdad&efg=eyJ2ZW5jb2RlX3RhZyI6InhwaWRzLjE0NDB4MTgwMC5zZHIuQzMifQ%3D%3D&_nc_ohc=6-2CivWF3OUQ7kNvwHYvuhm&_nc_oc=AdkfJxCfQK-0iB-XKmT-Ws9J6ioSL1xpZVnTWOGLEOlRC7x61qDieW7c2K-YepnB-3g&_nc_ad=z-m&_nc_cid=0&_nc_zt=23&_nc_ht=scontent-cgk2-1.cdninstagram.com&_nc_gid=XcPDgdJESy4umyRJLIdRfQ&oh=00_AfgK6Vh67RHIeI4bEfO2-zs969ocQ9lL0q47OedwJ7wrZA&oe=690F3F11" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 align-center-vertical">
                                    <div class="post-content">
                                        <div class="entry-meta meta-0 font-small mb-15"><a href="category.html"><span
                                                    class="post-cat background1 color-white">Sport</span></a></div>
                                        <h4 class="post-title">
                                            <a href="single.html">9 Things I Love About Shaving My Head During
                                                Quarantine</a>
                                        </h4>
                                        <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                            <span class="post-on"><i class="ti-marker-alt"></i>25 April 2020</span>
                                            <span class="time-reading"><i class="ti-timer"></i>10 mins read</span>
                                            <span class="hit-count"><i class="ti-bolt"></i> 159k Views</span>
                                        </div>
                                        <p class="font-medium">At the Emmys, broadcast scripted shows created by
                                            people of color gained ground relative to those pitched by White show
                                            creators, while broadcast scripted shows.</p>
                                        <a class="readmore-btn font-small text-uppercase font-weight-ultra"
                                            href="single.html">Read More<i class="ti-arrow-right ml-5"></i></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <!--Start pagination -->
                        <div class="pagination-area pt-30 text-center bt-1 border-color-1">
                            <div class="container">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="single-wrap d-flex justify-content-center">
                                            <nav aria-label="Page navigation example">
                                                <ul class="pagination justify-content-start">
                                                    <li class="page-item"><a class="page-link" href="#"><i
                                                                class="flaticon-left"></i> </a></li>
                                                    <li class="page-item active"><a class="page-link" href="#">01</a>
                                                    </li>
                                                    <li class="page-item"><a class="page-link" href="#">02</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">03</a></li>
                                                    <li class="page-item"><a class="page-link" href="#"><i
                                                                class="flaticon-right"></i> </a></li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End pagination  -->
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="widget-area">
                            <!-- Social Network -->
                            <div class="sidebar-widget widget-social-network mb-30">
                                <div class="widget-header position-relative mb-30">
                                    <h5 class="widget-title mt-5 mb-30">Follow Us</h5>
                                </div>
                                <div class="social-network">
                                    <div class="follow-us d-flex align-items-center">
                                        <a class="follow-us-facebook clearfix mr-5 mb-10" href="#" target="_blank">
                                            <div class="social-icon">
                                                <i class="ti-facebook mr-5 v-align-space"></i>
                                                <i class="ti-facebook mr-5 v-align-space nth-2"></i>
                                            </div>
                                            <span class="social-name">Facebook</span>
                                            <span class="social-count counter-number">65</span><span
                                                class="social-count">K</span>
                                        </a>
                                        <a class="follow-us-twitter clearfix ml-5 mb-10" href="#" target="_blank">
                                            <div class="social-icon">
                                                <i class="ti-twitter-alt mr-5 v-align-space"></i>
                                                <i class="ti-twitter-alt mr-5 v-align-space nth-2"></i>
                                            </div>
                                            <span class="social-name">Twitter</span>
                                            <span class="social-count counter-number">75</span><span
                                                class="social-count">K</span>
                                        </a>
                                    </div>
                                    <div class="follow-us d-flex align-items-center">
                                        <a class="follow-us-instagram clearfix mr-5" href="#" target="_blank">
                                            <div class="social-icon">
                                                <i class="ti-instagram mr-5 v-align-space"></i>
                                                <i class="ti-instagram mr-5 v-align-space nth-2"></i>
                                            </div>
                                            <span class="social-name">Instagram</span>
                                            <span class="social-count counter-number">32</span><span
                                                class="social-count">K</span>
                                        </a>
                                        <a class="follow-us-youtube clearfix ml-5" href="#" target="_blank">
                                            <div class="social-icon">
                                                <i class="ti-youtube mr-5 v-align-space"></i>
                                                <i class="ti-youtube mr-5 v-align-space nth-2"></i>
                                            </div>
                                            <span class="social-name">Youtube</span>
                                            <span class="social-count counter-number">28</span><span
                                                class="social-count">K</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!--taber-->
                            <div class="sidebar-widget widget-taber mb-30">
                                <div
                                    class="widget-taber-content background-white pt-30 pb-30 pl-30 pr-30 border-radius-5">
                                    <nav class="tab-nav float-none mb-20">
                                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                            <a class="nav-item nav-link active" id="nav-popular-tab" data-toggle="tab"
                                                href="#nav-popular" role="tab" aria-controls="nav-popular"
                                                aria-selected="true">Popular</a>
                                            <a class="nav-item nav-link" id="nav-trending-tab" data-toggle="tab"
                                                href="#nav-trending" role="tab" aria-controls="nav-trending"
                                                aria-selected="false">Trending</a>
                                            <a class="nav-item nav-link" id="nav-comment-tab" data-toggle="tab"
                                                href="#nav-comment" role="tab" aria-controls="nav-comment"
                                                aria-selected="false">Comments</a>
                                        </div>
                                    </nav>
                                    <div class="tab-content">
                                        <!--Tab Popular-->
                                        <div class="tab-pane fade show active" id="nav-popular" role="tabpanel"
                                            aria-labelledby="nav-popular-tab">
                                            <div class="post-block-list post-module-1">
                                                <ul class="list-post">
                                                    <li class="mb-30">
                                                        <div class="d-flex">
                                                            <div
                                                                class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale">
                                                                <a href="single.html">
                                                                    <img src="http://placehold.co/500x500" alt="">
                                                                </a>
                                                            </div>
                                                            <div class="post-content media-body">
                                                                <div class="entry-meta meta-0 mb-10">
                                                                    <a href="category.html"><span
                                                                            class="post-in background5 color-white font-small">World</span></a>
                                                                </div>
                                                                <h6 class="post-title mb-10 text-limit-2-row">
                                                                    Traveling Tends to Magnify All Human Emotions
                                                                </h6>
                                                                <div class="entry-meta meta-1 font-x-small color-grey">
                                                                    <span class="post-on">25 April</span>
                                                                    <span class="hit-count has-dot">26k Views</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-30">
                                                        <div class="d-flex">
                                                            <div
                                                                class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale">
                                                                <a href="single.html">
                                                                    <img src="http://placehold.co/500x500" alt="">
                                                                </a>
                                                            </div>
                                                            <div class="post-content media-body">
                                                                <div class="entry-meta meta-0 mb-10">
                                                                    <a href="category.html"><span
                                                                            class="post-in background7 color-white font-small">Films</span></a>
                                                                </div>
                                                                <h6 class="post-title mb-10 text-limit-2-row">The
                                                                    Luxury Of Traveling With Yacht</h6>
                                                                <div
                                                                    class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                                    <span class="post-on">25 April</span>
                                                                    <span class="hit-count has-dot">37k Views</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-30">
                                                        <div class="d-flex">
                                                            <div
                                                                class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale">
                                                                <a href="single.html">
                                                                    <img src="http://placehold.co/500x500" alt="">
                                                                </a>
                                                            </div>
                                                            <div class="post-content media-body">
                                                                <div class="entry-meta meta-0 mb-10">
                                                                    <a href="category.html"><span
                                                                            class="post-in background2 color-white font-small">Travel</span></a>
                                                                </div>
                                                                <h6 class="post-title mb-10 text-limit-2-row">Last
                                                                    Minute Festive Packages From Superbreak</h6>
                                                                <div
                                                                    class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                                    <span class="post-on">25 April</span>
                                                                    <span class="hit-count has-dot">54k Views</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex">
                                                            <div
                                                                class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale">
                                                                <a href="single.html">
                                                                    <img src="http://placehold.co/500x500" alt="">
                                                                </a>
                                                            </div>
                                                            <div class="post-content media-body">
                                                                <div class="entry-meta meta-0 mb-10">
                                                                    <a href="category.html"><span
                                                                            class="post-in background3 color-white font-small">Beauty</span></a>
                                                                </div>
                                                                <h6 class="post-title mb-10 text-limit-2-row">Less
                                                                    Is More: Diving into Minimalism in Photography
                                                                </h6>
                                                                <div
                                                                    class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                                    <span class="post-on">25 April</span>
                                                                    <span class="hit-count has-dot">126k
                                                                        Views</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <!--Tab Trending-->
                                        <div class="tab-pane fade" id="nav-trending" role="tabpanel"
                                            aria-labelledby="nav-trending-tab">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                                    <div
                                                        class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                        <a href="single.html">
                                                            <img src="http://placehold.co/900x630" alt="">
                                                        </a>
                                                    </div>
                                                    <div class="post-content media-body">
                                                        <h6 class="post-title mb-10 text-limit-2-row">The litigants
                                                            on the screen are not actors </h6>
                                                        <div class="entry-meta meta-1 font-x-small color-grey">
                                                            <span class="post-on">25 April</span>
                                                            <span class="hit-count has-dot">126k Views</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                                    <div
                                                        class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                        <a href="single.html">
                                                            <img src="http://placehold.co/900x630" alt="">
                                                        </a>
                                                    </div>
                                                    <div class="post-content media-body">
                                                        <h6 class="post-title mb-10 text-limit-2-row">6 Ways to
                                                            Instantly Improve your Ui Design.</h6>
                                                        <div class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                            <span class="post-on">25 April</span>
                                                            <span class="hit-count has-dot">126k Views</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                                    <div
                                                        class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                        <a href="single.html">
                                                            <img src="http://placehold.co/900x630" alt="">
                                                        </a>
                                                    </div>
                                                    <div class="post-content media-body">
                                                        <h6 class="post-title mb-10 text-limit-2-row">Water Partners
                                                            With Rag & Bone To Consume</h6>
                                                        <div class="entry-meta meta-1 font-x-small color-grey">
                                                            <span class="post-on">25 April</span>
                                                            <span class="hit-count has-dot">126k Views</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                                    <div
                                                        class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                        <a href="single.html">
                                                            <img src="http://placehold.co/900x630" alt="">
                                                        </a>
                                                    </div>
                                                    <div class="post-content media-body">
                                                        <h6 class="post-title mb-10 text-limit-2-row">The loss is
                                                            not all that surprising</h6>
                                                        <div class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                            <span class="post-on">25 April</span>
                                                            <span class="hit-count has-dot">126k Views</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6 sm-grid-content">
                                                    <div
                                                        class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                        <a href="single.html">
                                                            <img src="http://placehold.co/900x630" alt="">
                                                        </a>
                                                    </div>
                                                    <div class="post-content media-body">
                                                        <h6 class="post-title mb-10 text-limit-2-row">We got a right
                                                            to pick a little fight, Bonanza </h6>
                                                        <div class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                            <span class="post-on">25 April</span>
                                                            <span class="hit-count has-dot">126k Views</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6 sm-grid-content">
                                                    <div
                                                        class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                        <a href="single.html">
                                                            <img src="http://placehold.co/900x630" alt="">
                                                        </a>
                                                    </div>
                                                    <div class="post-content media-body">
                                                        <h6 class="post-title mb-10 text-limit-2-row">My entrance
                                                            exam was on a book of matches </h6>
                                                        <div class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                            <span class="post-on">25 April</span>
                                                            <span class="hit-count has-dot">126k Views</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--Tab Comments-->
                                        <div class="tab-pane fade" id="nav-comment" role="tabpanel"
                                            aria-labelledby="nav-comment-tab">
                                            <div class="post-block-list post-module-1">
                                                <ul class="list-post">
                                                    <li class="mb-30">
                                                        <div class="d-flex">
                                                            <div
                                                                class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale">
                                                                <a href="single.html">
                                                                    <img src="http://placehold.co/500x500" alt="">
                                                                </a>
                                                            </div>
                                                            <div class="post-content media-body">
                                                                <div class="entry-meta meta-0 mb-10">
                                                                    <a href="category.html"><span
                                                                            class="post-in background2 color-white font-small">World</span></a>
                                                                </div>
                                                                <h6 class="post-title mb-10 text-limit-2-row">
                                                                    Traveling Tends to Magnify All Human Emotions
                                                                </h6>
                                                                <div class="entry-meta meta-1 font-x-small color-grey">
                                                                    <span class="post-on">25 April</span>
                                                                    <span class="hit-count has-dot">26k Views</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-30">
                                                        <div class="d-flex">
                                                            <div
                                                                class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale">
                                                                <a href="single.html">
                                                                    <img src="http://placehold.co/500x500" alt="">
                                                                </a>
                                                            </div>
                                                            <div class="post-content media-body">
                                                                <div class="entry-meta meta-0 mb-10">
                                                                    <a href="category.html"><span
                                                                            class="post-in background3 color-white font-small">Films</span></a>
                                                                </div>
                                                                <h6 class="post-title mb-10 text-limit-2-row">The
                                                                    Luxury Of Traveling With Yacht</h6>
                                                                <div
                                                                    class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                                    <span class="post-on">25 April</span>
                                                                    <span class="hit-count has-dot">37k Views</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="mb-30">
                                                        <div class="d-flex">
                                                            <div
                                                                class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale">
                                                                <a href="single.html">
                                                                    <img src="http://placehold.co/500x500" alt="">
                                                                </a>
                                                            </div>
                                                            <div class="post-content media-body">
                                                                <div class="entry-meta meta-0 mb-10">
                                                                    <a href="category.html"><span
                                                                            class="post-in background7 color-white font-small">Travel</span></a>
                                                                </div>
                                                                <h6 class="post-title mb-10 text-limit-2-row">Last
                                                                    Minute Festive Packages From Superbreak</h6>
                                                                <div
                                                                    class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                                    <span class="post-on">25 April</span>
                                                                    <span class="hit-count has-dot">54k Views</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="d-flex">
                                                            <div
                                                                class="post-thumb d-flex mr-15 border-radius-5 img-hover-scale">
                                                                <a href="single.html">
                                                                    <img src="http://placehold.co/500x500" alt="">
                                                                </a>
                                                            </div>
                                                            <div class="post-content media-body">
                                                                <div class="entry-meta meta-0 mb-10">
                                                                    <a href="category.html"><span
                                                                            class="post-in background8 color-white font-small">Beauty</span></a>
                                                                </div>
                                                                <h6 class="post-title mb-10 text-limit-2-row">Less
                                                                    Is More: Diving into Minimalism in Photography
                                                                </h6>
                                                                <div
                                                                    class="entry-meta meta-1 font-x-small color-grey mt-10">
                                                                    <span class="post-on">25 April</span>
                                                                    <span class="hit-count has-dot">126k
                                                                        Views</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Ads -->
                            <div class="sidebar-widget widget-ads mb-30 text-center">
                                <a href="https://vimeo.com/333834999" class="play-video" data-animate="zoomIn"
                                    data-duration="1.5s" data-delay="0.1s">
                                    <img class="d-inline-block" src="http://placehold.co/432x200" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Recent Articles End -->
    </main>
</x-choice1.app>
