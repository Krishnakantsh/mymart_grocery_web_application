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
                                    <form id="clientsignup">
                                        @csrf
                                        <div class="form-title">
                                            <h6>Sign Up</h6>
                                        </div>

                                        <input type="hidden" name="role" value="client">

                                        <div class="form-group pos_rel mb-3">
                                            <input id="full[name]" name="name" type="text" placeholder="Full name"
                                                class="form-control lgn_input" required="">
                                            <i class="uil uil-user-circle lgn_icon"></i>
                                        </div>
                                        <div class="form-group pos_rel mb-3">
                                            <input id="email[address]" name="email" type="email"
                                                placeholder="Email Address" class="form-control lgn_input" required="">
                                            <i class="uil uil-envelope lgn_icon"></i>
                                        </div>
                                        <div class="form-group pos_rel mb-3">
                                            <input id="phone[number]" name="phone" type="text"
                                                placeholder="Phone Number" class="form-control lgn_input" required="">
                                            <i class="uil uil-mobile-android-alt lgn_icon"></i>
                                        </div>
                                        {{-- <div class="form-group pos_rel mb-3">
											<label class="control-label">Enter Code</label>
											<ul class="code-alrt-inputs signup-code-list">
												<li>
													<input id="code[1]" name="number" type="text" placeholder="" class="form-control input-md" required="">
												</li>
												<li>
													<input id="code[2]" name="number" type="text" placeholder="" class="form-control input-md" required="">
												</li>
												<li>
													<input id="code[3]" name="number" type="text" placeholder="" class="form-control input-md" required="">
												</li>
												<li>
													<input id="code[4]" name="number" type="text" placeholder="" class="form-control input-md" required="">
												</li>
												<li>
													<a class="chck-btn hover-btn code-btn145"  href="#">Send</a>
												</li>
											</ul>
											<a href="#" class="resend-link">Resend Code</a>
										</div> --}}

                                        <div class="form-group pos_rel mb-3">
                                            <input id="password1" name="password" type="password" placeholder="New Password"
                                                class="form-control lgn_input" required="">
                                            <i class="uil uil-padlock lgn_icon"></i>
                                        </div>
                                        <div class="form-group pos_rel mb-3">
                                            <input id="password1" name="password_confirmation" type="password"
                                                placeholder="Confirm Password" class="form-control lgn_input"
                                                required="">
                                            <i class="uil uil-padlock lgn_icon"></i>
                                        </div>
                                        <button class="login-btn hover-btn" type="submit">Sign Up Now</button>
                                    </form>
                                </div>
                                <div class="signup-link">
                                    <p>I have an account? - <a href="{{ route('client.login') }}">Sign In Now</a></p>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    $('#clientsignup').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route('register') }}',
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Registration Successful!',
                    text: res.message,
                    showConfirmButton: false,
                    timer: 2000,
                    toast: true,
                    position: 'top-end'
                });

                setTimeout(function () {
                    window.location.href = '{{ route('client.login') }}';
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

