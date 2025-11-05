@push('css-page')
<style>
    .post-module-4 .img-hover-slide {
        width: 331px;
        height: 589px;
    }

    .slider-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin; /* Firefox */
        scrollbar-color: white black;
        -ms-overflow-style: auto;  /* Internet Explorer 10+ */
    }

    /* Webkit (Chrome, Safari) custom horizontal scrollbar */
    .slider-container::-webkit-scrollbar {
        height: 10px;
    }
    .slider-container::-webkit-scrollbar-track {
        background: white;
        border-radius: 6px;
    }
    .slider-container::-webkit-scrollbar-thumb {
        background: white;
        border-radius: 6px;
    }
    .slider-container::-webkit-scrollbar-thumb:hover {
        background: white;
    }

    .slider-track {
        display: flex;
        cursor: grab;
        user-select: none;
    }

    .slider-track.active { cursor: grabbing; }

    /* Navigation arrows */
    .slider-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(0,0,0,0.45);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        border: none;
        cursor: pointer;
        transition: background .15s ease, opacity .15s ease;
    }

    .slider-nav:hover { background: rgba(0,0,0,0.6); }

    .slider-prev { left: 8px; }
    .slider-next { right: 8px; }

    .slider-nav.hidden { opacity: 0; pointer-events: none; }

    .slider-item {
        flex: 0 0 auto;
        width: 331px;
        margin-right: 15px;
    }
</style>
@endpush

