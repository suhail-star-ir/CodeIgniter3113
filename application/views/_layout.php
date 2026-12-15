<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="fa">
	<head>
		<meta charset="UTF-8">
		<meta name="description" content="">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

		<!-- Favicon  -->
		<link rel="icon" href="<?php echo site_url('assets/img/core-img/'); ?>favicon.ico">

		<!-- Core Style CSS -->
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>bootstrap.min.css">
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>owl.carousel.css">
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>animate.css">
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>magnific-popup.css">
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>jquery-ui.min.css">
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>nice-select.css">
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>font-awesome.min.css">
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>core-style.css">
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>style.css">
		<!-- یکتانت همسان  -->
		<script>
			!function(e,t,n){
			e.yektanetAnalyticsObject=n,
			e[n]=e[n]||function(){e[n].q.push(arguments)},
			e[n].q=e[n].q||[];
			var a=t.getElementsByTagName("head")[0],
			r=new Date,
			c="https://cdn.yektanet.ir/superscript-v2/H1D61lGI/native-persianblackrose.ir-24853/yn_pub.js?v="
			+r.getFullYear().toString()+"0"+r.getMonth()+"0"+r.getDate()+"0"+r.getHours(),
			s=t.createElement("link");
			s.rel="preload",
			s.as="script",
			s.href=c,
			a.appendChild(s);
			var l=t.createElement("script");
			l.async=!0,
			l.src=c,
			a.appendChild(l);
			}(window,document,"yektanet");
		</script>

		<!-- Title  -->
		<title>ستاره سهيل .::. خانه</title>
	</head>
	<body>
		<!-- Search Wrapper Area Start -->
		<div class="search-wrapper section-padding-100">
			<div class="search-close">
				<i class="fa fa-close" aria-hidden="true"></i>
			</div>
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="search-content">
							<form action="#" method="get">
								<input type="search" name="search" id="search" placeholder="نام محصول مورد نظر خود را وارد کنید">
								<button type="submit"><img src="<?php echo site_url('assets/img/core-img/'); ?>search.png" alt=""></button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Search Wrapper Area End -->

		<!-- ##### Main Content Wrapper Start ##### -->
		<div class="main-content-wrapper d-flex clearfix">

			<!-- Mobile Nav (max width 767px)-->
			<div class="mobile-nav">
				<!-- Navbar Brand -->
				<div class="pando-navbar-brand">
					<a href="<?php echo base_url(); ?>"><img src="<?php echo site_url('assets/img/core-img/'); ?>logo.png" alt=""></a>
				</div>
				<!-- Navbar Toggler -->
				<div class="pando-navbar-toggler">
					<span></span><span></span><span></span>
				</div>
			</div>

			<!-- Header Area Start -->
			<header class="header-area clearfix">
				<!-- Close Icon -->
				<div class="nav-close">
					<i class="fa fa-close" aria-hidden="true"></i>
				</div>
				<!-- Logo -->
				<div class="logo">
					<a href="<?php echo base_url(); ?>"><img src="<?php echo site_url('assets/img/core-img/'); ?>logo.png" alt=""></a>
				</div>
				<!-- Pando Nav -->
				<nav class="pando-nav">
					<ul>
						<li class="active"><a href="<?php echo base_url(); ?>">صفحه نخست</a></li>
						<li><a href="<?php echo site_url('Shop'); ?>">فروشگاه</a></li>
						<li><a href="<?php echo site_url('Blog'); ?>">مطالب</a></li>
						<li><a href="<?php echo site_url('About'); ?>">درباره ما</a></li>
						<li><a href="<?php echo site_url('Faqs'); ?>">سوالات متداول</a></li>
						<li><a href="<?php echo site_url('Contact'); ?>">تماس با ما</a></li>
						<li><a href="<?php echo site_url("Shop/cart"); ?>">سبد خرید</a></li>
						<li><a href="<?php echo site_url("Shop/checkout"); ?>">تسویه حساب</a></li>
					</ul>
				</nav>
				<!-- Button Group -->
				<div class="pando-btn-group mt-30 mb-100">
					<a href="#" class="btn pando-btn mb-15">تخفیف ویژه بگیرید</a>
					<a href="#" class="btn pando-btn active">جدیدترین محصولات</a>
				</div>
				<!-- Cart Menu -->
				<div class="cart-fav-search mb-100">
					<a href="<?php echo site_url("Shop/cart"); ?>" class="cart-nav">
						<img src="<?php echo site_url('assets/img/core-img/'); ?>cart.png" alt="">
						 سبد خرید <span>(0)</span>
					</a>
					<a href="#" class="fav-nav"><img src="<?php echo site_url('assets/img/core-img/'); ?>favorites.png" alt=""> محصولات محبوب</a>
					<a href="#" class="search-nav"><img src="<?php echo site_url('assets/img/core-img/'); ?>search.png" alt=""> جستجو</a>
				</div>
				<!-- Social Button -->
				<div class="social-info d-flex justify-content-between">
					<a href="#" target="_blank">
						<i class="fa fa-pinterest" aria-hidden="true"></i>
					</a>
					<a href="#" target="_blank">
						<i class="fa fa-instagram" aria-hidden="true"></i>
					</a>
					<a href="#" target="_blank">
						<i class="fa fa-facebook" aria-hidden="true"></i>
					</a>
					<a href="#" target="_blank">
						<i class="fa fa-twitter" aria-hidden="true"></i>
					</a>
					<a href="#" target="_blank">
						<i class="fa fa-telegram" aria-hidden="true"></i>
					</a>
				</div>
			</header>
			<!-- Header Area End -->

			<?php echo $contents; ?>

		</div>
		<!-- ##### Main Content Wrapper End ##### -->

		<!-- ##### Newsletter Area Start ##### -->
		<section class="newsletter-area section-padding-100-0">
			<div class="container">
				<div class="row align-items-center">
					<!-- Newsletter Text -->
					<div class="col-12 col-lg-6 col-xl-7">
						<div class="newsletter-text mb-100">
							<h2>عضویت در خبرنامه و کد تخفیف <span>25 درصدی </span></h2>
							<p>بلافاصله پس از عضویت در خبرنامه یک کد تخفیف بیست و پنج درصدی به ایمیل شما ارسال خواهد شد که می‌توانید در خرید اول خود از آن استفاده کنید.</p>
						</div>
					</div>
					<!-- Newsletter Form -->
					<div class="col-12 col-lg-6 col-xl-5">
						<div class="newsletter-form mb-100">
							<form action="#" method="post">
								<input type="email" name="email" class="nl-email" placeholder="ایمیل شما">
								<input type="submit" value="اشتراک">
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- ##### Newsletter Area End ##### -->

		<!-- ##### Footer Area Start ##### -->
		<footer class="footer_area clearfix">
			<div class="container">
				<div class="row align-items-center">
					<!-- Single Widget Area -->
					<div class="col-12 col-lg-4">
						<div class="single_widget_area">
							<!-- Logo -->
							<div class="footer-logo mr-50">
								<a href="index.html"><img src="<?php echo site_url('assets/img/core-img/'); ?>logo2.png" alt=""></a>
							</div>
							<!-- Copywrite Text -->
							<p>
								صفحه در  <strong>{elapsed_time}</strong> ثانيه بارگزاري شد.
								<?php echo  (ENVIRONMENT === 'development') ?  'ورین نرم افزاري  <strong>' . CI_VERSION . '</strong>' : '' ?>
							</p>
							<p class="copywrite">
								<!-- Link back to sitranet can't be removed. -->
								کپی رایت &copy;<script>
								document.write(new Date().getFullYear());
								</script> تمام حقوق محفوظ می‌باشد <br> این قالب با <i class="fa fa-heart-o" aria-hidden="true"></i> توسط <a href="https://www.sitranet.com" target="_blank" rel="nofollow">سیترانت</a> کدنویسی شده است.
								<!-- Link back to sitranet can't be removed. -->
							</p>
						</div>
					</div>
					<!-- Single Widget Area -->
					<div class="col-12 col-lg-8">
						<div class="single_widget_area">
							<!-- Footer Menu -->
							<div class="footer_menu">
								<nav class="navbar navbar-expand-lg justify-content-end">
									<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#footerNavContent" aria-controls="footerNavContent" aria-expanded="false" aria-label="Toggle navigation">
										<i class="fa fa-bars"></i>
									</button>
									<div class="collapse navbar-collapse" id="footerNavContent">
										<ul class="navbar-nav ml-auto">
											<li class="nav-item active">
												<a class="nav-link" href="index.html">صفحه نخست</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#">درباره ما</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#">تماس با ما</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#">راهنمای خرید</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#">قوانین و مقررات</a>
											</li>
										</ul>
									</div>
								</nav>
							</div>
						</div>
					</div>
				</div>
			</div>
		</footer>
		<!-- ##### Footer Area End ##### -->

		<!-- ##### jQuery (Necessary for All JavaScript Plugins) ##### -->
		<script src="<?php echo site_url('assets/js/'); ?>jquery-2.2.4.min.js"></script>
		<!-- Popper js -->
		<script src="<?php echo site_url('assets/js/'); ?>popper.min.js"></script>
		<!-- Bootstrap js -->
		<script src="<?php echo site_url('assets/js/'); ?>bootstrap.min.js"></script>
		<!-- Plugins js -->
		<script src="<?php echo site_url('assets/js/'); ?>plugins.js"></script>
		<!-- Active js -->
		<script src="<?php echo site_url('assets/js/'); ?>active.js"></script>
	</body>
</html>