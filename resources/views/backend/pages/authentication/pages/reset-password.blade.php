@extends('backend.pages.authentication.layout.main')

@section('title', 'Admin-Reset Password')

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
                <form method="post" action="{{ route('reset.password.update') }}" class="vh-100">
                    @csrf
                    <div class="vh-100 d-flex flex-column justify-content-between p-4 pb-0">
                        <div class=" mx-auto mb-5 text-center">
                            <img src="{{ asset('Backend/assets/img/logo/new-logo.png') }}" class="img-fluid" alt="Logo">
                        </div>
                        <div class="">
                            <div class="text-center mb-3">
                                <h2 class="mb-2">Welcome Mr. {{ $username }}</h2>
                                <h2 class="mb-2">Reset Password</h2>
                                <p class="mb-0">Your new password must be different from previous used
                                    passwords.</p>
                            </div>

                            <div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="pass-group">
                                        <input type="password" class="pass-inputs form-control" name="password" required
                                            autocomplete="new-password">
                                        <span class="ti toggle-passwords ti-eye-off"></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <div class="pass-group">
                                        <input type="password" class="pass-inputs form-control" name="password_confirmation"
                                            required autocomplete="new-password">
                                        <span class="ti toggle-passwords ti-eye-off"></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                                </div>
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