<div class="video-area background_dark area-padding pt-50 pb-50">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="sidebar-widget">
                    <div class="widget-header position-relative mb-30">
                        <div class="row">
                            <div class="col-7">
                                <h5 class="widget-title text-uppercase color4 font-weight-ultra">Nyari Fakta</h5>
                                <div class="letter-background">NYATA</div>
                            </div>
                            <div class="col-5 text-right">
                                <h6 class="text-uppercase font-medium">
                                    <i class="ti-video-clapper color-white mr-5"></i>
                                    <a target="_blank" class="color-white" href="https://www.youtube.com/@jalahoaks">All Videos</a>
                                </h6>
                            </div>
                        </div>
                    </div>
                    <div class="block-tab-item post-module-1 post-module-4 mt-50">
                        <div class="slider-container" style="position:relative;">
                            <div class="slider-track">
                                <div class="slider-item">
                                    <div class="post-thumb position-relative">
                                        <div class="thumb-overlay img-hover-slide border-radius-5 position-relative"
                                            style="background-image: url(https://scontent-cgk1-2.cdninstagram.com/v/t51.82787-15/568022398_18080955416046846_1846294936833170300_n.jpg?stp=dst-jpg_e15_tt6&_nc_cat=110&ig_cache_key=Mzc0OTYyMDEwNTQyNTc5MjA3NDE4MDgwOTU1NDEwMDQ2ODQ2.3-ccb1-7&ccb=1-7&_nc_sid=58cdad&efg=eyJ2ZW5jb2RlX3RhZyI6InhwaWRzLjY3MngxMTk0LnNkci5DMyJ9&_nc_ohc=qBGDTnqiKmgQ7kNvwGtLpE8&_nc_oc=Adk5rDYxYFp8NWMjaBAMGkorrJt42-IGRDSY2cECi6fcVoXQCCre6cMof8X-xKXAY6s&_nc_ad=z-m&_nc_cid=0&_nc_zt=23&_nc_ht=scontent-cgk1-2.cdninstagram.com&_nc_gid=JxS1DpZ-vr-JSJjLLBw5Kg&oh=00_Afjowo28Gs9NQ7lugXnq4GDVyTLSq2SkulUauec_ohfVsA&oe=690E44AC)">
                                            <div class="play_btn">
                                                <a class="play-video" href="https://www.youtube.com/watch?v=ecEVe_ARQtE?autoplay=1"
                                                    data-animate="zoomIn" data-duration="1.5s" data-delay="0.1s">
                                                    <i class="ti-control-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="slider-item">
                                    <div class="post-thumb position-relative">
                                        <div class="thumb-overlay img-hover-slide border-radius-5 position-relative"
                                            style="background-image: url(https://scontent-cgk2-1.cdninstagram.com/v/t51.82787-15/547937016_18075730073046846_5360458420534439468_n.jpg?stp=dst-jpg_e15_tt6&_nc_cat=103&ig_cache_key=MzcyMTE0MTM4Mjk2Mzc4MzAzMTE4MDc1NzMwMDcwMDQ2ODQ2.3-ccb1-7&ccb=1-7&_nc_sid=58cdad&efg=eyJ2ZW5jb2RlX3RhZyI6InhwaWRzLjY3MngxMTk0LnNkci5DMyJ9&_nc_ohc=pHV53frkxFQQ7kNvwHYHAzZ&_nc_oc=Adn4Q0OHfAyXPfzV_3B2bA-Wb2BPOtJ3GQdc6Lfn4JlY5ecRCtlqi2SgpMcB0cgGTXY&_nc_ad=z-m&_nc_cid=0&_nc_zt=23&_nc_ht=scontent-cgk2-1.cdninstagram.com&_nc_gid=Q6LpdAxzq9O_rGpPG0rgnQ&oh=00_AfjKXU4BpMP_aFvHvLFvaGHNQW7ti6aHvIlOW2-Hh8VZgQ&oe=690E4C5F)">
                                            <div class="play_btn">
                                                <a class="play-video" href="https://vimeo.com/333834999"
                                                    data-animate="zoomIn" data-duration="1.5s" data-delay="0.1s">
                                                    <i class="ti-control-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="slider-item">
                                    <div class="post-thumb position-relative">
                                        <div class="thumb-overlay img-hover-slide border-radius-5 position-relative"
                                            style="background-image: url(https://scontent-cgk2-1.cdninstagram.com/v/t51.82787-15/527357981_18072143561046846_6145010013143259817_n.jpg?stp=dst-jpg_e15_tt6&_nc_cat=106&ig_cache_key=MzY5MzExNzM3ODY5MDAwNDI5Mw%3D%3D.3-ccb1-7&ccb=1-7&_nc_sid=58cdad&efg=eyJ2ZW5jb2RlX3RhZyI6InhwaWRzLjY3MngxMTk0LnNkci5DMyJ9&_nc_ohc=DFiPMzQ8HPUQ7kNvwEMAqcW&_nc_oc=AdnmGJ1988szfTeWp-yeZgmHiKYhEkuCThX015-gH_KlJCfZ0AlV1n-oT6ERvyj7OYk&_nc_ad=z-m&_nc_cid=0&_nc_zt=23&_nc_ht=scontent-cgk2-1.cdninstagram.com&_nc_gid=QuSzw_IztJV928x7ev4izg&oh=00_AfiZb0C0fITKp9GVxiTgWBjDPpJAIPiX-5_Nt0fo8vJjjw&oe=690F2202)">
                                            <div class="play_btn">
                                                <a class="play-video" href="https://vimeo.com/333834999"
                                                    data-animate="zoomIn" data-duration="1.5s" data-delay="0.1s">
                                                    <i class="ti-control-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="slider-item">
                                    <div class="post-thumb position-relative">
                                        <div class="thumb-overlay img-hover-slide border-radius-5 position-relative"
                                            style="background-image: url(https://scontent-cgk1-2.cdninstagram.com/v/t51.75761-15/514191049_18068821256046846_5839490911678374077_n.jpg?stp=dst-jpg_e15_tt6&_nc_cat=111&ig_cache_key=MzY2Njg4NDczNjg1ODc0NzExNDE4MDY4ODIxMjUwMDQ2ODQ2.3-ccb1-7&ccb=1-7&_nc_sid=58cdad&efg=eyJ2ZW5jb2RlX3RhZyI6InhwaWRzLjY3MngxMTk0LnNkci5DMyJ9&_nc_ohc=1u7x4tOn21IQ7kNvwHNvR1H&_nc_oc=Adlrl9OFtX_PHAf9hrVNqQgBj4XyDcCc-37azAGfiCv5DvnUbhvyG_dP1sxXFGd8Kf0&_nc_ad=z-m&_nc_cid=0&_nc_zt=23&_nc_ht=scontent-cgk1-2.cdninstagram.com&_nc_gid=viGBZXQnhWJgV-Xbyne__Q&oh=00_Afhr9v0IUPRy7Wu6efRPLqKhcApLWH9Fq34KTqWF2g079Q&oe=690F3EF2)">
                                            <div class="play_btn">
                                                <a class="play-video" href="https://vimeo.com/333834999"
                                                    data-animate="zoomIn" data-duration="1.5s" data-delay="0.1s">
                                                    <i class="ti-control-play"></i>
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
        </div>
    </div>
