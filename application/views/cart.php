<div class="cart-table-area section-padding-100">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12 col-lg-8">
				<div class="cart-title mt-50">
					<h2>سبد خرید فروشگاه</h2>
				</div>

				<div class="cart-table clearfix">
					<table class="table table-responsive">
						<thead>
							<tr>
								<th></th>
								<th>نام</th>
								<th>قیمت</th>
								<th>تعداد</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td class="cart_product_img">
									<a href="#"><img src="<?php echo site_url("assets/img/bg-img/"); ?>cart1.jpg" alt="محصول"></a>
								</td>
								<td class="cart_product_desc">
									<h5>صندلی مدرن سفید</h5>
								</td>
								<td class="price">
									<span>130000 تومان</span>
								</td>
								<td class="qty">
									<div class="qty-btn d-flex">
										<p>تعداد</p>
										<div class="quantity">
											<span class="qty-minus" onclick="var effect = document.getElementById('qty'); var qty = effect.value; if( !isNaN( qty ) &amp;&amp; qty &gt; 1 ) effect.value--;return false;"><i class="fa fa-minus"
											aria-hidden="true"></i></span>
											<input type="number" class="qty-text" id="qty" step="1" min="1" max="300" name="quantity" value="1">
											<span class="qty-plus" onclick="var effect = document.getElementById('qty'); var qty = effect.value; if( !isNaN( qty )) effect.value++;return false;"><i class="fa fa-plus" aria-hidden="true"></i></span>
										</div>
									</div>
								</td>
							</tr>
							<tr>
								<td class="cart_product_img">
									<a href="#"><img src="<?php echo site_url("assets/img/bg-img/"); ?>cart2.jpg" alt="محصول"></a>
								</td>
								<td class="cart_product_desc">
									<h5>کاکتوس شماره هفده</h5>
								</td>
								<td class="price">
									<span>100000 تومان</span>
								</td>
								<td class="qty">
									<div class="qty-btn d-flex">
									<p>تعداد</p>
									<div class="quantity">
									<span class="qty-minus" onclick="var effect = document.getElementById('qty2'); var qty = effect.value; if( !isNaN( qty ) &amp;&amp; qty &gt; 1 ) effect.value--;return false;"><i class="fa fa-minus"
									aria-hidden="true"></i></span>
									<input type="number" class="qty-text" id="qty2" step="1" min="1" max="300" name="quantity" value="1">
									<span class="qty-plus" onclick="var effect = document.getElementById('qty2'); var qty = effect.value; if( !isNaN( qty )) effect.value++;return false;"><i class="fa fa-plus" aria-hidden="true"></i></span>
									</div>
									</div>
								</td>
							</tr>
							<tr>
								<td class="cart_product_img">
									<a href="#"><img src="<?php echo site_url("assets/img/bg-img/"); ?>cart3.jpg" alt="محصول"></a>
								</td>
								<td class="cart_product_desc">
									<h5>کاکتوس شماره هجده</h5>
								</td>
								<td class="price">
									<span>60000 تومان</span>
								</td>
								<td class="qty">
									<div class="qty-btn d-flex">
										<p>تعداد</p>
										<div class="quantity">
											<span class="qty-minus" onclick="var effect = document.getElementById('qty3'); var qty = effect.value; if( !isNaN( qty ) &amp;&amp; qty &gt; 1 ) effect.value--;return false;"><i class="fa fa-minus"
											aria-hidden="true"></i></span>
											<input type="number" class="qty-text" id="qty3" step="1" min="1" max="300" name="quantity" value="1">
											<span class="qty-plus" onclick="var effect = document.getElementById('qty3'); var qty = effect.value; if( !isNaN( qty )) effect.value++;return false;"><i class="fa fa-plus" aria-hidden="true"></i></span>
										</div>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="cart-summary">
					<h5>مجموع سبد خرید</h5>
					<ul class="summary-table">
						<li><span>مجموع:</span> <span>290000 تومان</span></li>
						<li><span>ارسال:</span> <span>رایگان</span></li>
						<li><span>جمع پرداخت:</span> <span>290000 تومان</span></li>
					</ul>
					<div class="cart-btn mt-100">
						<a href="checkout.html" class="btn amado-btn w-100">تسویه حساب</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>