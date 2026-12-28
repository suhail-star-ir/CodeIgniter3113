<div class="col-md-3">
	<!-- تبلغات یکتانت  -->
	<div id="pos-article-display-105495"></div>
</div>
<div class="col-md-9">
	<div class="row">
		<div class="col-md-12">
			<table class="table table-striped table-responsive">
				<thead>
					<tr>
						<th>#</th>
						<th>ssarticles_cover</th>
						<th>ssarticles_title</th>
						<th>ssarticles_details</th>
						<th>ssarticles_categoryid</th>
						<th>ssarticles_userid</th>
						<th>ssarticles_status</th>
						<th>ssarticles_registertime</th>
						<th>View</th>
						<th>Edit</th>
						<th>Delete</th>
					</tr>
				</thead>
				<tbody>
					<?php
						foreach($AllBlogs as $key => $value)
						{
					?>			
						<tr>
							<th scope="row"><?php echo $value['ssarticles_id']; ?></th>
							<td><?php echo $value['ssarticles_cover']; ?></td>
							<td><?php echo $value['ssarticles_title']; ?></td>
							<td><?php echo $value['ssarticles_details']; ?></td>
							<tr><?php echo $value['ssarticles_categoryid']; ?></tr>
							<tr><?php echo $value['ssarticles_userid']; ?></tr>
							<tr><?php echo $value['ssarticles_status']; ?></tr>
							<tr><?php echo $value['ssarticles_registertime']; ?></tr>
							<tr>View</tr>
							<tr>Edit</tr>
							<tr>Delete</tr>
						</tr>
					<?php
						}
					?>
				</tbody>
				<tfoot>
					<tr>
						<th>#</th>
						<th>ssarticles_cover</th>
						<th>ssarticles_title</th>
						<th>ssarticles_details</th>
						<th>ssarticles_categoryid</th>
						<th>ssarticles_userid</th>
						<th>ssarticles_status</th>
						<th>ssarticles_registertime</th>
						<th>View</th>
						<th>Edit</th>
						<th>Delete</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
</div>