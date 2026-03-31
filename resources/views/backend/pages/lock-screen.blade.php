<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from smarthr.co.in/demo/html/template/lock-screen by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 04 Aug 2025 17:25:52 GMT -->
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<meta name="description" content="Smarthr - Bootstrap Admin Template">
	<meta name="keywords" content="admin, estimates, bootstrap, business, html5, responsive, Projects">
	<meta name="author" content="Dreams technologies - Bootstrap Admin Template">
	<meta name="robots" content="noindex, nofollow">
	<title>Smarthr Admin Template</title>

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{asset('Backend')}}/assets/img/favicon.png">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="{{asset('Backend')}}/assets/img/apple-touch-icon.png">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{asset('Backend')}}/assets/css/bootstrap.min.css">

	<!-- Feather CSS -->
	<link rel="stylesheet" href="{{asset('Backend')}}/assets/plugins/icons/feather/feather.css">

	<!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{asset('Backend')}}/assets/plugins/tabler-icons/tabler-icons.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="{{asset('Backend')}}/assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="{{asset('Backend')}}/assets/plugins/fontawesome/css/all.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="{{asset('Backend')}}/assets/css/style.css">

</head>

<body class="bg-linear-gradiant">


    <script>
    @if (session('success'))
        Swal.fire({
            toast: true,
            icon: 'success',
            title: "{{ session('success') }}",
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: 'rgb(243,116,56)', // custom success background
            color: '#fff', // white text
            iconColor: '#fff' // white icon
        });
    @endif

    @if ($errors->any())
        Swal.fire({
            toast: true,
            icon: 'error',
            title: "{{ $errors->first() }}",
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: 'red', // light red background
            color: '#fff', // white text
            iconColor: '#fff' // white icon
        });
    @endif
</script>


	<div id="global-loader" style="display: none;">
		<div class="page-loader"></div>
	</div>

	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-5">
					<form action="{{route('lock.unlock')}}" method="POST" >
                        @csrf
						<div class="d-flex flex-column justify-content-between vh-100">
							<div class=" mx-auto mb-5 text-center w-100 ">
											<img src="{{asset('Backend/assets/img/logo/new-logo.png')}}"
												class="img-fluid" alt="Logo">
											{{-- <img src="{{asset('Backend/assets')}}/img/logo.svg"
												class="img-fluid" alt="Logo"> --}}
										</div>
							<div class="card">
								<div class="card-body p-4">
									<div class=" mb-4 text-center">
										<h2 class="mb-2">Welcome back! </h2>
										<img src="{{asset('Backend')}}/assets/img/profiles/avatar-12.jpg" alt="img" class="img-fluid avatar avatar-xxl rounded-pill my-3">
										<h6 class="text-dark">{{ Auth::user()->name }}</h6>
									</div>
									<div class="mb-3 ">
										<label class="form-label" >Password</label>
										<div class="pass-group">
											<input type="password" class="pass-input form-control" placeholder="Enter Your Password" name="password"  >
											<span class="ti toggle-password ti-eye-off"></span>
										</div>
									</div>
									<button type="submit" class="btn btn-primary w-100">Sign In</button>
								</div>								
							</div>
							<div class="p-4 text-center">
								
								<div class="p-2 text-center">
									<p class="mb-0 text-gray-9">Copyright &copy; {{now()->year }} - KTR Soft Tech</p>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- /Main Wrapper -->

	<!-- jQuery -->
	<script src="{{asset('Backend')}}/assets/js/jquery-3.7.1.min.js"></script>

	<!-- Bootstrap Core JS -->
	<script src="{{asset('Backend')}}/assets/js/bootstrap.bundle.min.js"></script>

	<!-- Feather Icon JS -->
	<script src="{{asset('Backend')}}/assets/js/feather.min.js"></script>

	<!-- Custom JS -->
	<script src="{{asset('Backend')}}/assets/js/script.js"></script>

</body>


<!-- Mirrored from smarthr.co.in/demo/html/template/lock-screen by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 04 Aug 2025 17:25:52 GMT -->
</html>