@extends('front.layouts.app')

@section('content')



<section class="section-9 pt-5 pb-5">
	<div class="container">

        @if (Session::has('success'))
    <div class="alert alert-success" role="alert">
        {{ Session::get('success') }}
    </div>

@endif

		<div class="row justify-content-center">
			<div class="col-lg-7">
				<div class="card shadow-sm border-0">
					<div class="card-body p-5 text-center">
						<div class="mb-4">
							<div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10" style="width: 72px; height: 72px;">
								<span class="text-success fs-2 fw-bold">✓</span>
							</div>
						</div>

						<h2 class="mb-3">Thank you for your order</h2>
						<p class="text-muted mb-2">Your checkout was completed successfully.</p>
						<p class="mb-4">Your order number is <strong>#{{ request()->route('orderId') }}</strong>.</p>

						<div class="alert alert-success text-start mb-4" role="alert">
							<strong>What happens next:</strong>
							<ul class="mb-0 mt-2">
								<li>You will receive an order confirmation soon.</li>
								<li>We will prepare your items for delivery.</li>
								<li>Use your order number if you need support.</li>
							</ul>
						</div>

						<div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
							<a href="{{ route('front.home') }}" class="btn btn-dark px-4">Continue Shopping</a>
							<a href="{{ route('front.shop') }}" class="btn btn-outline-dark px-4">Visit Shop</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

@endsection
