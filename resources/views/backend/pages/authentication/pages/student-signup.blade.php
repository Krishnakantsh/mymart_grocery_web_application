@extends('backend.pages.authentication.layout.main')

@section('title', 'Student-signup')

@section('auth-content')
	
	
					<div class="col-lg-7 col-md-12 col-sm-12">
						<div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap">
							<div class="col-md-7 mx-auto vh-100">
								<form action="{{route('register')}}" method="post" class="vh-100">
									@csrf
									<div class="vh-100 d-flex flex-column justify-content-between p-4 pb-0">
										<div class=" mx-auto mb-5 text-center">
											<img src="{{asset('Backend/assets/img/logo/new-logo.png')}}"
												class="img-fluid" alt="Logo">
										</div>
										<div class="">
											<div class="text-center mb-3">
												<h2 class="mb-2">Dear Student Please</h2>
												<h2 class="mb-2">Sign Up</h2>
												<p class="mb-0">Please enter your details to sign up</p>
											</div>
											<input type="hidden" name="role" value="student" >

											<div class="mb-3">
												<label class="form-label">Name</label>
												<div class="input-group">
													<input type="text" value="" class="form-control border-end-0" name="name" required autofocus autocomplete="name" >
													<span class="input-group-text border-start-0">
														<i class="ti ti-user"></i>
													</span>
												</div>
											</div>
											<div class="mb-3">
												<label class="form-label">Email Address</label>
												<div class="input-group">
													<input type="text" value="" class="form-control border-end-0"  name="email" required autocomplete="email">
													<span class="input-group-text border-start-0">
														<i class="ti ti-mail"></i>
													</span>
												</div>
											</div>
											<div class="mb-3">
												<label class="form-label">Password</label>
												<div class="pass-group">
													<input type="password" class="pass-input form-control" required  name="password" autocomplete="password">
													<span class="ti toggle-password ti-eye-off"></span>
												</div>
											</div>
											<div class="mb-3">
												<label class="form-label">Confirm Password</label>
												<div class="pass-group">
													<input type="password" class="pass-inputs form-control" required  name="password_confirmation" autocomplete="password_confirmation">
													<span class="ti toggle-passwords ti-eye-off"></span>
												</div>
											</div>
											
											<div class="mb-3">
												<button type="submit" class="btn btn-primary w-100">Sign Up</button>
											</div>
											<div class="text-center">
												<h6 class="fw-normal text-dark mb-0">Already have an account?
													<a href="{{route('login')}}" class="hover-a">Sign In</a>
												</h6>
											</div>
											
										</div>
                                        <div class="mt-5 pb-4 text-center">
											<p class="mb-0 text-gray-9">Copyright &copy; {{ now()->year }} - KTR Soft Tech</p>
										</div>
									</div>
								</form>
							</div>

						</div>
					</div>
		

		@endsection
		<!-- End Main Wrapper -->