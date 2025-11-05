
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="keywords" content="Jalahoaks, Jakarta Lawan Hoaks, Konten Sosial Media" />
	<meta name="description" content="Jalahoaks - Konten Sosial Media" />
	<title>Jalahoaks - Konten Sosmed</title>

	<!--font-awesome icons link-->
	<link rel="stylesheet" href="{{Storage::disk('minio')->url('Laravel/komik-bang-jala/css/all.min.css')}}">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{Storage::disk('minio')->url('Laravel/komik-bang-jala/css/bootstrap.min.css')}}">
	<link rel="stylesheet" href="{{Storage::disk('minio')->url('Laravel/komik-bang-jala/css/slick.css')}}">
	<link rel="stylesheet" href="{{Storage::disk('minio')->url('Laravel/komik-bang-jala/css/venobox.min.css')}}">

	<!--main style file-->
	<link rel="stylesheet" href="{{Storage::disk('minio')->url('Laravel/komik-bang-jala/css/style.css')}}">
	<link rel="stylesheet" href="{{Storage::disk('minio')->url('Laravel/komik-bang-jala/css/responsive.css')}}">
	<link rel="stylesheet" href="{{Storage::disk('minio')->url('Laravel/komik-bang-jala/css/swiper-bundle.min.css')}}">
	<link rel="stylesheet" href="{{Storage::disk('minio')->url('Laravel/komik-bang-jala/css/font-awesome-all.min.css')}}">
	{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}

	<meta property="og:image" content="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/assets/thumbnail/bang-jala.png" />
	<meta property="og:title" content="Komik Bang Jala" />
	<meta property="og:url" content="https://jalahoaks.jakarta.go.id/komik-bang-jala" />
	<meta property="og:site_name" content="Jakarta Lawan Hoaks" />
	<meta property="og:type" content="komik" />
	<meta name="twitter:image:src" content="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/assets/thumbnail/bang-jala.png" />
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:site" content="@jalahoaks" />
	<meta name="twitter:site:id" content="@jalahoaks" />
	<meta name="twitter:creator" content="@jalahoaks" />
	<meta name="twitter:description" content="Komik Bang Jala" />
	<script src="https://jalahoaks.jakarta.go.id/assets/komik-bang-jala/js/jquery-3.6.3.min.js"></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>



	<style>
		iframe {
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
		}
		.swiper-container {
			overflow: hidden;
			width: 100%;
			margin-left: auto;
			margin-right: auto;
		}

		@media (min-width: 480px) {
			.swiper-container {
				min-height: 320px;
			}
		}

		.swiper-container-wrapper {
			display: flex;
			flex-flow: column nowrap;
			height: 100vh;
			width: 100%;
		}

		@media (min-width: 480px) {
			.swiper-container-wrapper {
				flex-flow: row nowrap;
			}
		}

		.swiper-button-next,
		.swiper-button-prev {
			color: #000;
		}

		.swiper-slide {
			text-align: center;
			background-size: cover;
			background-position: center;
			background-color: #fff;
			/* Center slide text vertically */
			display: flex;
			flex-flow: column nowrap;
			justify-content: center;
			align-items: center;
			/* Slide content */
		}

		.swiper-slide .description,
		.swiper-slide .title {
			display: block;
			opacity: 0;
			transition: 0.5s ease 0.5s;
		}

		.swiper-slide-active .description,
		.swiper-slide-active .title {
			opacity: 1;
		}

		.swiper-slide-active .title {
			margin-bottom: 0.5rem;
			font-size: 24px;
			color: #000;
			transition: opacity 0.5s ease 0.5s;
		}

		.swiper-slide-active .description {
			font-size: 16px;
			color: #777;
			transition: opacity 0.5s ease 0.75s;
		}

		.gallery-top {
			position: relative;
			width: 100%;
			height: 75vh;
		}

		@media (min-width: 480px) {
			.gallery-top {
				width: 80%;
				height: 100vh;
				margin-right: 10px;
			}
		}

		.gallery-thumbs {
			width: 100%;
			height: 25vh;
			padding-top: 10px;
		}

		@media (min-width: 480px) {
			.gallery-thumbs {
				width: 20%;
				height: 100vh;
				padding: 0;
			}
		}

		.gallery-thumbs .swiper-wrapper {
			flex-direction: row;
		}

		@media (min-width: 480px) {
			.gallery-thumbs .swiper-wrapper {
				flex-direction: column;
			}
		}

		.gallery-thumbs .swiper-slide {
			width: 25%;
			flex-flow: row nowrap;
			height: 100%;
			opacity: 0.75;
			cursor: pointer;
		}

		@media (min-width: 480px) {
			.gallery-thumbs .swiper-slide {
				flex-flow: column nowrap;
				width: 100%;
			}
		}

		.gallery-thumbs .swiper-slide img {
			width: 100%;
		}

		.gallery-thumbs .swiper-slide-thumb-active {
			opacity: 1;
		}

	</style>
