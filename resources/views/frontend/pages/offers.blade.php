@extends('frontend.layouts.main')


@section('title', 'MyMart: Home')




@section('content')

<style>
.scratch-card {
    width: 100%;
    height: 220px;
    background: gold;
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
    font-weight:bold;
    text-align:center;
    color:#000;
}

.scratch-card canvas {
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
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
								<li class="breadcrumb-item active" aria-current="page">Offers</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</div>
		<div class="all-product-grid mb-14">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12">
						<div class="default-title">
							<h2>Offers</h2>
							<img src="{{asset('frontend/images')}}/line.svg" alt="">
						</div>
					</div>

					@foreach ($offers as $data )
						<div class="col-lg-4">
						<a href="#" class="offers-item">
							<div class="offer-img">
								<img src="{{asset($data->image)}}" alt="">
							</div>
							<div class="offers-text">
								<h4>📢  {{$data->title}}</h4>
								<p>{{$data->description}}</p>
							</div>
						</a>
					</div>
					@endforeach
					
{{-- 				
					<div class="col-lg-4">
						<a href="#" class="offers-item">
							<div class="offer-img">
								<img src="{{asset('frontend/images')}}/offers/img-2.jpg" alt="">
							</div>
							<div class="offers-text">
								<h4>📢  Offer Title Here!</h4>
								<p>Up to 25% off on Grocery & Staples & much more</p>
							</div>
						</a>
					</div>
					<div class="col-lg-4">
						<a href="#" class="offers-item">
							<div class="offer-img">
								<img src="{{asset('frontend/images')}}/offers/img-3.jpg" alt="">
							</div>
							<div class="offers-text">
								<h4>📢  Offer Title Here!</h4>
								<p>Up to 75% off on Personal Care & much more</p>
							</div>
						</a>
					</div> --}}

			    
				
				</div>
			</div>
		</div>	
	</div>
	<!-- Body End -->

<script>
document.addEventListener("DOMContentLoaded", function() {

    document.querySelectorAll(".scratch-card").forEach((card) => {

        card.innerHTML = `
            <div class="msg">${card.getAttribute("data-text")}</div>
        `;

        const canvas = document.createElement("canvas");
        canvas.width = card.offsetWidth;
        canvas.height = card.offsetHeight;
        card.appendChild(canvas);

        const ctx = canvas.getContext("2d");

        ctx.fillStyle = "#B3B3B3";
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        let scratching = false;

        const getXY = (e) => {
            const rect = canvas.getBoundingClientRect();
            return {
                x: (e.clientX || e.touches[0].clientX) - rect.left,
                y: (e.clientY || e.touches[0].clientY) - rect.top
            };
        };

        const start = (e) => {
            scratching = true;
            scratch(e);
        };

        const end = () => scratching = false;

        const scratch = (e) => {
            if (!scratching) return;
            const pos = getXY(e);
            ctx.globalCompositeOperation = "destination-out";
            ctx.beginPath();
            ctx.arc(pos.x, pos.y, 25, 0, Math.PI * 2);
            ctx.fill();
        };

        canvas.addEventListener("mousedown", start);
        canvas.addEventListener("mousemove", scratch);
        canvas.addEventListener("mouseup", end);

        canvas.addEventListener("touchstart", start);
        canvas.addEventListener("touchmove", scratch);
        canvas.addEventListener("touchend", end);
    });

});
</script>

@endsection