<div class="col-md-3">
	<!-- تبلغات یکتانت  -->
	<?php if(!empty($this->sc_userid)){ ?>
		<ul>
			<li>
				<a href="<?php echo base_url(); ?>">Dashboard</a>
			</li>
			<li >
				<a href="<?php echo site_url('Contact'); ?>">Contact Us</a>
			</li>
			<div class="dropdown-divider"></div>
			<li>
				<a href="<?php echo site_url('BlogManagement/index'); ?>">All Blogs</a>
			</li>
			<li>
				<a href="<?php echo site_url('BlogManagement/NewBlog'); ?>">New Blog</a>
			</li>
			<li>
				<a href="<?php echo site_url('BlogManagement/EditBlog'); ?>">Edit Blog</a>
			</li>
			<li>
				<a href="<?php echo site_url('BlogManagement/ViewBlog'); ?>">View Blog</a>
			</li>
			<li>
				<a href="<?php echo site_url('BlogManagement/DeleteBlog'); ?>">Delete Blog</a>
			</li>
			<li>
				<a href="<?php echo site_url('BlogManagement/ChangeStatus'); ?>">Change Status Blog</a>
			</li>
			
			<div class="dropdown-divider"></div>
			<li>
				<a href="<?php echo site_url('UserManagement/index'); ?>">All User</a>
			</li>
			<li>
				<a href="<?php echo site_url('UserManagement/NewBlog'); ?>">New User</a>
			</li>
			<li>
				<a href="<?php echo site_url('UserManagement/EditBlog'); ?>">Edit User</a>
			</li>
			<li>
				<a href="<?php echo site_url('UserManagement/ViewBlog'); ?>">View User</a>
			</li>
			<li>
				<a href="<?php echo site_url('UserManagement/DeleteBlog'); ?>">Delete User</a>
			</li>
			<li>
				<a href="<?php echo site_url('UserManagement/ChangeStatus'); ?>">Change Status User</a>
			</li>
			<div class="dropdown-divider"></div>
			<li>
				<a href="<?php echo site_url('Signout'); ?>">Signout</a>
			</li>
		</ul>
	<?php } ?>
	<div id="pos-article-display-105495"></div>
</div>
<div class="col-md-9">
	<div class="row">
		<div class="col-md-12">
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Dashboard</a></li>
					<li class="breadcrumb-item"><a href="<?php echo site_url('BlogManagement/index'); ?>">Blogs</a></li>
					<li class="breadcrumb-item active" aria-current="page">Blog Management</li>
				</ol>
			</nav>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<a href="<?php echo site_url('BlogManagement/NewBlog'); ?>" class="btn btn-success">مطلب جدید</a>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<table class="table table-striped table-responsive">
				<thead>
					<tr>
						<th>#</th>
						<th>cover</th>
						<th>title</th>
						<th>details</th>
						<th>categoryid</th>
						<th>userid</th>
						<th>status</th>
						<th>registertime</th>
						<th>View</th>
						<th>Edit</th>
						<th>Delete</th>
					</tr>
				</thead>
				<tbody>
					<?php
						foreach($AllBlogs as $key => $value)
						{
							// status icon
							if($value['ssarticles_status'] === 0)
							{
								$status_icon = '
									<a href="" class="btn btn-danger btn-block">
										<i class="fa fa-remove"></i>
									</a>
								';
							} else {
								$status_icon = '
									<a href="" class="btn btn-success btn-block">
										<i class="fa fa-check"></i>
									</a>
								';
							}

							// auth name
							$userinfo = $this->User_Model->UserReadById($value['ssarticles_userid'])[0];
							if(!empty($userinfo['ssusers_username']))
							{
								$userdata = $userinfo['ssusers_username'];
							} else {
								$userdata = 'کاربری  ای وجود ندارد';
							}

							// category name
							$categoryinfo = $this->Category_Model->CategoryReadById($value['ssarticles_categoryid'])[0];
							if(!empty($categoryinfo['sscategories_title']))
							{
								$catdata = $categoryinfo['sscategories_title'];
							} else {
								$catdata = 'دسته ای وجود ندارد';
							}
					?>
						<tr>
							<td scope="row"><?php echo $value['ssarticles_id']; ?></td>
							<td>
								<picture>
									<source srcset="<?php echo $value['ssarticles_cover']; ?>" type="image/svg+xml">
									<img src="<?php echo $value['ssarticles_cover']; ?>" class="img img-fluid img-thumbnail" alt="<?php echo $value['ssarticles_title']; ?>" title="<?php echo $value['ssarticles_title']; ?>">
								</picture>
							</td>
							<td><?php echo $value['ssarticles_title']; ?></td>
							<td><?php echo mb_substr(strip_tags($value['ssarticles_details']), 0, 111); ?></td>
							<td><?php echo $userdata; ?></td>
							<td><?php echo $catdata; ?></td>
							<td><?php echo $status_icon; ?></td>
							<td><?php echo date('Y-m-d', $value['ssarticles_registertime']); ?></td>
							<td>
								<a href="" class="btn btn-info btn-block">
									<i class="fa fa-eye"></i>
								</a>
							</td>
							<td>
								<a href="" class="btn btn-warning btn-block">
									<i class="fa fa-pencil"></i>
								</a>
							</td>
							<td>
								<a href="" class="btn btn-danger btn-block">
									<i class="fa fa-trash-o"></i>
								</a>
							</td>
						</tr>
					<?php } ?>
				</tbody>
				<tfoot>
					<tr>
						<td>#</td>
						<td>cover</td>
						<td>title</td>
						<td>details</td>
						<td>categoryid</td>
						<td>userid</td>
						<td>status</td>
						<td>registertime</td>
						<td>View</td>
						<td>Edit</td>
						<td>Delete</td>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
</div>