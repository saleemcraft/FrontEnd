@extends('layouts.app')
@section('content')

<h2>Contact Us</h2>

<form class="mt-4">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Message</label>
    <textarea class="form-control" rows="4"></textarea>
  </div>

  <button class="btn btn-primary">Send Message</button>
</form>

@endsection