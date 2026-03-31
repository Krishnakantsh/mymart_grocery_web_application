@extends('frontend.layouts.main')


@section('title', 'MyMart: Home')




@section('content')

    {{-- <style>
        .scratch-card {
            position: relative;
        }

        .scratch-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .scratch-label {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: 600;
            color: #fff;
            pointer-events: none;
        }
    </style> --}}


    <style>
        .scratch-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
        }

        .scratch-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
            border-radius: 12px;
        }

        .scratch-label {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: 700;
            color: #fff;
            font-size: 18px;
            letter-spacing: 1px;
            background: rgba(0, 0, 0, 0.35);
            padding: 8px 16px;
            border-radius: 20px;
            backdrop-filter: blur(3px);
            pointer-events: none;
        }

        /* NEW badge */
        .new-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 3;
        }
    </style>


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
                                <img src="{{ asset('frontend/images') }}/avatar/img-5.jpg" alt="">
                                <div class="img-add">
                                    <input type="file" id="file">
                                    <label for="file"><i class="uil uil-camera-plus"></i></label>
                                </div>
                            </div>
                            <h4>{{ Auth::user()->name ?? '' }}</h4>
                            <p>+91999999999<a href="#"><i class="uil uil-edit"></i></a></p>
                            <div class="earn-points"><img src="{{ asset('frontend/images') }}/Dollar.svg"
                                    alt="">Points : <span>20</span></div>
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
                                <a href="{{ route('user.overview') }}" class="user-item"><i
                                        class="uil uil-apps"></i>Overview</a>
                                <a href="{{ route('user.orders') }}" class="user-item"><i class="uil uil-box"></i>My
                                    Orders</a>
                                <a href="{{ route('user.rewards') }}" class="user-item active"><i
                                        class="uil uil-gift"></i>My
                                    Rewards</a>
                                <a href="{{ route('user.wallet') }}" class="user-item"><i class="uil uil-wallet"></i>My
                                    Wallet</a>
                                <a href="{{ route('user.wishlist') }}" class="user-item"><i
                                        class="uil uil-heart"></i>Shopping Wishlist</a>
                                <a href="{{ route('user.addresses') }}" class="user-item "><i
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
                                        <h4><i class="uil uil-gift"></i>My Rewards</h4>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="pdpt-bg">
                                        <ul class="reward-body-all">
                                            <li>
                                                <div class="total-rewards">
                                                    <div class="tt-icon"><i class="uil uil-money-withdraw"></i></div>
                                                    <span>Cashbacks</span>
                                                    <h4>$15</h4>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="total-rewards">
                                                    <div class="tt-icon"><i class="uil uil-percentage"></i></div>
                                                    <span>Offers</span>
                                                    <h4>$5</h4>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="total-rewards">
                                                    <div class="tt-icon"><i class="uil uil-tag-alt"></i></div>
                                                    <span>Coupons</span>
                                                    <h4>2</h4>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>


                                @if (isset($rewards) && $rewards->count() > 0)

                                    @foreach ($rewards as $reward)
                                        <div class="col-lg-4 col-md-12">
                                            <div class="pdpt-bg rewards-coupns scratch-card" data-id="{{ $reward->id }}">

                                                @if ($reward->is_reveal == 0)
                                                    <div class="new-badge">NEW</div>
                                                @endif

                                                <div class="reward-body-dtt">
                                                    <div class="reward-img-icon">
                                                        <img src="{{ asset($reward->reward->image) }}" alt="">
                                                    </div>

                                                    <span class="rewrd-title">
                                                        {{ ucfirst($reward->reward->category) ?? '' }}
                                                    </span>

                                                    <h4 class="cashbk-price">
                                                        {{ $reward->reward->title ?? '' }}
                                                    </h4>

                                                    <span class="date-reward">
                                                        Expires on :
                                                        {{ \Carbon\Carbon::parse($reward->expired_at)->format('d M, Y') }}
                                                    </span>
                                                </div>

                                                <div class="top-coup-code" title="Coupon Code">
                                                    {{ $reward->reward->coupon_code ?? '' }}
                                                </div>

                                                @if ($reward->is_reveal == 0)
                                                    <canvas class="scratch-canvas"></canvas>
                                                    <div class="scratch-label">🎁 Scratch</div>
                                                @endif

                                            </div>
                                        </div>
                                    @endforeach

                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Body End -->

@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.scratch-canvas').forEach(canvas => {

            const ctx = canvas.getContext('2d');
            const card = canvas.closest('.scratch-card');

            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;

            const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
            gradient.addColorStop(0, "#ff7a18");
            gradient.addColorStop(0.5, "#ffb347");
            gradient.addColorStop(1, "#ff416c");

            ctx.fillStyle = gradient;
            ctx.fillRect(0, 0, canvas.width, canvas.height);










            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.globalCompositeOperation = "destination-out";

            let scratching = false;

            canvas.addEventListener("mousedown", () => scratching = true);
            canvas.addEventListener("mouseup", () => scratching = false);

            canvas.addEventListener("mousemove", function(e) {

                if (!scratching) return;

                const rect = canvas.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                ctx.beginPath();
                ctx.arc(x, y, 20, 0, Math.PI * 2);
                ctx.fill();

                checkReveal(canvas, card);

            });

        });






        function checkReveal(canvas, card) {

            const ctx = canvas.getContext('2d');
            const pixels = ctx.getImageData(0, 0, canvas.width, canvas.height);
            let cleared = 0;

            for (let i = 3; i < pixels.data.length; i += 4) {
                if (pixels.data[i] == 0) cleared++;
            }

            if (cleared > pixels.data.length / 10) {

                canvas.style.display = "none";

                const rewardId = card.dataset.id;

                

                $.ajax({
                    url: "{{ url('/reward/reveal') }}",
                    method: "POST",
                    data: {
                        reward_id: rewardId,
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(res) {
                        $('.scratch-label').hide();
                        $('.new-badge').hide();
                        console.log("Message received ", res);
                    }
                })



            }

        }
    </script>
@endpush
