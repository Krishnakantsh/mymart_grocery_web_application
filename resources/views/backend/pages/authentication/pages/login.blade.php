@extends('backend.pages.authentication.layout.main')

@section('title', 'Admin-Login')

@section('auth-content')
	


					<div class="col-lg-7 col-md-12 col-sm-12">
						<div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap">
							<div class="col-md-7 mx-auto vh-100">
								<form action="{{ route('login.proceed') }}" method="post"  class="vh-100">
									@csrf
									<div class="vh-100 d-flex flex-column justify-content-between p-4 pb-0">
										<div class=" mx-auto mb-5 text-center w-100 ">
											<img src="{{asset('logos/image.png')}}"
												class="img-fluid" alt="Logo">
										</div>
										<div class="">
											<div class="text-center mb-3">
												<h2 class="mb-2">Login Here</h2>
												<p class="mb-0">Please enter your details to sign in</p>
											</div>
											<div class="mb-3">
												<label class="form-label">Enter Your Id</label>
												<div class="input-group">
													<input type="text" value="" class="form-control border-end-0" 
													required  name="email" >
													<span class="input-group-text border-start-0">
														<i class="ti ti-mail"></i>
													</span>
												</div>
											</div>
											<div class="mb-3">
												<label class="form-label">Password</label>
												<div class="pass-group">
													<input type="password" class="pass-input form-control" required  name="password"  >
													<span class="ti toggle-password ti-eye-off"></span>
												</div>
											</div>
											<div class="d-flex align-items-center justify-content-between mb-3">
												<div class="d-flex align-items-center">
													<div class="form-check form-check-md mb-0">
														<input class="form-check-input" id="remember_me" type="checkbox"  name="remember">
														<label for="remember_me" class="form-check-label mt-0">Remember Me</label>
													</div>
												</div>
												<div class="text-end">
													<a href="{{route('forgot.passwordd')}}" class="link-danger">Forgot Password?</a>
												</div>
											</div>
											<div class="mb-3">
												<button type="submit" class="btn btn-primary w-100">Sign In</button>
											</div>
											{{-- <div class="text-center">
												<h6 class="fw-normal text-dark mb-0">Don’t have an account? 
													<a href="{{route('signup')}}" class="hover-a"> Create Account</a>
												</h6>
											</div> --}}
											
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