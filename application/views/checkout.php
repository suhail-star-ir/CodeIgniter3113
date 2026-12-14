<div class="cart-table-area section-padding-100">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12 col-lg-8">
				<div class="checkout_details_area mt-50 clearfix">

					<div class="cart-title">
						<h2>تسویه حساب</h2>
					</div>

					<form action="#" method="post">
						<div class="row">
							<div class="col-md-6 mb-3">
								<input type="text" class="form-control" id="first_name" value="" placeholder="نام" required>
							</div>
							<div class="col-md-6 mb-3">
								<input type="text" class="form-control" id="last_name" value="" placeholder="نام خانوادگی" required>
							</div>
							<div class="col-12 mb-3">
								<input type="text" class="form-control" id="company" placeholder="نام شرکت" value="">
							</div>
							<div class="col-12 mb-3">
								<input type="email" class="form-control" id="email" placeholder="ایمیل" value="">
							</div>
							<div class="col-12 mb-3">
								<select class="w-100" id="country">
									<option value="cana">ایران</option>
									<option value="usa">آمریکا</option>
									<option value="uk">انگلستان</option>
									<option value="ger">آلمان</option>
									<option value="fra">فرانسه</option>
									<option value="ind">هندوستان</option>
									<option value="aus">استرالیا</option>
									<option value="bra">برزیل</option>
									<option value="cana">کانادا</option>
								</select>
							</div>
							<div class="col-12 mb-3">
								<input type="text" class="form-control mb-3" id="street_address" placeholder="آدرس" value="">
							</div>
							<div class="col-12 mb-3">
								<input type="text" class="form-control" id="city" placeholder="شهر" value="">
							</div>
							<div class="col-md-6 mb-3">
								<input type="text" class="form-control" id="zipCode" placeholder="کدپستی" value="">
							</div>
							<div class="col-md-6 mb-3">
								<input type="number" class="form-control" id="phone_number" min="0" placeholder="شماره تماس" value="">
							</div>
							<div class="col-12 mb-3">
								<textarea name="comment" class="form-control w-100" id="comment" cols="30" rows="10" placeholder="اگر پیامی در مورد نحوه ارسال دارید، در اینجا قرار دهید."></textarea>
							</div>

							<div class="col-12">
								<div class="custom-control custom-checkbox d-block mb-2">
									<input type="checkbox" class="custom-control-input" id="customCheck2">
									<label class="custom-control-label" for="customCheck2">حساب کاربری خود را بسازید</label>
								</div>
								<div class="custom-control custom-checkbox d-block">
									<input type="checkbox" class="custom-control-input" id="customCheck3">
									<label class="custom-control-label" for="customCheck3">ارسال به آدرسی دیگر</label>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="col-12 col-lg-4">
				<div class="cart-summary">
					<h5>مجموع سبد خرید</h5>
					<ul class="summary-table">
						<li><span>مجموع:</span> <span>290000 تومان</span></li>
						<li><span>ارسال:</span> <span>رایگان</span></li>
						<li><span>جمع پرداختی:</span> <span>290000 تومان</span></li>
					</ul>

					<div class="payment-method">
						<!-- Cash on delivery -->
						<div class="custom-control custom-checkbox mr-sm-2">
							<input type="checkbox" class="custom-control-input" id="cod" checked>
							<label class="custom-control-label" for="cod">پرداخت در محل</label>
						</div>
						<!-- Shaparak -->
						<div class="custom-control custom-checkbox mr-sm-2">
							<input type="checkbox" class="custom-control-input" id="shaparak">
							<label class="custom-control-label" for="shaparak">واریز بانکی <img class="ml-15" src="img/core-img/shaparak.png" alt=""></label>
						</div>
					</div>
					<div class="cart-btn mt-100">
						<a href="#" class="btn amado-btn w-100">تسویه حساب</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>