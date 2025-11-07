<x-choice1.app>
    @push('css-page')
    <style>
        /* Reset styles untuk konten dari Google Docs */
        .entry-main-content {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.38;
            color: #000000;
        }

        /* Normalize list dan paragraf */
        .entry-main-content ul,
        .entry-main-content ol {
            padding-left: 20px !important;
            margin: 0 0 1em 0 !important;
        }

        /* Force list styling */
        .entry-main-content ul {
            list-style-type: disc !important;
        }

        .entry-main-content ol ol {
            list-style-type: lower-alpha !important;
        }

        .entry-main-content ol ol ol {
            list-style-type: lower-roman !important;
        }

        /* Unordered lists (bullets) */
        .entry-main-content ul {
            list-style-type: disc !important;
        }

        .entry-main-content ul ul {
            list-style-type: circle !important;
        }

        .entry-main-content ul ul ul {
            list-style-type: square !important;
        }

        /* List items */
        .entry-main-content li {
            display: list-item !important;
            margin: 0.5em 0 !important;
            padding: 0 !important;
            line-height: 1.5 !important;
        }

        /* Force display markers */
        .entry-main-content ol > li::marker,
        .entry-main-content ul > li::marker {
            display: inline !important;
            font-family: inherit !important;
            color: inherit !important;
        }

        /* Preserve indentation for nested lists */
        .entry-main-content ol ol,
        .entry-main-content ol ul,
        .entry-main-content ul ol,
        .entry-main-content ul ul {
            margin: 0.5em 0 0.5em 1em !important;
        }

        /* Important flags untuk override tema */
        .entry-main-content [class*="list-"] {
            all: revert !important;
        }

        /* Reset untuk list dalam list */
        .entry-main-content li > ol,
        .entry-main-content li > ul {
            margin-top: 0.5em !important;
            margin-bottom: 0.5em !important;
        }

        /* Normalize spacing */
        .entry-main-content ol:not(:last-child),
        .entry-main-content ul:not(:last-child) {
            margin-bottom: 1.5em !important;
        }

        .entry-main-content ul li, .comment-content ul li {
            list-style-position: outside;
        }

        .entry-main-content ol li, .comment-content ol li {
            list-style-position: outside;
        }
    </style>
    @endpush
