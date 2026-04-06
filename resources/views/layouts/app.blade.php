<!DOCTYPE html>
<html>
<head>
    <title>GangaShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<body>
 

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/">GangaShop</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/products">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>



<div class="container mt-4">
    @yield('content')
</div>
 

<!-- footer -->    
      <footer class="bg-dark text-white mt-5 pt-4 pb-3">
  <div class="container">
    <div class="row">

      <!-- Shop Info -->
      <div class="col-md-4">
        <h5>GangShop</h5>
        <p>
          Your trusted electronics store for laptops, mobiles,
          speakers and accessories.
        </p>
      </div>

    
      <div class="col-md-4">
        <h5>Contact Us</h5>
        <p>
          📍 Coimbatore, Tamil Nadu <br>
          📞 +91 9042372356 <br>
          📧 gangshop@gmail.com
        </p>
      </div>





    
      <div class="col-md-4">
        <h5>Our Location</h5>

        <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15664.662730840573!2d76.93451785541993!3d11.026193!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba858efd96becf7%3A0xb9764d2dd1b8712e!2sGanga%20Hospital!5e0!3m2!1sen!2sin!4v1775402198837!5m2!1sen!2sin"
  width="100%"
  height="200"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

      </div>

    </div>

    <hr class="border-light">

    <div class="text-center">
      © 2026 GangShop. All Rights Reserved.
    </div>
  </div>
</footer>