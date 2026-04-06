@extends('layouts.app')
@section('content')

<h2 class="mb-4">All Products</h2>

<div class="row">

  <!-- Product 1 -->
  <div class="col-md-3 mb-4">
    <div class="card">
      <img src="{{asset('images/laptop.jpg')}}" class="card-img-top d-block w-100" style="height:300px; object-fit:cover;">
      <div class="card-body text-center">
        <h6>Laptop</h6>
        <p class="text-success">₹45000</p>
        <button class="btn btn-success btn-sm">Add to Cart</button>
      </div>
    </div>
  </div>

  <!-- Product 2 -->
  <div class="col-md-3 mb-4">
    <div class="card">
      <img src="{{asset('images/mobile.jpeg')}}" class="card-img-top d-block w-100" style="height:300px; object-fit:cover;">
      <div class="card-body text-center">
        <h6>Mobile Phone</h6>
        <p class="text-success">₹20000</p>
        <button class="btn btn-success btn-sm">Add to Cart</button>
      </div>
    </div>
  </div>

  <!-- Product 3 -->
  <div class="col-md-3 mb-4">
    <div class="card">
      <img src="{{asset('images/tablet.avif')}}" class="card-img-top d-block w-100" style="height:300px; object-fit:cover;">
      <div class="card-body text-center">
        <h6>Tablet</h6>
        <p class="text-success">₹15000</p>
        <button class="btn btn-success btn-sm">Add to Cart</button>
      </div>
    </div>
  </div>

  <!-- Product 4 -->
  <div class="col-md-3 mb-4">
    <div class="card">
      <img src="{{asset('images/camera.jpg')}}" class="card-img-top d-block w-100" style="height:300px; object-fit:cover;">
      <div class="card-body text-center">
        <h6>Camera</h6>
        <p class="text-success">₹30000</p>
        <button class="btn btn-success btn-sm">Add to Cart</button>
      </div>
    </div>
  </div>

</div>

@endsection