@extends('layouts.app')
@section('content')


<div id="carouselExample" class="carousel slide mb-4">
  <div class="carousel-inner">

    <div class="carousel-item active">
      <img src="{{asset('images/slider1.avif')}}" class="d-block w-100" style="height:400px; object-fit:cover;">
    </div>

    <div class="carousel-item">
      <img src="{{asset('images/slider2.avif')}}" class="d-block w-100" style="height:400px; object-fit:cover;">
    </div>

  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>



<h2 class="text-center mb-4">Featured Products</h2>

<div class="row">

  <!-- Product 1 -->
  <div class="col-md-4 mb-4">
    <div class="card">
      <img src="{{asset('images/smartwatch.jpg')}}" class="card-img-top w-100" style="height:250px; object-fit:cover;">
      <div class="card-body text-center">
        <h5>Smart Watch</h5>
        <p class="text-success">₹1999</p>
        <button class="btn btn-primary">Buy Now</button>
      </div>
    </div>
  </div>

  <!-- Product 2 -->
  <div class="col-md-4 mb-4">
    <div class="card">
      <img src="{{asset('images/headphone.avif')}}" class="card-img-top w-100" style="height:250px; object-fit:cover;">
      <div class="card-body text-center">
        <h5>Headphones</h5>
        <p class="text-success">₹1499</p>
        <button class="btn btn-primary">Buy Now</button>
      </div>
    </div>
  </div>

  <!-- Product 3 -->
  <div class="col-md-4 mb-4">
    <div class="card">
      <img src="{{asset('images/speaker.jpg')}}" class="card-img-top w-100" style="height:250px; object-fit:cover;">
      <div class="card-body text-center">
        <h5>Bluetooth Speaker</h5>
        <p class="text-success">₹2499</p>
        <button class="btn btn-primary">Buy Now</button>
      </div>
    </div>
  </div>

</div>

<!-- ABOUT SECTION -->
<div class="mt-5 p-4 bg-light rounded">
  <h3>About Our Store</h3>
  <p>
    We provide high-quality electronic products at affordable prices.
    Fast delivery and customer satisfaction guaranteed.
  </p>
<p>
GangShop is an online electronics store offering laptops, mobiles, speakers, 
and accessories at affordable prices. We focus on quality products, 
fast delivery, and customer satisfaction.
</p>
</div>

@endsection