</head>

<body>
	<!-- perloader -->
	<div id="preloader">
		<div id="loading-center">
			<div id="loading-center-absolute">
				<div class="object" id="object_one"></div>
				<div class="object" id="object_two"></div>
				<div class="object" id="object_three"></div>
				<div class="object" id="object_four"></div>
			</div>
		</div>
	</div>
	<!-- preloader -->

	<!-- HEADER AREA START -->
	<nav class="navbar navbar-expand-lg navbar-light sticky-top">
		<div class="container">
			<a class="navbar-brand" href="https://jalahoaks.jakarta.go.id"><img class="logo-jala" style="width: 25%;" src="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/assets/logo/jala-logo.png"></a>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarSupportedContent" style="flex-grow: 0;">
				<ul class="navbar-nav m-auto mb-2 mt-0 mb-lg-0">
					<li class="nav-item">
						<a class="nav-link" href="#banner">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#literasi-video">Literasi Video</a>
					</li>
					<li class="nav-item">
						<!-- <a class="nav-link" href="#new-comics">#NYATA</a> -->
					</li>
					<li class="nav-item">
						<a class="nav-link" href="#popular">Komik</a>
					</li>
					<!-- <li class="nav-item">
						<a class="nav-link" data-bs-toggle="modal" data-bs-target="#contact-modal">Contact</a>
					</li> -->
				</ul>
			</div>
		</div>
	</nav>

	<!-- BANNER AREA START -->
<section id="banner">
	<div id="backtotop">
		<a href="#banner" id="backtotop-value"><i class="fa-solid fa-arrow-up"></i></a>
	</div>
	<div class="container zindex">
		<div class="row">
			<div class="col-lg-6 banner-txt">
				<span>Jalahoaks Spesial</span>
				<h3>Komik</h3>
				<h3 class="txt-pos">Bang Jala.</h3>
				<a href="https://jalahoaks.jakarta.go.id/komik-bang-jala/lists" class="button-primary">Lainnya</a>
			</div>
			<div class="col-10 col-sm-11 col-md-7 col-lg-6 banner-images">
				<img src="https://jalahoaks.jakarta.go.id/assets/komik-bang-jala/images/banner-icon.png" alt="banner-icon" class="banner-icon">
				<img src="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/assets/banner/komik-bang-jala/background.png" alt="banner-img" class="banner-img one img-fluid" style="width: 65%;margin-left: 10%;">
				<img src="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/assets/banner/komik-bang-jala/foreground.png" alt="banner-img" class="banner-img two img-fluid" style="width: 65%;margin-left: 15%;">
			</div>
		</div>
	</div>
	<div class="marquee">
		<span class="marquee-1">

		</span>
	</div>
</section>
<!-- BANNER AREA ENDS -->

