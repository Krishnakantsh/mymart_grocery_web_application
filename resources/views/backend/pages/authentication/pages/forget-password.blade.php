@extends('backend.pages.authentication.layout.main')

@section('title', 'Admin-Forget Password')

@section('auth-content')


    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="col-lg-7 col-md-12 col-sm-12">
        <div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap">
            <div class="col-md-7 mx-auto vh-100">
                <form method="POST" action="{{ route('forgot.password.check') }}" class="vh-100">
                    @csrf
                    <div class="vh-100 d-flex flex-column justify-content-between p-4 pb-0">
                        <div class=" mx-auto mb-5 text-center">
                           <img src="{{asset('Backend/assets/img/logo/new-logo.png')}}"
												class="img-fluid" alt="Logo">
                        </div>
                        <div class="">
                            <div class="text-center mb-3">
                                <h2 class="mb-2">Forgot Password ?</h2>
                                <p class="mb-0">If you forgot your password, well, then you need to enter your user id and
                                    proceed.</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Enter User Id</label>
                                <div class="input-group">
                                    <input type="text" value="" class="form-control border-end-0" name="unique_id"
                                        required autofocus>
                                    <span class="input-group-text border-start-0">
                                        <i class="ti ti-mail"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary w-100">Submit</button>
                            </div>
                            <div class="text-center">
                                <h6 class="fw-normal text-dark mb-0">Return to
                                    <a href="{{ route('login') }}" class="hover-a">Sign In</a>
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
