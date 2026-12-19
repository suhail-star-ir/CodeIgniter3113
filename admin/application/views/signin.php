<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="fa">
	<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="<?php echo site_url('assets/css/'); ?>bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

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

		<title>ستاره سهيل .::. <?php echo $PageTitle; ?></title>
	</head>
	<body>
		<!-- Nav -->
		<nav class="navbar navbar-expand-lg navbar-light bg-light">
			<a class="navbar-brand" href="#">Navbar</a>
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<ul class="navbar-nav mr-auto">
					<li class="nav-item active">
						<a class="nav-link" href="<?php echo base_url(); ?>">Dashboard <span class="sr-only">(current)</span></a>
					</li>
					<li class="nav-item"><a class="nav-link" href="<?php echo site_url('Contact'); ?>">Dashboard</a></li>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false"> Blog Management </a>
						<div class="dropdown-menu">
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/index'); ?>">All Blogs</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/NewBlog'); ?>">New Blog</a>
							<div class="dropdown-divider"></div>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/EditBlog'); ?>">Edit Blog</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/ViewBlog'); ?>">View Blog</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/DeleteBlog'); ?>">Delete Blog</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/ChangeStatus'); ?>">Change Status Blog</a>
						</div>
					</li>
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false"> User Management </a>
						<div class="dropdown-menu">
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/index'); ?>">All Blogs</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/NewBlog'); ?>">New Blog</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/EditBlog'); ?>">Edit Blog</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/ViewBlog'); ?>">View Blog</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/DeleteBlog'); ?>">Delete Blog</a>
							<a class="dropdown-item" href="<?php echo site_url('BlogManagement/ChangeStatus'); ?>">Change Status Blog</a>
							<div class="dropdown-divider"></div>
							<a class="dropdown-item" href="<?php echo site_url('RecoveryAccount'); ?>">Recover Account</a>
							<a class="dropdown-item" href="<?php echo site_url('Signout'); ?>">Signout</a>
							<a class="dropdown-item" href="<?php echo site_url('Signup'); ?>">Signup</a>
							<a class="dropdown-item" href="<?php echo site_url('Signin'); ?>">Signin</a>
						</div>
					</li>




					<!-- <li class="nav-item">
						<a class="nav-link disabled">Disabled</a>
					</li> -->
				</ul>
				<form class="form-inline my-2 my-lg-0">
					<input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
					<button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
				</form>
			</div>
		</nav>

		<div class="container-fluid">
			<!-- Content -->
			<div class="row">
				<div class="col-md-12">
					<?php
						// echo validation_errors('');
						echo form_open('Signin/auth');
					?>
						<div class="form-group">
							<?php
								echo form_label('نام کاربری *', 'inpusername');
								echo form_input(array(
								    'type'        => 'text',
								    'name'        => 'inpusername',
								    'id'          => 'inpusername',
								    'required'    => 'required',
								    'title'       => 'نام كاربری',
								    'alt'         => 'نام كاربری',
								    'placeholder' => 'نام كاربری',
								    'aria-label'  => 'نام كاربري',
								    'class'       => 'form-control'
								));

								echo form_error('inpusername', '<div class="alert alert-danger" role="alert">', '</div>');
							?>
						</div>
						<div class="form-group">
							<?php
								echo form_label('کلمه عبور *', 'inppassword');
								echo form_password(array(
								    'name'        => 'inppassword',
								    'id'          => 'inppassword',
								    'required'    => 'required',
								    'title'       => 'کلمه عبور',
								    'alt'         => 'کلمه عبور',
								    'placeholder' => 'کلمه عبور',
								    'aria-label'  => 'کلمه عبور',
								    'class'       => 'form-control'
								));

								echo form_error('inppassword', '<div class="alert alert-danger" role="alert">', '</div>');
							?>
						</div>
						<div class="form-group">
							<?php
								echo form_label('نام کاربری', 'inprememberme');
								echo form_checkbox(array(
								    'name'        => 'inprememberme',
								    'id'          => 'inprememberme',
								    'value'       => '1',
								    'title'       => 'من را به خاطر بسپار',
								    'alt'         => 'من را به خاطر بسپار',
								    'aria-label'  => 'من را به خاطر بسپار',
								    'class'       => 'form-control'
								));

								echo form_error('inprememberme', '<div class="alert alert-danger" role="alert">', 'div>');
							?>
						</div>

					<?php
						echo '<div>';
							echo form_submit(array(
							    'name'        => 'inpsubmit',
							    'title'       => 'ورود',
							    'alt'         => 'ورود',
							    'value'       => 'ورود',
							    'aria-label'  => 'ورود',
							    'class'       => 'btn btn-success btn-block'
							));
						echo '</div>';

					echo form_close(); ?>
				</div>
			</div>

			<!-- Footer -->
			<div class="row">
				<div class="col-md-12">
					<p class="footer">
						Page rendered in <strong>{elapsed_time}</strong> seconds.
						<?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?>
					</p>
				</div>
			</div>
		</div>

		<!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
		<script src="<?php echo site_url('assets/js/'); ?>jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
		<!-- <script src="<?php // echo site_url('assets/js/'); ?>popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script> -->
		<script src="<?php echo site_url('assets/js/'); ?>bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
		<!-- <script src="<?php // echo site_url('assets/js/'); ?>bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script> -->
	</body>
</html>