<!-- NEW_COMICS AREA START -->
<section id="new-comics">
	<div class="container">
		<div class="row">
			<div class="section-title t-white">
				<div class="row">
					<div class="col-lg-6 m-auto text-center">
						<h3>Yang Terbaru nih</h3>
						<span>DARI BANG JALA.</span>
					</div>
				</div>
			</div>
		</div>
		<div class="row comic-item-pos">
							<div class="col-lg-4 col-md-8 mobile-m-auto">
					<div class="comic-item ">
						<img src="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/komik_bang_jala/demen-ngonten-simak-nih-tips-biar-konten-mommy-jadi-beken/image/demen-ngonten-simak-nih-t_2.png" alt="comic" class="img-fluid">
						<a class="veno-img" data-gall="comic1" href="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/komik_bang_jala/demen-ngonten-simak-nih-tips-biar-konten-mommy-jadi-beken/image/demen-ngonten-simak-nih-t_2.png"><i class="fa-solid fa-plus"></i></a>
						<div class="comic-item-details">
							<div class="row">
								<div class="col-8 col-lg-8">
									<h3>Episode - 4</h3>
									<p>DEMEN NGONTEN? SIMAK NIH TIPS BIAR KONTEN MOMMY JADI BEKEN </p>
								</div>
								<div class="col-4 col-lg-4 text-end">
									<a href="https://jalahoaks.jakarta.go.id/komik-bang-jala/detail/demen-ngonten-simak-nih-tips-biar-konten-mommy-jadi-beken"><i class="fa-solid fa-arrow-right"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
							<div class="col-lg-4 col-md-8 mobile-m-auto">
					<div class="comic-item active">
						<img src="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/komik_bang_jala/liburan-asik-gratis-bisa-banget/image/liburan-asik-gratis-bisa-_0.png" alt="comic" class="img-fluid">
						<a class="veno-img" data-gall="comic1" href="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/komik_bang_jala/liburan-asik-gratis-bisa-banget/image/liburan-asik-gratis-bisa-_0.png"><i class="fa-solid fa-plus"></i></a>
						<div class="comic-item-details">
							<div class="row">
								<div class="col-8 col-lg-8">
									<h3>Episode - 3</h3>
									<p> Liburan Asik & GRATIS? Bisa Banget! </p>
								</div>
								<div class="col-4 col-lg-4 text-end">
									<a href="https://jalahoaks.jakarta.go.id/komik-bang-jala/detail/liburan-asik-gratis-bisa-banget"><i class="fa-solid fa-arrow-right"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
							<div class="col-lg-4 col-md-8 mobile-m-auto">
					<div class="comic-item ">
						<img src="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/komik_bang_jala/mangkenye-ikutan-pilih-biar-gak-nyesel/image/mangkenye-ikutan-pilih-bi_1.png" alt="comic" class="img-fluid">
						<a class="veno-img" data-gall="comic1" href="https://s3-ip.epjlp-yanip.net/jalahoaks-stage/komik_bang_jala/mangkenye-ikutan-pilih-biar-gak-nyesel/image/mangkenye-ikutan-pilih-bi_1.png"><i class="fa-solid fa-plus"></i></a>
						<div class="comic-item-details">
							<div class="row">
								<div class="col-8 col-lg-8">
									<h3>Episode - 2</h3>
									<p>Mangkenye Ikutan Pilih, Biar Gak Nyesel </p>
								</div>
								<div class="col-4 col-lg-4 text-end">
									<a href="https://jalahoaks.jakarta.go.id/komik-bang-jala/detail/mangkenye-ikutan-pilih-biar-gak-nyesel"><i class="fa-solid fa-arrow-right"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
					</div>
	</div>
</section>
<!-- NEW_COMICS AREA END -->
<!--
<section id="literasi-video">
	<div class="container">
		<div class="row">
			<div class="section-title t-white">
				<div class="row">
					<div class="col-lg-6 m-auto text-center">
						<h3>Yang Terbaru nih</h3>
						<span>DARI BANG JALA.</span>
					</div>
				</div>
			</div>
		</div>
		<div class="row comic-item-pos"></div>
	</div>
