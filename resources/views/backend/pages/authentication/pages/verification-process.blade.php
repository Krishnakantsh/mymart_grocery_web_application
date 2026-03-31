@extends('backend.pages.authentication.layout.main')

@section('title', 'Admin-signup')

@section('auth-content')

    <div class="col-lg-7 col-md-12 col-sm-12">
						<div class="row justify-content-center align-items-center vh-100 overflow-auto flex-wrap">
							<div class="col-md-7 mx-auto vh-100">
								<form action="{{route('verification.otp.proceed')}}" method='post'  class="vh-100 digit-group">
                                     @csrf
									<div class="vh-100 d-flex flex-column justify-content-between p-4 pb-0">
										<div class=" mx-auto mb-5 text-center">
											<img src="{{asset('Backend/assets/img/logo/new-logo.png')}}"
												class="img-fluid" alt="Logo">
										</div>
										<div class="">
                                            <div class="text-center mb-3">
                                                <h2 class="mb-2">Email OTP Verification</h2>
                                                <p class="mb-0">Please enter the OTP received to confirm your account ownership. A code has been send to ******<a href="https://smarthr.co.in/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="98fcf7fdd8fde0f9f5e8f4fdb6fbf7f5">[email&#160;protected]</a></p>
                                            </div>
                                            <div class="text-center otp-input">
                                                <div class="d-flex align-items-center mb-3">
                                                    <input type="text" class=" rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-3" id="digit-1" name="digit-1" data-next="digit-2" maxlength="1">
                                                    <input type="text" class=" rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-3" id="digit-2" name="digit-2" data-next="digit-3" data-previous="digit-1" maxlength="1">
                                                    <input type="text" class=" rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold me-3" id="digit-3" name="digit-3" data-next="digit-4" data-previous="digit-2" maxlength="1">
                                                    <input type="text" class=" rounded w-100 py-sm-3 py-2 text-center fs-26 fw-bold" id="digit-4" name="digit-4" data-next="digit-5" data-previous="digit-3" maxlength="1">
                                                </div>
                                                <div>
                                                    <div class="badge bg-danger-transparent mb-3">
                                                        <p class="d-flex align-items-center"  ><i class="ti ti-clock me-1"></i> <span class='timer' >05:00</span></p>
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-center">
                                                        <p class="text-gray-9">Didn't get the OTP? <a href="{{route('resend.otp')}}" class="text-primary resendBtn">Resend OTP</a></p>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- <div class="mb-3">
                                                <button type="submit" class="btn btn-primary w-100">Verify & Proceed</button>
                                            </div> --}}
                                        </div>
                                        <div class="mt-5 pb-4 text-center">
											<p class="mb-0 text-gray-9">Copyright &copy; 2024 - Smarthr</p>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>



{{-- script for resent otp concept start here .................... --}}


<script>
document.addEventListener("DOMContentLoaded", function () {
    const timerDisplay = document.querySelector(".timer");
    const resendBtn = document.querySelector(".resendBtn");
    let timerInterval;

    function startTimer(duration) {
        let timeLeft = duration;
        resendBtn.classList.add("disabled");
        resendBtn.style.pointerEvents = "none";
        resendBtn.style.opacity = "0.5";

        clearInterval(timerInterval);
        timerInterval = setInterval(function () {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            if (seconds < 10) seconds = "0" + seconds;
            timerDisplay.innerHTML = `${minutes}:${seconds}`;
            
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                resendBtn.classList.remove("disabled");
                resendBtn.style.pointerEvents = "auto";
                resendBtn.style.opacity = "1";
                timerDisplay.innerHTML = "Please Resend Otp for further proceed";
            }
            timeLeft--;
        }, 1000);
    }

    // First time start
    startTimer(10); // 5 minutes

    resendBtn.addEventListener("click", function () {
    startTimer(10);
    });

});
</script>
{{-- script for resent otp concept end here .................... --}}



{{--  otp process script --}}


<script>
document.addEventListener("DOMContentLoaded", function () {
    const inputs = document.querySelectorAll(".otp-input input");
    const form = document.querySelector("form");

    // Page load hone par pehla input focus
    if (inputs.length > 0) {
        inputs[0].focus();
    }

    inputs.forEach((input) => {
        input.addEventListener("input", function () {
            if (this.value.length === 1) {
                let nextInput = document.getElementById(this.dataset.next);
                if (nextInput) {
                    nextInput.focus();
                } else {
                    // Agar last input hai to form submit karo
                    if (form) {
                        form.submit();
                    }
                }
            }
        });

        input.addEventListener("keydown", function (e) {
            if (e.key === "Backspace" && this.value === "") {
                let prevInput = document.getElementById(this.dataset.previous);
                if (prevInput) {
                    prevInput.focus();
                }
            }
        });
    });
});
</script>






@endsection