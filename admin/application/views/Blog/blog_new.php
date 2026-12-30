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
					<li class="breadcrumb-item active" aria-current="page">Blog New</li>
				</ol>
			</nav>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<?php
				echo form_open_multipart('BlogManagement/AuthForm');
			?>
				<div class="form-group">
					<label for="TitleInput">موضوع</label>
					<input name="inptitle" alt="موضوع" title="موضوع" placeholder="" type="text" class="form-control" id="TitleInput" aria-describedby="TitleInput">
					<small id="TitleInput" class="form-text text-muted">We'll never share your email with anyone else.</small>
				</div>
				<div class="custom-file">
					<input name="inpcover" alt="تصویر شاخص" title="تصویر شاخص" type="file" class="custom-file-input" id="CoverInput">
					<label class="custom-file-label" for="CoverInput" data-browse="Bestand kiezen">تصویر شاخص</label>
					<small id="TitleInput" class="form-text text-muted">We'll never share your email with anyone else.</small>
				</div>
				<div class="form-group">
					<label for="CategoryInput">دسته بندی</label>
					<select name="inpcategory" alt="دسته بندی" title="دسته بندی" class="form-control" id="CategoryInput">
						<option>1</option>
						<option>2</option>
						<option>3</option>
						<option>4</option>
						<option>5</option>
					</select>
					<small id="CategoryInput" class="form-text text-muted">We'll never share your email with anyone else.</small>
				</div>
				<div class="form-group">
					<label for="DetailInput">متن کامل</label>
					<textarea name="inpdetail" alt="" title="" placeholder="" class="form-control" id="DetailInput" rows="3"></textarea>
					<small id="DetailInput" class="form-text text-muted">We'll never share your email with anyone else.</small>
				</div>
				<div class="form-group">
					<div class="form-check form-check-inline">
						<input name="inptag1" alt="تگ 1" title="تگ 1" class="form-check-input" type="checkbox" id="Tag1" value="تگ 1">
						<label class="form-check-label" for="Tag1">1</label>
					</div>
					<div class="form-check form-check-inline">
						<input name="inptag2" alt="تگ 2" title="تگ 2" class="form-check-input" type="checkbox" id="Tag2" value="تگ 2">
						<label class="form-check-label" for="Tag2">2</label>
					</div>
					<small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
				</div>
				<div class="form-group">
					<input type="submit" name="submit" class="btn btn-success btn-block" value="ثبت">
				</div>
				<div class="form-group">
					<a type="submit" class="btn btn-warning btn-block" href="<?php echo site_url('BlogManagement/index'); ?>">انصراف و بازگشت</a>
				</div>
			<?php
				echo form_close();
			?>
		</div>
	</div>
</div>