</section> -->


<!-- POPULAR AREA START -->
<section id="literasi-video" class="banner-section ">
	<div class="section-title t-orange">
		<div class="col-lg-6 m-auto text-center">
			<h3>Temukan Kami di </h3>
			<span>Youtube.</span>
		</div>
	</div>

	<div class="container">
		<!-- Slider main wrapper -->
		<div class="swiper-container-wrapper">
			<!-- Slider thumbnail container -->
			<div class="swiper-container gallery-top">
				<!-- Additional required wrapper -->
				<div class="swiper-wrapper">
										<!-- Slides -->
				</div>
			</div>
			<!-- Slider main container -->
			<div class="swiper-container gallery-thumbs">
				<!-- Additional required wrapper -->
				<div class="swiper-wrapper">
					<!-- Slides -->
									</div>
			</div>

			<!-- Add Arrows -->
			<div class="swiper-button-next"></div>
			<div class="swiper-button-prev"></div>
		</div>
	</div>


</section>
<!-- POPULAR AREA END -->
<!-- POPULAR AREA START -->
<section id="popular">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 section-title">
				<h3>Komik <br>Bang Jala.</h3><br>
				<a href="https://jalahoaks.jakarta.go.id/komik-bang-jala/lists" class="button-white">Lihat Semua</a>
			</div>
					</div>
	</div>
</section>
<!-- POPULAR AREA END -->

<section id="new-section">
	<div class="d-flex">
		<div class="col-md-4 bg-primary d-flex align-items-center justify-content-center">
			<div class="p-3 mb-3 text-white rounded w-100 text-center">
				<h1 style="color: #fff; font-size: 2.8rem; font-weight: bold; margin-bottom: 0.5rem;">
					Temukan Yang<br>#NYATA
				</h1>
			</div>
		</div>
		<div class="col-md-8 align-items-center justify-content-center">
			<div class="p-3 mb-3">
				<!-- Slider for comic items -->
				<div class="swiper-container comic-slider">
					<div class="swiper-wrapper">
											</div>
					<!-- Add Arrows -->
					<div class="swiper-button-next"></div>
					<div class="swiper-button-prev"></div>
					<!-- Add Pagination if needed -->
					<div class="swiper-pagination"></div>

					<!-- Custom Navigator for Slider -->
					<div class="d-flex justify-content-center align-items-center mt-3"></div>

					<div class="comic-slider-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"></div>

				</div>
				<style>
					.comic-slider-pagination.swiper-pagination-clickable.swiper-pagination-bullets.swiper-pagination-horizontal {
						display: flex;
						justify-content: center;
						align-items: center;
						margin: 0 10px;
					}
				</style>
				<script>
					document.addEventListener('DOMContentLoaded', function() {
						var comicSlider = new Swiper('.comic-slider', {
							slidesPerView: 1,
							spaceBetween: 20,
							navigation: {
								nextEl: '.comic-slider-next',
								prevEl: '.comic-slider-prev',
							},
							pagination: {
								el: '.comic-slider-pagination',
								clickable: true,
								renderBullet: function(index, className) {
									return '<span class="' + className + '">' + (index + 1) + '</span>';
								}
							},
							breakpoints: {
								768: {
									slidesPerView: 2,
								},
								992: {
									slidesPerView: 3,
								}
							}
						});
					});
				</script>

				<!-- Swiper JS initialization -->
				<script>
					document.addEventListener('DOMContentLoaded', function() {
						var comicSlider = new Swiper('.comic-slider', {
							slidesPerView: 1,
							spaceBetween: 20,
							navigation: {
								nextEl: '.comic-slider .swiper-button-next',
								prevEl: '.comic-slider .swiper-button-prev',
							},
							pagination: {
								el: '.comic-slider .swiper-pagination',
								clickable: true,
							},
							breakpoints: {
								768: {
									slidesPerView: 2,
								},
								992: {
									slidesPerView: 3,
								}
							}
						});
					});
				</script>
			</div>
		</div>
	</div>

