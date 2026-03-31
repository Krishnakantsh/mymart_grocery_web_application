@extends('frontend.layouts.main')


@section('title', 'MyMart: Home')




@section('content')


	<!-- Body Start -->
	<div class="wrapper">
		<div class="gambo-Breadcrumb">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.html">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">User Dashboard</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</div>
		<div class="dashboard-group">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="user-dt">
							<div class="user-img">
								<img src="{{asset('frontend/images')}}/avatar/img-5.jpg" alt="">
								<div class="img-add">													
									<input type="file" id="file">
									<label for="file"><i class="uil uil-camera-plus"></i></label>
								</div>
							</div>
							 <h4>{{Auth::user()->name ?? ''}}</h4>
							<p>+91999999999<a href="#"><i class="uil uil-edit"></i></a></p>
							<div class="earn-points"><img src="{{asset('frontend/images')}}/Dollar.svg" alt="">Points : <span>20</span></div>
						</div>
					</div>
				</div>
			</div>
		</div>	
		<div class="">
			<div class="container">
				<div class="row">
					<div class="col-xl-3 col-lg-4 col-md-12">
						<div class="left-side-tabs">
							 <div class="dashboard-left-links">
                                <a href="{{route('user.overview')}}" class="user-item active"><i
                                        class="uil uil-apps"></i>Overview</a>
                                <a href="{{route('user.orders')}}" class="user-item"><i class="uil uil-box"></i>My
                                    Orders</a>
                                <a href="{{route('user.rewards')}}" class="user-item"><i class="uil uil-gift"></i>My
                                    Rewards</a>
                                <a href="{{route('user.wallet')}}" class="user-item"><i class="uil uil-wallet"></i>My
                                    Wallet</a>
                                <a href="{{route('user.wishlist')}}" class="user-item"><i
                                        class="uil uil-heart"></i>Shopping Wishlist</a>
                                <a href="{{route('user.addresses')}}" class="user-item "><i
                                        class="uil uil-location-point"></i>My Address</a>
                                         <button id="logoutbtn" type="button" class="user-item border-0 bg-transparent ">
                                    <i class="uil uil-exit"></i> Logout
                                </button>
                            </div>
						</div>
					</div>
					<div class="col-xl-9 col-lg-8 col-md-12">
						<div class="dashboard-right">
							<div class="row">
								<div class="col-md-12">
									<div class="main-title-tab">
										<h4><i class="uil uil-apps"></i>Overview</h4>
									</div>
									<div class="welcome-text">
										<h2>Hi! {{Auth::user()->name ?? ''}}</h2>
									</div>
								</div>
								<div class="col-xl-6 col-lg-12 col-md-12">
									<div class="pdpt-bg">
										<div class="pdpt-title">
											<h4>My Rewards</h4>
										</div>
										<div class="ddsh-body">
											<h2>6 Rewards</h2>
											<ul>
												<li>
													<a href="#" class="small-reward-dt hover-btn">Won $2</a>
												</li>
												<li>
													<a href="#" class="small-reward-dt hover-btn">Won 40% Off</a>
												</li>
												<li>
													<a href="#" class="small-reward-dt hover-btn">Caskback $1</a>
												</li>
												<li>
													<a href="#" class="rewards-link5">+More</a>
												</li>
											</ul>
										</div>
										<a href="#" class="more-link14">Rewards and Details <i class="uil uil-angle-double-right"></i></a>
									</div>
								</div>
								<div class="col-xl-6 col-lg-12 col-md-12">
									<div class="pdpt-bg">
										<div class="pdpt-title">
											<h4>My Orders</h4>
										</div>
										<div class="ddsh-body">
											<h2>2 Recently Purchases</h2>
											<ul class="order-list-145">
												<li>
													<div class="smll-history">
														<div class="order-title">2 Items <span data-inverted="" data-tooltip="2kg broccoli, 1kg Apple" data-position="top center">?</span></div>
														<div class="order-status">On the way</div>
														<p>$22</p>
													</div>
												</li>
											</ul>
										</div>
										<a href="#" class="more-link14">All Orders <i class="uil uil-angle-double-right"></i></a>
									</div>
								</div>
								<div class="col-lg-12 col-md-12">
									<div class="pdpt-bg">
										<div class="pdpt-title">
											<h4>My Wallet</h4>
										</div>
										<div class="wllt-body">
											<h2>Credits $100</h2>
											<ul class="wallet-list">
												<li>
													<a href="#" class="wallet-links14"><i class="uil uil-card-atm"></i>Payment Methods</a>
												</li>
												<li>
													<a href="#" class="wallet-links14"><i class="uil uil-gift"></i>3 offers Active</a>
												</li>	
												<li>
													<a href="#" class="wallet-links14"><i class="uil uil-coins"></i>Points Earning</a>
												</li>	
											</ul>
										</div>
										<a href="#" class="more-link14">Rewards and Details <i class="uil uil-angle-double-right"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>	
			</div>	
		</div>	
	</div>
	<!-- Body End -->

@endsection