@extends('frontend.pages.Authentiocation.layouts.main')


@section('title', 'Gramyano : Sign-Up')


@section('auth-content')


    <div class="sign-inup">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="sign-form">
                        <div class="sign-inner">
                            <div class="sign-logo" id="logo">
                                <a href="{{ route('home') }}"><img src="images/logo.svg" alt=""></a>
                                <a href="{{ route('home') }}"><img class="logo-inverse" src="images/dark-logo.svg"
                                        alt=""></a>
                            </div>
                            <div class="form-dt">
                                <div class="form-inpts checout-address-step">
                                    <form id="clientlogin">

                                        @csrf

                                        <div class="form-title">
                                            <h6>Sign In</h6>
                                        </div>


                                        <div class="form-group pos_rel mb-3">
                                            <input id="phone[number]" name="email" type="text"
                                                placeholder="Enter Phone Number" class="form-control lgn_input"
                                                required="">
                                            <i class="uil uil-mobile-android-alt lgn_icon"></i>
                                        </div>
                                        <div class="form-group pos_rel mb-3">
                                            <input id="password1" name="password" type="password"
                                                placeholder="Enter Password" class="form-control lgn_input" required="">
                                            <i class="uil uil-padlock lgn_icon"></i>
                                        </div>
                                        <button class="login-btn hover-btn h_50" type="submit">Sign In Now</button>
                                    </form>
                                </div>
                                <div class="password-forgor">
                                    <a href="{{ route('client.forgetpass') }}">Forgot Password?</a>
                                </div>
                                <div class="signup-link">
                                    <p>Don't have an account? - <a href="{{ route('client.signup') }}">Sign Up Now</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="copyright-text text-center mt-4">
                        <i class="uil uil-copyright"></i>Copyright {{ now()->year }} <b>MyMart</b> . All rights reserved
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
<script>
$(document).ready(function () {

    $('#clientlogin').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route('login.proceed') }}',
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Login Successful!',
                    text: res.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });

                setTimeout(function () {
                    window.location.href = '{{ route('user.overview') }}';
                }, 2000);
            },
            error: function (xhr) {
                let msg = "Something went wrong!";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: msg,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        });
    });

});
</script>
@endpush