</section>
<!-- Floating Card -->
	<!-- COPY_RIGHT AREA START -->
	<section id="copy_right">
		<div class="container">
			<div class="row copyright-txt">
				<div class="col-lg-6">
				</div>
				<div class="col-lg-6 text-end" style="margin-block: -15px;">
					<p>&copy; Jalahoaks 2024</p>
				</div>
			</div>
		</div>
	</section>
	<!-- COPY_RIGHT AREA END -->

	<!-- JavaScript -->
	<script src="https://jalahoaks.jakarta.go.id/assets/komik-bang-jala/js/bootstrap.bundle.min.js"></script>
	<script src="https://jalahoaks.jakarta.go.id/assets/komik-bang-jala/js/slick.min.js"></script>
	<script src="https://jalahoaks.jakarta.go.id/assets/komik-bang-jala/js/venobox.min.js"></script>
	<script src="https://jalahoaks.jakarta.go.id/assets/komik-bang-jala/js/counter.js"></script>
	<script src="https://jalahoaks.jakarta.go.id/assets/komik-bang-jala/js/waypoints.min.js"></script>
	<script src="https://jalahoaks.jakarta.go.id/assets/komik-bang-jala/js/custom.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

	<script>
		$(function() {
			$('.marquee-1').append('<span class="text">Bang Jala Punye Cerite</span><span class="text">Bang Jala Punye Cerite</span><span class="text">Bang Jala Punye Cerite</span><span class="text">Bang Jala Punye Cerite</span>')

			var galleryThumbs = new Swiper(".gallery-thumbs", {
				centeredSlides: true,
				centeredSlidesBounds: true,
				direction: "horizontal",
				spaceBetween: 10,
				slidesPerView: 3,
				freeMode: false,
				watchSlidesVisibility: true,
				watchSlidesProgress: true,
				watchOverflow: true,
				breakpoints: {
					480: {
						direction: "vertical",
						slidesPerView: 3,
					}
				}
			});
			var galleryTop = new Swiper(".gallery-top", {
				direction: "horizontal",
				spaceBetween: 10,
				navigation: {
					nextEl: ".swiper-button-next",
					prevEl: ".swiper-button-prev"
				},
				loop: true,
				thumbs: {
					swiper: galleryThumbs
				},
			});
			galleryTop.on('slideChangeTransitionStart', function() {
				galleryThumbs.slideTo(galleryTop.activeIndex);
			});
			galleryThumbs.on('transitionStart', function() {
				galleryTop.slideTo(galleryThumbs.activeIndex);
			});

			// $('.slider-for').slick({
			//     slidesToShow: 1,
			//     slidesToScroll: 1,
			//     arrows: false,
			//     fade: true,
			//     asNavFor: '.slider-nav'
			// });
			// $('.slider-nav').slick({
			//     slidesToShow: 4,
			//     slidesToScroll: 1,
			//     vertical:true,
			//     asNavFor: '.slider-for',
			//     dots: false,
			//     focusOnSelect: true,
			//     verticalSwiping:true,
			//     responsive: [
			//     {
			//         breakpoint: 992,
			//         settings: {
			//           vertical: false,
			//         }
			//     },
			//     {
			//       breakpoint: 768,
			//       settings: {
			//         vertical: false,
			//       }
			//     },
			//     {
			//       breakpoint: 580,
			//       settings: {
			//         vertical: false,
			//         slidesToShow: 3,
			//       }
			//     },
			//     {
			//       breakpoint: 380,
			//       settings: {
			//         vertical: false,
			//         slidesToShow: 2,
			//       }
			//     }
			//     ]
			// });

		});
	</script>
</body>

</html>