</div>

@push('js-page')
<script>
(function () {
        // Use the container as the scrollable element and the track for pointer capture
        const container = document.querySelector('.slider-container');
        const track = document.querySelector('.slider-track');
        if (!container || !track) return;

        let isDragging = false;
        let startX = 0;
        let startScroll = 0;
        let pointerId = null;
        let moved = false;

        function onPointerDown(e) {
            // only main button for mouse, pointerdown covers touch and pen too
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            pointerId = e.pointerId;
            (e.target || e.srcElement).setPointerCapture && (e.target || e.srcElement).setPointerCapture(pointerId);
            isDragging = true;
            moved = false;
            track.classList.add('active');
            startX = e.clientX;
            startScroll = container.scrollLeft;
        }

        function onPointerMove(e) {
            if (!isDragging || e.pointerId !== pointerId) return;
            const dx = e.clientX - startX;
            if (Math.abs(dx) > 3) moved = true;
            // multiplier keeps previous fast scroll behaviour
            container.scrollLeft = startScroll - dx * 3;
            // prevent text/image selection while dragging
            e.preventDefault();
        }

        function onPointerUp(e) {
            if (!isDragging || e.pointerId !== pointerId) return;
            isDragging = false;
            pointerId = null;
            track.classList.remove('active');

            // If we moved, prevent the next click (so links aren't activated when user dragged)
            if (moved) {
                const preventClick = function (clickEvent) {
                    clickEvent.stopImmediatePropagation();
                    clickEvent.preventDefault();
                    // remove this listener immediately
                    clickEvent.currentTarget.removeEventListener('click', preventClick, true);
                };
                // attach to track and its descendants briefly
                track.addEventListener('click', preventClick, true);
                // also schedule removal after a short delay in case click already queued
                setTimeout(() => {
                    try { track.removeEventListener('click', preventClick, true); } catch (e) {}
                }, 50);
            }
        }

        // Use pointer events if available
        if (window.PointerEvent) {
            track.addEventListener('pointerdown', onPointerDown);
            track.addEventListener('pointermove', onPointerMove);
            track.addEventListener('pointerup', onPointerUp);
            track.addEventListener('pointercancel', onPointerUp);
            // When pointer leaves window
            window.addEventListener('pointerup', onPointerUp);
        } else {
            // Fallback to mouse/touch
            track.addEventListener('mousedown', function (e) { onPointerDown(e); });
            document.addEventListener('mousemove', function (e) { onPointerMove(e); });
            document.addEventListener('mouseup', function (e) { onPointerUp(e); });

            track.addEventListener('touchstart', function (e) { if (e.touches && e.touches[0]) onPointerDown(e.touches[0]); }, { passive: true });
            track.addEventListener('touchmove', function (e) { if (e.touches && e.touches[0]) { onPointerMove(e.touches[0]); e.preventDefault(); } }, { passive: false });
            track.addEventListener('touchend', function (e) { onPointerUp(e.changedTouches && e.changedTouches[0] ? e.changedTouches[0] : e); });
        }

        // Navigation arrows logic
        const prevBtn = container.querySelector('.slider-prev');
        const nextBtn = container.querySelector('.slider-next');

        function scrollByPage(direction) {
            const amount = Math.round(container.clientWidth * 0.7);
            container.scrollBy({ left: direction * amount, behavior: 'smooth' });
        }

        function updateNavVisibility() {
            if (!prevBtn || !nextBtn) return;
            const maxScrollLeft = container.scrollWidth - container.clientWidth;
            if (maxScrollLeft <= 5) {
                prevBtn.classList.add('hidden');
                nextBtn.classList.add('hidden');
                return;
            }
            if (container.scrollLeft > 5) prevBtn.classList.remove('hidden'); else prevBtn.classList.add('hidden');
            if (container.scrollLeft < maxScrollLeft - 5) nextBtn.classList.remove('hidden'); else nextBtn.classList.add('hidden');
        }

        if (prevBtn) prevBtn.addEventListener('click', function () { scrollByPage(-1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { scrollByPage(1); });

        container.addEventListener('scroll', updateNavVisibility, { passive: true });
        window.addEventListener('resize', updateNavVisibility);
        // initialize
        setTimeout(updateNavVisibility, 50);
    })();
</script>
@endpush