<div class="main_content sidebar_right pb-50" style="transform: none;">
    <div class="container">
        <div class="single-header-3 single-header-2 row no-gutters mb-50 background12 border-radius-5">
            <div class="col-lg-6 col-md-12 align-center-vertical order-2 order-lg-1">
                <div class="entry-header entry-header-1">
                    <div class="entry-meta meta-0 font-small mb-30"><a href="category.html"><span
                                class="post-cat background2 color-white">Technology</span></a></div>
                    <h1 class="post-title">
                        <a href="single.html">{{$preview_judul}}</a>
                    </h1>
                    <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                        <span class="post-by">By <a href="author.html">Jonh</a></span>
                        <span class="post-on has-dot">9 April 2020</span>
                        <span class="time-reading has-dot">8 mins read</span>
                        <span class="hit-count"><i class="ti-bolt"></i> 129k Views</span>
                    </div>
                    <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                    <div class="single-social-share clearfix ">
                        <div class="entry-meta meta-1 font-small color-grey float-left mt-10">
                            <span class="hit-count"><i class="ti-comment mr-5"></i>82 comments</span>
                            <span class="hit-count"><i class="ti-heart mr-5"></i>68 likes</span>
                            <span class="hit-count"><i class="ti-star mr-5"></i>8/10</span>
                        </div>
                        <ul class="d-inline-block list-inline float-right">
                            <li class="list-inline-item"><a class="social-icon facebook-icon text-xs-center color-white"
                                    target="_blank" href="#"><i class="ti-facebook"></i></a></li>
                            <li class="list-inline-item"><a class="social-icon twitter-icon text-xs-center color-white"
                                    target="_blank" href="#"><i class="ti-twitter-alt"></i></a></li>
                            <li class="list-inline-item"><a
                                    class="social-icon pinterest-icon text-xs-center color-white" target="_blank"
                                    href="#"><i class="ti-pinterest"></i></a></li>
                            <li class="list-inline-item"><a
                                    class="social-icon instagram-icon text-xs-center color-white" target="_blank"
                                    href="#"><i class="ti-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--end entry header-->
            <div class="col-lg-6 col-md-12 order-1 order-lg-2">
                <figure class="single-thumnail img-hover-slide mb-0"
                    style="background-image: url({{ $preview_cover }})">
                </figure>
                <span class="top-right-icon background8"><i class="mdi mdi-favorite"></i></span>
            </div>
        </div>
    </div>
    <div class="container" style="transform: none;">
        <div class="row" style="transform: none;">
            <div class="col-lg-8 col-md-12 col-sm-12">

                <div class="entry-main-content" style="text-align: justify;">
                    <hr class="wp-block-separator is-style-wide">
                    {!! $preview_isi !!}
                    <blockquote class="wp-block-quote is-style-large">
                        <p>The advance of technology is based on making it fit in so that you don't really even notice
                            it, so it's part of everyday life.</p><cite>B. Johnso</cite>
                    </blockquote>












                </div>
                <div class="entry-bottom mt-50 mb-30">
                    <div class="tags">
                        <a href="category.html" rel="tag">couple</a>
                        <a href="category.html" rel="tag">in love</a>
                        <a href="category.html" rel="tag">romantice</a>
                    </div>
                </div>

                <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                <!--author box-->

                <!--related posts-->
                <div class="related-posts">
                    <h3 class="mb-30">Related posts</h3>
                    <div class="loop-list">
                        <article class="row mb-30">
                            <div class="col-md-4">
                                <div class="post-thumb position-relative thumb-overlay">
                                    <div class="img-hover-slide border-radius-5 position-relative"
                                        style="background-image: url(assets/imgs/news-11.jpg)">
                                        <a class="img-link" href="single.html"></a>
                                        <span class="top-right-icon background8"><i class="mdi mdi-flash-on"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8 align-center-vertical">
                                <div class="post-content">
                                    <div class="entry-meta meta-0 font-small mb-15"><a href="category.html"><span
                                                class="post-cat background2 color-white">Fashion</span></a></div>
                                    <h4 class="post-title">
                                        <a href="single.html">The World Caters to Average People and Mediocre
                                            Lifestyles</a>
                                    </h4>
                                    <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                        <span class="post-on"><i class="ti-marker-alt"></i>25 April 2020</span>
                                        <span class="time-reading"><i class="ti-timer"></i>10 mins read</span>
                                        <span class="hit-count"><i class="ti-bolt"></i> 159k Views</span>
                                    </div>
                                    <p class="font-medium">These people envy me for having a lifestyle they don’t have,
                                        but the truth is, sometimes I envy their lifestyle instead. Struggling to sell
                                        one multi-million dollar home currently.</p>
                                </div>
                            </div>
                        </article>
                        <article class="row mb-30">
                            <div class="col-md-4">
                                <div class="post-thumb position-relative thumb-overlay">
                                    <div class="img-hover-slide border-radius-5 position-relative"
                                        style="background-image: url(assets/imgs/news-12.jpg)">
                                        <a class="img-link" href="single.html"></a>
                                        <span class="top-right-icon background5"><i class="mdi mdi-favorite"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8 align-center-vertical">
                                <div class="post-content">
                                    <div class="entry-meta meta-0 font-small mb-15"><a href="category.html"><span
                                                class="post-cat background3 color-white">Technology</span></a></div>
                                    <h4 class="post-title">
                                        <a href="single.html">Why Teamwork Really Makes The Dream Work</a>
                                    </h4>
                                    <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                        <span class="post-on"><i class="ti-marker-alt"></i>25 April 2020</span>
                                        <span class="time-reading"><i class="ti-timer"></i>10 mins read</span>
                                        <span class="hit-count"><i class="ti-bolt"></i> 159k Views</span>
                                    </div>
                                    <p class="font-medium">We live in a world where disruption and dynamism reign
                                        supreme and businesses must be ready to adapt to the many unpredictable changes
                                        that come with this.</p>
                                </div>
                            </div>
                        </article>
                        <article class="row mb-30">
                            <div class="col-md-4">
                                <div class="post-thumb position-relative thumb-overlay">
                                    <div class="img-hover-slide border-radius-5 position-relative"
                                        style="background-image: url(assets/imgs/news-13.jpg)">
                                        <a class="img-link" href="single.html"></a>
                                        <span class="top-right-icon background2"><i
                                                class="mdi mdi-audiotrack"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8 align-center-vertical">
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
                                    <p class="font-medium">At the Emmys, broadcast scripted shows created by people of
                                        color gained ground relative to those pitched by White show creators, while
                                        broadcast scripted shows.</p>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
                <!--Comments-->

                <!--comment form-->

            </div>
            <!--col-lg-8-->
            <!--Right sidebar-->
            <div class="col-lg-4 col-md-12 col-sm-12 primary-sidebar sticky-sidebar"
                style="position: relative; overflow: visible; box-sizing: border-box; min-height: 1px;">

                <div class="theiaStickySidebar"
                    style="padding-top: 0px; padding-bottom: 1px; position: static; transform: none; top: 0px;">
                    <div class="widget-area pl-30">
                        <!--Widget about-->

                        <!--Widget social-->
                        <div class="sidebar-widget widget-social-network mb-50">
                            <div class="widget-header position-relative mb-20 pb-10">
                                <h5 class="widget-title mb-10">Follow Us</h5>
                                <div class="bt-1 border-color-1"></div>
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
                        <!--Widget latest posts style 1-->
                        <div class="sidebar-widget widget_alitheme_lastpost mb-50">
                            <div class="widget-header position-relative mb-20 pb-10">
                                <h5 class="widget-title mb-10">Latest Posts</h5>
                                <div class="bt-1 border-color-1"></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                    <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                        <a href="single.html">
                                            <img src="assets/imgs/news-1.jpg" alt="">
                                        </a>
                                    </div>
                                    <div class="post-content media-body">
                                        <h6 class="post-title mb-10 text-limit-2-row">The litigants on the screen are
                                            not actors </h6>
                                        <div class="entry-meta meta-1 font-x-small color-grey">
                                            <span class="post-on">25 April</span>
                                            <span class="hit-count has-dot">126k Views</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                    <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                        <a href="single.html">
                                            <img src="assets/imgs/news-2.jpg" alt="">
                                        </a>
                                    </div>
                                    <div class="post-content media-body">
                                        <h6 class="post-title mb-10 text-limit-2-row">6 Ways to Instantly Improve your
                                            Ui Design.</h6>
                                        <div class="entry-meta meta-1 font-x-small color-grey mt-10">
                                            <span class="post-on">25 April</span>
                                            <span class="hit-count has-dot">126k Views</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                    <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                        <a href="single.html">
                                            <img src="assets/imgs/news-3.jpg" alt="">
                                        </a>
                                    </div>
                                    <div class="post-content media-body">
                                        <h6 class="post-title mb-10 text-limit-2-row">Water Partners With Rag &amp; Bone
                                            To Consume</h6>
                                        <div class="entry-meta meta-1 font-x-small color-grey">
                                            <span class="post-on">25 April</span>
                                            <span class="hit-count has-dot">126k Views</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 sm-grid-content mb-30">
                                    <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                        <a href="single.html">
                                            <img src="assets/imgs/news-4.jpg" alt="">
                                        </a>
                                    </div>
                                    <div class="post-content media-body">
                                        <h6 class="post-title mb-10 text-limit-2-row">The loss is not all that
                                            surprising</h6>
                                        <div class="entry-meta meta-1 font-x-small color-grey mt-10">
                                            <span class="post-on">25 April</span>
                                            <span class="hit-count has-dot">126k Views</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 sm-grid-content">
                                    <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                        <a href="single.html">
                                            <img src="assets/imgs/news-5.jpg" alt="">
                                        </a>
                                    </div>
                                    <div class="post-content media-body">
                                        <h6 class="post-title mb-10 text-limit-2-row">We got a right to pick a little
                                            fight, Bonanza </h6>
                                        <div class="entry-meta meta-1 font-x-small color-grey mt-10">
                                            <span class="post-on">25 April</span>
                                            <span class="hit-count has-dot">126k Views</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 sm-grid-content">
                                    <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                        <a href="single.html">
                                            <img src="assets/imgs/news-8.jpg" alt="">
                                        </a>
                                    </div>
                                    <div class="post-content media-body">
                                        <h6 class="post-title mb-10 text-limit-2-row">My entrance exam was on a book of
                                            matches </h6>
                                        <div class="entry-meta meta-1 font-x-small color-grey mt-10">
                                            <span class="post-on">25 April</span>
                                            <span class="hit-count has-dot">126k Views</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--Widget categories-->

                        <!--Widget latest posts style 2-->
                        <div class="sidebar-widget widget_alitheme_lastpost mb-50">
                            <div class="widget-header position-relative mb-20 pb-10">
                                <h5 class="widget-title mb-10">Trending Posts</h5>
                                <div class="bt-1 border-color-1"></div>
                            </div>
                            <div class="post-block-list">
                                <article class="mb-30">
                                    <div class="post-thumb position-relative thumb-overlay mb-30">
                                        <div class="img-hover-slide border-radius-5 position-relative"
                                            style="background-image: url(assets/imgs/news-7.jpg)">
                                            <a class="img-link" href="single.html"></a>
                                            <span class="top-right-icon background8"><i
                                                    class="mdi mdi-camera-alt"></i></span>
                                        </div>
                                    </div>
                                    <div class="post-content">
                                        <div class="entry-meta meta-0 font-small mb-15">
                                            <a href="category.html"><span
                                                    class="post-cat background9 color-white">Beauty</span></a>
                                        </div>
                                        <h4 class="post-title">
                                            <a href="single.html">The litigants on the screen are not actors</a>
                                        </h4>
                                        <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                            <span class="post-on">15 April 2020</span>
                                            <span class="time-reading has-dot">12 mins read</span>
                                            <span class="hit-count"><i class="ti-bolt"></i> 19k Views</span>
                                        </div>
                                    </div>
                                </article>
                                <article class="mb-30">
                                    <div class="post-thumb position-relative thumb-overlay hover-box-shadow-2 mb-30">
                                        <div class="img-hover-slide border-radius-5 position-relative"
                                            style="background-image: url(assets/imgs/news-9.jpg)">
                                            <a class="img-link" href="single.html"></a>
                                        </div>
                                    </div>
                                    <div class="post-content">
                                        <div class="entry-meta meta-0 font-small mb-15">
                                            <a href="category.html"><span
                                                    class="post-cat background3 color-white">Global</span></a>
                                        </div>
                                        <h4 class="post-title">
                                            <a href="single.html">Essential Qualities of Highly Successful Music</a>
                                        </h4>
                                        <div class="entry-meta meta-1 font-small color-grey mt-15 mb-15">
                                            <span class="post-on">9 April 2020</span>
                                            <span class="time-reading has-dot">8 mins read</span>
                                            <span class="hit-count"><i class="ti-bolt"></i> 129k Views</span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End sidebar-->
        </div>
    </div>
</div>
</x-choice1.app>
